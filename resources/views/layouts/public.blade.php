<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jak Sabee.com — Tiket Pesawat Domestik')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col font-sans antialiased bg-slate-50 text-slate-900">
    <header x-data="{ open: false, scrolled: false }"
            @scroll.window.passive="scrolled = window.scrollY > 8"
            class="sticky top-0 z-40 border-b border-slate-200/70 backdrop-blur-md transition-[background-color,box-shadow] duration-200"
            :class="scrolled ? 'bg-white/95 shadow-md shadow-slate-900/[0.04]' : 'bg-white/85'">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('flights.index') }}"
               class="group inline-flex shrink-0 items-center gap-2.5 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-950 text-sky-400 shadow-sm transition-transform duration-200 group-hover:-translate-y-0.5">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-950"><span class="text-sky-600">Jak</span> Sabee<span class="text-slate-400">.com</span></span>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Navigasi utama">
                <a href="{{ route('flights.index') }}"
                   class="rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('flights.index') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Beranda</a>
                <a href="{{ route('flights.search') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">Jadwal</a>
                <a href="{{ route('flights.map') }}"
                   class="rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('flights.map') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Peta Live</a>
                @auth
                    <a href="{{ route('bookings.index') }}"
                       class="rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('bookings.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Pesanan Saya</a>
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('admin.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Admin</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    @php
                        $navUser = Auth::user();
                        $navInitials = collect(preg_split('/\s+/', trim($navUser->name)) ?: [])
                            ->filter()
                            ->take(2)
                            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <a href="{{ route('profile.edit') }}"
                       title="Profil Saya"
                       class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-all duration-200 active:scale-[0.99] {{ request()->routeIs('profile.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 text-[11px] font-bold text-sky-700 ring-1 ring-sky-200">{{ $navInitials ?: '?' }}</span>
                        <span class="hidden max-w-[7.5rem] truncate md:inline">{{ $navUser->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition-all duration-200 hover:bg-sky-600 active:scale-[0.99]">
                        Masuk
                    </a>
                @endauth

                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition-colors hover:border-sky-300 hover:text-sky-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 md:hidden">
                    <span class="sr-only">Buka menu</span>
                    <svg x-show="! open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav" x-cloak x-show="open"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="border-t border-slate-100 bg-white px-4 pb-4 pt-3 md:hidden">
            <nav class="grid gap-1 text-sm font-medium" aria-label="Navigasi seluler">
                <a href="{{ route('flights.index') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('flights.index') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('flights.search') }}" class="rounded-lg px-3 py-2.5 text-slate-600 hover:bg-slate-50">Jadwal</a>
                <a href="{{ route('flights.map') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('flights.map') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">Peta Live</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('bookings.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50' }}">Pesanan Saya</a>
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 text-slate-600 hover:bg-slate-50">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button class="w-full rounded-lg px-3 py-2.5 text-left text-rose-600 hover:bg-rose-50">Keluar</button>
                    </form>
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
                        <li><a href="{{ route('flights.search') }}" class="text-slate-600 hover:text-sky-600">Cari Jadwal</a></li>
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
