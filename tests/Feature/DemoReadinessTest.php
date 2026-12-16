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
 * Regresi kesiapan demo:
 *  - dashboard admin memakai transaksi nyata dari database
 *  - form edit & detail jadwal menampilkan kontrol delay dan status
 *  - halaman pembayaran booking lunas langsung menuju E-Ticket
 */
class DemoReadinessTest extends TestCase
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
            'name' => 'Admin Demo', 'email' => 'admin-demo@example.com',
            'role' => 'admin', 'password' => bcrypt('password'),
        ]);
        $this->customer = User::create([
            'name' => 'Customer Demo', 'email' => 'customer-demo@example.com',
            'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->flight = Flight::create([
            'flight_number' => 'DEMO-100',
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'destination_airport_id' => Airport::where('code', 'DPS')->value('id'),
            'departure_time' => now()->addDays(3)->setTime(9, 0),
            'arrival_time' => now()->addDays(3)->setTime(11, 0),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => Flight::STATUS_SCHEDULED,
        ]);

        foreach (['1A', '2A', '3A', '4A'] as $seatNumber) {
            FlightSeat::create([
                'flight_id' => $this->flight->id,
                'seat_number' => $seatNumber,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
            ]);
        }
    }

    /**
     * Buat booking pending nyata lewat service agar data sama dengan alur aplikasi.
     */
    private function makeBooking(string $seatNumber): Booking
    {
        $seat = $this->flight->seats()->where('seat_number', $seatNumber)->firstOrFail();

        return app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Penumpang Demo', 'nik' => '3174011205980003'],
        ]);
    }

    // -----------------------------------------------------------------
    // 1. Dashboard admin memakai data nyata
    // -----------------------------------------------------------------

    public function test_admin_dashboard_shows_real_bookings_from_database(): void
    {
        $booking = $this->makeBooking('1A');

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Customer Demo')
            ->assertSee('DEMO-100')
            ->assertSee('Lihat Manifes')
            ->assertSee(route('admin.flights.manifest', $this->flight), false)
            // Data contoh lama tidak boleh muncul lagi.
            ->assertDontSee('JSB-8924AX')
            ->assertDontSee('Budi S.');
    }

    // -----------------------------------------------------------------
    // 2. Kontrol delay & status di area admin
    // -----------------------------------------------------------------

    public function test_admin_flight_edit_shows_delay_inputs(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.flights.edit', $this->flight))
            ->assertOk()
            ->assertSee('name="etd"', false)
            ->assertSee('name="eta"', false)
            ->assertSee('name="delay_code"', false)
            // Opsi kode delay berasal dari Flight::DELAY_CODES.
            ->assertSee('Kerusakan teknis pesawat')
            ->assertSee('Cuaca di bandara keberangkatan');
    }

    public function test_admin_flight_show_has_status_control_and_index_links_detail(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.flights.show', $this->flight))
            ->assertOk()
            ->assertSee(route('admin.flights.status', $this->flight), false)
            ->assertSee('name="status"', false)
            ->assertSee('boarding')
            ->assertSee('cancelled');

        $this->actingAs($this->admin)
            ->get(route('admin.flights.index'))
            ->assertOk()
            ->assertSee(route('admin.flights.show', $this->flight), false)
            ->assertSee('Detail');
    }

    // -----------------------------------------------------------------
    // 3. Guard status di halaman pembayaran
    // -----------------------------------------------------------------

    public function test_paid_booking_redirects_payment_pages_to_e_ticket(): void
    {
        $booking = $this->makeBooking('2A');
        app(BookingService::class)->simulateSuccess($booking);

        $this->actingAs($this->customer)
            ->get(route('payments.show', $booking))
            ->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('success');

        $this->actingAs($this->customer)
            ->get(route('payments.instruction', $booking))
            ->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('success');
    }

    public function test_cancelled_booking_redirects_payment_to_history(): void
    {
        $booking = $this->makeBooking('3A');
        app(BookingService::class)->cancelByOwner($booking);

        $this->actingAs($this->customer)
            ->get(route('payments.show', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('error');
    }

    public function test_failure_endpoint_ignores_paid_booking(): void
    {
        $booking = $this->makeBooking('4A');
        app(BookingService::class)->simulateSuccess($booking);

        $this->actingAs($this->customer)
            ->post(route('payments.failure', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('error');

        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
        $this->assertSame('settlement', $booking->payment()->first()->status);
    }
}
