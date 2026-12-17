@php
    // Rute + tarif terendah dari FlightSeeder. Dijaga oleh HomeHighlightsTest
    // agar kartu tidak pernah menampilkan harga fiktif.
    $destinations = [
        [
            'code' => 'LBJ',
            'city' => 'Labuan Bajo',
            'origin' => 'CGK',
            'price' => 1650000,
            'duration' => '2j 20m',
            'airlines' => 1,
            'schedules' => 1,
            'image' => 'hero-labuan-bajo.webp',
            'alt' => 'Pemandangan destinasi wisata Labuan Bajo',
        ],
        [
            'code' => 'SOQ',
            'city' => 'Sorong',
            'origin' => 'CGK',
            'price' => 2580000,
            'duration' => '3j 40m',
            'airlines' => 1,
            'schedules' => 1,
            'image' => 'hero-sorong.webp',
            'alt' => 'Pemandangan destinasi wisata Sorong dan Raja Ampat',
        ],
        [
            'code' => 'BTJ',
            'city' => 'Banda Aceh',
            'origin' => 'CGK',
            'price' => 1720000,
            'duration' => '2j 50m',
            'airlines' => 2,
            'schedules' => 2,
            'image' => 'hero-banda-aceh.webp',
            'alt' => 'Pemandangan destinasi wisata Banda Aceh',
        ],
        [
            'code' => 'SUB',
            'city' => 'Surabaya',
            'origin' => 'CGK',
            'price' => 840000,
            'duration' => '1j 35m',
            'airlines' => 1,
            'schedules' => 2,
            'image' => 'hero-surabaya.webp',
            'alt' => 'Pemandangan destinasi wisata Surabaya',
        ],
        [
            'code' => 'KNO',
            'city' => 'Medan',
            'origin' => 'CGK',
            'price' => 1710000,
            'duration' => '2j 35m',
            'airlines' => 1,
            'schedules' => 1,
            'image' => 'hero-medan.webp',
            'alt' => 'Pemandangan destinasi wisata Medan',
        ],
    ];
@endphp

<section class="mt-16">
    <div class="mx-auto mb-8 max-w-xl text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Jelajahi Nusantara</p>
        <h2 class="mt-1.5 text-2xl font-extrabold text-slate-950 sm:text-3xl">Destinasi Populer</h2>
        <p class="mt-1.5 text-sm text-slate-500">Ketuk kartu untuk langsung mengisi tujuan pada form pencarian.</p>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach ($destinations as $destination)
            <a href="{{ $searchUrl($destination['code']) }}"
               @click.prevent="pick('{{ $destination['code'] }}', '{{ $destination['origin'] }}')"
               class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2 active:scale-[0.99] {{ $loop->last ? 'max-sm:col-span-2' : '' }}">
                <div class="relative h-28 overflow-hidden bg-slate-100">
                    <img src="{{ asset('images/destinations/'.$destination['image']) }}"
                         alt="{{ $destination['alt'] }}" width="480" height="320" loading="lazy" decoding="async"
                         class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105">
                    <span class="absolute left-2.5 top-2.5 rounded-md bg-slate-950/80 px-2 py-0.5 text-[10px] font-bold tracking-wide text-white">
                        {{ $destination['origin'] }} → {{ $destination['code'] }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col gap-1 p-3">
                    <div class="flex items-baseline justify-between gap-2">
                        <h3 class="truncate text-sm font-bold text-slate-900">{{ $destination['city'] }}</h3>
                        <span class="shrink-0 text-[10px] font-semibold tracking-wide text-slate-400">{{ $destination['code'] }}</span>
                    </div>
                    <p class="text-[11px] leading-4 text-slate-500">
                        {{ $destination['duration'] }} · {{ $destination['airlines'] }} maskapai
                    </p>
                    <p class="text-[11px] leading-4 text-slate-500">{{ $destination['schedules'] }} jadwal tersedia</p>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-2">
                        <span class="text-xs font-extrabold text-slate-950">Rp {{ number_format($destination['price'], 0, ',', '.') }}</span>
                        <span class="inline-flex items-center gap-0.5 text-[11px] font-semibold text-sky-600">
                            Pilih
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-0.5">→</span>
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>