@props(['title' => 'Akun'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — Jak Sabee.com</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen lg:grid lg:grid-cols-[1fr_1.05fr]">
        {{-- Panel brand --}}
        <aside class="relative flex flex-col justify-between overflow-hidden bg-slate-950 px-6 py-8 text-white sm:px-10 lg:px-14 lg:py-12">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <div class="absolute -left-16 -top-24 h-72 w-72 rounded-full bg-sky-500/20 blur-3xl"></div>
                <div class="absolute bottom-0 right-0 h-64 w-64 rounded-full bg-sky-400/10 blur-3xl"></div>
            </div>

            <div class="relative">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 text-xl font-extrabold tracking-tight">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-sky-500/15 text-sky-400">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </span>
                    <span><span class="text-sky-400">Jak</span> Sabee<span class="text-slate-500">.com</span></span>
                </a>

                <h2 class="mt-8 max-w-md text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">
                    Terbang ke kota berikutnya tanpa ribet.
                </h2>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-400">
                    Pesan tiket domestik, pilih kursi favorit, lalu terima E-Ticket dalam satu alur.
                </p>

                <ul class="mt-8 hidden space-y-4 text-sm text-slate-300 sm:block">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sky-500/20 text-sky-400">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Pilih kursi dan kunci otomatis selama 15 menit.
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sky-500/20 text-sky-400">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Riwayat pesanan dan E-Ticket tersimpan di akun Anda.
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sky-500/20 text-sky-400">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        Pembayaran VA/QRIS memakai simulator lokal untuk demo.
                    </li>
                </ul>
            </div>

            <p class="relative mt-8 text-xs leading-relaxed text-slate-500">
                Simulasi pemesanan tiket pesawat domestik. Tidak ada transaksi uang sungguhan.
            </p>
        </aside>

        {{-- Panel form --}}
        <main class="flex items-center justify-center px-4 py-10 sm:px-8 lg:py-12">
            <div class="w-full max-w-md">
                <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xl sm:p-8">
                    {{ $slot }}
                </div>
                <p class="mt-6 text-center text-xs text-slate-400">
                    © {{ now()->year }} Jak Sabee.com ·
                    <a href="{{ route('landing') }}" class="rounded font-medium hover:text-slate-600 focus:outline-none focus:ring-2 focus:ring-sky-500">Kembali ke beranda</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
