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
 * QR QRIS simulasi pada halaman instruksi pembayaran:
 *  - metode QRIS menampilkan QR yang bisa dirender (bukan placeholder teks)
 *  - metode Virtual Account tidak memuat QR
 */
class PaymentQrisQrTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Flight $flight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);

        $this->customer = User::create([
            'name' => 'Customer QRIS', 'email' => 'customer-qris@example.com',
            'role' => 'customer', 'password' => bcrypt('password'),
        ]);

        $this->flight = Flight::create([
            'flight_number' => 'QRI-300',
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'destination_airport_id' => Airport::where('code', 'DPS')->value('id'),
            'departure_time' => now()->addDays(2)->setTime(8, 0),
            'arrival_time' => now()->addDays(2)->setTime(10, 0),
            'price' => 750_000,
            'total_seats' => 6,
            'status' => Flight::STATUS_SCHEDULED,
        ]);

        foreach (['1A', '1B'] as $seatNumber) {
            FlightSeat::create([
                'flight_id' => $this->flight->id,
                'seat_number' => $seatNumber,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
            ]);
        }
    }

    /**
     * Booking pending via BookingService, lalu set metode pembayaran.
     */
    private function makeBookingWithMethod(string $seatNumber, string $method): Booking
    {
        $seatId = FlightSeat::query()
            ->where('flight_id', $this->flight->id)
            ->where('seat_number', $seatNumber)
            ->value('id');

        $booking = app(BookingService::class)->checkout(
            $this->customer,
            $this->flight,
            [$seatId],
            [['title' => 'Nona', 'full_name' => 'Siti Aminah', 'nik' => '3201010101010002']],
        );

        $booking->payment->update(['payment_method' => $method]);

        return $booking;
    }

    public function test_qris_instruction_renders_qr_container_and_library(): void
    {
        $booking = $this->makeBookingWithMethod('1A', 'qris');

        $this->actingAs($this->customer)
            ->get(route('payments.instruction', $booking))
            ->assertOk()
            ->assertSee('id="qris-code"', false)
            ->assertSee('js/qrcode.min.js', false)
            ->assertSee('JAKSABEE.QRIS.'.$booking->payment->transaction_id)
            ->assertSeeText('Pindai dengan aplikasi pembayaran');
    }

    public function test_va_instruction_does_not_render_qr(): void
    {
        $booking = $this->makeBookingWithMethod('1B', 'va_bca');

        $this->actingAs($this->customer)
            ->get(route('payments.instruction', $booking))
            ->assertOk()
            ->assertDontSee('id="qris-code"', false)
            ->assertDontSee('js/qrcode.min.js', false)
            ->assertSee($booking->payment->virtualAccountNumber());
    }
}
