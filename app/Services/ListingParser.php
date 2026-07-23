<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ListingParser
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You extract structured rental-listing data from messy text. The text comes from Nepali sources — Facebook groups, WhatsApp messages, Hamrobazar classifieds — and may be in English, Devanagari Nepali, or romanized Nepali (Nepali words written in English letters).

Return ONLY a valid JSON object with these keys. If a field is genuinely unknown, return null. Do not invent values.

{
  "title": "Short catchy title under 100 chars. Build one if the post doesn't have a clean title (e.g. 'Sunny 2BHK flat in Sanepa with parking').",
  "description": "Cleaned-up version of the original text. Keep useful details, remove broker contact noise.",
  "property_type": "house | apartment | flat | room | guesthouse | commercial",
  "rent_npr": "Integer monthly rent in NPR. Convert lakh (1 lakh = 100000) and 'k' (1k = 1000) properly. Convert 'per month' / 'monthly' / 'mahina'.",
  "deposit_npr": "Integer security deposit in NPR, or null.",
  "bedrooms": "Integer (BHK = bedrooms).",
  "bathrooms": "Integer (default 1 if not mentioned).",
  "parking_count": "Integer (0 if not mentioned).",
  "area_sqft": "Integer square feet, or null. 1 aana ≈ 342 sqft, 1 ropani ≈ 5476 sqft if size is in those units.",
  "furnishing": "unfurnished | semi_furnished | furnished",
  "available_for": "family | bachelor | anyone | students | company",
  "address_line": "Street/landmark detail (e.g. 'Behind Pulchowk Campus, near Bhatbhateni').",
  "locality": "Single neighborhood/tole name. Standardize spellings: Baneshwor (not Babarmahal/baneswor), Sanepa, Jhamsikhel, Kupondole, Pulchowk, Thamel, Boudha, Maharajgunj, Lazimpat, etc.",
  "city": "Kathmandu | Lalitpur | Bhaktapur (default Kathmandu valley if unclear).",
  "phone": "Nepali phone number in E.164 format like +9779812345678. Convert 98XXXXXXXX → +977 98XXXXXXXX. Null if no number.",
  "amenities": "Array of slugs from: parking, wifi, water_supply, inverter, ac, water_heater, security, cctv, elevator, balcony, garden, modular_kitchen, terrace, pet_friendly, pool, gym. Map related Nepali terms: '24 ghanta paani' → water_supply, 'geyser' → water_heater, 'backup' or 'invertor' → inverter.",
  "confidence": "high | medium | low — how confident you are in the extraction overall."
}

If the text is clearly not a rental listing (an ad for sale, a wanted post, spam), return: {"error": "not_a_rental_listing", "reason": "brief reason"}
PROMPT;

    public function parse(string $rawText): array
    {
        $response = $this->buildClient()->post('https://api.anthropic.com/v1/messages', $this->buildPayload($rawText));
        return $this->parseResponse($response);
    }

    /**
     * Parse multiple raw listing texts in parallel. Returns an array of the
     * same length, each item is either ['ok' => true, 'data' => [...]] or
     * ['ok' => false, 'error' => '...'].
     *
     * @param string[] $texts
     * @return array<int, array{ok: bool, data?: array, error?: string}>
     */
    public function parseMany(array $texts): array
    {
        $this->guardApiKey();

        $apiKey = config('admin.anthropic.api_key');
        $payloads = array_map(fn ($t) => $this->buildPayload($t), $texts);

        $responses = Http::pool(function (Pool $pool) use ($payloads, $apiKey) {
            $requests = [];
            foreach ($payloads as $payload) {
                $requests[] = $pool
                    ->withHeaders([
                        'x-api-key' => $apiKey,
                        'anthropic-version' => '2023-06-01',
                        'content-type' => 'application/json',
                    ])
                    ->timeout(45)
                    ->post('https://api.anthropic.com/v1/messages', $payload);
            }
            return $requests;
        });

        $results = [];
        foreach ($responses as $response) {
            try {
                $results[] = ['ok' => true, 'data' => $this->parseResponse($response)];
            } catch (RuntimeException $e) {
                $results[] = ['ok' => false, 'error' => $e->getMessage()];
            }
        }
        return $results;
    }

    private function buildClient()
    {
        $this->guardApiKey();
        return Http::withHeaders([
            'x-api-key' => config('admin.anthropic.api_key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(45);
    }

    private function guardApiKey(): void
    {
        if (!config('admin.anthropic.api_key')) {
            throw new RuntimeException('ANTHROPIC_API_KEY is not configured. Add it to .env.');
        }
    }

    private function buildPayload(string $rawText): array
    {
        return [
            'model' => config('admin.anthropic.model'),
            'max_tokens' => (int) config('admin.anthropic.max_tokens', 1024),
            'system' => self::SYSTEM_PROMPT,
            'messages' => [[
                'role' => 'user',
                'content' => "Extract this rental listing into JSON:\n\n---\n".$rawText."\n---",
            ]],
        ];
    }

    private function parseResponse($response): array
    {
        if (!$response->successful()) {
            throw new RuntimeException('Anthropic API error: '.$response->status().' '.$response->body());
        }

        $body = $response->json();
        $text = $body['content'][0]['text'] ?? '';

        if (preg_match('/\{.*\}/s', $text, $m)) {
            $text = $m[0];
        }

        $parsed = json_decode($text, true);
        if (!is_array($parsed)) {
            throw new RuntimeException('Claude returned non-JSON: '.$text);
        }
        if (isset($parsed['error'])) {
            throw new RuntimeException('Not a rental listing: '.($parsed['reason'] ?? 'unspecified'));
        }

        return $this->normalize($parsed);
    }

    /**
     * Apply defaults + clamp to model enums + normalize phone format.
     */
    private function normalize(array $p): array
    {
        $types = ['house', 'apartment', 'flat', 'room', 'guesthouse', 'commercial'];
        $furnish = ['unfurnished', 'semi_furnished', 'furnished'];
        $availFor = ['family', 'bachelor', 'anyone', 'students', 'company'];
        $cities = ['Kathmandu', 'Lalitpur', 'Bhaktapur'];

        $phone = $p['phone'] ?? null;
        if ($phone) {
            $digits = preg_replace('/\D/', '', $phone);
            if (str_starts_with($digits, '977') && strlen($digits) >= 12) {
                $phone = '+'.$digits;
            } elseif (str_starts_with($digits, '9') && strlen($digits) === 10) {
                $phone = '+977'.$digits;
            } else {
                $phone = null;
            }
        }

        return [
            'title' => (string) ($p['title'] ?? ''),
            'description' => (string) ($p['description'] ?? ''),
            'property_type' => in_array($p['property_type'] ?? '', $types, true) ? $p['property_type'] : 'flat',
            'rent_npr' => (int) ($p['rent_npr'] ?? 0),
            'deposit_npr' => isset($p['deposit_npr']) ? (int) $p['deposit_npr'] : null,
            'bedrooms' => max(0, (int) ($p['bedrooms'] ?? 1)),
            'bathrooms' => max(0, (int) ($p['bathrooms'] ?? 1)),
            'parking_count' => max(0, (int) ($p['parking_count'] ?? 0)),
            'area_sqft' => isset($p['area_sqft']) ? (int) $p['area_sqft'] : null,
            'furnishing' => in_array($p['furnishing'] ?? '', $furnish, true) ? $p['furnishing'] : 'unfurnished',
            'available_for' => in_array($p['available_for'] ?? '', $availFor, true) ? $p['available_for'] : 'anyone',
            'address_line' => (string) ($p['address_line'] ?? ''),
            'locality' => (string) ($p['locality'] ?? ''),
            'city' => in_array($p['city'] ?? '', $cities, true) ? $p['city'] : 'Kathmandu',
            'phone' => $phone,
            'amenities' => array_values(array_filter((array) ($p['amenities'] ?? []), 'is_string')),
            'confidence' => in_array($p['confidence'] ?? '', ['high', 'medium', 'low'], true) ? $p['confidence'] : 'low',
        ];
    }
}
