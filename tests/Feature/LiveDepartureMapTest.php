<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\User;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Peta live keberangkatan:
 *  - halaman peta bisa dibuka tamu
 *  - posisi pesawat dihitung dari jadwal (dan ETD saat delay)
 *  - penerbangan tanpa koordinat dilewati tanpa error
 */
class LiveDepartureMapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);
    }

    /**
     * Penerbangan yang sudah airborne: berangkat 2 jam lalu, tiba 1 jam lagi.
     * Jam disimpan sebagai jam dinding lokal tiap band's (WIB / WITA / WIT).
     */
    private function makeFlight(string $originCode, string $destinationCode, string $flightNumber = 'MAP-100'): Flight
    {
        $origin = Airport::where('code', $originCode)->firstOrFail();
        $destination = Airport::where('code', $destinationCode)->firstOrFail();

        return Flight::create([
            'flight_number' => $flightNumber,
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => $origin->id,
            'destination_airport_id' => $destination->id,
            'departure_time' => Carbon::now($origin->zone())->subHours(2),
            'arrival_time' => Carbon::now($destination->zone())->addHours(1),
            'price' => 1_000_000,
            'total_seats' => 10,
            'status' => Flight::STATUS_DEPARTED,
        ]);
    }

    public function test_guest_can_open_the_map_page(): void
    {
        $this->get(route('flights.map'))
            ->assertOk()
            ->assertSee('Peta Live Keberangkatan')
            ->assertSee('js/leaflet.js', false)
            ->assertSee('css/leaflet.css', false);
    }

    public function test_positions_endpoint_returns_flying_flights(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS');

        $response = $this->getJson(route('flights.live'));

        $response->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('flights.0.flight_number', $flight->flight_number)
            ->assertJsonPath('flights.0.phase', 'airborne')
            ->assertJsonPath('flights.0.status', Flight::STATUS_DEPARTED);

        // Berangkat 2 jam lalu, tiba 1 jam lagi -> sekitar 2/3 perjalanan.
        $response->assertJsonPath('flights.0.progress', 67);

        // Titik berada di antara koordinat kedua band's.
        $lat = $response->json('flights.0.lat');
        $lng = $response->json('flights.0.lng');
        $this->assertGreaterThan(-8.7482, $lat);
        $this->assertLessThan(-6.1256, $lat);
        $this->assertGreaterThan(106.6558, $lng);
        $this->assertLessThan(115.1675, $lng);
    }

    public function test_delay_makes_aircraft_progress_slower(): void
    {
        $this->makeFlight('CGK', 'DPS', 'MAP-200');
        $base = $this->getJson(route('flights.live'))->json('flights.0.progress');

        // ETD mundur 30 menit -> progress lebih kecil.
        $withDelay = $this->makeFlight('CGK', 'SUB', 'MAP-201');
        $withDelay->update([
            'etd' => Carbon::now('Asia/Jakarta')->subHours(2)->addMinutes(30),
            'delay_code' => 71,
        ]);

        $response = $this->getJson(route('flights.live'));

        $this->assertSame(2, $response->json('count'));
        $this->assertNotNull($base);

        // Penerbangan yang delay punya progress paling kecil.
        $delayed = collect($response->json('flights'))->firstWhere('flight_number', 'MAP-201');
        $this->assertSame(60, $delayed['progress']);
        $this->assertSame(30, $delayed['delay_minutes']);
        $this->assertLessThan($base, $delayed['progress']);
    }

    public function test_flights_without_coordinates_are_skipped(): void
    {
        // Bandara tanpa koordinat di config.
        Airport::create([
            'code' => 'ZZZ', 'name' => 'Bandara Tanpa Koordinat',
            'city' => 'Kota Uji', 'province' => 'Provinsi Uji', 'timezone' => 'WIB',
        ]);

        $this->makeFlight('ZZZ', 'DPS', 'MAP-300');

        $this->getJson(route('flights.live'))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_scheduled_flight_soon_is_shown_as_upcoming(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', 'MAP-400');
        $flight->update([
            'status' => Flight::STATUS_SCHEDULED,
            'departure_time' => Carbon::now('Asia/Jakarta')->addHour(),
            'arrival_time' => Carbon::now('Asia/Makassar')->addHours(3),
        ]);

        $this->getJson(route('flights.live'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('flights.0.phase', 'upcoming')
            ->assertJsonPath('flights.0.progress', 0);
    }

    public function test_scheduled_flight_far_in_future_is_not_shown(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', 'MAP-500');
        $flight->update([
            'status' => Flight::STATUS_SCHEDULED,
            'departure_time' => Carbon::now('Asia/Jakarta')->addDay(),
            'arrival_time' => Carbon::now('Asia/Makassar')->addDays(1)->addHours(3),
        ]);

        $this->getJson(route('flights.live'))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_map_is_public_for_logged_in_customer(): void
    {
        $customer = User::create([
            'name' => 'Customer Peta', 'email' => 'customer-peta@example.com',
            'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->actingAs($customer)->get(route('flights.map'))->assertOk();
    }
}
