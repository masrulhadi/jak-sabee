<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman monitoring transaksi admin:
 *  - hanya admin yang boleh mengakses
 *  - filter status dan pencarian bekerja
 *  - ringkasan jumlah per status ditampilkan
 */
class AdminTransactionMonitoringTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private Flight $flight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Demo', 'email' => 'admin-transaksi@example.com',
            'role' => 'admin', 'password' => bcrypt('password'),
        ]);
        $this->customer = User::create([
            'name' => 'Customer Transaksi', 'email' => 'customer-transaksi@example.com',
            'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->flight = Flight::create([
            'flight_number' => 'TRX-200',
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'destination_airport_id' => Airport::where('code', 'DPS')->value('id'),
            'departure_time' => now()->addDays(2)->setTime(8, 0),
            'arrival_time' => now()->addDays(2)->setTime(10, 0),
            'price' => 900_000,
            'total_seats' => 6,
            'status' => Flight::STATUS_SCHEDULED,
        ]);

        foreach (['1A', '1B', '1C'] as $seatNumber) {
            FlightSeat::create([
                'flight_id' => $this->flight->id,
                'seat_number' => $seatNumber,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
            ]);
        }
    }

    /**
     * Buat booking nyata via BookingService agar mengikuti alur sebenarnya.
     */
    private function makeBooking(string $seatNumber = '1A'): Booking
    {
        $seatId = FlightSeat::query()
            ->where('flight_id', $this->flight->id)
            ->where('seat_number', $seatNumber)
            ->value('id');

        return app(BookingService::class)->checkout(
            $this->customer,
            $this->flight,
            [$seatId],
            [['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => '3201010101010001']],
        );
    }

    public function test_guest_and_customer_are_rejected(): void
    {
        $this->get(route('admin.transactions.index'))->assertRedirect();

        $this->actingAs($this->customer)
            ->get(route('admin.transactions.index'))
            ->assertForbidden();
    }

    public function test_admin_sees_bookings_and_status_summary(): void
    {
        $this->makeBooking('1A');

        $response = $this->actingAs($this->admin)->get(route('admin.transactions.index'));

        $response->assertOk()
            ->assertSeeText('Monitoring Transaksi')
            ->assertSeeText('JSB-');

        $response->assertViewHas('counts', fn (array $counts) => $counts[Booking::STATUS_PENDING] === 1);
    }

    public function test_status_filter_returns_only_matching_bookings(): void
    {
        $this->makeBooking('1A');
        $this->makeBooking('1B')->update(['status' => Booking::STATUS_CANCELLED]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.transactions.index', ['status' => Booking::STATUS_PENDING]));

        $response->assertOk()->assertViewHas('bookings', fn ($bookings) => $bookings->count() === 1);

        $this->actingAs($this->admin)
            ->get(route('admin.transactions.index', ['status' => Booking::STATUS_CANCELLED]))
            ->assertOk()
            ->assertViewHas('bookings', fn ($bookings) => $bookings->count() === 1);
    }

    public function test_search_matches_booking_code_user_and_flight_number(): void
    {
        $booking = $this->makeBooking('1A');

        foreach ([
            $booking->booking_code,
            'Customer Transaksi',
            'TRX-200',
        ] as $needle) {
            $this->actingAs($this->admin)
                ->get(route('admin.transactions.index', ['search' => $needle]))
                ->assertOk()
                ->assertViewHas('bookings', fn ($bookings) => $bookings->contains('id', $booking->id));
        }

        // Kode yang tidak ada tidak menampilkan apa pun.
        $this->actingAs($this->admin)
            ->get(route('admin.transactions.index', ['search' => 'TIDAK-ADA']))
            ->assertOk()
            ->assertViewHas('bookings', fn ($bookings) => $bookings->isEmpty());
    }
}
