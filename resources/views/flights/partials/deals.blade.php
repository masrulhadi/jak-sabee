@php
    // Angka di bawah ini mengikuti data nyata FlightSeeder dan dijaga oleh
    // HomeHighlightsTest: harga = tarif terendah pada rute, durasi = durasi
    // penerbangan tercepat, jumlah = jadwal & maskapai yang benar-benar ada.
    $deals = [
        [
            'origin' => 'CGK',
            'destination' => 'DPS',
            'title' => 'Jakarta → Bali',
            'airports' => 'Soekarno-Hatta ke I Gusti Ngurah Rai',
            'price' => 980000,
            'duration' => '1j 50m',
            'schedules' => 2,
            'airlines' => 2,
            'carrier' => 'Indonesia AirAsia · QZ-752',
            'badge' => 'Favorit wisata',
            'image' => 'hero-bali.webp',
            'alt' => 'Pemandangan destinasi wisata Bali',
        ],
        [
            'origin' => 'BTJ',
            'destination' => 'CGK',
            'title' => 'Banda Aceh → Jakarta',
            'airports' => 'Sultan Iskandar Muda ke Soekarno-Hatta',
            'price' => 1490000,
            'duration' => '2j 50m',
            'schedules' => 2,
            'airlines' => 2,
            'carrier' => 'Batik Air · ID-6891',
            'badge' => 'Rute unggulan',
            'image' => 'hero-banda-aceh.webp',
            'alt' => 'Pemandangan destinasi wisata Banda Aceh',
        ],
        [
            'origin' => 'CGK',
            'destination' => 'YIA',
            'title' => 'Jakarta → Yogyakarta',
            'airports' => 'Soekarno-Hatta ke Yogyakarta International',
            'price' => 880000,
            'duration' => '1j 15m',
            'schedules' => 2,
            'airlines' => 2,
            'carrier' => 'Citilink · QG-812',
            'badge' => 'Hemat minggu ini',
            'image' => 'hero-jogja.webp',
            'alt' => 'Pemandangan destinasi wisata Yogyakarta',
        ],
    ];
@endphp

<section class="mt-16">
    <div class="mx-auto mb-8 max-w-xl text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Tarif terbaik hari ini</p>
        <h2 class="mt-1.5 text-2xl font-extrabold text-slate-950 sm:text-3xl">Penawaran Eksklusif Jak Sabee</h2>
        <p class="mt-1.5 text-sm text-slate-500">Harga terendah yang tersedia untuk rute terpopuler, sudah termasuk pajak.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($deals as $deal)
            <article class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl">
                <div class="relative h-44 overflow-hidden bg-slate-100">
                    <img src="{{ asset('images/destinations/'.$deal['image']) }}"
                         alt="{{ $deal['alt'] }}" width="480" height="320" loading="lazy" decoding="async"
                         class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105">
                    <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-slate-800 shadow-sm">{{ $deal['badge'] }}</span>
                    <span class="absolute right-3 top-3 rounded-full bg-slate-950/85 px-2.5 py-1 text-[11px] font-bold tracking-wide text-white">
                        {{ $deal['origin'] }} → {{ $deal['destination'] }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $deal['title'] }}</h3>
                    <p class="mt-1 text-xs text-slate-500">{{ $deal['airports'] }}</p>

                    <dl class="mt-4 grid grid-cols-3 gap-2 rounded-2xl bg-slate-50 px-3 py-2.5 text-center">
                        <div>
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Durasi</dt>
                            <dd class="text-xs font-bold text-slate-900">{{ $deal['duration'] }}</dd>
                        </div>
                        <div class="border-x border-slate-200/70">
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Jadwal</dt>
                            <dd class="text-xs font-bold text-slate-900">{{ $deal['schedules'] }} penerbangan</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Maskapai</dt>
                            <dd class="text-xs font-bold text-slate-900">{{ $deal['airlines'] }} pilihan</dd>
                        </div>
                    </dl>

                    <div class="mt-auto flex items-end justify-between gap-3 border-t border-slate-100 pt-4">
                        <div>
                            <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Mulai dari</span>
                            <p class="text-xl font-extrabold tracking-tight text-slate-950">Rp {{ number_format($deal['price'], 0, ',', '.') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $deal['carrier'] }}</p>
                        </div>
                        <a href="{{ $searchUrl($deal['destination']) }}"
                           @click.prevent="pick('{{ $deal['destination'] }}', '{{ $deal['origin'] }}')"
                           class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-950 hover:bg-slate-950 hover:text-white hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2 active:translate-y-0 active:scale-95">
                            Pesan Sekarang
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>