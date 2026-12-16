@extends('layouts.public')

@section('title', 'Jak Sabee.com — Terbang Keliling Nusantara')

@section('content')
    @php
        $airportIdByCode = collect($airports)->pluck('id', 'code');

        // Tautan kartu promo mengarah ke form pencarian (#search-card) dengan
        // bandara tujuan sudah terisi, bukan sekadar menggulir halaman.
        $searchUrl = function (string $code) use ($airportIdByCode): string {
            $id = $airportIdByCode[$code] ?? null;

            return $id ? url()->current().'?destination='.$id.'#search-card' : '#search-card';
        };
    @endphp

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-100 text-rose-700 rounded-2xl text-sm border border-rose-200">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Hero Section --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-slate-100/90 via-sky-50/50 to-white border border-slate-200/70 px-6 pt-10 pb-20 sm:px-12 sm:pt-14 sm:pb-24">
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-5 relative z-10">
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-sky-700 shadow-sm border border-slate-200/70">
                    ✈️ Penerbangan Domestik · 38 Provinsi Indonesia
                </span>

                <h1 class="text-3xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-slate-950 leading-[1.12]">
                    TERBANG LEBIH JAUH,<br>
                    <span class="text-sky-600">PESAN LEBIH MUDAH.</span>
                </h1>

                <p class="text-sm sm:text-base text-slate-600 max-w-xl leading-relaxed">
                    Jelajahi 38 Provinsi di Indonesia tanpa ribet bersama <span class="font-semibold text-slate-900">Jak Sabee.com</span>. Bandingkan jadwal dari 6 maskapai nasional, pilih kursi kabin, dan cetak E-Ticket Anda dalam hitungan menit.
                </p>

                {{-- Mini Destination Thumbnails --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <div class="flex items-center gap-2.5 bg-white p-1.5 pr-3.5 rounded-2xl border border-slate-200/80 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1589118949245-7d38baf380d6?q=80&w=120&auto=format&fit=crop" alt="BTJ" class="w-9 h-9 rounded-xl object-cover">
                        <div>
                            <p class="text-xs font-bold text-slate-900">BTJ · Banda Aceh</p>
                            <p class="text-[10px] text-slate-400">Serambi Mekkah</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 bg-white p-1.5 pr-3.5 rounded-2xl border border-slate-200/80 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1555881400-74d7acaacd8b?q=80&w=120&auto=format&fit=crop" alt="CGK" class="w-9 h-9 rounded-xl object-cover">
                        <div>
                            <p class="text-xs font-bold text-slate-900">CGK · Jakarta</p>
                            <p class="text-[10px] text-slate-400">Hub Nasional</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 bg-white p-1.5 pr-3.5 rounded-2xl border border-slate-200/80 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=120&auto=format&fit=crop" alt="DPS" class="w-9 h-9 rounded-xl object-cover">
                        <div>
                            <p class="text-xs font-bold text-slate-900">DPS · Denpasar</p>
                            <p class="text-[10px] text-slate-400">Pulau Dewata</p>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="#search-card" class="group inline-flex items-center gap-2 rounded-full bg-slate-950 px-5 py-3 text-xs font-semibold text-white shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:shadow-lg active:translate-y-0 active:scale-[0.98] sm:text-sm">
                        Mulai Cari Tiket
                        <span class="transition-transform duration-200 group-hover:translate-y-0.5">↓</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative flex justify-center lg:justify-end">
                <div class="relative w-full max-w-md">
                    <div class="absolute -inset-3 bg-sky-200/40 rounded-full blur-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=900&auto=format&fit=crop"
                         alt="Pesawat Jak Sabee"
                         class="relative z-10 w-full h-64 sm:h-72 object-cover rounded-3xl shadow-xl border-4 border-white">
                </div>
            </div>
        </div>
    </section>

    {{-- Floating Search Card --}}
    <div id="search-card" class="relative -mt-12 mx-2 sm:mx-6 z-20 scroll-mt-24">
        <form action="{{ route('flights.search') }}" method="GET"
              x-data="{
                  origin: '{{ (int) old('origin', request('origin')) }}',
                  destination: '{{ (int) old('destination', request('destination')) }}',
                  swap() { const o = this.origin; this.origin = this.destination; this.destination = o; }
              }"
              class="bg-white rounded-3xl border border-slate-200/80 shadow-xl p-5 sm:p-7">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 text-xs sm:text-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3.5 py-1.5 rounded-full bg-slate-950 text-white font-semibold">✈️ Penerbangan Domestik</span>
                    <span class="px-3.5 py-1.5 rounded-full bg-sky-50 text-sky-700 font-medium">Sekali Jalan (One-Way)</span>
                    <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-600 font-medium">Kelas Ekonomi</span>
                </div>
                <span class="text-xs text-slate-400">Terbang Keliling Nusantara Lebih Mudah</span>
            </div>

            <div class="grid gap-4 md:grid-cols-[1fr_auto_1fr_1fr_auto] md:items-end">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Dari (Asal)</label>
                    <select name="origin" x-model="origin" required
                            class="w-full rounded-xl border-slate-300 bg-slate-50/70 focus:bg-white focus:border-sky-600 focus:ring-sky-600 text-sm py-2.5">
                        <option value="">Pilih bandara asal</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport['id'] }}" @selected((int) old('origin', request('origin')) === $airport['id'])>
                                {{ $airport['code'] }} — {{ $airport['city'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-center md:pb-0.5">
                    <button type="button" @click="swap()" title="Tukar bandara"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-600 shadow-sm transition-all duration-300 hover:rotate-180 hover:scale-105 hover:border-sky-500 hover:bg-sky-50 hover:text-sky-600 active:scale-95">⇄</button>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Ke (Tujuan)</label>
                    <select name="destination" x-model="destination" required
                            class="w-full rounded-xl border-slate-300 bg-slate-50/70 focus:bg-white focus:border-sky-600 focus:ring-sky-600 text-sm py-2.5">
                        <option value="">Pilih bandara tujuan</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport['id'] }}" @selected((int) old('destination', request('destination')) === $airport['id'])>
                                {{ $airport['code'] }} — {{ $airport['city'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', request('date', now()->addDay()->toDateString())) }}"
                           min="{{ now()->toDateString() }}" required
                           class="w-full rounded-xl border-slate-300 bg-slate-50/70 focus:bg-white focus:border-sky-600 focus:ring-sky-600 text-sm py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Penumpang</label>
                    <select name="passengers" class="w-full rounded-xl border-slate-300 bg-slate-50/70 focus:bg-white focus:border-sky-600 focus:ring-sky-600 text-sm py-2.5">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" @selected((int) old('passengers', request('passengers', 1)) === $i)>{{ $i }} penumpang</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="mt-5 flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-sky-600 text-white text-sm font-semibold shadow-md shadow-sky-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-700 hover:shadow-lg active:translate-y-0 active:scale-[0.98]">
                    Cari Penerbangan →
                </button>
            </div>
        </form>
    </div>

    {{-- Penawaran Eksklusif Jak Sabee --}}
    <section class="mt-16">
        <div class="text-center max-w-xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950">Penawaran Eksklusif Jak Sabee</h2>
            <p class="text-sm text-slate-500 mt-1.5">Terbang hemat ke rute terpopuler hari ini</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="group bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=600&auto=format&fit=crop" alt="Bali" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                    <span class="absolute top-3 left-3 bg-white/95 px-3 py-1 rounded-full text-[11px] font-bold text-slate-800 shadow-sm">Favorit Wisata</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-slate-900">Bali (DPS)</h3>
                    <p class="text-xs text-slate-500 mt-1">✈ 1j 50m · Langsung · Bandar Udara I Gusti Ngurah Rai</p>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                            <span class="text-base font-extrabold text-slate-950">Rp 1.250.000</span>
                        </div>
                        <a href="{{ $searchUrl('DPS') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-950 hover:bg-slate-950 hover:text-white hover:shadow-md active:translate-y-0 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Pesan Sekarang
                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1589118949245-7d38baf380d6?q=80&w=600&auto=format&fit=crop" alt="Banda Aceh" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                    <span class="absolute top-3 left-3 bg-white/95 px-3 py-1 rounded-full text-[11px] font-bold text-slate-800 shadow-sm">Rute Unggulan</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-slate-900">Banda Aceh (BTJ)</h3>
                    <p class="text-xs text-slate-500 mt-1">✈ 2j 45m · Langsung · Bandar Udara Sultan Iskandar Muda</p>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                            <span class="text-base font-extrabold text-slate-950">Rp 1.450.000</span>
                        </div>
                        <a href="{{ $searchUrl('BTJ') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-950 hover:bg-slate-950 hover:text-white hover:shadow-md active:translate-y-0 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Pesan Sekarang
                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl">
                <div class="relative h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?q=80&w=600&auto=format&fit=crop" alt="Yogyakarta" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                    <span class="absolute top-3 left-3 bg-white/95 px-3 py-1 rounded-full text-[11px] font-bold text-slate-800 shadow-sm">Hemat Minggu Ini</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-slate-900">Yogyakarta (YIA)</h3>
                    <p class="text-xs text-slate-500 mt-1">✈ 1j 10m · Langsung · Yogyakarta International Airport</p>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                            <span class="text-base font-extrabold text-slate-950">Rp 850.000</span>
                        </div>
                        <a href="{{ $searchUrl('YIA') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-950 hover:bg-slate-950 hover:text-white hover:shadow-md active:translate-y-0 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Pesan Sekarang
                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Destinasi Populer --}}
    <section class="mt-16">
        <div class="text-center max-w-xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950">Destinasi Populer</h2>
            <p class="text-sm text-slate-500 mt-1.5">Rekomendasi rute penerbangan domestik terfavorit</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <a href="{{ $searchUrl('LBJ') }}" class="group bg-white p-3 rounded-2xl border border-slate-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <div class="h-32 rounded-xl overflow-hidden mb-3">
                    <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f90f6?q=80&w=400&auto=format&fit=crop" alt="Labuan Bajo" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                </div>
                <h3 class="text-sm font-bold text-slate-900">Labuan Bajo (LBJ)</h3>
                <p class="text-[11px] text-amber-500 my-0.5">★★★★★</p>
                <p class="flex items-center gap-1 text-xs font-semibold text-sky-600">
                    <span>Rp 1.850.000</span>
                    <span aria-hidden="true" class="translate-x-0 opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">&rarr;</span>
                </p>
            </a>

            <a href="{{ $searchUrl('SOQ') }}" class="group bg-white p-3 rounded-2xl border border-slate-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <div class="h-32 rounded-xl overflow-hidden mb-3">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=400&auto=format&fit=crop" alt="Raja Ampat" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                </div>
                <h3 class="text-sm font-bold text-slate-900">Raja Ampat (SOQ)</h3>
                <p class="text-[11px] text-amber-500 my-0.5">★★★★★</p>
                <p class="flex items-center gap-1 text-xs font-semibold text-sky-600">
                    <span>Rp 2.400.000</span>
                    <span aria-hidden="true" class="translate-x-0 opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">&rarr;</span>
                </p>
            </a>

            <a href="{{ $searchUrl('CGK') }}" class="group bg-white p-3 rounded-2xl border border-slate-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <div class="h-32 rounded-xl overflow-hidden mb-3">
                    <img src="https://images.unsplash.com/photo-1555881400-74d7acaacd8b?q=80&w=400&auto=format&fit=crop" alt="Jakarta" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                </div>
                <h3 class="text-sm font-bold text-slate-900">Jakarta (CGK)</h3>
                <p class="text-[11px] text-amber-500 my-0.5">★★★★★</p>
                <p class="flex items-center gap-1 text-xs font-semibold text-sky-600">
                    <span>Rp 1.100.000</span>
                    <span aria-hidden="true" class="translate-x-0 opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">&rarr;</span>
                </p>
            </a>

            <a href="{{ $searchUrl('SUB') }}" class="group bg-white p-3 rounded-2xl border border-slate-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <div class="h-32 rounded-xl overflow-hidden mb-3">
                    <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=400&auto=format&fit=crop" alt="Surabaya" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                </div>
                <h3 class="text-sm font-bold text-slate-900">Surabaya (SUB)</h3>
                <p class="text-[11px] text-amber-500 my-0.5">★★★★★</p>
                <p class="flex items-center gap-1 text-xs font-semibold text-sky-600">
                    <span>Rp 950.000</span>
                    <span aria-hidden="true" class="translate-x-0 opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">&rarr;</span>
                </p>
            </a>

            <a href="{{ $searchUrl('KNO') }}" class="group bg-white p-3 rounded-2xl border border-slate-200/70 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <div class="h-32 rounded-xl overflow-hidden mb-3">
                    <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=400&auto=format&fit=crop" alt="Medan" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                </div>
                <h3 class="text-sm font-bold text-slate-900">Medan (KNO)</h3>
                <p class="text-[11px] text-amber-500 my-0.5">★★★★★</p>
                <p class="flex items-center gap-1 text-xs font-semibold text-sky-600">
                    <span>Rp 1.200.000</span>
                    <span aria-hidden="true" class="translate-x-0 opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">&rarr;</span>
                </p>
            </a>
        </div>
    </section>

    {{-- Tentang Jak Sabee.com + Sorotan Statistik --}}
    <section class="mt-16 bg-white rounded-3xl border border-slate-200/70 p-6 sm:p-10 shadow-sm">
        <div class="text-center max-w-xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950">Tentang Jak Sabee.com</h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-600">
                    <span>Tentang Kami</span>
                    <span class="w-8 h-[2px] bg-sky-600"></span>
                </div>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Jak Sabee adalah platform pemesanan tiket pesawat domestik yang menghubungkan 38 provinsi di Indonesia dari Sabang sampai Merauke.
                </p>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Kami menghubungkan berbagai kota dengan 6 maskapai nasional (Garuda, Batik, Lion, Citilink, AirAsia, Super Air Jet), menghadirkan pencarian instan, pemilihan kursi kabin interaktif, serta E-Ticket digital siap cetak.
                </p>

                <div class="grid grid-cols-3 gap-3 pt-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                        <p class="text-2xl font-extrabold text-sky-600">{{ count($airports) }}</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Bandara Domestik</p>
                        <p class="text-[11px] text-slate-500">Sabang – Merauke</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                        <p class="text-2xl font-extrabold text-sky-600">6</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Maskapai Nasional</p>
                        <p class="text-[11px] text-slate-500">Rute lengkap</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                        <p class="text-2xl font-extrabold text-sky-600">15<span class="text-sm">mnt</span></p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Kunci Kursi</p>
                        <p class="text-[11px] text-slate-500">Dijamin aman</p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-100 shadow-md">
                <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=800&auto=format&fit=crop" alt="Penerbangan Nusantara" class="w-full h-72 sm:h-80 object-cover">
            </div>
        </div>
    </section>

    {{-- Testimoni Penumpang Jak Sabee --}}
    <section class="mt-16 mb-6">
        <div class="text-center max-w-xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950">Testimoni Penumpang Jak Sabee</h2>
            <p class="text-sm text-slate-500 mt-1.5">Apa kata mereka tentang pengalaman terbang bersama kami</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
                <div>
                    <p class="text-amber-400 text-sm mb-3">★★★★★</p>
                    <p class="text-sm text-slate-600 leading-relaxed">“Pemesanan sangat cepat, lancar dari cari tiket sampai E-Ticket dengan QR Code siap pindai saat check-in.”</p>
                </div>
                <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center">TR</div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Teuku Muhammad Rizky</p>
                        <p class="text-[11px] text-slate-400">Banda Aceh</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
                <div>
                    <p class="text-amber-400 text-sm mb-3">★★★★★</p>
                    <p class="text-sm text-slate-600 leading-relaxed">“Suka sekali dengan denah kursi dan simulator bayarnya, sangat mudah dan transparan tanpa biaya tersembunyi.”</p>
                </div>
                <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">CA</div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Cut Putri Amanda</p>
                        <p class="text-[11px] text-slate-400">Jakarta</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
                <div>
                    <p class="text-amber-400 text-sm mb-3">★★★★★</p>
                    <p class="text-sm text-slate-600 leading-relaxed">“Mantap, real-time seat locking aman tanpa double booking. Antarmukanya bersih dan nyaman dipakai.”</p>
                </div>
                <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center">IS</div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Ihsan Saputra</p>
                        <p class="text-[11px] text-slate-400">Yogyakarta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection