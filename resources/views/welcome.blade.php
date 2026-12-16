@extends('layouts.public')

@section('title', 'Jak Sabee.com — Pesan Tiket Pesawat Domestik dengan Mudah')

@section('content')
    @php($airportCount = \App\Models\Airport::count())

    {{-- Hero --}}
    <section class="py-10 sm:py-16">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">
                    Tiket pesawat domestik Indonesia
                </span>
                <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900">
                    Terbang ke <span class="text-sky-600">kota berikutnya</span> tanpa ribet.
                </h1>
                <p class="mt-5 text-lg text-slate-600 max-w-xl">
                    Bandingkan jadwal dan harga dari enam maskapai domestik, pilih kursi favoritmu,
                    lalu bayar dan terima e-ticket dalam hitungan menit.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('flights.index') }}"
                       class="px-6 py-3.5 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700">
                        Cari Tiket
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="px-6 py-3.5 rounded-xl border border-slate-200 font-semibold text-slate-700 hover:bg-white">
                            Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="px-3 py-3.5 text-slate-600 hover:text-sky-600">
                            Sudah punya akun? Masuk
                        </a>
                    @endguest
                </div>

                <dl class="mt-10 grid grid-cols-3 gap-4 max-w-lg">
                    <div class="rounded-2xl bg-white border border-slate-100 p-4">
                        <dt class="text-xs text-slate-500">Bandara</dt>
                        <dd class="text-2xl font-bold text-slate-900">{{ $airportCount }}</dd>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-100 p-4">
                        <dt class="text-xs text-slate-500">Maskapai</dt>
                        <dd class="text-2xl font-bold text-slate-900">6</dd>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-100 p-4">
                        <dt class="text-xs text-slate-500">Kursi ditahan</dt>
                        <dd class="text-2xl font-bold text-slate-900">15 mnt</dd>
                    </div>
                </dl>
            </div>

            {{-- Ilustrasi ringan tanpa aset eksternal --}}
            <div class="relative hidden lg:block">
                <div class="absolute -top-6 -right-6 h-40 w-40 rounded-full bg-sky-100 blur-2xl"></div>
                <div class="relative rounded-3xl bg-gradient-to-br from-sky-600 to-sky-800 p-8 text-white shadow-xl">
                    <p class="text-sm text-sky-100">Contoh perjalanan</p>
                    <div class="mt-6 flex items-center justify-between">
                        <div>
                            <p class="text-3xl font-extrabold">CGK</p>
                            <p class="text-xs text-sky-100">Jakarta</p>
                        </div>
                        <div class="flex-1 mx-4 flex items-center">
                            <span class="h-px flex-1 bg-sky-300/60"></span>
                            <span class="mx-2 text-xs text-sky-100">1j 50m</span>
                            <span class="h-px flex-1 bg-sky-300/60"></span>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-extrabold">DPS</p>
                            <p class="text-xs text-sky-100">Denpasar</p>
                        </div>
                    </div>
                    <div class="mt-8 rounded-2xl bg-white/10 p-4">
                        <p class="text-xs text-sky-100">Harga mulai</p>
                        <p class="text-xl font-bold">Rp 1.250.000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="py-10">
        <h2 class="text-2xl font-bold text-slate-900">Tiga langkah, tiket di tangan</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-3xl bg-white border border-slate-100 p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700 font-bold">1</span>
                <h3 class="mt-4 font-semibold text-slate-900">Cari jadwal</h3>
                <p class="mt-2 text-sm text-slate-600">Pilih asal, tujuan, dan tanggal. Bandingkan maskapai dalam satu daftar.</p>
            </div>
            <div class="rounded-3xl bg-white border border-slate-100 p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700 font-bold">2</span>
                <h3 class="mt-4 font-semibold text-slate-900">Pilih kursi &amp; isi data</h3>
                <p class="mt-2 text-sm text-slate-600">Kursi ditahan 15 menit untukmu selama proses pemesanan.</p>
            </div>
            <div class="rounded-3xl bg-white border border-slate-100 p-6">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700 font-bold">3</span>
                <h3 class="mt-4 font-semibold text-slate-900">Bayar &amp; dapat e-ticket</h3>
                <p class="mt-2 text-sm text-slate-600">Pilih metode pembayaran, lalu e-ticket siap diunduh dan dicetak.</p>
            </div>
        </div>
    </section>

    {{-- CTA penutup --}}
    <section class="py-10">
        <div class="rounded-3xl bg-slate-900 p-8 sm:p-12 text-white flex flex-wrap items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold">Siap berangkat?</h2>
                <p class="mt-2 text-slate-300">Mulai cari tiketmu sekarang — tidak perlu antre.</p>
            </div>
            <a href="{{ route('flights.index') }}"
               class="px-6 py-3.5 rounded-xl bg-sky-500 text-white font-semibold hover:bg-sky-400">
                Cari Tiket
            </a>
        </div>
    </section>
@endsection
