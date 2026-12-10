<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Jak Sabee',
            'email' => 'admin@jaksabee.com',
            'role' => 'admin',
            'phone' => '081200000001',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Penumpang Demo',
            'email' => 'user@jaksabee.com',
            'role' => 'customer',
            'phone' => '081200000002',
            'password' => Hash::make('password'),
        ]);

        $this->call([
            AirportSeeder::class,
            AirlineSeeder::class,
        ]);

        $btj = Airport::where('code', 'BTJ')->first();
        $cgk = Airport::where('code', 'CGK')->first();
        $kno = Airport::where('code', 'KNO')->first();
        $dps = Airport::where('code', 'DPS')->first();
        $sub = Airport::where('code', 'SUB')->first();

        $ga = Airline::where('code', 'GA')->first();
        $id = Airline::where('code', 'ID')->first();
        $jt = Airline::where('code', 'JT')->first();
        $qg = Airline::where('code', 'QG')->first();
        $iu = Airline::where('code', 'IU')->first();

        $sampleFlights = [
            [
                'flight_number' => 'GA-143',
                'airline_id' => $ga->id,
                'origin_airport_id' => $btj->id,
                'destination_airport_id' => $cgk->id,
                'departure_time' => now()->addDay()->setTime(8, 30),
                'arrival_time' => now()->addDay()->setTime(11, 20),
                'price' => 1850000,
                'total_seats' => 60,
            ],
            [
                'flight_number' => 'ID-6891',
                'airline_id' => $id->id,
                'origin_airport_id' => $btj->id,
                'destination_airport_id' => $cgk->id,
                'departure_time' => now()->addDay()->setTime(14, 15),
                'arrival_time' => now()->addDay()->setTime(17, 05),
                'price' => 1490000,
                'total_seats' => 60,
            ],
            [
                'flight_number' => 'JT-305',
                'airline_id' => $jt->id,
                'origin_airport_id' => $btj->id,
                'destination_airport_id' => $kno->id,
                'departure_time' => now()->addDay()->setTime(10, 00),
                'arrival_time' => now()->addDay()->setTime(11, 05),
                'price' => 720000,
                'total_seats' => 60,
            ],
            [
                'flight_number' => 'QG-810',
                'airline_id' => $qg->id,
                'origin_airport_id' => $cgk->id,
                'destination_airport_id' => $dps->id,
                'departure_time' => now()->addDay()->setTime(9, 00),
                'arrival_time' => now()->addDay()->setTime(11, 50),
                'price' => 1150000,
                'total_seats' => 60,
            ],
            [
                'flight_number' => 'IU-712',
                'airline_id' => $iu->id,
                'origin_airport_id' => $cgk->id,
                'destination_airport_id' => $sub->id,
                'departure_time' => now()->addDay()->setTime(13, 00),
                'arrival_time' => now()->addDay()->setTime(14, 35),
                'price' => 890000,
                'total_seats' => 60,
            ],
            [
                'flight_number' => 'GA-142',
                'airline_id' => $ga->id,
                'origin_airport_id' => $cgk->id,
                'destination_airport_id' => $btj->id,
                'departure_time' => now()->addDays(2)->setTime(7, 45),
                'arrival_time' => now()->addDays(2)->setTime(10, 35),
                'price' => 1820000,
                'total_seats' => 60,
            ],
        ];

        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];

        foreach ($sampleFlights as $flightData) {
            $flight = Flight::create($flightData);

            $seats = [];
            for ($row = 1; $row <= 10; $row++) {
                foreach ($columns as $col) {
                    $seats[] = [
                        'flight_id' => $flight->id,
                        'seat_number' => $row . $col,
                        'seat_class' => 'economy',
                        'status' => 'available',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            FlightSeat::insert($seats);
        }
    }
}