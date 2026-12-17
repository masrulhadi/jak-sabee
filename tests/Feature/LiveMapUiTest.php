<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kontrak tampilan peta live (Flight Radar):
 *  - basemap CartoDB Positron sebagai default, Dark Matter untuk mode radar
 *  - atribusi OpenStreetMap + CARTO tetap tampil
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

        $this->assertStringContainsString('basemaps.cartocdn.com/light_all', $html);
        $this->assertStringContainsString('basemaps.cartocdn.com/dark_all', $html);
        $this->assertStringContainsString('radar-theme-toggle', $html);

        // Atribusi wajib tetap ada.
        $this->assertStringContainsString('OpenStreetMap', $html);
        $this->assertStringContainsString('carto.com/attributions', $html);
    }

    public function test_peta_memakai_rute_lengkung_dan_marker_svg(): void
    {
        $html = $this->mapHtml();

        $this->assertStringContainsString('L.divIcon', $html);
        $this->assertStringContainsString('radar-plane-glyph', $html);
        $this->assertStringContainsString('radar-arc-flow', $html);
        $this->assertStringContainsString('greatCirclePoints', $html);
        $this->assertStringContainsString('requestAnimationFrame', $html);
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
