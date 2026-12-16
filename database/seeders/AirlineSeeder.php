<?php

namespace Database\Seeders;

use App\Models\Airline;
use Illuminate\Database\Seeder;

class AirlineSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $airlines = [
            ['code' => 'GA', 'name' => 'Garuda Indonesia', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'ID', 'name' => 'Batik Air', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'JT', 'name' => 'Lion Air', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'QG', 'name' => 'Citilink', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'QZ', 'name' => 'Indonesia AirAsia', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'IU', 'name' => 'Super Air Jet', 'logo' => null, 'created_at' => $now, 'updated_at' => $now],
        ];

        Airline::insert($airlines);
    }
}
