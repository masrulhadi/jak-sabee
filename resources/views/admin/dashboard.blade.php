@extends('layouts.admin')

@section('header', 'Dashboard Ringkasan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Pendapatan -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zM17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2m-6 7h6"></path></svg>
            </div>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Total Pendapatan</h3>
        <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>

    <!-- Jadwal Aktif -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-sky-50 text-sky-600 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </div>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Jadwal Penerbangan</h3>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalFlights }}</p>
    </div>

    <!-- Booking Pending -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Booking Pending</h3>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $activeBookings }}</p>
    </div>

    <!-- Bandara -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-slate-50 text-slate-600 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Total Bandara</h3>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalAirports }}</p>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Monitoring Transaksi Terbaru</h3>
        <span class="text-sm text-slate-500">{{ $recentBookings->count() }} transaksi terakhir</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Kode PNR</th>
                    <th class="px-6 py-4 font-semibold">Pelanggan</th>
                    <th class="px-6 py-4 font-semibold">Penerbangan</th>
                    <th class="px-6 py-4 font-semibold">Total</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($recentBookings as $booking)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-mono font-medium text-slate-900">{{ $booking->booking_code }}</td>
                        <td class="px-6 py-4">{{ $booking->user?->name ?? '—' }}</td>
                        <td class="px-6 py-4">
                            {{ $booking->flight?->flight_number ?? '—' }}
                            ({{ $booking->flight?->originAirport?->code ?? '?' }} &rarr; {{ $booking->flight?->destinationAirport?->code ?? '?' }})
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if ($booking->flight)
                                <a href="{{ route('admin.flights.manifest', $booking->flight_id) }}"
                                   class="text-sky-600 text-sm font-medium hover:underline">Lihat Manifes</a>
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
