<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            ['slug' => 'parking', 'label' => 'Parking', 'icon' => 'car'],
            ['slug' => 'wifi', 'label' => 'Wi-Fi', 'icon' => 'wifi'],
            ['slug' => 'water_supply', 'label' => '24h Water', 'icon' => 'droplet'],
            ['slug' => 'inverter', 'label' => 'Backup Power', 'icon' => 'bolt'],
            ['slug' => 'ac', 'label' => 'Air Conditioning', 'icon' => 'snowflake'],
            ['slug' => 'water_heater', 'label' => 'Geyser', 'icon' => 'flame'],
            ['slug' => 'security', 'label' => 'Security', 'icon' => 'shield'],
            ['slug' => 'cctv', 'label' => 'CCTV', 'icon' => 'video'],
            ['slug' => 'elevator', 'label' => 'Elevator', 'icon' => 'arrow-up'],
            ['slug' => 'balcony', 'label' => 'Balcony', 'icon' => 'sun'],
            ['slug' => 'garden', 'label' => 'Garden', 'icon' => 'tree'],
            ['slug' => 'modular_kitchen', 'label' => 'Modular Kitchen', 'icon' => 'utensils'],
            ['slug' => 'terrace', 'label' => 'Terrace', 'icon' => 'home'],
            ['slug' => 'pet_friendly', 'label' => 'Pet Friendly', 'icon' => 'paw'],
            ['slug' => 'pool', 'label' => 'Swimming Pool', 'icon' => 'waves'],
            ['slug' => 'gym', 'label' => 'Gym', 'icon' => 'dumbbell'],
        ];

        foreach ($amenities as $i => $a) {
            Amenity::updateOrCreate(
                ['slug' => $a['slug']],
                ['label' => $a['label'], 'icon' => $a['icon'], 'sort_order' => $i],
            );
        }
    }
}
