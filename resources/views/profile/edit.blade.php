@extends('layouts.public')

@section('title', 'Profil Saya — Jak Sabee.com')

@section('content')
    @php
        $initials = collect(preg_split('/\s+/', trim($user->name)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $isAdmin = $user->isAdmin();
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        {{-- Kartu ringkasan akun --}}
        <section class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-br from-slate-50 via-white to-sky-50/70 p-6 shadow-sm sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-20 h-48 w-48 rounded-full bg-sky-200/40 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-10 h-40 w-40 rounded-full bg-slate-200/30 blur-2xl"></div>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-sky-700 text-xl font-extrabold text-white shadow-lg shadow-sky-600/20">
                        {{ $initials ?: '?' }}
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="truncate text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">
                                {{ $user->name }}
                            </h1>
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $isAdmin ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-sky-200 bg-sky-50 text-sky-700' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $isAdmin ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                                {{ $isAdmin ? 'Admin' : 'Customer' }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-sm text-slate-500">{{ $user->email }}</p>
                        <p class="mt-2 text-xs text-slate-400">
                            Bergabung {{ $user->created_at?->translatedFormat('F Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2 sm:flex-col sm:items-stretch">
                    <a href="{{ route('bookings.index') }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-300 hover:text-sky-700 active:translate-y-0 active:scale-[0.99]">
                        Pesanan Saya
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('flights.index') }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-transparent bg-slate-950 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-800 active:translate-y-0 active:scale-[0.99]">
                        Cari Tiket
                    </a>
                </div>
            </div>
        </section>

        {{-- Informasi profil --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </section>

        {{-- Kata sandi --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </section>

        {{-- Hapus akun --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </section>

        <p class="pb-2 text-center text-xs text-slate-400">
            Data akun Anda dikelola dengan aman oleh Jak Sabee.com.
        </p>
    </div>
@endsection
