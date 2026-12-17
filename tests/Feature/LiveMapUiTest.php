<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kontrak tampilan peta live (Flight Radar):
 *  - basemap Esri Gray Canvas (terang & gelap), gratis tanpa API key
 *  - atribusi Esri + OpenStreetMap tetap tampil
 *  - hook JavaScript (tema, rute lengkung, marker SVG, daftar) tidak hilang
 *
 * Endpoint API dan perhitungan posisi diuji terpisah di LiveDepartureMapTest.
 */
class LiveMapUiTest extends TestCase
{
    use RefreshDatabase;

    private function mapHtml(): string
    {
        return $this->get(route('flights.map'))->assertOk()->getContent();
    }

    public function test_basemap_bersih_dan_mode_radar_gelap_tersedia(): void
    {
        $html = $this->mapHtml();

        // Esri Gray Canvas: tanpa API key dan tanpa watermark.
        $this->assertStringContainsString('server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base', $html);
        $this->assertStringContainsString('server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base', $html);
        $this->assertStringNotContainsString('basemaps.cartocdn.com', $html);
        $this->assertStringNotContainsString('carto.com/attributions', $html);
        $this->assertStringContainsString('radar-theme-toggle', $html);

        // Atribusi wajib tetap ada.
        $this->assertStringContainsString('OpenStreetMap', $html);
        $this->assertStringContainsString('esri.com', $html);
    }

    public function test_peta_memakai_rute_lengkung_dan_marker_svg(): void
    {
        $html = $this->mapHtml();

        $this->assertStringContainsString('L.divIcon', $html);
        $this->assertStringContainsString('radar-plane-glyph', $html);
        $this->assertStringContainsString('radar-arc-flow', $html);
        $this->assertStringContainsString('radar-arc-shadow', $html);
        $this->assertStringContainsString('bezierRoute', $html);
        $this->assertStringContainsString('requestAnimationFrame', $html);

        // Rute digambar dari seluruh daftar penerbangan aktif, bukan hanya
        // yang berstatus airborne.
        $this->assertStringContainsString('syncRoutes(flights)', $html);
    }

    public function test_pandangan_awal_mencakup_seluruh_jaringan(): void
    {
        $html = $this->mapHtml();

        $this->assertStringContainsString('fitNetwork', $html);
        $this->assertStringContainsString('fitBounds', $html);
        $this->assertStringContainsString('computeJitters', $html);
    }

    public function test_tidak_ada_teks_kartu_penjelasan(): void
    {
        $html = $this->mapHtml();

        $this->assertStringNotContainsString('Posisi pesawat dihitung dari jadwal', $html);
        $this->assertStringNotContainsString('Di-landed asal', $html);
        $this->assertStringNotContainsString('Mode radar gelap', $html);
        $this->assertStringNotContainsString('Ikon berdenyut menandai', $html);
    }

    public function test_daftar_penerbangan_punya_hook_dan_scrollbar_rapi(): void
    {
        $html = $this->mapHtml();

        foreach (['id="map"', 'id="flight-list"', 'id="flight-count"', 'id="map-status-text"', 'id="map-updated"'] as $hook) {
            $this->assertStringContainsString($hook, $html);
        }

        $this->assertStringContainsString('radar-scroll', $html);
        $this->assertStringContainsString('scrollbar-width: thin', $html);
    }

    public function test_endpoint_dan_interval_polling_tidak_berubah(): void
    {
        $html = $this->mapHtml();

        $this->assertStringContainsString(json_encode(route('flights.live')), $html);
        $this->assertStringContainsString('pollSeconds', $html);
        $this->assertStringContainsString('setInterval(refresh', $html);
    }
}
