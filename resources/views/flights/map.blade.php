@extends('layouts.public')

@section('title', 'Peta Live Keberangkatan — Jak Sabee.com')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-sky-600">Flight Radar</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">Peta Live Keberangkatan</h1>
            <p class="text-sm text-slate-500 mt-1">
                Posisi pesawat dihitung dari jadwal,delay, dan koordinat bandara. Data disegarkan otomatis setiap
                {{ $pollSeconds }} detik.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span id="map-status" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span id="map-status-text">Memuat data…</span>
            </span>
            <span id="map-updated" class="text-xs text-slate-400"></span>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div id="map" class="h-[420px] sm:h-[520px] w-full"></div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Penerbangan Aktif</h2>
                <span id="flight-count" class="text-xs text-slate-500">0 penerbangan</span>
            </div>
            <div id="flight-list" class="divide-y divide-slate-100 overflow-y-auto max-h-[420px] sm:max-h-[520px]">
                <p class="p-6 text-sm text-slate-400 text-center">Memuat penerbangan…</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3 text-xs text-slate-500">
        <div class="bg-white rounded-2xl border border-slate-100 p-4">
            <p class="font-semibold text-slate-700">Pesawat di udara</p>
            <p class="mt-1">Tanda biru = sedang terbang, ketinggian mengikuti kurva ascent–descent.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-4">
            <p class="font-semibold text-slate-700">Di-landed asal</p>
            <p class="mt-1">Tanda abu-abu = menunggu keberangkatan dalam 3 jam ke depan.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-4">
            <p class="font-semibold text-slate-700">Catatan</p>
            <p class="mt-1">Peta ini simulasi posisi berdasarkan jadwal resmi — bukan data ADS-B sungguhan.</p>
        </div>
    </div>
@endsection

@push('scripts')
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}">
<style>
    /* Ikon pesawat pada peta: ditampilkan SVG-like glyph yang diputar sesuai arah. */
    .live-plane-icon { background: transparent; border: 0; }
    .live-plane {
        display: inline-block;
        font-size: 22px;
        line-height: 28px;
        transition: transform 0.6s ease;
    }
    .live-plane.is-active { color: #0ea5e9; text-shadow: 0 1px 3px rgba(15, 23, 42, 0.35); }
    .live-plane.is-waiting { color: #94a3b8; }
</style>
<script src="{{ asset('js/leaflet.js') }}"></script>
<script>
    (function () {
        const center = @json($center);
        const pollSeconds = @json($pollSeconds);
        const endpoint = @json(route('flights.live'));

        const map = L.map('map', { scrollWheelZoom: true }).setView([center.lat, center.lng], center.zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap',
        }).addTo(map);

        const markers = new Map();

        // Ikon pesawat: SVG inline yang diputar sesuai arah terbang.
        const planeIcon = (bearing, active) => L.divIcon({
            className: 'live-plane-icon',
            html: `<span class="live-plane ${active ? 'is-active' : 'is-waiting'}" style="transform: rotate(${bearing}deg)">&#9992;</span>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        });

        const listEl = document.getElementById('flight-list');
        const countEl = document.getElementById('flight-count');
        const statusText = document.getElementById('map-status-text');
        const updatedEl = document.getElementById('map-updated');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value === null || value === undefined ? '' : String(value);
            return div.innerHTML;
        }

        function renderList(flights) {
            if (!flights.length) {
                listEl.innerHTML = '<p class="p-6 text-sm text-slate-400 text-center">Belum ada penerbangan yang sedang berlangsung di peta.</p>';
                return;
            }

            listEl.innerHTML = flights.map(f => {
                const statusBadge = f.phase === 'airborne'
                    ? 'bg-sky-100 text-sky-700'
                    : 'bg-slate-100 text-slate-600';

                const delayBadge = f.delay_minutes > 0
                    ? `<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[11px] font-semibold">Delay ${f.delay_minutes} menit</span>`
                    : '';

                return `
                    <button type="button" class="w-full text-left px-4 py-3 hover:bg-slate-50 transition-colors" data-flight-id="${f.id}" data-lat="${f.lat}" data-lng="${f.lng}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-slate-900">${escapeHtml(f.flight_number)}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium ${statusBadge}">${f.phase === 'airborne' ? 'Di udara' : 'Siap berangkat'}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            ${escapeHtml(f.origin_code)} &rarr; ${escapeHtml(f.destination_code)}
                            &middot; ${escapeHtml(f.departure_time)} ${escapeHtml(f.departure_zone || '')}
                        </p>
                        <div class="flex items-center gap-2 mt-1.5 text-[11px] text-slate-500">
                            <span>${escapeHtml(f.airline || '')}</span>
                            <span>&middot; ${f.progress}%</span>
                            ${f.altitude ? `<span>&middot; ${f.altitude} km</span>` : ''}
                            ${delayBadge}
                        </div>
                    </button>`;
            }).join('');
        }

        function updateMarkers(flights) {
            const active = new Set();

            flights.forEach(f => {
                active.add(f.id);
                const position = [f.lat, f.lng];

                let marker = markers.get(f.id);
                if (!marker) {
                    marker = L.marker(position, { icon: planeIcon(f.bearing, f.phase === 'airborne') })
                        .addTo(map)
                        .bindPopup(popupContent(f));
                    markers.set(f.id, marker);
                } else {
                    marker.setLatLng(position);
                    marker.setIcon(planeIcon(f.bearing, f.phase === 'airborne'));
                    marker.setPopupContent(popupContent(f));
                }
            });

            // Pesawat yang sudah mendarat / tidak aktif dibuang dari peta.
            markers.forEach((marker, id) => {
                if (!active.has(id)) {
                    map.removeLayer(marker);
                    markers.delete(id);
                }
            });
        }

        function popupContent(f) {
            const delay = f.delay_minutes > 0
                ? `<br><strong>Delay:</strong> ${f.delay_minutes} menit${f.delay_reason ? ' (' + escapeHtml(f.delay_reason) + ')' : ''}`
                : '';

            return `
                <div style="min-width: 180px">
                    <strong style="font-family: monospace">${escapeHtml(f.flight_number)}</strong><br>
                    ${escapeHtml(f.airline || '')}<br>
                    ${escapeHtml(f.origin_code)} &rarr; ${escapeHtml(f.destination_code)}<br>
                    <span style="color:#64748b">${escapeHtml(f.departure_time)} &rarr; ${escapeHtml(f.arrival_time)}</span><br>
                    <span style="color:#64748b">Progres ${f.progress}% &middot; ${f.altitude} km</span>
                    ${delay}
                </div>`;
        }

        async function refresh() {
            try {
                const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error('HTTP ' + response.status);

                const data = await response.json();
                updateMarkers(data.flights || []);
                renderList(data.flights || []);

                countEl.textContent = data.count + ' penerbangan';
                statusText.textContent = 'Data langsung';
                updatedEl.textContent = 'Diperbarui ' + new Date(data.generated_at).toLocaleTimeString('id-ID');
            } catch (error) {
                statusText.textContent = 'Gagal memuat data';
                statusText.parentElement.classList.add('bg-rose-100', 'text-rose-700');
                statusText.parentElement.classList.remove('bg-emerald-100', 'text-emerald-700');
            }
        }

        // Klik item daftar untuk memfokuskan peta ke pesawat tersebut.
        listEl.addEventListener('click', (event) => {
            const button = event.target.closest('[data-flight-id]');
            if (!button) return;
            map.flyTo([parseFloat(button.dataset.lat), parseFloat(button.dataset.lng)], Math.max(map.getZoom(), 7), { duration: 0.8 });
        });

        refresh();
        setInterval(refresh, pollSeconds * 1000);
    })();
</script>
@endpush
