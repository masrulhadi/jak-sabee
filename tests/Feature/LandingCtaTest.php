<?php

namespace Tests\Feature;

use App\Models\Airport;
use Database\Seeders\AirportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi tombol kartu di landing page:
 *  - setiap kartu promo/destinasi mengarah ke form pencarian dengan bandara
 *    tujuan sudah terisi (bukan tautan "#search-card" yang hanya menggulir),
 *  - form pencarian menghormati parameter ?destination=... sehingga kartu
 *    benar-benar "berfungsi" saat diklik.
 */
class LandingCtaTest extends TestCase
{
    use RefreshDatabase;

    /** Kode bandara pada kartu promo & destinasi populer. */
    private const CARD_CODES = ['DPS', 'BTJ', 'YIA', 'LBJ', 'SOQ', 'CGK', 'SUB', 'KNO'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
    }

    private function airportId(string $code): int
    {
        return (int) Airport::query()->where('code', $code)->value('id');
    }

    public function test_kartu_landing_mengisi_bandara_tujuan_pada_form_pencarian(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (self::CARD_CODES as $code) {
            $href = '?destination='.$this->airportId($code).'#search-card';

            $this->assertStringContainsString(
                $href,
                $html,
                "Kartu {$code} harus mengarah ke form pencarian dengan tujuan terisi."
            );
        }

        // 3 kartu promo + 5 kartu destinasi populer.
        $this->assertSame(8, substr_count($html, '?destination='));
        $this->assertSame(3, substr_count($html, 'Pesan Sekarang'));

        // Hanya tombol hero yang masih memakai anchor biasa.
        $this->assertSame(1, substr_count($html, 'href="#search-card"'));
    }

    public function test_form_landing_memilih_tujuan_dari_query_string(): void
    {
        $id = $this->airportId('DPS');

        $html = $this->get('/?destination='.$id)->assertOk()->getContent();

        $this->assertStringContainsString("destination: '{$id}'", $html);
    }

    public function test_form_beranda_memilih_tujuan_dari_query_string(): void
    {
        $id = $this->airportId('LBJ');

        $html = $this->get('/beranda?destination='.$id)->assertOk()->getContent();

        $this->assertStringContainsString("destination: '{$id}'", $html);
        $this->assertSame(8, substr_count($html, '?destination='));
    }
}
