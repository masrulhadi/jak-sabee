<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Database\Seeders\FlightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $otherCustomer;

    private Flight $flight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);
        $this->seed(FlightSeeder::class);

        $this->customer = User::create([
            'name' => 'Customer Satu', 'email' => 'c1@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);
        $this->otherCustomer = User::create([
            'name' => 'Customer Dua', 'email' => 'c2@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        // Penerbangan di masa depan yang pasti bisa dijual.
        $base = Flight::firstOrFail();
        $this->flight = Flight::create([
            'flight_number' => 'TEST-100',
            'airline_id' => $base->airline_id,
            'origin_airport_id' => $base->origin_airport_id,
            'destination_airport_id' => $base->destination_airport_id,
            'departure_time' => now()->addDays(3)->setTime(9, 0),
            'arrival_time' => now()->addDays(3)->setTime(11, 0),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => 'scheduled',
        ]);

        for ($row = 1; $row <= 10; $row++) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
                FlightSeat::create([
                    'flight_id' => $this->flight->id,
                    'seat_number' => $row.$col,
                    'seat_class' => 'economy',
                    'status' => FlightSeat::STATUS_AVAILABLE,
                ]);
            }
        }
    }

    private function seat(string $number): FlightSeat
    {
        return $this->flight->seats()->where('seat_number', $number)->firstOrFail();
    }

    public function test_full_booking_flow_until_e_ticket(): void
    {
        $seat = $this->seat('1A');

        // 1. Pemesanan + kunci kursi
        $this->actingAs($this->customer)->post(route('bookings.store', $this->flight), [
            'seat_ids' => [$seat->id],
            'passengers' => [['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => '3174011205980003']],
        ])->assertRedirect();

        $booking = Booking::latest('id')->first();
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertSame(FlightSeat::STATUS_LOCKED, $seat->fresh()->status);
        $this->assertNotNull($booking->expires_at);

        // 2. Pilih metode pembayaran
        $this->actingAs($this->customer)
            ->post(route('payments.method', $booking), ['payment_method' => 'va_bca'])
            ->assertRedirect(route('payments.instruction', $booking));

        $booking->refresh()->load('payment');
        $this->assertSame('va_bca', $booking->payment->payment_method);
        $this->assertStringStartsWith('8801', $booking->payment->virtualAccountNumber());

        // 3. Simulasi bayar sukses
        $this->actingAs($this->customer)
            ->post(route('payments.success', $booking))
            ->assertRedirect(route('bookings.ticket', $booking));

        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
        $this->assertSame(FlightSeat::STATUS_BOOKED, $seat->fresh()->status);
        $this->assertSame('settlement', $booking->payment()->first()->status);

        // 4. E-Ticket bisa dibuka
        $this->actingAs($this->customer)
            ->get(route('bookings.ticket', $booking))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Budi Santoso');
    }

    public function test_booking_code_uses_jsb_prefix(): void
    {
        $this->assertStringStartsWith('JSB-', Booking::generateCode());
    }

    public function test_seat_cannot_be_double_booked(): void
    {
        $seat = $this->seat('2B');

        app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['full_name' => 'Orang Pertama', 'nik' => '1111111111111111'],
        ]);

        $this->expectException(RuntimeException::class);
        app(BookingService::class)->checkout($this->otherCustomer, $this->flight, [$seat->id], [
            ['full_name' => 'Orang Kedua', 'nik' => '2222222222222222'],
        ]);
    }

    public function test_expired_booking_releases_seat(): void
    {
        $seat = $this->seat('3C');

        $booking = app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['full_name' => 'Penumpang Expired', 'nik' => '3333333333333333'],
        ]);

        $this->assertSame(FlightSeat::STATUS_LOCKED, $seat->fresh()->status);

        // Simulasikan waktu lewat 15 menit.
        $booking->update(['expires_at' => now()->subMinute()]);

        app(BookingService::class)->releaseIfExpired($booking->fresh());

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame('expire', $booking->payment()->first()->status);
        $this->assertSame(FlightSeat::STATUS_AVAILABLE, $seat->fresh()->status);
    }

    public function test_user_cannot_open_other_users_payment_or_ticket(): void
    {
        $seat = $this->seat('4D');
        $booking = app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['full_name' => 'Pemilik Sah', 'nik' => '4444444444444444'],
        ]);

        $this->actingAs($this->otherCustomer)
            ->get(route('payments.show', $booking))
            ->assertForbidden();

        $this->actingAs($this->otherCustomer)
            ->get(route('bookings.ticket', $booking))
            ->assertForbidden();
    }

    public function test_cannot_buy_flight_closer_than_30_minutes(): void
    {
        $this->flight->update([
            'departure_time' => now()->addMinutes(10),
            'arrival_time' => now()->addMinutes(130),
        ]);
        $seat = $this->seat('5E');

        $this->expectException(RuntimeException::class);
        app(BookingService::class)->checkout($this->customer, $this->flight->fresh(), [$seat->id], [
            ['full_name' => 'Terlambat', 'nik' => '5555555555555555'],
        ]);
    }

    public function test_search_page_only_shows_matching_flights(): void
    {
        $response = $this->get(route('flights.search', [
            'origin' => $this->flight->origin_airport_id,
            'destination' => $this->flight->destination_airport_id,
            'date' => $this->flight->departure_time->toDateString(),
        ]));

        $response->assertOk();
        $response->assertSee('TEST-100');
    }

    public function test_failed_payment_releases_seats(): void
    {
        $seat = $this->seat('6F');
        $booking = app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Batal Bayar', 'nik' => '6666666666666666'],
        ]);
        $booking->payment->update(['payment_method' => 'qris']);

        $this->actingAs($this->customer)
            ->post(route('payments.failure', $booking))
            ->assertRedirect(route('bookings.index'));

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame(FlightSeat::STATUS_AVAILABLE, $seat->fresh()->status);
    }

    public function test_customer_can_cancel_pending_booking_and_seat_released(): void
    {
        $seat = $this->seat('7A');
        $booking = app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Batal Pending', 'nik' => '7777777777777777'],
        ]);

        $this->actingAs($this->customer)
            ->post(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'));

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertSame(FlightSeat::STATUS_AVAILABLE, $seat->fresh()->status);
    }

    public function test_paid_booking_cannot_be_cancelled_by_owner(): void
    {
        $seat = $this->seat('8B');
        $booking = app(BookingService::class)->checkout($this->customer, $this->flight, [$seat->id], [
            ['title' => 'Tuan', 'full_name' => 'Lunas Sama', 'nik' => '8888888888888888'],
        ]);
        app(BookingService::class)->simulateSuccess($booking);

        $this->actingAs($this->customer)
            ->post(route('bookings.cancel', $booking->fresh()))
            ->assertRedirect(route('bookings.index'));

        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
        $this->assertSame(FlightSeat::STATUS_BOOKED, $seat->fresh()->status);
    }
}
