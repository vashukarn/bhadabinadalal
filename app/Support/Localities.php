<?php

namespace App\Support;

class Localities
{
    /**
     * Locality landing pages — slug → metadata. Used for SEO landing pages
     * (/rentals-in/{slug}) and the sitemap.
     */
    public static function all(): array
    {
        return [
            'baneshwor' => ['name' => 'Baneshwor', 'city' => 'Kathmandu', 'match' => 'Baneshwor'],
            'thamel' => ['name' => 'Thamel', 'city' => 'Kathmandu', 'match' => 'Thamel'],
            'boudha' => ['name' => 'Boudha', 'city' => 'Kathmandu', 'match' => 'Boudha'],
            'maharajgunj' => ['name' => 'Maharajgunj', 'city' => 'Kathmandu', 'match' => 'Maharajgunj'],
            'lazimpat' => ['name' => 'Lazimpat', 'city' => 'Kathmandu', 'match' => 'Lazimpat'],
            'sanepa' => ['name' => 'Sanepa', 'city' => 'Lalitpur', 'match' => 'Sanepa'],
            'jhamsikhel' => ['name' => 'Jhamsikhel', 'city' => 'Lalitpur', 'match' => 'Jhamsikhel'],
            'kupondole' => ['name' => 'Kupondole', 'city' => 'Lalitpur', 'match' => 'Kupondole'],
            'pulchowk' => ['name' => 'Pulchowk', 'city' => 'Lalitpur', 'match' => 'Pulchowk'],
            'kathmandu' => ['name' => 'Kathmandu', 'city' => 'Kathmandu', 'city_only' => true],
            'lalitpur' => ['name' => 'Lalitpur', 'city' => 'Lalitpur', 'city_only' => true],
            'bhaktapur' => ['name' => 'Bhaktapur', 'city' => 'Bhaktapur', 'city_only' => true],
        ];
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
