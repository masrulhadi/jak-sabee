@extends('layouts.public')

@section('title', 'Jak Sabee.com — Terbang ke Kota Berikutnya Tanpa Ribet')

@section('content')
    @php
        $airportList = $airports ?? \App\Models\Airport::orderBy('city')->get(['id', 'code', 'city']);
        $airports = $airportList;
        $airportIdByCode = collect($airportList)->pluck('id', 'code');

        $searchUrl = function (string $code) use ($airportIdByCode): string {
            $id = $airportIdByCode[$code] ?? null;

            return $id ? url()->current().'?destination='.$id.'#search-card' : '#search-card';
        };

        $airportIds = $airportIdByCode
            ->map(fn ($id, $code) => "'".$code."': ".(int) $id)
            ->implode(', ');

        // String kosong (bukan '0') agar state Alpine dianggap belum memilih bandara.
        $selectedOrigin = (int) old('origin', request('origin')) ?: '';
        $selectedDestination = (int) old('destination', request('destination')) ?: '';
    @endphp

    <div x-data="{
            origin: '{{ $selectedOrigin }}',
            destination: '{{ $selectedDestination }}',
            airportIds: { {!! $airportIds !!} },
            swapped: false,
            highlight: false,
            swap() {
                const previousOrigin = this.origin;
                this.origin = this.destination;
                this.destination = previousOrigin;
                this.swapped = ! this.swapped;
            },
            pick(destinationCode, originCode) {
                const destinationId = this.airportIds[destinationCode];
                if (! destinationId) { return; }
                const routeOriginId = this.airportIds[originCode] || this.airportIds['CGK'];
                this.destination = String(destinationId);
                if (! this.origin || String(this.origin) === String(destinationId)) {
                    const fallback = String(routeOriginId || '');
                    this.origin = fallback && fallback !== String(destinationId)
                        ? fallback
                        : String(this.airportIds['BTJ'] || '');
                }
                this.highlight = true;
                window.setTimeout(() => { this.highlight = false; }, 2200);
                this.$nextTick(() => {
                    const panel = this.$refs.searchPanel;
                    if (panel) {
                        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        panel.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                    }
                    window.setTimeout(() => {
                        if (this.$refs.destination) { this.$refs.destination.focus({ preventScroll: true }); }
                    }, 360);
                });
            }
         }">
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-100 p-4 text-sm text-rose-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Hero landing --}}
        <section class="relative overflow-hidden rounded-3xl border border-slate-200/70 bg-gradient-to-b from-slate-100/90 via-sky-50/60 to-white px-6 pb-20 pt-10 sm:px-12 sm:pb-24 sm:pt-14">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-sky-200/40 blur-3xl"></div>
                <div class="absolute -left-20 bottom-0 h-64 w-64 rounded-full bg-indigo-200/25 blur-3xl"></div>
                <svg class="absolute inset-0 h-full w-full text-slate-900 opacity-[0.035]" viewBox="0 0 1200 620"
                     preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
                    <defs>
                        <pattern id="landing-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                            <path d="M48 0H0v48" stroke="currentColor" stroke-width="1" />
                        </pattern>
                    </defs>
                    <rect width="1200" height="620" fill="url(#landing-grid)" stroke="none" />
                    <path d="M-60 470c240-150 430 40 690-90s330-140 640-30" stroke="currentColor" stroke-width="1.6"
                          stroke-dasharray="7 12" stroke-linecap="round" />
                </svg>
            </div>

            <div class="relative grid items-center gap-10 lg:grid-cols-12">
                <div class="space-y-5 lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-200/70 bg-white px-3.5 py-1.5 text-xs font-semibold text-sky-700 shadow-sm">
                        <svg class="h-4 w-4 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                        Tiket pesawat domestik · 38 provinsi
                    </span>

                    <h1 class="text-3xl font-extrabold leading-[1.12] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.25rem]">
                        TERBANG LEBIH JAUH,<br>
                        <span class="text-sky-600">PESAN LEBIH MUDAH.</span>
                    </h1>

                    <div class="flex items-center gap-3 text-[11px] font-semibold tracking-[0.18em] text-slate-500">
                        <span>BTJ</span>
                        <span class="h-0 w-10 border-t-2 border-dashed border-sky-400 sm:w-16"></span>
                        <svg class="h-4 w-4 text-sky-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M21.5 12c0 .6-.5 1-1.1 1H15l-3.4 7.4c-.2.4-.6.6-1 .4-.3-.1-.5-.4-.5-.8v-7H7.6L6.3 16c-.1.3-.4.5-.7.5-.4 0-.7-.3-.7-.7v-3.6c0-.4.3-.7.7-.7.3 0 .6.2.7.5l1.3 2.6h2.5V7.6c0-.4.2-.7.5-.8.4-.2.8 0 1 .4L15 14.6h5.4c.6 0 1.1.4 1.1 1z" transform="rotate(-45 12 12)" />
                        </svg>
                        <span class="h-0 w-10 border-t-2 border-dashed border-sky-400 sm:w-16"></span>
                        <span>CGK</span>
                        <span class="text-slate-300">·</span>
                        <span class="text-sky-600">2j 50m</span>
                    </div>

                    <p class="max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        Bandingkan jadwal dan harga dari enam maskapai domestik, pilih kursi favoritmu,
                        lalu bayar dan terima E-Ticket dalam hitungan menit.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="button" @click="pick('BTJ', 'CGK')"
                                class="group inline-flex items-center gap-2.5 rounded-2xl border border-slate-200/80 bg-white p-1.5 pr-3.5 text-left shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                            <img src="{{ asset('images/destinations/hero-banda-aceh.webp') }}" alt="" width="480" height="320" decoding="async" class="h-9 w-9 rounded-xl bg-slate-100 object-cover object-center">
                            <span>
                                <span class="block text-xs font-bold text-slate-900">BTJ · Banda Aceh</span>
                                <span class="block text-[10px] text-slate-400">Serambi Mekkah</span>
                            </span>
                        </button>
                        <button type="button" @click="pick('CGK', 'KNO')"
                                class="group inline-flex items-center gap-2.5 rounded-2xl border border-slate-200/80 bg-white p-1.5 pr-3.5 text-left shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                            <img src="{{ asset('images/destinations/hero-jakarta.webp') }}" alt="" width="480" height="320" decoding="async" class="h-9 w-9 rounded-xl bg-slate-100 object-cover object-center">
                            <span>
                                <span class="block text-xs font-bold text-slate-900">CGK · Jakarta</span>
                                <span class="block text-[10px] text-slate-400">Hub nasional</span>
                            </span>
                        </button>
                        <button type="button" @click="pick('DPS', 'CGK')"
                                class="group inline-flex items-center gap-2.5 rounded-2xl border border-slate-200/80 bg-white p-1.5 pr-3.5 text-left shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                            <img src="{{ asset('images/destinations/hero-bali.webp') }}" alt="" width="480" height="320" decoding="async" class="h-9 w-9 rounded-xl bg-slate-100 object-cover object-center">
                            <span>
                                <span class="block text-xs font-bold text-slate-900">DPS · Denpasar</span>
                                <span class="block text-[10px] text-slate-400">Pulau Dewata</span>
                            </span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="#search-card" class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-xs font-semibold text-white shadow-md shadow-sky-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-700 hover:shadow-lg active:translate-y-0 active:scale-[0.98] sm:text-sm">
                            Cari Tiket
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-800 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50 hover:shadow-sm active:translate-y-0 active:scale-[0.98] sm:text-sm">
                                Daftar Gratis
                            </a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="px-2 text-xs font-medium text-slate-600 hover:text-sky-600 sm:text-sm">
                                Sudah punya akun? Masuk
                            </a>
                        @endif
                    </div>
                </div>

                <div class="relative lg:col-span-5">
                    <div aria-hidden="true" class="absolute -inset-3 rounded-[2rem] bg-gradient-to-tr from-sky-200/45 via-amber-200/35 to-sky-100/40 blur-2xl"></div>
                    <div class="group relative aspect-[3/2] w-full overflow-hidden rounded-3xl border-4 border-white bg-slate-900 shadow-xl">
                        <img src="{{ asset('images/pesawat-hero.webp') }}"
                             width="900" height="600"
                             loading="eager" fetchpriority="high" decoding="async"
                             alt="Pesawat komersial di landasan pacu saat matahari terbenam"
                             class="h-full w-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>
                    </div>

                    <div class="absolute -bottom-5 left-4 right-4 z-10 rounded-2xl border border-white/70 bg-white/95 p-3 shadow-xl backdrop-blur sm:left-6 sm:right-auto sm:w-64">
                        <div class="flex items-center justify-between text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            <span>Boarding pass</span>
                            <span class="inline-flex items-center gap-1 text-emerald-600"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>On time</span>
                        </div>
                        <div class="mt-1.5 flex items-end justify-between">
                            <div>
                                <p class="text-sm font-extrabold text-slate-950">CGK</p>
                                <p class="text-[10px] text-slate-400">09:00 WIB</p>
                            </div>
                            <div class="flex-1 px-2 pb-1">
                                <div class="relative border-t border-dashed border-slate-300">
                                    <svg class="absolute -top-2 left-1/2 h-4 w-4 -translate-x-1/2 text-sky-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M21.5 12c0 .6-.5 1-1.1 1H15l-3.4 7.4c-.2.4-.6.6-1 .4-.3-.1-.5-.4-.5-.8v-7H7.6L6.3 16c-.1.3-.4.5-.7.5-.4 0-.7-.3-.7-.7v-3.6c0-.4.3-.7.7-.7.3 0 .6.2.7.5l1.3 2.6h2.5V7.6c0-.4.2-.7.5-.8.4-.2.8 0 1 .4L15 14.6h5.4c.6 0 1.1.4 1.1 1z" transform="rotate(-45 12 12)" />
                                    </svg>
                                </div>
                                <p class="mt-1 text-center text-[9px] text-slate-400">1j 50m · QG-810</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-extrabold text-slate-950">DPS</p>
                                <p class="text-[10px] text-slate-400">11:50 WITA</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('flights.partials.search-panel')

        @include('flights.partials.deals')

        @include('flights.partials.destinations')

        @include('flights.partials.trust', ['airports' => $airports])
    </div>
@endsection