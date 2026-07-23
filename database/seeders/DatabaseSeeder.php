<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'demo@unistate.local'],
            [
                'name' => 'Demo Renter',
                'phone' => '+9779800000001',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $this->call([
            AmenitySeeder::class,
            PropertySeeder::class,
        ]);
    }
}
