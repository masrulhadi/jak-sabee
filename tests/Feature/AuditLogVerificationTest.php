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
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Verifikasi audit log: satu objek JSON per baris di channel `audit`.
 */
class AuditLogVerificationTest extends TestCase
{
    use RefreshDatabase;

    private BookingService $service;

    private User $customer;

    private Flight $flight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);
        $this->seed(FlightSeeder::class);

        $this->service = app(BookingService::class);

        $this->customer = User::create([
            'name' => 'Auditor', 'email' => 'audit@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        $base = Flight::firstOrFail();
        $this->flight = Flight::create([
            'flight_number' => 'AUD-100',
            'airline_id' => $base->airline_id,
            'origin_airport_id' => $base->origin_airport_id,
            'destination_airport_id' => $base->destination_airport_id,
            'departure_time' => now()->addDays(3)->setTime(9, 0),
            'arrival_time' => now()->addDays(3)->setTime(11, 0),
            'price' => 1_000_000,
            'total_seats' => 6,
            'status' => 'scheduled',
        ]);

        foreach (['1A', '1B', '1C', '1D', '1E', '1F'] as $num) {
            FlightSeat::create([
                'flight_id' => $this->flight->id,
                'seat_number' => $num,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
            ]);
        }
    }

    private function auditPath(): string
    {
        return storage_path('logs/audit-'.now()->format('Y-m-d').'.log');
    }

    /** @return array<int,array<string,mixed>> */
    private function auditLines(): array
    {
        if (! File::exists($this->auditPath())) {
            return [];
        }

        return collect(File::lines($this->auditPath()))
            ->filter()
            ->map(fn ($l) => json_decode((string) $l, true))
            ->filter()
            ->values()
            ->all();
    }

    private function lastAction(string $action): ?array
    {
        return collect($this->auditLines())->reverse()
            ->first(fn ($e) => ($e['message'] ?? null) === $action);
    }

    private function seat(string $number): FlightSeat
    {
        return $this->flight->seats()->where('seat_number', $number)->firstOrFail();
    }

    private function checkout(string $seatNumber, string $nik = '3174011205980003'): Booking
    {
        return $this->service->checkout($this->customer, $this->flight, [$this->seat($seatNumber)->id], [
            ['title' => 'Tuan', 'full_name' => 'Budi Santoso', 'nik' => $nik],
        ]);
    }

    #[Test]
    public function checkout_writes_booking_checkout_after_commit(): void
    {
        $seat = $this->seat('1A');
        $booking = $this->checkout('1A');

        $entry = $this->lastAction('booking.checkout');
        $this->assertNotNull($entry, 'booking.checkout tidak tercatat');

        $this->assertSame($booking->booking_code, $entry['context']['booking_code']);
        $this->assertSame($this->flight->id, $entry['context']['flight_id']);
        $this->assertSame([$seat->id], $entry['context']['seat_ids']);
        $this->assertSame((int) $booking->total_price, (int) $entry['context']['total_price']);
        $this->assertSame(1, $entry['context']['passenger_count']);

        // Struktur JSON Lines.
        $this->assertArrayHasKey('datetime', $entry);
        $this->assertArrayHasKey('level_name', $entry);
        $this->assertArrayHasKey('context', $entry);
        $this->assertArrayHasKey('user_id', $entry['context']);

        // Tanpa data pribadi penumpang.
        $raw = json_encode($entry);
        $this->assertStringNotContainsString('Budi Santoso', $raw);
        $this->assertStringNotContainsString('3174011205980003', $raw);
    }

    #[Test]
    public function paid_writes_booking_paid_with_transaction_id(): void
    {
        $booking = $this->checkout('1B');
        $this->service->simulateSuccess($booking);

        $entry = $this->lastAction('booking.paid');
        $this->assertNotNull($entry);
        $this->assertSame($booking->booking_code, $entry['context']['booking_code']);
        $this->assertStringStartsWith('TRX-', $entry['context']['transaction_id']);
        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
    }

    #[Test]
    public function failure_writes_booking_payment_failed(): void
    {
        $booking = $this->checkout('1C');
        $this->service->simulateFailure($booking);

        $entry = $this->lastAction('booking.payment_failed');
        $this->assertNotNull($entry);
        $this->assertSame($booking->booking_code, $entry['context']['booking_code']);
        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
    }

    #[Test]
    public function cancel_writes_booking_cancelled(): void
    {
        $booking = $this->checkout('1D');
        $this->service->cancelByOwner($booking);

        $entry = $this->lastAction('booking.cancelled');
        $this->assertNotNull($entry);
        $this->assertSame($booking->booking_code, $entry['context']['booking_code']);
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    #[Test]
    public function expiry_writes_booking_expired(): void
    {
        $booking = $this->checkout('1E');
        $booking->update(['expires_at' => now()->subMinute()]);

        $this->assertTrue($this->service->releaseIfExpired($booking->fresh()));

        $entry = $this->lastAction('booking.expired');
        $this->assertNotNull($entry);
        $this->assertSame($booking->booking_code, $entry['context']['booking_code']);
    }

    #[Test]
    public function sweep_writes_only_when_seats_released(): void
    {
        $this->checkout('1F');

        $before = collect($this->auditLines())->where('message', 'seats.stale_released')->count();
        $this->service->sweepStaleLocks($this->flight);
        $after = collect($this->auditLines())->where('message', 'seats.stale_released')->count();
        $this->assertSame($before, $after, 'sweep tanpa kursi kedaluwarsa tidak boleh menulis log');

        $this->seat('1F')->update(['locked_until' => now()->subMinute()]);
        $released = $this->service->sweepStaleLocks($this->flight);

        $this->assertSame(1, $released);
        $entry = $this->lastAction('seats.stale_released');
        $this->assertNotNull($entry);
        $this->assertSame($this->flight->id, $entry['context']['flight_id']);
        $this->assertSame(1, $entry['context']['released_count']);
    }

    #[Test]
    public function repeated_cancel_does_not_write_again(): void
    {
        $booking = $this->checkout('1A');

        $this->service->cancelByOwner($booking);
        $afterFirst = count($this->auditLines());

        $this->service->cancelByOwner($booking->fresh());
        $afterSecond = count($this->auditLines());

        $this->assertSame($afterFirst, $afterSecond, 'cancel kedua tidak boleh menulis log');
    }
}
