<?php

namespace App\Livewire\Admin;

use App\Models\Amenity;
use App\Models\IntakeCapture;
use App\Models\Property;
use App\Models\User;
use App\Services\ListingParser;
use App\Support\Geohash;
use Illuminate\Support\Str;
use Livewire\Component;

class BulkIntake extends Component
{
    public string $rawText = '';
    public bool $parsing = false;
    public ?string $parseError = null;

    /**
     * Each row:
     *   raw: string
     *   status: 'parsed' | 'error' | 'published' | 'skipped'
     *   data: ?array (parsed fields)
     *   error: ?string
     *   property_slug: ?string (after publish)
     */
    public array $rows = [];

    public function loadFromCaptures(): void
    {
        $captures = IntakeCapture::whereNull('processed_at')->latest('id')->limit(50)->get();
        if ($captures->isEmpty()) {
            $this->parseError = 'No pending captures from the Chrome extension.';
            return;
        }
        $chunks = $captures->map(function (IntakeCapture $c) {
            $src = $c->source_url ? "Source: {$c->source_url}\n\n" : '';
            return $src.$c->payload_text;
        })->all();
        $this->rawText = implode("\n\n---\n\n", $chunks);
        $captures->each(fn ($c) => $c->update(['processed_at' => now()]));
    }

    public function parseAll(ListingParser $parser): void
    {
        $this->resetErrorBag();
        $this->parseError = null;
        $this->rows = [];

        $chunks = $this->splitChunks($this->rawText);
        if (empty($chunks)) {
            $this->parseError = 'No chunks found. Separate listings with a line containing only "---".';
            return;
        }
        if (count($chunks) > 30) {
            $this->parseError = 'Too many chunks ('.count($chunks).'). Split into batches of 30 or fewer.';
            return;
        }

        $this->parsing = true;
        $results = $parser->parseMany($chunks);
        $this->parsing = false;

        foreach ($chunks as $i => $raw) {
            $r = $results[$i] ?? ['ok' => false, 'error' => 'No response'];
            $this->rows[] = $r['ok']
                ? ['raw' => $raw, 'status' => 'parsed', 'data' => $r['data'], 'error' => null, 'property_slug' => null]
                : ['raw' => $raw, 'status' => 'error', 'data' => null, 'error' => $r['error'], 'property_slug' => null];
        }
    }

    public function publishRow(int $index): void
    {
        if (!isset($this->rows[$index]) || $this->rows[$index]['status'] !== 'parsed') {
            return;
        }
        $row = $this->rows[$index];
        try {
            $property = $this->createPropertyFromData($row['data']);
            $row['status'] = 'published';
            $row['property_slug'] = $property->slug;
        } catch (\Throwable $e) {
            $row['status'] = 'error';
            $row['error'] = 'Publish failed: '.$e->getMessage();
        }
        $this->rows[$index] = $row;
    }

    public function publishAll(): void
    {
        foreach (array_keys($this->rows) as $i) {
            if ($this->rows[$i]['status'] === 'parsed') {
                $this->publishRow($i);
            }
        }
    }

    public function skipRow(int $index): void
    {
        if (isset($this->rows[$index])) {
            $this->rows[$index]['status'] = 'skipped';
        }
    }

    public function updateRowField(int $index, string $field, $value): void
    {
        if (isset($this->rows[$index]['data']) && array_key_exists($field, $this->rows[$index]['data'])) {
            $this->rows[$index]['data'][$field] = $value;
        }
    }

    public function pendingCaptureCount(): int
    {
        return IntakeCapture::whereNull('processed_at')->count();
    }

    public function publishedCount(): int
    {
        return count(array_filter($this->rows, fn ($r) => $r['status'] === 'published'));
    }

    public function parsedCount(): int
    {
        return count(array_filter($this->rows, fn ($r) => $r['status'] === 'parsed'));
    }

    public function errorCount(): int
    {
        return count(array_filter($this->rows, fn ($r) => $r['status'] === 'error'));
    }

    protected function splitChunks(string $text): array
    {
        $parts = preg_split('/^\s*---+\s*$/m', $text);
        return array_values(array_filter(array_map('trim', $parts), fn ($p) => mb_strlen($p) >= 30));
    }

    protected function createPropertyFromData(array $d): Property
    {
        if (empty($d['title']) || empty($d['locality']) || empty($d['original_phone'] ?? $d['phone'] ?? null) || !($d['rent_npr'] ?? 0)) {
            throw new \RuntimeException('Missing required fields (title / locality / phone / rent).');
        }

        $phone = $d['phone'] ?? null;
        $system = $this->systemUser();

        // Best-effort lat/lng — fallback to Kathmandu center if locality unknown
        $locality = $d['locality'];
        $coords = $this->coordinatesForLocality($locality, $d['city'] ?? 'Kathmandu');

        return Property::create([
            'owner_id' => $system->id,
            'title' => $d['title'],
            'description' => $d['description'] ?? '',
            'property_type' => $d['property_type'] ?? 'flat',
            'listing_type' => 'rent',
            'rent_npr' => (int) $d['rent_npr'],
            'deposit_npr' => $d['deposit_npr'] ?? null,
            'bedrooms' => (int) ($d['bedrooms'] ?? 1),
            'bathrooms' => (int) ($d['bathrooms'] ?? 1),
            'parking_count' => (int) ($d['parking_count'] ?? 0),
            'area_sqft' => $d['area_sqft'] ?? null,
            'furnishing' => $d['furnishing'] ?? 'unfurnished',
            'available_for' => $d['available_for'] ?? 'anyone',
            'address_line' => $d['address_line'] ?? $locality,
            'locality' => $locality,
            'city' => $d['city'] ?? 'Kathmandu',
            'district' => $d['city'] ?? 'Kathmandu',
            'latitude' => $coords['lat'],
            'longitude' => $coords['lng'],
            'status' => 'published',
            'published_at' => now(),
            'posted_on_behalf' => true,
            'original_phone' => $phone,
        ])->tap(function (Property $p) use ($d) {
            if (!empty($d['amenities'])) {
                $ids = Amenity::whereIn('slug', (array) $d['amenities'])->pluck('id')->all();
                if ($ids) $p->amenities()->sync($ids);
            }
        });
    }

    protected function coordinatesForLocality(string $locality, string $city): array
    {
        static $map = [
            'baneshwor' => [27.6925, 85.3434],
            'thamel' => [27.7151, 85.3107],
            'boudha' => [27.7211, 85.3618],
            'maharajgunj' => [27.7392, 85.3367],
            'lazimpat' => [27.7235, 85.3197],
            'sanepa' => [27.6826, 85.3094],
            'jhamsikhel' => [27.6789, 85.3107],
            'kupondole' => [27.6889, 85.3145],
            'pulchowk' => [27.6786, 85.3175],
            'bhaktapur' => [27.6722, 85.4298],
            'kathmandu' => [27.7172, 85.3240],
            'lalitpur' => [27.6766, 85.3188],
        ];
        $key = Str::slug($locality);
        if (isset($map[$key])) {
            [$lat, $lng] = $map[$key];
            $lat += (mt_rand(-50, 50) / 10000);
            $lng += (mt_rand(-50, 50) / 10000);
            return ['lat' => $lat, 'lng' => $lng];
        }
        return ['lat' => 27.7172, 'lng' => 85.3240];
    }

    protected function systemUser(): User
    {
        return User::firstOrCreate(
            ['email' => config('admin.system_email')],
            [
                'name' => 'Aggregated by '.config('app.name'),
                'phone' => '+977000000000'.random_int(0, 9),
                'password' => bcrypt(Str::random(40)),
                'phone_verified_at' => now(),
                'is_active' => false,
            ],
        );
    }

    public function render()
    {
        return view('livewire.admin.bulk-intake', [
            'pendingCaptures' => $this->pendingCaptureCount(),
        ]);
    }
}
