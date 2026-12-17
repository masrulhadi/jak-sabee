<?php

namespace Tests\Feature;

use App\Models\Airport;
use App\Models\Flight;
use App\Models\User;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use Database\Seeders\FlightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Menjaga kartu promo & destinasi populer tetap jujur: harga, durasi, jumlah
 * jadwal, dan jumlah maskapai harus berasal dari FlightSeeder — bukan angka
 * karangan. Sekaligus memastikan seluruh ilustrasi memakai aset lokal.
 */
class HomeHighlightsTest extends TestCase
{
    use RefreshDatabase;

    /** Kartu promo: [asal, tujuan]. */
    private const DEAL_ROUTES = [
        ['CGK', 'DPS'],
        ['BTJ', 'CGK'],
        ['CGK', 'YIA'],
    ];

    /** Kartu destinasi populer: [asal, tujuan]. */
    private const DESTINATION_ROUTES = [
        ['CGK', 'LBJ'],
        ['CGK', 'SOQ'],
        ['CGK', 'BTJ'],
        ['CGK', 'SUB'],
        ['CGK', 'KNO'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([AirportSeeder::class, AirlineSeeder::class, FlightSeeder::class]);
    }

    /**
     * Ringkasan rute dari database: tarif terendah, durasi tercepat, jadwal,
     * dan jumlah maskapai yang melayani.
     *
     * @return array{min_price: int, min_duration: int, schedules: int, airlines: int}
     */
    private function routeStats(string $origin, string $destination): array
    {
        $flights = Flight::with(['originAirport', 'destinationAirport'])
            ->whereHas('originAirport', fn ($query) => $query->where('code', $origin))
            ->whereHas('destinationAirport', fn ($query) => $query->where('code', $destination))
            ->get();

        $this->assertNotEmpty($flights, "Rute {$origin} → {$destination} tidak ada di FlightSeeder.");

        return [
            'min_price' => (int) $flights->min('price'),
            'min_duration' => (int) $flights->min(fn (Flight $flight) => $flight->durationMinutes()),
            'schedules' => $flights->count(),
            'airlines' => $flights->pluck('airline_id')->unique()->count(),
        ];
    }

    private function durationLabel(int $minutes): string
    {
        return $minutes < 60 ? $minutes.' menit' : intdiv($minutes, 60).'j '.($minutes % 60).'m';
    }

    private function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function test_kartu_promo_dan_destinasi_menampilkan_data_rute_dari_seeder(): void
    {
        $html = $this->get('/beranda')->assertOk()->getContent();

        foreach (self::DEAL_ROUTES as [$origin, $destination]) {
            $stats = $this->routeStats($origin, $destination);

            $this->assertStringContainsString($this->rupiah($stats['min_price']), $html);
            $this->assertStringContainsString($this->durationLabel($stats['min_duration']), $html);
            $this->assertStringContainsString($stats['schedules'].' penerbangan', $html);
            $this->assertStringContainsString($stats['airlines'].' pilihan', $html);
        }

        foreach (self::DESTINATION_ROUTES as [$origin, $destination]) {
            $stats = $this->routeStats($origin, $destination);

            $this->assertStringContainsString($this->rupiah($stats['min_price']), $html);
            $this->assertStringContainsString($this->durationLabel($stats['min_duration']), $html);
            $this->assertStringContainsString($stats['schedules'].' jadwal tersedia', $html);
            $this->assertStringContainsString($stats['airlines'].' maskapai', $html);
        }

        // Tarif contoh yang dipakai di kartu promo.
        $this->assertStringContainsString('Rp 980.000', $html);
        $this->assertStringContainsString('Rp 1.490.000', $html);
        $this->assertStringContainsString('Rp 880.000', $html);

        // Bintang seragam sudah diganti informasi operasional.
        $this->assertStringNotContainsString('★★★★★', $html);
    }

    public function test_semua_ilustrasi_beranda_memakai_aset_lokal_yang_benar_benar_ada(): void
    {
        foreach (['/', '/beranda'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertStringNotContainsString('images.unsplash.com', $html);
            $this->assertStringNotContainsString('ui-avatars.com', $html);

            preg_match_all('#/images/[A-Za-z0-9/_-]+\.(?:svg|webp)#', $html, $matches);
            $this->assertNotEmpty($matches[0], "Halaman {$path} harus memakai aset gambar lokal.");

            foreach (array_unique($matches[0]) as $asset) {
                $this->assertFileExists(public_path(ltrim($asset, '/')), "Aset {$asset} tidak ditemukan.");
            }
        }
    }

    public function test_favicon_kustom_terpasang_di_layout_utama(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));

        foreach (['/', '/beranda', '/login'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('rel="icon"', false)
                ->assertSee('favicon.svg');
        }

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('favicon.svg')
            ->assertDontSee('ui-avatars.com');
    }

    public function test_kartu_terhubung_ke_state_pencarian_dan_query_string(): void
    {
        $dps = (int) Airport::query()->where('code', 'DPS')->value('id');

        $html = $this->get('/beranda')->assertOk()->getContent();

        // State Alpine yang dipakai kartu untuk mengisi form.
        $this->assertStringContainsString('airportIds: {', $html);
        $this->assertStringContainsString("pick('DPS', 'CGK')", $html);
        $this->assertStringContainsString("pick('BTJ', 'CGK')", $html);

        // Tombol tukar bandara berputar saat diklik.
        $this->assertStringContainsString('swapped ? \'rotate-180\' : \'\'', $html);

        // Header publik menempel di atas tanpa menutupi konten.
        $this->assertStringContainsString('sticky top-0 z-40', $html);
        $this->assertStringContainsString('aria-controls="mobile-nav"', $html);

        // Tanpa query string, state awal kosong (bukan '0') supaya pick() mengisi asal.
        $this->assertStringContainsString("origin: ''", $html);
        $this->assertStringContainsString("destination: ''", $html);

        // Fallback tanpa JavaScript: query string mengisi tujuan.
        $this->get('/beranda?destination='.$dps)
            ->assertOk()
            ->assertSee("destination: '{$dps}'", false);
    }
}
