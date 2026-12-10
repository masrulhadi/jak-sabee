<?php

namespace Tests\Feature;

use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class FlightZoneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\AirportSeeder::class);
        $this->seed(\Database\Seeders\AirlineSeeder::class);
    }

    private function makeFlight(string $originCode, string $destCode, string $dep, string $arr): Flight
    {
        $origin = Airport::where('code', $originCode)->firstOrFail();
        $dest = Airport::where('code', $destCode)->firstOrFail();
        $base = \App\Models\Airline::firstOrFail();

        $date = now()->addDays(5)->toDateString();

        return Flight::create([
            'flight_number' => 'TZ-' . $originCode . $destCode,
            'airline_id' => $base->id,
            'origin_airport_id' => $origin->id,
            'destination_airport_id' => $dest->id,
            'departure_time' => $date . ' ' . $dep . ':00',
            'arrival_time' => $date . ' ' . $arr . ':00',
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => 'scheduled',
        ]);
    }

    public function test_airport_timezones_are_seeded(): void
    {
        $this->assertSame('Asia/Jakarta', Airport::where('code', 'CGK')->value('timezone'));
        $this->assertSame('Asia/Makassar', Airport::where('code', 'DPS')->value('timezone'));
        $this->assertSame('Asia/Makassar', Airport::where('code', 'UPG')->value('timezone'));
        $this->assertSame('Asia/Jayapura', Airport::where('code', 'DJJ')->value('timezone'));
        $this->assertSame('Asia/Jayapura', Airport::where('code', 'AMQ')->value('timezone'));
    }

    public function test_duration_accounts_for_timezone_difference_wib_to_wita(): void
    {
        // CGK 09:00 WIB -> DPS 11:50 WITA = 1j 50m (bukan 2j 50m).
        $flight = $this->makeFlight('CGK', 'DPS', '09:00', '11:50');
        $flight->load(['originAirport', 'destinationAirport']);

        $this->assertSame(110, $flight->durationMinutes());
        $this->assertSame('1j 50m', $flight->duration);
    }

    public function test_duration_accounts_for_wita_to_wit(): void
    {
        // UPG 06:30 WITA -> DJJ 10:45 WIT = 3j 15m (bukan 4j 15m).
        $flight = $this->makeFlight('UPG', 'DJJ', '06:30', '10:45');
        $flight->load(['originAirport', 'destinationAirport']);

        $this->assertSame(195, $flight->durationMinutes());
        $this->assertSame('3j 15m', $flight->duration);
    }

    public function test_flight_arriving_next_day_flagged(): void
    {
        $flight = Flight::create([
            'flight_number' => 'TZ-NEXTDAY',
            'airline_id' => \App\Models\Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'destination_airport_id' => Airport::where('code', 'DJJ')->value('id'),
            'departure_time' => now()->addDays(5)->toDateString() . ' 22:00:00',
            'arrival_time' => now()->addDays(6)->toDateString() . ' 03:30:00',
            'price' => 1_500_000,
            'total_seats' => 60,
            'status' => 'scheduled',
        ]);

        $this->assertTrue($flight->arrivesNextDay());
    }

    public function test_checkout_rejects_duplicate_nik_within_booking(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', '08:00', '10:30');
        $seatA = FlightSeat::create(['flight_id' => $flight->id, 'seat_number' => '1A', 'seat_class' => 'economy', 'status' => 'available']);
        $seatB = FlightSeat::create(['flight_id' => $flight->id, 'seat_number' => '1B', 'seat_class' => 'economy', 'status' => 'available']);

        $user = User::create([
            'name' => 'Duplikat NIK', 'email' => 'dup@example.com', 'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->expectException(RuntimeException::class);
        app(BookingService::class)->checkout($user, $flight, [$seatA->id, $seatB->id], [
            ['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => '3174011205980003'],
            ['title' => 'Tuan', 'full_name' => 'Budi Lain', 'nik' => '3174011205980003'],
        ]);
    }

    public function test_checkout_rejects_short_nik(): void
    {
        $flight = $this->makeFlight('CGK', 'DPS', '08:00', '10:30');
        $seat = FlightSeat::create(['flight_id' => $flight->id, 'seat_number' => '2A', 'seat_class' => 'economy', 'status' => 'available']);

        $user = User::create([
            'name' => 'NIK Pendek', 'email' => 'short@example.com', 'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->expectException(RuntimeException::class);
        app(BookingService::class)->checkout($user, $flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => '12345'],
        ]);
    }

    public function test_sale_closes_30_minutes_before_departure_in_airport_local_time(): void
    {
        // Buat penerbangan dari CGK 10 menit dari sekarang WAKTU LOKAL WIB.
        $origin = Airport::where('code', 'CGK')->firstOrFail();
        $dest = Airport::where('code', 'DPS')->firstOrFail();
        $depLocal = now()->setTimezone('Asia/Jakarta')->addMinutes(10);
        $arrLocal = $depLocal->copy()->addMinutes(110);

        $flight = Flight::create([
            'flight_number' => 'TZ-CLOSE',
            'airline_id' => \App\Models\Airline::firstOrFail()->id,
            'origin_airport_id' => $origin->id,
            'destination_airport_id' => $dest->id,
            'departure_time' => $depLocal->format('Y-m-d H:i:s'),
            'arrival_time' => $arrLocal->format('Y-m-d H:i:s'),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => 'scheduled',
        ]);
        $flight->load(['originAirport', 'destinationAirport']);

        $seat = FlightSeat::create(['flight_id' => $flight->id, 'seat_number' => '3A', 'seat_class' => 'economy', 'status' => 'available']);
        $user = User::create([
            'name' => 'Telat Beli', 'email' => 'late@example.com', 'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->assertFalse($flight->isSellable());

        $this->expectException(RuntimeException::class);
        app(BookingService::class)->checkout($user, $flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => '3174011205980003'],
        ]);
    }

    public function test_sale_open_for_flight_2_hours_ahead_in_any_zone(): void
    {
        $depLocal = now()->setTimezone('Asia/Jayapura')->addHours(2);
        $flight = Flight::create([
            'flight_number' => 'TZ-OPEN-DJJ',
            'airline_id' => \App\Models\Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'DJJ')->value('id'),
            'destination_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'departure_time' => $depLocal->format('Y-m-d H:i:s'),
            'arrival_time' => $depLocal->copy()->addHours(5)->format('Y-m-d H:i:s'),
            'price' => 2_000_000,
            'total_seats' => 60,
            'status' => 'scheduled',
        ]);
        $flight->load(['originAirport', 'destinationAirport']);

        $this->assertTrue($flight->isSellable());
        // 2 jam ke depan, dikurangi zona WIT (UTC+9) -> dihitung benar.
        $this->assertEqualsWithDelta(120, $flight->minutesUntilDeparture(), 2);
    }
}
