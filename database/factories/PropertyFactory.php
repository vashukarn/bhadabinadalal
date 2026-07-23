<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $localities = [
            ['Baneshwor', 'Kathmandu', 27.6925, 85.3434],
            ['Thamel', 'Kathmandu', 27.7151, 85.3107],
            ['Boudha', 'Kathmandu', 27.7211, 85.3618],
            ['Maharajgunj', 'Kathmandu', 27.7392, 85.3367],
            ['Lazimpat', 'Kathmandu', 27.7235, 85.3197],
            ['Sanepa', 'Lalitpur', 27.6826, 85.3094],
            ['Jhamsikhel', 'Lalitpur', 27.6789, 85.3107],
            ['Kupondole', 'Lalitpur', 27.6889, 85.3145],
            ['Pulchowk', 'Lalitpur', 27.6786, 85.3175],
            ['Bhaktapur Durbar', 'Bhaktapur', 27.6722, 85.4298],
        ];
        [$locality, $city, $lat, $lng] = $this->faker->randomElement($localities);

        $lat += $this->faker->randomFloat(5, -0.01, 0.01);
        $lng += $this->faker->randomFloat(5, -0.01, 0.01);

        $type = $this->faker->randomElement(array_keys(Property::TYPES));
        $bedrooms = $this->faker->numberBetween(1, 5);

        return [
            'owner_id' => User::factory(),
            'title' => ucfirst($this->faker->randomElement([
                'cozy', 'spacious', 'modern', 'sunlit', 'family-friendly', 'newly built',
            ])).' '.$bedrooms.'BHK '.$this->faker->randomElement(['flat', 'apartment', 'house']).' in '.$locality,
            'description' => $this->faker->paragraphs(3, true),
            'property_type' => $type,
            'listing_type' => 'rent',
            'rent_npr' => $this->faker->numberBetween(8, 80) * 1000,
            'deposit_npr' => $this->faker->numberBetween(0, 6) * 5000,
            'bedrooms' => $bedrooms,
            'bathrooms' => $this->faker->numberBetween(1, max(2, $bedrooms)),
            'parking_count' => $this->faker->numberBetween(0, 2),
            'area_sqft' => $this->faker->numberBetween(300, 2500),
            'furnishing' => $this->faker->randomElement(array_keys(Property::FURNISHING)),
            'available_for' => $this->faker->randomElement(array_keys(Property::AVAILABLE_FOR)),
            'available_from' => $this->faker->dateTimeBetween('-1 month', '+2 months')->format('Y-m-d'),
            'address_line' => $this->faker->streetAddress(),
            'locality' => $locality,
            'city' => $city,
            'district' => $city,
            'latitude' => $lat,
            'longitude' => $lng,
            'status' => 'published',
            'published_at' => now()->subDays($this->faker->numberBetween(0, 30)),
            'is_featured' => $this->faker->boolean(15),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
