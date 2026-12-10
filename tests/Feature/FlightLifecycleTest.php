<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use Tests\TestCase;

/**
 * Fase 1: siklus status penerbangan, isSellable(), dan validasi delay.
 */
class FlightLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\AirportSeeder::class);
        $this->seed(\Database\Seeders\AirlineSeeder::class);

        $this->admin = \App\Models\User::create([
            'name' => 'Admin Uji', 'email' => 'lifecycle-admin@example.com',
            'role' => 'admin', 'password' => bcrypt('password'),
        ]);
    }

    private \App\Models\User $admin;

    /**
     * Buat penerbangan di masa depan (masih bisa dijual).
     */
    private function flight(array $attributes = []): Flight
    {
        return Flight::create(array_merge([
            'flight_number' => 'LC-' . fake()->unique()->numerify('####'),
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => Airport::where('code', 'CGK')->value('id'),
            'destination_airport_id' => Airport::where('code', 'DPS')->value('id'),
            'departure_time' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'arrival_time' => now()->addDays(3)->addMinutes(110)->format('Y-m-d H:i:s'),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => Flight::STATUS_SCHEDULED,
        ], $attributes));
    }

    // -----------------------------------------------------------------
    // Alur status
    // -----------------------------------------------------------------

    public function test_full_status_flow_is_allowed(): void
    {
        $flight = $this->flight();

        $flight->transitionTo(Flight::STATUS_BOARDING);
        $this->assertSame('boarding', $flight->fresh()->status);

        $flight->transitionTo(Flight::STATUS_DEPARTED);
        $this->assertSame('departed', $flight->fresh()->status);

        $flight->transitionTo(Flight::STATUS_LANDED);
        $this->assertSame('landed', $flight->fresh()->status);

        $flight->transitionTo(Flight::STATUS_ARRIVED);
        $this->assertSame('arrived', $flight->fresh()->status);
    }

    public function test_cancel_allowed_only_from_scheduled_or_boarding(): void
    {
        // scheduled -> cancelled
        $a = $this->flight();
        $a->transitionTo(Flight::STATUS_CANCELLED);
        $this->assertSame('cancelled', $a->fresh()->status);

        // boarding -> cancelled
        $b = $this->flight();
        $b->transitionTo(Flight::STATUS_BOARDING);
        $b->transitionTo(Flight::STATUS_CANCELLED);
        $this->assertSame('cancelled', $b->fresh()->status);

        // departed / landed / arrived tidak boleh membatalkan
        foreach ([Flight::STATUS_DEPARTED, Flight::STATUS_LANDED, Flight::STATUS_ARRIVED] as $status) {
            $f = $this->flight();
            $f->forceFill(['status' => $status])->saveQuietly();

            $this->assertFalse($f->canTransitionTo(Flight::STATUS_CANCELLED), "{$status} tidak boleh -> cancelled");
        }
    }

    public function test_skipping_status_is_rejected(): void
    {
        $flight = $this->flight();

        $this->expectException(InvalidArgumentException::class);
        $flight->transitionTo(Flight::STATUS_DEPARTED); // langsung dari scheduled
    }

    public function test_backward_transition_is_rejected(): void
    {
        $flight = $this->flight();
        $flight->transitionTo(Flight::STATUS_BOARDING);

        $this->assertFalse($flight->canTransitionTo(Flight::STATUS_SCHEDULED));

        $this->expectException(InvalidArgumentException::class);
        $flight->transitionTo(Flight::STATUS_SCHEDULED);
    }

    public function test_terminal_statuses_have_no_next_state(): void
    {
        $arrived = $this->flight();
        $arrived->forceFill(['status' => Flight::STATUS_ARRIVED])->saveQuietly();
        $this->assertSame([], $arrived->allowedNextStatuses());

        $cancelled = $this->flight();
        $cancelled->forceFill(['status' => Flight::STATUS_CANCELLED])->saveQuietly();
        $this->assertSame([], $cancelled->allowedNextStatuses());
    }

    public function test_unknown_status_is_rejected(): void
    {
        $flight = $this->flight();

        $this->expectException(InvalidArgumentException::class);
        $flight->transitionTo('flying');
    }

    public function test_delayed_flight_can_still_advance_to_boarding(): void
    {
        // Delay bukan status: tetap scheduled sehingga bisa boarding.
        $flight = $this->flight([
            'etd' => now()->addDays(3)->addMinutes(45)->format('Y-m-d H:i:s'),
            'eta' => now()->addDays(3)->addMinutes(155)->format('Y-m-d H:i:s'),
            'delay_code' => Flight::DELAY_CODE_TECHNICAL,
        ]);

        $this->assertSame(Flight::STATUS_SCHEDULED, $flight->status);
        $this->assertTrue($flight->isDelayed());
        $this->assertTrue($flight->canTransitionTo(Flight::STATUS_BOARDING));

        $flight->transitionTo(Flight::STATUS_BOARDING);
        $this->assertSame('boarding', $flight->fresh()->status);
    }

    // -----------------------------------------------------------------
    // isSellable()
    // -----------------------------------------------------------------

    public function test_only_scheduled_flights_are_sellable(): void
    {
        $this->assertTrue($this->flight()->isSellable());

        foreach ([
            Flight::STATUS_BOARDING,
            Flight::STATUS_DEPARTED,
            Flight::STATUS_LANDED,
            Flight::STATUS_ARRIVED,
            Flight::STATUS_CANCELLED,
        ] as $status) {
            $f = $this->flight();
            $f->forceFill(['status' => $status])->saveQuietly();

            $this->assertFalse($f->fresh()->isSellable(), "Status {$status} tidak boleh dijual");
        }
    }

    public function test_sellable_scope_only_returns_scheduled(): void
    {
        $scheduled = $this->flight();
        $boarding = $this->flight();
        $boarding->forceFill(['status' => Flight::STATUS_BOARDING])->saveQuietly();
        $cancelled = $this->flight();
        $cancelled->forceFill(['status' => Flight::STATUS_CANCELLED])->saveQuietly();

        $ids = Flight::sellable()->pluck('id')->all();

        $this->assertContains($scheduled->id, $ids);
        $this->assertNotContains($boarding->id, $ids);
        $this->assertNotContains($cancelled->id, $ids);
    }

    public function test_delayed_flight_remains_sellable(): void
    {
        $flight = $this->flight([
            'etd' => now()->addDays(3)->addMinutes(30)->format('Y-m-d H:i:s'),
            'delay_code' => Flight::DELAY_CODE_OPERATIONAL_CONTROL,
        ]);

        $this->assertTrue($flight->isSellable());
    }

    public function test_booking_service_rejects_non_scheduled_flight(): void
    {
        $flight = $this->flight();
        $flight->forceFill(['status' => Flight::STATUS_BOARDING])->saveQuietly();

        $this->expectException(\RuntimeException::class);
        app(BookingService::class)->assertFlightBookable($flight->fresh());
    }

    // -----------------------------------------------------------------
    // Delay: ETD / ETA / kode alasan
    // -----------------------------------------------------------------

    public function test_effective_times_fall_back_to_schedule(): void
    {
        $flight = $this->flight();

        $this->assertSame(
            $flight->departure_time->format('Y-m-d H:i:s'),
            $flight->effectiveDepartureTime()->format('Y-m-d H:i:s')
        );
        $this->assertSame(
            $flight->arrival_time->format('Y-m-d H:i:s'),
            $flight->effectiveArrivalTime()->format('Y-m-d H:i:s')
        );
        $this->assertFalse($flight->isDelayed());
    }

    public function test_effective_times_use_etd_eta_without_overwriting_schedule(): void
    {
        $schedule = now()->addDays(3)->format('Y-m-d H:i:s');
        $flight = $this->flight([
            'departure_time' => $schedule,
            'etd' => now()->addDays(3)->addMinutes(50)->format('Y-m-d H:i:s'),
            'eta' => now()->addDays(3)->addMinutes(160)->format('Y-m-d H:i:s'),
            'delay_code' => Flight::DELAY_CODE_WEATHER_DEPARTURE,
        ]);

        $this->assertTrue($flight->isDelayed());
        $this->assertSame(50, $flight->delayMinutes());
        $this->assertSame(Flight::DELAY_CODE_WEATHER_DEPARTURE, $flight->delay_code);
        $this->assertSame('Cuaca di bandara keberangkatan', $flight->delayReason());

        // Jadwal asli tidak berubah.
        $this->assertSame($schedule, $flight->fresh()->departure_time->format('Y-m-d H:i:s'));
    }

    public function test_delay_codes_are_the_iata_subset(): void
    {
        $this->assertSame([41, 71, 89, 96], array_keys(Flight::DELAY_CODES));
    }

    public function test_admin_must_supply_delay_code_when_etd_is_pushed_back(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => now()->addDays(3)->addHour()->format('Y-m-d H:i:s'),
                'delay_code' => null,
            ]))
            ->assertSessionHasErrors('delay_code');

        $this->assertNull($flight->fresh()->etd);
    }

    public function test_admin_can_set_delay_with_valid_code(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => now()->addDays(3)->addHour()->format('Y-m-d H:i:s'),
                'eta' => now()->addDays(3)->addHours(3)->format('Y-m-d H:i:s'),
                'delay_code' => Flight::DELAY_CODE_RESTRICTION_DEPARTURE,
            ]))
            ->assertSessionHasNoErrors();

        $fresh = $flight->fresh();
        $this->assertTrue($fresh->isDelayed());
        $this->assertSame(Flight::DELAY_CODE_RESTRICTION_DEPARTURE, $fresh->delay_code);
    }

    public function test_admin_rejects_unknown_delay_code(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => now()->addDays(3)->addHour()->format('Y-m-d H:i:s'),
                'delay_code' => 99,
            ]))
            ->assertSessionHasErrors('delay_code');
    }

    public function test_admin_rejects_eta_before_or_equal_etd(): void
    {
        $flight = $this->flight();
        $etd = now()->addDays(3)->addHours(2)->format('Y-m-d H:i:s');

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => $etd,
                'eta' => $etd, // sama dengan ETD: tidak boleh
                'delay_code' => Flight::DELAY_CODE_TECHNICAL,
            ]))
            ->assertSessionHasErrors('eta');
    }

    public function test_admin_rejects_delay_code_without_etd(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => null,
                'delay_code' => Flight::DELAY_CODE_TECHNICAL,
            ]))
            ->assertSessionHasErrors('delay_code');
    }

    public function test_admin_can_clear_delay(): void
    {
        $flight = $this->flight([
            'etd' => now()->addDays(3)->addHour()->format('Y-m-d H:i:s'),
            'delay_code' => Flight::DELAY_CODE_TECHNICAL,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.flights.update', $flight), $this->payload($flight, [
                'etd' => null,
                'eta' => null,
                'delay_code' => null,
            ]))
            ->assertSessionHasNoErrors();

        $fresh = $flight->fresh();
        $this->assertNull($fresh->etd);
        $this->assertNull($fresh->eta);
        $this->assertNull($fresh->delay_code);
        $this->assertFalse($fresh->isDelayed());
    }

    // -----------------------------------------------------------------
    // Endpoint status
    // -----------------------------------------------------------------

    public function test_admin_status_endpoint_accepts_valid_transition(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->patchJson(route('admin.flights.status', $flight), ['status' => Flight::STATUS_BOARDING])
            ->assertOk()
            ->assertJsonPath('status', 'boarding');
    }

    public function test_admin_status_endpoint_rejects_invalid_transition(): void
    {
        $flight = $this->flight();

        $this->actingAs($this->admin)
            ->patchJson(route('admin.flights.status', $flight), ['status' => Flight::STATUS_LANDED])
            ->assertStatus(422);

        $this->assertSame('scheduled', $flight->fresh()->status);
    }

    public function test_status_endpoint_requires_admin(): void
    {
        $flight = $this->flight();
        $customer = \App\Models\User::create([
            'name' => 'Customer', 'email' => 'plain@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($customer)
            ->patchJson(route('admin.flights.status', $flight), ['status' => Flight::STATUS_BOARDING])
            ->assertForbidden();
    }

    /**
     * Payload update standar, ditimpa sebagian.
     */
    private function payload(Flight $flight, array $overrides = []): array
    {
        return array_merge([
            'flight_number' => $flight->flight_number,
            'airline_id' => $flight->airline_id,
            'origin_airport_id' => $flight->origin_airport_id,
            'destination_airport_id' => $flight->destination_airport_id,
            'departure_time' => $flight->departure_time->format('Y-m-d H:i:s'),
            'arrival_time' => $flight->arrival_time->format('Y-m-d H:i:s'),
            'price' => $flight->price,
            'total_seats' => $flight->total_seats,
        ], $overrides);
    }
}
