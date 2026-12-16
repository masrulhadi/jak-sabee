<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jak Sabee.com — Tiket Pesawat Domestik')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <header class="bg-white border-b border-slate-100 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('flights.index') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="text-sky-600">Jak</span> Sabee<span class="text-slate-400">.com</span>
            </a>
            <nav class="flex items-center gap-1 sm:gap-4 text-sm font-medium">
                <a href="{{ route('flights.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('flights.index') ? 'text-sky-600' : 'text-slate-600' }}">Beranda</a>
                <a href="{{ route('flights.search') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Jadwal</a>
                <a href="{{ route('flights.map') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('flights.map') ? 'text-sky-600' : 'text-slate-600' }}">Peta Live</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Pesanan Saya</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-slate-950 text-white hover:bg-slate-800">Sign In</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="p-4 bg-rose-100 border border-rose-200 text-rose-700 rounded-xl">{{ session('error') }}</div>
        </div>
    @endif

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-100 bg-white mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8 text-sm text-slate-500">
            <p class="font-semibold text-slate-700">Jak Sabee.com</p>
            <p>Simulasi pemesanan tiket pesawat domestik. Pembayaran menggunakan simulator lokal, bukan transaksi sungguhan.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
