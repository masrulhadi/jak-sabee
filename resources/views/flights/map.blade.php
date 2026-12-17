@extends('layouts.public')

@section('title', 'Peta Live Keberangkatan — Jak Sabee.com')

@section('content')
    <div x-data="radarPanel()" :class="dark ? 'radar-dark' : ''">
        {{-- Kepala halaman --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-sky-600">
                    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                    Flight Radar
                </p>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-950 sm:text-3xl">Peta Live Keberangkatan</h1>
            </div>
            <div class="flex items-center gap-3">
                <span id="map-status"
                      class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition-colors">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    <span id="map-status-text">Memuat data…</span>
                </span>
                <span id="map-updated" class="text-xs text-slate-400"></span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.65fr_1fr]">
            {{-- Peta --}}
            <div id="map-shell" class="relative h-[380px] overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm sm:h-[520px] lg:h-[600px]">
                <div id="map" class="h-full w-full" role="application" aria-label="Peta live keberangkatan pesawat"></div>

                {{-- Chip status penerbangan (kiri atas) --}}
                <div class="pointer-events-none absolute inset-x-0 top-0 z-[500] flex items-start justify-between gap-3 p-3">
                    <div class="pointer-events-auto inline-flex items-center gap-2 rounded-xl border px-3 py-1.5 text-[11px] font-semibold shadow-sm backdrop-blur"
                         :class="dark ? 'border-slate-700 bg-slate-900/80 text-slate-200' : 'border-slate-200 bg-white/90 text-slate-700'">
                        <span class="text-sky-500">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2.2c.7 0 1.2.6 1.2 1.3v5.1l7.6 4.4c.3.2.5.5.5.9v1.4l-8.1-2.3v4.6l2.4 1.8c.1.1.2.2.2.4V21l-3.8-1.1L8.2 21v-1.2c0-.2.1-.3.2-.4l2.4-1.8v-4.6L2.7 15.3v-1.4c0-.4.2-.7.5-.9l7.6-4.4V3.5c0-.7.5-1.3 1.2-1.3z"/>
                            </svg>
                        </span>
                        <span class="tracking-wide">LIVE</span>
                        <span class="h-3 w-px bg-current opacity-20"></span>
                        <span id="map-live-count" class="font-mono tabular-nums text-sky-600">0</span>
                        <span class="font-medium opacity-70">di udara</span>
                    </div>

                    <div class="pointer-events-auto flex items-center gap-2">
                        {{-- Toggle tema peta --}}
                        <button type="button"
                                @click="toggleTheme()"
                                :aria-pressed="dark.toString()"
                                class="radar-theme-toggle inline-flex h-9 items-center gap-2 rounded-xl border px-3 text-[11px] font-semibold shadow-sm backdrop-blur transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                                :class="dark ? 'border-slate-700 bg-slate-900/80 text-slate-200 hover:bg-slate-800/90' : 'border-slate-200 bg-white/90 text-slate-700 hover:bg-white'"
                                title="Ganti tema peta">
                            <svg x-show="! dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/>
                            </svg>
                            <svg x-show="dark" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"/>
                                <path stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                            </svg>
                            <span class="hidden md:inline" x-text="dark ? 'Mode terang' : 'Radar gelap'"></span>
                        </button>

                        {{-- Reset tampilan --}}
                        <button type="button"
                                @click="resetView()"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border shadow-sm backdrop-blur transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                                :class="dark ? 'border-slate-700 bg-slate-900/80 text-slate-200 hover:bg-slate-800/90' : 'border-slate-200 bg-white/90 text-slate-600 hover:bg-white'"
                                title="Kembalikan pandangan ke Indonesia">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="7"/>
                                <circle cx="12" cy="12" r="2"/>
                                <path stroke-linecap="round" d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                            </svg>
                            <span class="sr-only">Kembalikan pandangan ke Indonesia</span>
                        </button>
                    </div>
                </div>

                {{-- Legenda (kiri bawah) --}}
                <div class="pointer-events-none absolute bottom-3 left-3 z-[500] hidden rounded-xl border px-3 py-2 text-[10px] font-medium shadow-sm backdrop-blur sm:block"
                     :class="dark ? 'border-slate-700 bg-slate-900/80 text-slate-300' : 'border-slate-200 bg-white/90 text-slate-600'">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span> Terbang
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Siap berangkat
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-0.5 w-5 rounded-full bg-sky-600"></span> Rute terpilih
                        </span>
                    </div>
                </div>
            </div>

            {{-- Panel daftar penerbangan --}}
            <div class="flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm lg:h-[600px]">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3.5">
                    <div class="min-w-0">
                        <h2 class="truncate font-bold text-slate-900">Penerbangan Aktif</h2>
                        <p class="mt-0.5 text-[11px] text-slate-400">Klik kartu untuk fokus ke rute di peta</p>
                    </div>
                    <span id="flight-count" class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">0 penerbangan</span>
                </div>

                <div id="flight-list" class="radar-scroll max-h-[420px] flex-1 divide-y divide-slate-100 overflow-y-auto lg:max-h-none">
                    <div class="p-6 text-center text-sm text-slate-400">Memuat penerbangan…</div>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-4 py-2.5 text-[10px] text-slate-400">
                    <span>Simulasi dari jadwal resmi, bukan ADS-B.</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16M12 4v16"/>
                        </svg>
                        <span id="map-zoom">Zoom {{ $center['zoom'] }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}">
<style>
    /* ---------- Basemap & kontrol Leaflet ---------- */
    #map { background: #eef2f6; }
    .radar-dark #map { background: #0b1220; }
    .leaflet-container { font-family: inherit; }

    .leaflet-control-attribution {
        background: rgba(255, 255, 255, 0.88) !important;
        color: #64748b !important;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 8px 0 0 0;
        backdrop-filter: blur(6px);
    }
    .leaflet-control-attribution a { color: #0369a1 !important; }
    .radar-dark .leaflet-control-attribution { background: rgba(2, 6, 23, 0.78) !important; color: #94a3b8 !important; }
    .radar-dark .leaflet-control-attribution a { color: #7dd3fc !important; }

    .leaflet-bar { border: 0 !important; border-radius: 12px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14) !important; overflow: hidden; }
    .leaflet-bar a {
        background: #ffffff;
        color: #334155;
        border-bottom: 1px solid #e2e8f0 !important;
        width: 30px;
        height: 30px;
        line-height: 30px;
    }
    .leaflet-bar a:hover { background: #f0f9ff; color: #0284c7; }
    .radar-dark .leaflet-bar a { background: #0f172a; color: #e2e8f0; border-bottom-color: #1e293b !important; }
    .radar-dark .leaflet-bar a:hover { background: #1e293b; color: #7dd3fc; }

    /* ---------- Rute lengkung (Bézier) ---------- */
    .radar-arc { stroke-linecap: round; }
    .radar-arc-shadow {
        stroke-linecap: round;
        filter: blur(1.6px);
        transform: translateY(3px);
        pointer-events: none;
    }
    .radar-arc-flow {
        stroke-linecap: round;
        animation: radar-dash 1.6s linear infinite;
        filter: drop-shadow(0 0 3px rgba(56, 189, 248, 0.5));
    }
    @keyframes radar-dash { to { stroke-dashoffset: -42; } }

    /* ---------- Ikon pesawat ---------- */
    .radar-plane-icon { background: transparent; border: 0; }
    .radar-plane {
        position: relative;
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
    }
    .radar-plane-glyph {
        display: block;
        color: #94a3b8;
        transform: rotate(var(--bearing, 0deg));
        transition: transform 0.9s ease, color 0.3s ease;
        filter: drop-shadow(0 2px 3px rgba(2, 6, 23, 0.35));
    }
    .radar-plane-glyph svg { display: block; width: 22px; height: 22px; }
    .radar-plane.is-airborne .radar-plane-glyph { color: #0284c7; }
    .radar-plane.is-selected .radar-plane-glyph { color: #0369a1; }
    .radar-dark .radar-plane.is-airborne .radar-plane-glyph { color: #38bdf8; }
    .radar-dark .radar-plane.is-selected .radar-plane-glyph { color: #7dd3fc; }

    .radar-plane-pulse {
        position: absolute;
        inset: 5px;
        border-radius: 999px;
        border: 2px solid rgba(56, 189, 248, 0.9);
        opacity: 0;
        pointer-events: none;
    }
    .radar-plane.is-airborne .radar-plane-pulse { animation: radar-pulse 2.8s ease-out infinite; }
    @keyframes radar-pulse {
        0% { transform: scale(0.4); opacity: 0.85; }
        70% { transform: scale(1.45); opacity: 0; }
        100% { transform: scale(1.6); opacity: 0; }
    }

    /* ---------- Label bandara & popup ---------- */
    .radar-airport-tip {
        background: rgba(2, 6, 23, 0.88) !important;
        border: 0 !important;
        border-radius: 6px !important;
        box-shadow: none !important;
        color: #f8fafc !important;
        font-size: 9px !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em;
        padding: 2px 6px !important;
    }
    .radar-airport-tip::before { display: none !important; }

    .leaflet-popup-content-wrapper {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.18);
    }
    .leaflet-popup-content { margin: 14px 16px; font-size: 12px; line-height: 1.5; }
    .leaflet-popup-tip { box-shadow: none; }
    .radar-dark .leaflet-popup-content-wrapper { background: #0f172a; border-color: #1e293b; color: #e2e8f0; }
    .radar-dark .leaflet-popup-tip { background: #0f172a; }
    .radar-dark .leaflet-popup-close-button { color: #94a3b8 !important; }

    .radar-pop { min-width: 196px; }
    .radar-pop-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .radar-pop-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 14px; font-weight: 800; color: #0f172a; }
    .radar-dark .radar-pop-code { color: #f8fafc; }
    .radar-pop-status { border-radius: 999px; padding: 2px 8px; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
    .radar-pop-status.is-air { background: #e0f2fe; color: #0369a1; }
    .radar-pop-status.is-ground { background: #f1f5f9; color: #475569; }
    .radar-dark .radar-pop-status.is-air { background: rgba(56, 189, 248, 0.15); color: #7dd3fc; }
    .radar-dark .radar-pop-status.is-ground { background: #1e293b; color: #cbd5e1; }
    .radar-pop-airline { margin: 4px 0 0; color: #64748b; font-size: 11px; }
    .radar-pop-route { display: flex; align-items: center; gap: 6px; margin-top: 10px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; font-weight: 700; color: #0f172a; }
    .radar-dark .radar-pop-route { color: #f8fafc; }
    .radar-pop-dash { height: 0; flex: 1; border-top: 2px dashed #cbd5e1; }
    .radar-pop-cities { margin: 2px 0 0; color: #94a3b8; font-size: 10px; }
    .radar-pop-times { margin: 6px 0 0; color: #475569; font-size: 11px; }
    .radar-dark .radar-pop-times { color: #cbd5e1; }
    .radar-pop-progress { margin-top: 8px; height: 4px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
    .radar-dark .radar-pop-progress { background: #1e293b; }
    .radar-pop-progress > span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #38bdf8, #0284c7); }
    .radar-pop-meta { margin: 5px 0 0; color: #94a3b8; font-size: 10px; }
    .radar-pop-note { margin-top: 6px; color: #b45309; font-size: 10px; font-weight: 600; }
    .radar-dark .radar-pop-note { color: #fbbf24; }
    .radar-pop-action {
        margin-top: 10px;
        width: 100%;
        border-radius: 8px;
        background: #0284c7;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 6px 10px;
        transition: background-color 0.2s;
    }
    .radar-pop-action:hover { background: #0369a1; }

    /* ---------- Daftar penerbangan ---------- */
    .radar-scroll { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
    .radar-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .radar-scroll::-webkit-scrollbar-track { background: transparent; }
    .radar-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    .radar-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    .radar-card { transition: background-color 0.2s ease, box-shadow 0.2s ease; }
    .radar-card:hover { background: #f8fafc; }
    .radar-card.is-selected { background: #f0f9ff; box-shadow: inset 3px 0 0 #0284c7; }
    .radar-card.is-selected .radar-card-code { color: #0369a1; }

    .radar-progress { height: 4px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
    .radar-progress > span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #38bdf8, #0284c7); transition: width 0.8s ease; }

    #map-status.is-error { background: #ffe4e6; color: #be123c; }

    @media (prefers-reduced-motion: reduce) {
        .radar-arc-flow,
        .radar-plane.is-airborne .radar-plane-pulse { animation: none !important; }
        .radar-plane-glyph,
        .radar-progress > span { transition: none !important; }
    }
</style>
<script src="{{ asset('js/leaflet.js') }}"></script>
<script>
    // Komponen Alpine untuk toggle tema peta. Didefinisikan sebelum Alpine
    // dijalankan (app.js dimuat sebagai module), jadi aman dipakai di x-data.
    window.radarPanel = function () {
        return {
            dark: window.__radarTheme === 'dark',
            init() {
                this.$watch('dark', (value) => {
                    window.__radarTheme = value ? 'dark' : 'light';
                    if (window.liveRadar) {
                        window.liveRadar.setTheme(value ? 'dark' : 'light');
                    }
                });
            },
            toggleTheme() {
                this.dark = ! this.dark;
            },
            resetView() {
                if (window.liveRadar) {
                    window.liveRadar.resetView();
                }
            },
        };
    };

    (function () {
        const center = @json($center);
        const pollSeconds = @json($pollSeconds);
        const endpoint = @json(route('flights.live'));
        const airportCoords = @json(config('flight_map.coordinates', []));

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const THEME_KEY = 'jaksabee-radar-theme';
        const MOVE_MS = reduceMotion ? 0 : 1200;
        const JITTER_RADIUS_PX = 24;

        let theme = (() => {
            try {
                return localStorage.getItem(THEME_KEY) === 'dark' ? 'dark' : 'light';
            } catch (error) {
                return 'light';
            }
        })();
        window.__radarTheme = theme;

        const COLORS = {
            light: { active: '#0284c7', inactive: '#64748b', airport: '#0284c7', idleOpacity: 0.55, shadowOpacity: 0.1 },
            dark: { active: '#38bdf8', inactive: '#94a3b8', airport: '#0ea5e9', idleOpacity: 0.5, shadowOpacity: 0.28 },
        };

        // Basemap Esri Gray Canvas: gratis, tanpa API key, dan tersedia versi
        // terang maupun gelap. (CartoDB sekarang menampilkan watermark
        // "API KEY REQUIRED" untuk pemakaian tanpa key.)
        const TILES = {
            light: 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}',
            dark: 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}',
        };
        const ATTRIBUTION = 'Tiles &copy; <a href="https://www.esri.com/" target="_blank" rel="noopener">Esri</a>'
            + ', HERE, Garmin, &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';

        const map = L.map('map', {
            center: [center.lat, center.lng],
            zoom: center.zoom,
            zoomControl: false,
            scrollWheelZoom: true,
            worldCopyJump: true,
        });

        L.control.zoom({ position: 'bottomright' }).addTo(map);

        let tileLayer = null;

        function applyTiles(nextTheme) {
            if (tileLayer) {
                map.removeLayer(tileLayer);
            }

            tileLayer = L.tileLayer(TILES[nextTheme], {
                maxZoom: 19,
                attribution: ATTRIBUTION,
                className: 'radar-tiles',
            }).addTo(map);

            tileLayer.setZIndex(1);
        }

        applyTiles(theme);

        const listEl = document.getElementById('flight-list');
        const countEl = document.getElementById('flight-count');
        const statusEl = document.getElementById('map-status');
        const statusText = document.getElementById('map-status-text');
        const updatedEl = document.getElementById('map-updated');
        const liveCountEl = document.getElementById('map-live-count');
        const zoomEl = document.getElementById('map-zoom');

        let selectedId = null;
        let hoveredId = null;

        const markers = new Map();      // id -> { marker, current, from, target, startedAt, bearing, data }
        const routes = new Map();       // 'CGK-DPS' -> { shadow, line, flow, flightIds: Set }
        const routeGeometry = new Map(); // 'CGK-DPS' -> { points, origin, control, destination }
        const airportDots = new Map();  // code -> CircleMarker
        const routeLabels = [];         // CircleMarker tooltip bandara terpilih
        let flightsById = new Map();
        let jitters = new Map();        // id -> { lat, lng } untuk pesawat di bandara yang sama
        let initialFitDone = false;

        /* ---------- Utilitas ---------- */
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value === null || value === undefined ? '' : String(value);
            return div.innerHTML;
        }

        function toRadians(value) {
            return value * Math.PI / 180;
        }

        function toDegrees(value) {
            return value * 180 / Math.PI;
        }

        /**
         * Jarak sudut (derajat) antara dua koordinat — dipakai untuk menentukan
         * seberapa tinggi lengkungan rute.
         */
        function angularDistanceDegrees(origin, destination) {
            const lat1 = toRadians(origin.lat);
            const lat2 = toRadians(destination.lat);
            const deltaLat = lat2 - lat1;
            const deltaLng = toRadians(destination.lng - origin.lng);

            const a = Math.sin(deltaLat / 2) ** 2
                + Math.cos(lat1) * Math.cos(lat2) * Math.sin(deltaLng / 2) ** 2;

            return toDegrees(2 * Math.asin(Math.min(1, Math.sqrt(a))));
        }

        /**
         * Rute sebagai kurva Bézier kuadratik. Titik kontrol berada di tengah
         * rute lalu digeser ke utara sebanding jarak, sehingga lintasan
         * melengkung ke atas seperti arc 3D di atas peta.
         */
        function bezierRoute(origin, destination, steps) {
            const distance = angularDistanceDegrees(origin, destination);
            const lift = Math.min(distance * 0.28, 6);

            const control = {
                lat: (origin.lat + destination.lat) / 2 + lift,
                lng: (origin.lng + destination.lng) / 2,
            };

            const points = [];

            for (let index = 0; index <= steps; index += 1) {
                points.push(bezierPoint(origin, control, destination, index / steps));
            }

            return { points, origin, control, destination };
        }

        function bezierPoint(origin, control, destination, t) {
            const rest = 1 - t;

            return [
                rest * rest * origin.lat + 2 * rest * t * control.lat + t * t * destination.lat,
                rest * rest * origin.lng + 2 * rest * t * control.lng + t * t * destination.lng,
            ];
        }

        /**
         * Arah ikon pesawat: tangen kurva Bézier, bukan garis lurus asal-tujuan.
         */
        function bezierBearing(origin, control, destination, t) {
            const rest = 1 - t;
            const deltaLat = 2 * rest * (control.lat - origin.lat) + 2 * t * (destination.lat - control.lat);
            const deltaLng = 2 * rest * (control.lng - origin.lng) + 2 * t * (destination.lng - control.lng);

            if (Math.abs(deltaLat) < 1e-9 && Math.abs(deltaLng) < 1e-9) {
                return 0;
            }

            const [lat] = bezierPoint(origin, control, destination, t);
            const bearing = toDegrees(Math.atan2(deltaLng * Math.cos(toRadians(lat)), deltaLat));

            return (bearing + 360) % 360;
        }

        function routeKey(flight) {
            return `${flight.origin_code}-${flight.destination_code}`;
        }

        /**
         * Geometri kurva per rute (cache), supaya garis dan ikon pesawat selalu
         * memakai kurva yang sama.
         */
        function geometryFor(flight) {
            const key = routeKey(flight);

            if (routeGeometry.has(key)) {
                return routeGeometry.get(key);
            }

            const origin = airportCoords[flight.origin_code];
            const destination = airportCoords[flight.destination_code];

            if (! origin || ! destination) {
                return null;
            }

            const geometry = bezierRoute(origin, destination, 56);
            routeGeometry.set(key, geometry);

            return geometry;
        }

        /**
         * Posisi pesawat di sepanjang kurva + bearing tangen. Jitter diterapkan
         * untuk pesawat yang masih di bandara asal agar ikon tidak menumpuk.
         */
        function displayPosition(flight) {
            const geometry = geometryFor(flight);

            if (! geometry) {
                return { lat: flight.lat, lng: flight.lng, bearing: flight.bearing };
            }

            const t = Math.min(1, Math.max(0, (flight.progress || 0) / 100));
            const [lat, lng] = bezierPoint(geometry.origin, geometry.control, geometry.destination, t);
            const jitter = jitters.get(flight.id);

            return {
                lat: jitter ? jitter.lat : lat,
                lng: jitter ? jitter.lng : lng,
                bearing: bezierBearing(geometry.origin, geometry.control, geometry.destination, t),
            };
        }

        /**
         * Sebar ikon pesawat yang masih di bandara asal yang sama secara
         * melingkar. Offset dijaga tetap ~24 px di layar (bukan derajat tetap),
         * karena 0.12° hanya ~1 px pada zoom Indonesia dan ikon tetap menumpuk.
         * Dihitung ulang setiap zoom supaya jarak antar ikon konsisten.
         */
        function computeJitters(flights) {
            const groups = new Map();

            flights.forEach((flight) => {
                if (flight.phase === 'airborne') {
                    return;
                }

                const bucket = groups.get(flight.origin_code) || [];
                bucket.push(flight);
                groups.set(flight.origin_code, bucket);
            });

            const zoom = map.getZoom();
            const next = new Map();

            groups.forEach((bucket, code) => {
                const origin = airportCoords[code];

                if (! origin || bucket.length < 2) {
                    return;
                }

                const anchor = map.project([origin.lat, origin.lng], zoom);

                bucket.forEach((flight, index) => {
                    const angle = (2 * Math.PI * index) / bucket.length - Math.PI / 2;
                    const shifted = anchor.add(L.point(
                        Math.cos(angle) * JITTER_RADIUS_PX,
                        Math.sin(angle) * JITTER_RADIUS_PX
                    ));
                    const latlng = map.unproject(shifted, zoom);

                    next.set(flight.id, { lat: latlng.lat, lng: latlng.lng });
                });
            });

            jitters = next;
        }

        /* ---------- Rute lengkung ---------- */
        function syncRoutes(flights) {
            const liveKeys = new Set();

            routes.forEach((route) => { route.flightIds.clear(); });

            flights.forEach((flight) => {
                const geometry = geometryFor(flight);

                if (! geometry) {
                    return;
                }

                const key = routeKey(flight);
                liveKeys.add(key);

                let route = routes.get(key);

                if (! route) {
                    const shadow = L.polyline(geometry.points, {
                        color: '#0f172a',
                        weight: 4.5,
                        opacity: COLORS[theme].shadowOpacity,
                        interactive: false,
                        className: 'radar-arc-shadow',
                    }).addTo(map);

                    const line = L.polyline(geometry.points, {
                        color: COLORS[theme].inactive,
                        weight: 1.6,
                        opacity: COLORS[theme].idleOpacity,
                        dashArray: '5 8',
                        interactive: false,
                        className: 'radar-arc',
                    }).addTo(map);

                    const flow = L.polyline(geometry.points, {
                        color: COLORS[theme].active,
                        weight: 3.2,
                        opacity: 0,
                        dashArray: '7 14',
                        interactive: false,
                        className: 'radar-arc-flow',
                    }).addTo(map);

                    route = { shadow, line, flow, flightIds: new Set() };
                    routes.set(key, route);
                }

                route.flightIds.add(flight.id);
            });

            routes.forEach((route, key) => {
                if (liveKeys.has(key)) {
                    return;
                }

                map.removeLayer(route.shadow);
                map.removeLayer(route.line);
                map.removeLayer(route.flow);
                routes.delete(key);
                routeGeometry.delete(key);
            });
        }

        function paintRoutes() {
            const activeId = hoveredId !== null ? hoveredId : selectedId;

            routes.forEach((route) => {
                const isActive = activeId !== null && route.flightIds.has(activeId);

                route.shadow.setStyle({
                    opacity: isActive ? COLORS[theme].shadowOpacity * 1.8 : COLORS[theme].shadowOpacity,
                });

                route.line.setStyle(isActive
                    ? { color: COLORS[theme].active, weight: 3.2, opacity: 1, dashArray: null }
                    : { color: COLORS[theme].inactive, weight: 1.6, opacity: COLORS[theme].idleOpacity, dashArray: '5 8' });

                route.flow.setStyle({
                    color: COLORS[theme].active,
                    opacity: isActive ? 1 : 0,
                    dashArray: '7 14',
                });

                if (isActive) {
                    route.shadow.bringToFront();
                    route.line.bringToFront();
                    route.flow.bringToFront();
                }
            });
        }

        /* ---------- Pandangan awal ---------- */
        function networkBounds() {
            const bounds = L.latLngBounds([]);

            Object.values(airportCoords).forEach((coordinate) => {
                bounds.extend([coordinate.lat, coordinate.lng]);
            });

            routeGeometry.forEach((geometry) => {
                geometry.points.forEach((point) => bounds.extend(point));
            });

            return bounds;
        }

        function fitNetwork(animate) {
            const bounds = networkBounds();

            if (! bounds.isValid()) {
                map.setView([center.lat, center.lng], center.zoom);

                return;
            }

            const options = { padding: [36, 36], maxZoom: 6 };

            if (animate && ! reduceMotion) {
                map.flyToBounds(bounds, { ...options, duration: 0.9 });
            } else {
                map.fitBounds(bounds, options);
            }
        }

        /* ---------- Titik bandara ---------- */
        function syncAirports(flights) {
            const codes = new Set();

            flights.forEach((flight) => {
                codes.add(flight.origin_code);
                codes.add(flight.destination_code);
            });

            airportDots.forEach((dot, code) => {
                if (codes.has(code)) {
                    return;
                }

                map.removeLayer(dot);
                airportDots.delete(code);
            });

            codes.forEach((code) => {
                const coordinate = airportCoords[code];

                if (! coordinate || airportDots.has(code)) {
                    return;
                }

                const dot = L.circleMarker([coordinate.lat, coordinate.lng], {
                    radius: 3,
                    color: COLORS[theme].airport,
                    weight: 1.5,
                    fillColor: '#ffffff',
                    fillOpacity: 0.9,
                    interactive: false,
                    className: 'radar-airport',
                }).addTo(map);

                airportDots.set(code, dot);
            });
        }

        function clearRouteLabels() {
            routeLabels.forEach((marker) => map.removeLayer(marker));
            routeLabels.length = 0;
        }

        function showRouteLabels(flight) {
            clearRouteLabels();

            [[flight.origin_code, flight.origin_city], [flight.destination_code, flight.destination_city]]
                .forEach(([code, city]) => {
                    const coordinate = airportCoords[code];

                    if (! coordinate) {
                        return;
                    }

                    const marker = L.circleMarker([coordinate.lat, coordinate.lng], {
                        radius: 4.5,
                        color: COLORS[theme].active,
                        weight: 2,
                        fillColor: '#ffffff',
                        fillOpacity: 1,
                        interactive: false,
                    }).addTo(map);

                    marker
                        .bindTooltip(code + (city ? ' · ' + city : ''), {
                            permanent: true,
                            direction: 'top',
                            offset: [0, -8],
                            className: 'radar-airport-tip',
                        })
                        .openTooltip();

                    routeLabels.push(marker);
                });
        }

        /* ---------- Ikon pesawat ---------- */
        const PLANE_SVG = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">'
            + '<path d="M12 2.2c.7 0 1.2.6 1.2 1.3v5.1l7.6 4.4c.3.2.5.5.5.9v1.4l-8.1-2.3v4.6l2.4 1.8c.1.1.2.2.2.4V21l-3.8-1.1L8.2 21v-1.2c0-.2.1-.3.2-.4l2.4-1.8v-4.6L2.7 15.3v-1.4c0-.4.2-.7.5-.9l7.6-4.4V3.5c0-.7.5-1.3 1.2-1.3z"/>'
            + '</svg>';

        function planeIcon(flight, bearing) {
            const airborne = flight.phase === 'airborne';

            return L.divIcon({
                className: 'radar-plane-icon',
                html: `<div class="radar-plane ${airborne ? 'is-airborne' : 'is-ground'}" style="--bearing: ${bearing}deg">`
                    + '<span class="radar-plane-pulse"></span>'
                    + `<span class="radar-plane-glyph">${PLANE_SVG}</span>`
                    + '</div>',
                iconSize: [36, 36],
                iconAnchor: [18, 18],
                popupAnchor: [0, -14],
            });
        }

        function updatePlaneElement(entry, flight, bearing) {
            const el = entry.marker.getElement();

            if (! el) {
                return;
            }

            const plane = el.querySelector('.radar-plane');

            if (! plane) {
                return;
            }

            // Normalisasi putaran agar pesawat tidak berputar jauh saat
            // bearing berubah dari 350° ke 10°.
            if (typeof entry.bearing === 'number') {
                const delta = ((bearing - entry.bearing + 540) % 360) - 180;
                bearing = entry.bearing + delta;
            }
            entry.bearing = bearing;

            plane.style.setProperty('--bearing', bearing + 'deg');
            plane.classList.toggle('is-airborne', flight.phase === 'airborne');
            plane.classList.toggle('is-ground', flight.phase !== 'airborne');
            plane.classList.toggle('is-selected', flight.id === selectedId);
        }

        /* ---------- Popup ---------- */
        function popupContent(flight) {
            const status = flight.phase === 'airborne' ? 'Di udara' : 'Siap berangkat';
            const statusClass = flight.phase === 'airborne' ? 'is-air' : 'is-ground';
            const delay = flight.delay_minutes > 0
                ? `<p class="radar-pop-note">Delay ${flight.delay_minutes} menit${flight.delay_reason ? ' · ' + escapeHtml(flight.delay_reason) : ''}</p>`
                : '';

            return `
                <div class="radar-pop">
                    <div class="radar-pop-head">
                        <span class="radar-pop-code">${escapeHtml(flight.flight_number)}</span>
                        <span class="radar-pop-status ${statusClass}">${status}</span>
                    </div>
                    <p class="radar-pop-airline">${escapeHtml(flight.airline || '—')}</p>
                    <div class="radar-pop-route">
                        <span>${escapeHtml(flight.origin_code)}</span>
                        <span class="radar-pop-dash"></span>
                        <span>${escapeHtml(flight.destination_code)}</span>
                    </div>
                    <p class="radar-pop-cities">${escapeHtml(flight.origin_city || '')} &rarr; ${escapeHtml(flight.destination_city || '')}</p>
                    <p class="radar-pop-times">
                        ${escapeHtml(flight.departure_time)} ${escapeHtml(flight.departure_zone || '')}
                        &rarr;
                        ${escapeHtml(flight.arrival_time)} ${escapeHtml(flight.arrival_zone || '')}
                    </p>
                    <div class="radar-pop-progress"><span style="width: ${flight.progress}%"></span></div>
                    <p class="radar-pop-meta">Progres ${flight.progress}% &middot; ${flight.altitude} km</p>
                    ${delay}
                    <button type="button" class="radar-pop-action" data-popup-focus="${flight.id}">Fokus rute ini</button>
                </div>`;
        }

        /* ---------- Marker pesawat + animasi posisi ---------- */
        function syncMarkers(flights) {
            const active = new Set();

            flights.forEach((flight) => {
                active.add(flight.id);

                const display = displayPosition(flight);
                const position = [display.lat, display.lng];
                let entry = markers.get(flight.id);

                if (! entry) {
                    const marker = L.marker(position, {
                        icon: planeIcon(flight, display.bearing),
                        riseOnHover: true,
                        keyboard: false,
                    })
                        .addTo(map)
                        .bindPopup(() => popupContent(entry.data || flight), {
                            className: 'radar-popup',
                            closeButton: true,
                            offset: [0, -6],
                            maxWidth: 280,
                        });

                    marker.on('click', () => selectFlight(flight.id, { openPopup: false }));

                    entry = {
                        marker,
                        current: { lat: display.lat, lng: display.lng },
                        from: null,
                        target: null,
                        startedAt: 0,
                        bearing: display.bearing,
                        data: flight,
                    };

                    markers.set(flight.id, entry);

                    return;
                }

                entry.from = { lat: entry.current.lat, lng: entry.current.lng };
                entry.target = { lat: display.lat, lng: display.lng };
                entry.startedAt = performance.now();
                entry.data = flight;

                updatePlaneElement(entry, flight, display.bearing);
                entry.marker.setPopupContent(popupContent(flight));
            });

            markers.forEach((entry, id) => {
                if (active.has(id)) {
                    return;
                }

                map.removeLayer(entry.marker);
                markers.delete(id);
            });
        }

        /**
         * Setelah zoom berubah, jitter (yang dihitung dalam piksel) berubah,
         * jadi semua marker digeser halus ke posisi barunya.
         */
        function repositionMarkers() {
            markers.forEach((entry) => {
                if (! entry.data) {
                    return;
                }

                const display = displayPosition(entry.data);

                entry.from = { lat: entry.current.lat, lng: entry.current.lng };
                entry.target = { lat: display.lat, lng: display.lng };
                entry.startedAt = performance.now();

                updatePlaneElement(entry, entry.data, display.bearing);
            });
        }

        function animateMarkers(now) {
            markers.forEach((entry) => {
                if (! entry.target) {
                    return;
                }

                const raw = MOVE_MS === 0
                    ? 1
                    : Math.min(1, (now - entry.startedAt) / MOVE_MS);
                const eased = raw < 0.5
                    ? 2 * raw * raw
                    : 1 - Math.pow(-2 * raw + 2, 2) / 2;

                const lat = entry.from.lat + (entry.target.lat - entry.from.lat) * eased;
                const lng = entry.from.lng + (entry.target.lng - entry.from.lng) * eased;

                entry.current = { lat, lng };
                entry.marker.setLatLng([lat, lng]);

                if (raw >= 1) {
                    entry.target = null;
                    entry.from = null;
                }
            });

            requestAnimationFrame(animateMarkers);
        }

        requestAnimationFrame(animateMarkers);

        /* ---------- Daftar penerbangan ---------- */
        function statusBadgeClass(phase) {
            return phase === 'airborne'
                ? 'bg-sky-100 text-sky-700'
                : 'bg-slate-100 text-slate-600';
        }

        function renderList(flights) {
            const scrollTop = listEl.scrollTop;

            if (! flights.length) {
                listEl.innerHTML = `
                    <div class="flex flex-col items-center gap-2 p-8 text-center">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M9 3.6v16.8M15 3.6v16.8"/>
                            </svg>
                        </span>
                        <p class="text-sm font-semibold text-slate-600">Belum ada penerbangan aktif</p>
                        <p class="text-[11px] text-slate-400">Peta akan terisi saat ada penerbangan yang berangkat dalam 3 jam ke depan.</p>
                    </div>`;
                return;
            }

            listEl.innerHTML = flights.map((flight) => {
                const airborne = flight.phase === 'airborne';
                const delay = flight.delay_minutes > 0
                    ? `<span class="rounded-full bg-amber-100 px-1.5 py-0.5 text-[9px] font-bold text-amber-700">+${flight.delay_minutes}m</span>`
                    : '';

                return `
                    <button type="button"
                            class="radar-card group w-full px-4 py-3.5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-sky-500"
                            data-flight-id="${flight.id}"
                            aria-pressed="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg ${airborne ? 'bg-sky-50 text-sky-600' : 'bg-slate-100 text-slate-400'}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2.2c.7 0 1.2.6 1.2 1.3v5.1l7.6 4.4c.3.2.5.5.5.9v1.4l-8.1-2.3v4.6l2.4 1.8c.1.1.2.2.2.4V21l-3.8-1.1L8.2 21v-1.2c0-.2.1-.3.2-.4l2.4-1.8v-4.6L2.7 15.3v-1.4c0-.4.2-.7.5-.9l7.6-4.4V3.5c0-.7.5-1.3 1.2-1.3z"/>
                                    </svg>
                                </span>
                                <span class="radar-card-code truncate font-mono text-sm font-extrabold text-slate-900">${escapeHtml(flight.flight_number)}</span>
                                ${delay}
                            </div>
                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold ${statusBadgeClass(flight.phase)}">
                                ${airborne ? 'Di udara' : 'Siap berangkat'}
                            </span>
                        </div>

                        <div class="mt-2.5 flex items-center gap-2">
                            <span class="font-mono text-[11px] font-bold text-slate-800">${escapeHtml(flight.origin_code)}</span>
                            <span class="h-0 flex-1 border-t border-dashed border-slate-300"></span>
                            <span class="font-mono text-[11px] font-bold text-slate-800">${escapeHtml(flight.destination_code)}</span>
                            <span class="ml-1 shrink-0 font-mono text-[10px] font-semibold text-sky-600">${flight.progress}%</span>
                        </div>

                        <div class="radar-progress mt-1.5"><span style="width: ${flight.progress}%"></span></div>

                        <div class="mt-2 flex items-center justify-between gap-2 text-[10px] text-slate-500">
                            <span class="truncate">${escapeHtml(flight.airline || '—')}</span>
                            <span class="shrink-0 font-medium text-slate-600">
                                ${escapeHtml(flight.departure_time)} ${escapeHtml(flight.departure_zone || '')}
                                &rarr;
                                ${escapeHtml(flight.arrival_time)} ${escapeHtml(flight.arrival_zone || '')}
                            </span>
                        </div>

                        <div class="mt-1 flex items-center justify-between gap-2 text-[10px] text-slate-400">
                            <span class="truncate">${escapeHtml(flight.origin_city || '')} &rarr; ${escapeHtml(flight.destination_city || '')}</span>
                            <span class="shrink-0">${flight.altitude} km</span>
                        </div>
                    </button>`;
            }).join('');

            listEl.scrollTop = scrollTop;
            paintSelection();
        }

        function paintSelection() {
            listEl.querySelectorAll('[data-flight-id]').forEach((card) => {
                const isSelected = Number(card.dataset.flightId) === selectedId;
                card.classList.toggle('is-selected', isSelected);
                card.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });

            markers.forEach((entry) => {
                const plane = entry.marker.getElement()
                    ? entry.marker.getElement().querySelector('.radar-plane')
                    : null;

                if (plane) {
                    plane.classList.toggle('is-selected', entry.data && entry.data.id === selectedId);
                }
            });
        }

        /* ---------- Interaksi ---------- */
        function selectFlight(id, options = {}) {
            const entry = markers.get(id);
            const flight = entry && entry.data ? entry.data : flightsById.get(id);

            if (! flight) {
                return;
            }

            selectedId = id;
            hoveredId = null;

            paintSelection();
            paintRoutes();
            showRouteLabels(flight);

            const zoom = Math.max(map.getZoom(), 6);
            const display = displayPosition(flight);
            const position = entry ? [entry.current.lat, entry.current.lng] : [display.lat, display.lng];

            if (options.fly !== false) {
                if (reduceMotion) {
                    map.setView(position, zoom);
                } else {
                    map.flyTo(position, zoom, { duration: 0.9 });
                }
            }

            if (entry && options.openPopup !== false) {
                entry.marker.openPopup();
            }

            if (window.innerWidth < 1024) {
                document.getElementById('map').scrollIntoView({
                    behavior: reduceMotion ? 'auto' : 'smooth',
                    block: 'center',
                });
            }
        }

        function clearSelection() {
            selectedId = null;
            hoveredId = null;
            clearRouteLabels();
            paintSelection();
            paintRoutes();
        }

        listEl.addEventListener('click', (event) => {
            const card = event.target.closest('[data-flight-id]');

            if (! card) {
                return;
            }

            selectFlight(Number(card.dataset.flightId));
        });

        listEl.addEventListener('mouseover', (event) => {
            const card = event.target.closest('[data-flight-id]');

            if (! card) {
                return;
            }

            const id = Number(card.dataset.flightId);

            if (hoveredId !== id) {
                hoveredId = id;
                paintRoutes();
            }
        });

        listEl.addEventListener('mouseout', (event) => {
            const next = event.relatedTarget;

            if (next && next.closest && next.closest('[data-flight-id]')) {
                return;
            }

            hoveredId = null;
            paintRoutes();
        });

        listEl.addEventListener('focusin', (event) => {
            const card = event.target.closest('[data-flight-id]');

            if (card) {
                hoveredId = Number(card.dataset.flightId);
                paintRoutes();
            }
        });

        listEl.addEventListener('focusout', () => {
            hoveredId = null;
            paintRoutes();
        });

        document.getElementById('map').addEventListener('click', (event) => {
            const action = event.target.closest('[data-popup-focus]');

            if (action) {
                selectFlight(Number(action.dataset.popupFocus), { fly: true });
            }
        });

        map.on('click', () => clearSelection());

        map.on('zoomend', () => {
            zoomEl.textContent = 'Zoom ' + map.getZoom();

            // Jitter dihitung dalam piksel, jadi ikut dihitung ulang saat zoom.
            computeJitters(Array.from(flightsById.values()));
            repositionMarkers();
        });

        /* ---------- Tema ---------- */
        function setTheme(nextTheme) {
            theme = nextTheme === 'dark' ? 'dark' : 'light';

            try {
                localStorage.setItem(THEME_KEY, theme);
            } catch (error) {
                // Mode privat: tema tetap berfungsi, hanya tidak diingat.
            }

            applyTiles(theme);
            paintRoutes();

            airportDots.forEach((dot) => dot.setStyle({ color: COLORS[theme].airport }));

            markers.forEach((entry) => {
                if (entry.data) {
                    entry.marker.setPopupContent(popupContent(entry.data));
                }
            });

            if (selectedId !== null) {
                const flight = flightsById.get(selectedId);

                if (flight) {
                    showRouteLabels(flight);
                }
            }
        }

        window.liveRadar = {
            setTheme,
            resetView() {
                clearSelection();
                fitNetwork(true);
            },
        };

        /* ---------- Polling ---------- */
        function markStatusError() {
            statusText.textContent = 'Gagal memuat data';
            statusEl.classList.add('is-error');
        }

        function markStatusLive() {
            statusText.textContent = 'Data langsung';
            statusEl.classList.remove('is-error');
        }

        async function refresh() {
            try {
                const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });

                if (! response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const data = await response.json();
                const flights = data.flights || [];

                flightsById = new Map(flights.map((flight) => [flight.id, flight]));
                computeJitters(flights);

                syncAirports(flights);
                syncRoutes(flights);
                syncMarkers(flights);
                renderList(flights);
                paintRoutes();

                if (! initialFitDone) {
                    initialFitDone = true;
                    fitNetwork(false);
                }

                countEl.textContent = data.count + ' penerbangan';
                liveCountEl.textContent = String(
                    flights.filter((flight) => flight.phase === 'airborne').length
                );

                markStatusLive();
                updatedEl.textContent = 'Diperbarui ' + new Date(data.generated_at).toLocaleTimeString('id-ID');
            } catch (error) {
                markStatusError();
            }
        }

        refresh();
        setInterval(refresh, pollSeconds * 1000);
    })();
</script>
@endpush
