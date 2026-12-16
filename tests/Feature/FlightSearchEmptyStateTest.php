<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Database\Seeders\FlightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlightSearchEmptyStateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);
    }

    private function makeFlight(string $originCode, string $destCode, $departure, string $status = Flight::STATUS_SCHEDULED): Flight
    {
        $flight = Flight::create([
            'flight_number' => 'TEST-'.strtoupper($originCode).'-'.$departure->format('md'),
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', $originCode)->value('id'),
            'destination_airport_id' => Airport::where('code', $destCode)->value('id'),
            'departure_time' => $departure,
            'arrival_time' => $departure->copy()->addHours(2),
            'price' => 1_000_000,
            'total_seats' => 2,
            'status' => $status,
        ]);

        foreach (['1A', '1B'] as $seatNumber) {
            FlightSeat::create([
                'flight_id' => $flight->id,
                'seat_number' => $seatNumber,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
            ]);
        }

        return $flight;
    }

    public function test_unknown_route_shows_route_not_available_message(): void
    {
        $this->seed(FlightSeeder::class);

        // AMQ → DJJ tidak punya penerbangan langsung di data demo.
        $origin = Airport::where('code', 'AMQ')->firstOrFail();
        $destination = Airport::where('code', 'DJJ')->firstOrFail();

        $response = $this->get(route('flights.search', [
            'origin' => $origin->id,
            'destination' => $destination->id,
            'date' => now()->addDay()->toDateString(),
            'passengers' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('Rute langsung belum tersedia');
        $response->assertSee('Coba salah satu rute yang sudah tersedia');
        $response->assertSee('AMQ');
        $response->assertSee('DJJ');
        $response->assertDontSee('Tidak ada penerbangan tersedia');
        $response->assertDontSee('30 menit');
    }

    public function test_route_without_flights_on_selected_date_suggests_nearest_date(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', now()->addDays(3)->setTime(9, 0));
        $selectedDate = now()->addDays(5)->toDateString();

        $response = $this->get(route('flights.search', [
            'origin' => $flight->origin_airport_id,
            'destination' => $flight->destination_airport_id,
            'date' => $selectedDate,
            'passengers' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('Tidak ada jadwal pada tanggal ini');
        $response->assertSee(route('flights.search', [
            'origin' => $flight->origin_airport_id,
            'destination' => $flight->destination_airport_id,
            'date' => $flight->departure_time->toDateString(),
            'passengers' => 1,
        ]));
    }

    public function test_flight_inside_sales_cutoff_shows_cutoff_message(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', now()->addMinutes(10));

        $response = $this->get(route('flights.search', [
            'origin' => $flight->origin_airport_id,
            'destination' => $flight->destination_airport_id,
            'date' => $flight->departure_time->toDateString(),
            'passengers' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('Tiket tidak bisa dipesan');
        $response->assertSee((string) Flight::MIN_LEAD_MINUTES.' menit');
    }

    public function test_flight_with_insufficient_seats_shows_seats_message(): void
    {
        // Kursi yang tersedia (2) lebih sedikit dari jumlah penumpang (3).
        $flight = $this->makeFlight('CGK', 'DPS', now()->addDay()->setTime(9, 0));

        $response = $this->get(route('flights.search', [
            'origin' => $flight->origin_airport_id,
            'destination' => $flight->destination_airport_id,
            'date' => $flight->departure_time->toDateString(),
            'passengers' => 3,
        ]));

        $response->assertOk();
        $response->assertSee('Kursi tidak mencukupi');
        $response->assertDontSee('Tiket tidak bisa dipesan');
    }

    public function test_flight_with_non_scheduled_status_shows_not_sold_message(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', now()->addDay()->setTime(9, 0), Flight::STATUS_CANCELLED);

        $response = $this->get(route('flights.search', [
            'origin' => $flight->origin_airport_id,
            'destination' => $flight->destination_airport_id,
            'date' => $flight->departure_time->toDateString(),
            'passengers' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('Jadwal tidak dijual');
    }

    public function test_seeded_demo_route_can_be_searched_on_its_date(): void
    {
        $this->seed(FlightSeeder::class);

        $origin = Airport::where('code', 'AMQ')->firstOrFail();
        $destination = Airport::where('code', 'BUW')->firstOrFail();
        $flight = Flight::where('flight_number', 'IU-1205')->firstOrFail();

        $response = $this->get(route('flights.search', [
            'origin' => $origin->id,
            'destination' => $destination->id,
            'date' => $flight->departure_time->toDateString(),
            'passengers' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('IU-1205');
        $response->assertSee('Pilih Tiket');
    }

    public function test_flight_seeder_refreshes_expired_demo_schedule(): void
    {
        // Seeder demo harus bisa dijalankan ulang: tanggal jadwal diperbarui
        // ke hari-hari ke depan, bukan dibiarkan kedaluwarsa.
        $this->seed(FlightSeeder::class);
        $firstCount = Flight::count();
        $firstDeparture = Flight::where('flight_number', 'IU-1205')->value('departure_time');

        $this->travel(3)->days();
        $this->seed(FlightSeeder::class);

        $this->assertSame($firstCount, Flight::count(), 'Seeder tidak boleh membuat duplikat nomor penerbangan.');
        $this->assertSame(
            $firstDeparture->copy()->addDays(3)->toDateTimeString(),
            Flight::where('flight_number', 'IU-1205')->value('departure_time')->toDateTimeString(),
            'Jadwal demo harus ikut bergeser agar tidak kedaluwarsa.'
        );
    }
}
