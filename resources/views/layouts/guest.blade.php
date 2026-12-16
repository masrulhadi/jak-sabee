@props(['title' => 'Akun'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — Jak Sabee.com</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-sky-50/70 to-indigo-50/40 font-sans antialiased text-slate-900">
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        {{-- Atmosfer langit: glow lembut + pola jalur penerbangan tipis --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -left-20 -top-24 h-80 w-80 rounded-full bg-sky-200/30 blur-3xl"></div>
            <div class="absolute -right-24 top-1/4 h-96 w-96 rounded-full bg-indigo-200/30 blur-3xl"></div>
            <div class="absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-sky-100/60 blur-3xl"></div>

            <svg class="absolute inset-0 h-full w-full text-slate-900 opacity-[0.04]" viewBox="0 0 1200 900"
                 preserveAspectRatio="xMidYMid slice" fill="none" stroke="currentColor" aria-hidden="true">
                <defs>
                    <pattern id="auth-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                        <path d="M48 0H0v48" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="1200" height="900" fill="url(#auth-grid)" stroke="none" />
                <path d="M-80 760C220 560 420 780 760 560S1080 380 1280 520" stroke-width="1.6"
                      stroke-dasharray="7 11" stroke-linecap="round" />
                <path d="M-80 240C240 380 520 120 820 250s280 210 460 90" stroke-width="1.6"
                      stroke-dasharray="5 10" stroke-linecap="round" />
                <circle cx="240" cy="640" r="4" fill="currentColor" stroke="none" />
                <circle cx="930" cy="230" r="4" fill="currentColor" stroke="none" />
            </svg>
        </div>

        <div class="relative w-full max-w-md">
            <div x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 40)" x-cloak
                 x-show="shown"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="motion-reduce:transition-none">
                <div class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-xl shadow-slate-900/5 backdrop-blur-md sm:p-8">
                    {{-- Logo di atas kartu --}}
                    <div class="flex justify-center">
                        <a href="{{ route('landing') }}"
                           class="group inline-flex items-center gap-3 rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-950 text-sky-400 shadow-lg shadow-slate-900/15 transition-transform duration-200 group-hover:-translate-y-0.5">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                </svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-slate-950">
                                <span class="text-sky-600">Jak</span> Sabee<span class="text-slate-400">.com</span>
                            </span>
                        </a>
                    </div>

                    <div class="my-6 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">
                    © {{ now()->year }} Jak Sabee.com ·
                    <a href="{{ route('landing') }}"
                       class="rounded font-medium text-slate-500 transition hover:text-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                        Kembali ke beranda
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
