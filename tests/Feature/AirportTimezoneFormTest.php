<?php

namespace Tests\Feature;

use App\Models\Airport;
use App\Models\User;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Form admin bandara: field zona waktu harus tersedia dan terkirim.
 */
class AirportTimezoneFormTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);

        $this->admin = User::create([
            'name' => 'Admin Form', 'email' => 'admin-form@example.com',
            'role' => 'admin', 'password' => bcrypt('password'),
        ]);
    }

    public function test_create_form_has_timezone_select_with_three_zones(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.airports.create'))
            ->assertOk()
            ->assertSee('name="timezone"', false)
            ->assertSee('WIB (UTC+7)', false)
            ->assertSee('WITA (UTC+8)', false)
            ->assertSee('WIT (UTC+9)', false)
            // Default terpilih: WIB.
            ->assertSee('value="Asia/Jakarta" selected', false);
    }

    public function test_edit_form_preselects_current_timezone(): void
    {
        $airport = Airport::where('code', 'DPS')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.airports.edit', $airport))
            ->assertOk()
            ->assertSee('name="timezone"', false)
            ->assertSee('value="Asia/Makassar" selected', false);
    }

    public function test_show_page_displays_zone_label(): void
    {
        $airport = Airport::where('code', 'DJJ')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.airports.show', $airport))
            ->assertOk()
            ->assertSee('WIT');
    }

    public function test_form_submission_persists_timezone(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.airports.store'), [
                'code' => 'TFM',
                'name' => 'Bandara dari Form',
                'city' => 'Kota Form',
                'province' => 'Provinsi Form',
                'timezone' => Airport::TZ_WITA,
            ])
            ->assertRedirect(route('admin.airports.index'));

        $this->assertSame(Airport::TZ_WITA, Airport::where('code', 'TFM')->value('timezone'));
    }

    public function test_edit_form_submission_changes_timezone(): void
    {
        $airport = Airport::where('code', 'CGK')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.airports.update', $airport), [
                'code' => $airport->code,
                'name' => $airport->name,
                'city' => $airport->city,
                'province' => $airport->province,
                'timezone' => Airport::TZ_WIT,
            ])
            ->assertRedirect(route('admin.airports.index'));

        $this->assertSame(Airport::TZ_WIT, $airport->fresh()->timezone);
    }

    public function test_old_value_is_kept_after_validation_error(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.airports.create'))
            ->post(route('admin.airports.store'), [
                'code' => 'BAD', // akan bentrok dengan kode yang dibuat di bawah
                'name' => 'Bandara Duplikat',
                'city' => 'Kota',
                'province' => 'Provinsi',
                'timezone' => Airport::TZ_WIT,
            ]);

        // Kode 'BAD' belum ada -> lolos; pakai kode yang sudah ada agar error.
        $this->actingAs($this->admin)
            ->from(route('admin.airports.create'))
            ->post(route('admin.airports.store'), [
                'code' => 'CGK',
                'name' => 'Duplikat',
                'city' => 'Kota',
                'province' => 'Provinsi',
                'timezone' => Airport::TZ_WIT,
            ])
            ->assertSessionHasErrors('code');

        $this->actingAs($this->admin)
            ->get(route('admin.airports.create'))
            ->assertSee('value="Asia/Jayapura" selected', false);
    }
}
