<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin Jak Sabee',
                'email' => 'admin@jaksabee.com',
                'role' => 'admin',
                'phone' => '081200000001',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penumpang Demo',
                'email' => 'user@jaksabee.com',
                'role' => 'customer',
                'phone' => '081200000002',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Masrul Hadi',
                'email' => 'masrul@jaksabee.com',
                'role' => 'customer',
                'phone' => '081200000003',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->call([
            AirportSeeder::class,
            AirlineSeeder::class,
            FlightSeeder::class,
            LiveFlightDemoSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
