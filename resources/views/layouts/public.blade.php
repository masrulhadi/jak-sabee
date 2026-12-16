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
<body class="flex min-h-screen flex-col font-sans antialiased bg-slate-50 text-slate-900">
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
                    @php
                        $navUser = Auth::user();
                        $navInitials = collect(preg_split('/\s+/', trim($navUser->name)) ?: [])
                            ->filter()
                            ->take(2)
                            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Pesanan Saya</a>
                    @if ($navUser->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Admin</a>
                    @endif
                    <a href="{{ route('profile.edit') }}"
                       title="Profil Saya"
                       class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-all duration-200 active:scale-[0.99] {{ request()->routeIs('profile.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 text-[11px] font-bold text-sky-700 ring-1 ring-sky-200">{{ $navInitials ?: '?' }}</span>
                        <span class="hidden max-w-[7.5rem] truncate md:inline">{{ $navUser->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-slate-950 text-white transition-all duration-200 hover:bg-slate-800 active:scale-[0.99]">Masuk</a>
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

    <main class="w-full max-w-6xl mx-auto px-4 py-8 flex-1">
        @yield('content')
    </main>

    <footer class="mt-auto border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 py-10">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <a href="{{ route('flights.index') }}" class="text-xl font-extrabold tracking-tight">
                        <span class="text-sky-600">Jak</span> Sabee<span class="text-slate-400">.com</span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-slate-500">
                        Pesan tiket pesawat domestik dengan mudah, cepat, dan aman — dari pencarian jadwal
                        hingga E-Ticket dalam satu alur.
                    </p>
                    <p class="mt-4 text-xs text-slate-400">
                        Menghubungkan kota-kota di 38 provinsi Indonesia bersama maskapai nasional terpercaya.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jelajahi</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('flights.index') }}" class="text-slate-600 hover:text-sky-600">Beranda</a></li>
                        <li><a href="{{ route('flights.index') }}" class="text-slate-600 hover:text-sky-600">Cari Jadwal</a></li>
                        <li><a href="{{ route('flights.map') }}" class="text-slate-600 hover:text-sky-600">Peta Live</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Akun</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('bookings.index') }}" class="text-slate-600 hover:text-sky-600">Pesanan Saya</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-sky-600">Profil</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-slate-600 hover:text-sky-600">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-slate-600 hover:text-sky-600">Daftar</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-2 border-t border-slate-100 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ now()->year }} Jak Sabee.com. Seluruh hak cipta dilindungi.</p>
                <p>Perjalanan domestik yang lebih sederhana untuk Anda.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
