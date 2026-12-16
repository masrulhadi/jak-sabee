<?php

namespace Tests\Feature;

use App\Models\Flight;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Database\Seeders\FlightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlightSeederCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menyediakan_jaringan_rute_domestik_yang_luas(): void
    {
        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);
        $this->seed(FlightSeeder::class);

        $flights = Flight::with(['originAirport', 'destinationAirport'])->get();

        $pairs = $flights
            ->map(fn (Flight $flight) => $flight->origin_airport_id.'-'.$flight->destination_airport_id)
            ->unique();

        $this->assertGreaterThanOrEqual(40, $pairs->count(), 'Data contoh harus mencakup banyak rute domestik.');
        $this->assertSame(
            $flights->count(),
            $flights->pluck('flight_number')->unique()->count(),
            'Nomor penerbangan tidak boleh duplikat.'
        );

        foreach ($flights as $flight) {
            $duration = $flight->durationMinutes();

            $this->assertGreaterThanOrEqual(30, $duration, $flight->flight_number.' durasinya terlalu pendek.');
            $this->assertLessThanOrEqual(420, $duration, $flight->flight_number.' durasinya terlalu panjang.');
        }
    }
}
