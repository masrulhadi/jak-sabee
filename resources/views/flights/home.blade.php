@extends('layouts.public')

@section('title', 'Jak Sabee.com — Terbang Keliling Nusantara')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Hero Banner --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-sky-900 px-6 py-14 sm:px-12 text-white">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-sky-300">
                ✈️ Penerbangan Domestik · Sekali Jalan
            </span>
            <h1 class="mt-4 text-3xl sm:text-5xl font-extrabold leading-tight">Terbang Keliling Nusantara Lebih Mudah</h1>
            <p class="mt-3 text-slate-300">Pesan tiket pesawat domestik lintas 38 provinsi dalam hitungan menit. Pilih kursi, bayar, dan cetak E-Ticket Anda.</p>
        </div>
    </section>

    {{-- Floating Search Card --}}
    <div class="relative -mt-10 mx-2 sm:mx-6">
        <form action="{{ route('flights.search') }}" method="GET"
              x-data="{
                  origin: '{{ (int) old('origin', request('origin')) }}',
                  destination: '{{ (int) old('destination', request('destination')) }}',
                  swap() { const o = this.origin; this.origin = this.destination; this.destination = o; }
              }"
              class="bg-white rounded-3xl shadow-xl p-5 sm:p-7">
            <div class="mb-4 flex flex-wrap items-center gap-2 text-sm">
                <span class="px-3 py-1 rounded-full bg-slate-950 text-white font-semibold">Penerbangan Domestik</span>
                <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 font-medium">Sekali Jalan (One-Way)</span>
            </div>

            <div class="grid gap-4 md:grid-cols-[1fr_auto_1fr_1fr_auto] md:items-end">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Dari</label>
                    <select name="origin" x-model="origin" required
                            class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 text-sm">
                        <option value="">Pilih bandara asal</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport['id'] }}" @selected((int) old('origin', request('origin')) === $airport['id'])>
                                {{ $airport['code'] }} — {{ $airport['city'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-center md:pb-1">
                    <button type="button" @click="swap()" title="Tukar bandara"
                            class="h-11 w-11 rounded-full border border-slate-200 hover:border-sky-500 hover:text-sky-600 text-slate-500 transition flex items-center justify-center">⇄</button>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Ke</label>
                    <select name="destination" x-model="destination" required
                            class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 text-sm">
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
                           class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Penumpang</label>
                    <select name="passengers" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 text-sm">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" @selected((int) old('passengers', request('passengers', 1)) === $i)>{{ $i }} penumpang</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="mt-5 flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-slate-950 text-white font-semibold hover:bg-slate-800 transition">
                    Cari Penerbangan →
                </button>
            </div>
        </form>
    </div>

    {{-- Sorotan --}}
    <section class="grid gap-4 sm:grid-cols-3 mt-10">
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <p class="text-3xl font-extrabold text-sky-600">{{ count($airports) }}</p>
            <p class="mt-1 font-semibold">Bandara Domestik</p>
            <p class="text-sm text-slate-500">Dari Sabang sampai Merauke.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <p class="text-3xl font-extrabold text-sky-600">6</p>
            <p class="mt-1 font-semibold">Maskapai Nasional</p>
            <p class="text-sm text-slate-500">Garuda, Batik, Lion, Citilink, AirAsia, Super Air Jet.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <p class="text-3xl font-extrabold text-sky-600">15<span class="text-lg">mnt</span></p>
            <p class="mt-1 font-semibold">Kunci Kursi</p>
            <p class="text-sm text-slate-500">Kursi Anda dijamin sampai pembayaran selesai.</p>
        </div>
    </section>
@endsection
