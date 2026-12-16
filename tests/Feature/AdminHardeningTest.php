<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminMiddleware;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\User;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Regresi untuk tiga celah yang ditemukan saat inventarisasi fitur:
 *  - middleware admin harus menolak tamu (guard berlapis)
 *  - bandara menyimpan zona waktu WIB/WITA/WIT dengan validasi
 *  - bandara tidak boleh dihapus bila masih dipakai jadwal
 */
class AdminHardeningTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Uji', 'email' => 'admin-hardening@example.com',
            'role' => 'admin', 'password' => bcrypt('password'),
        ]);
    }

    private function airportPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'TST',
            'name' => 'Bandara Uji',
            'city' => 'Kota Uji',
            'province' => 'Provinsi Uji',
            'timezone' => Airport::TZ_WITA,
        ], $overrides);
    }

    // -----------------------------------------------------------------
    // 1. Middleware admin
    // -----------------------------------------------------------------

    public function test_guest_is_rejected_by_admin_area(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_guest_is_rejected_by_admin_middleware_directly(): void
    {
        // Uji middleware tanpa guard 'auth' agar celah null terdeteksi.
        $this->app['router']->aliasMiddleware('standalone-admin', AdminMiddleware::class);

        Route::middleware('standalone-admin')
            ->get('/__test/standalone-admin', fn () => 'bocor');

        $this->get('/__test/standalone-admin')->assertForbidden();
    }

    public function test_customer_cannot_access_admin_area(): void
    {
        $customer = User::create([
            'name' => 'Customer', 'email' => 'plain-hardening@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_access_admin_area(): void
    {
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk();
    }

    // -----------------------------------------------------------------
    // 2. Zona waktu bandara
    // -----------------------------------------------------------------

    public function test_store_defaults_timezone_to_wib_when_omitted(): void
    {
        $payload = $this->airportPayload();
        unset($payload['timezone']);

        $this->actingAs($this->admin)
            ->post(route('admin.airports.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->assertSame(Airport::TZ_WIB, Airport::where('code', 'TST')->value('timezone'));
    }

    public function test_store_accepts_valid_timezone(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.airports.store'), $this->airportPayload(['timezone' => Airport::TZ_WIT]))
            ->assertSessionHasNoErrors();

        $this->assertSame(Airport::TZ_WIT, Airport::where('code', 'TST')->value('timezone'));
    }

    public function test_store_rejects_unknown_timezone(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.airports.store'), $this->airportPayload(['timezone' => 'Asia/Tokyo']))
            ->assertSessionHasErrors('timezone');

        $this->assertNull(Airport::where('code', 'TST')->first());
    }

    public function test_update_can_change_timezone(): void
    {
        $airport = Airport::where('code', 'DPS')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.airports.update', $airport), $this->airportPayload([
                'code' => $airport->code,
                'name' => $airport->name,
                'city' => $airport->city,
                'province' => $airport->province,
                'timezone' => Airport::TZ_WITA,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame(Airport::TZ_WITA, $airport->fresh()->timezone);
    }

    // -----------------------------------------------------------------
    // 2b. Keunikan kode saat update
    // -----------------------------------------------------------------

    public function test_update_keeps_own_code(): void
    {
        $airport = Airport::where('code', 'CGK')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.airports.update', $airport), $this->airportPayload([
                'code' => 'CGK',
                'name' => $airport->name,
                'city' => $airport->city,
                'province' => $airport->province,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('CGK', $airport->fresh()->code);
    }

    public function test_update_rejects_code_used_by_another_airport(): void
    {
        $airport = Airport::where('code', 'CGK')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.airports.update', $airport), $this->airportPayload([
                'code' => 'DPS', // milik bandara lain
                'name' => $airport->name,
                'city' => $airport->city,
                'province' => $airport->province,
            ]))
            ->assertSessionHasErrors('code');

        $this->assertSame('CGK', $airport->fresh()->code);
    }

    // -----------------------------------------------------------------
    // 3. Hapus bandara yang masih dipakai
    // -----------------------------------------------------------------

    public function test_cannot_delete_airport_used_by_flight(): void
    {
        $origin = Airport::where('code', 'CGK')->firstOrFail();

        Flight::create([
            'flight_number' => 'HARD-001',
            'airline_id' => Airline::firstOrFail()->id,
            'origin_airport_id' => $origin->id,
            'destination_airport_id' => Airport::where('code', 'DPS')->value('id'),
            'departure_time' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'arrival_time' => now()->addDays(3)->addMinutes(110)->format('Y-m-d H:i:s'),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => Flight::STATUS_SCHEDULED,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.airports.destroy', $origin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('airports', ['id' => $origin->id]);
    }

    public function test_can_delete_unused_airport(): void
    {
        $airport = Airport::create([
            'code' => 'ZZZ', 'name' => 'Bandara Kosong', 'city' => 'Kota',
            'province' => 'Provinsi', 'timezone' => Airport::TZ_WIB,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.airports.destroy', $airport))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('airports', ['id' => $airport->id]);
    }
}
