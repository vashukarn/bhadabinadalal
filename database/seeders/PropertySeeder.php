<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\PropertyPhoto;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::factory()->count(8)->create();
        $amenities = Amenity::all();

        $coverPhotos = [
            'photo-1568605114967-8130f3a36994',
            'photo-1570129477492-45c003edd2be',
            'photo-1564013799919-ab600027ffc6',
            'photo-1600585154340-be6161a56a0c',
            'photo-1600596542815-ffad4c1539a9',
            'photo-1502672260266-1c1ef2d93688',
            'photo-1512917774080-9991f1c4c750',
            'photo-1505691938895-1758d7feb511',
            'photo-1493809842364-78817add7ffb',
            'photo-1605276374104-dee2a0ed3cd6',
            'photo-1416331108676-a22ccb276e35',
            'photo-1580587771525-78b9dba3b914',
            'photo-1600566753190-17f0baa2a6c3',
            'photo-1600210492486-724fe5c67fb0',
            'photo-1576941089067-2de3c901e126',
            'photo-1613490493576-7fde63acd811',
        ];

        $interiorPhotos = [
            'photo-1522708323590-d24dbb6b0267',
            'photo-1556909114-f6e7ad7d3136',
            'photo-1505693416388-ac5ce068fe85',
            'photo-1540518614846-7eded433c457',
            'photo-1583847268964-b28dc8f51f92',
            'photo-1631679706909-1844bbd07221',
            'photo-1615873968403-89e068629265',
        ];

        foreach (range(1, 40) as $i) {
            $owner = $owners->random();
            $property = Property::factory()->create(['owner_id' => $owner->id]);

            $property->amenities()->sync(
                $amenities->random(rand(3, 8))->pluck('id')->all()
            );

            $coverKey = $coverPhotos[array_rand($coverPhotos)];
            PropertyPhoto::create([
                'property_id' => $property->id,
                'path' => "https://images.unsplash.com/{$coverKey}?auto=format&fit=crop&w=1200&q=70",
                'alt' => $property->title,
                'sort_order' => 0,
                'is_cover' => true,
            ]);

            foreach (range(1, rand(2, 4)) as $j) {
                $key = $interiorPhotos[array_rand($interiorPhotos)];
                PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path' => "https://images.unsplash.com/{$key}?auto=format&fit=crop&w=1200&q=70",
                    'alt' => $property->title.' interior',
                    'sort_order' => $j,
                    'is_cover' => false,
                ]);
            }
        }
    }
}
