@extends('layouts.admin')

@section('header', 'Manifes Penumpang')

@section('content')
@php
    $totalPaid = $passengers->where('status', \App\Models\Booking::STATUS_PAID)->sum('total_passengers');
    $totalPending = $passengers->where('status', \App\Models\Booking::STATUS_PENDING)->sum('total_passengers');
@endphp

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">Penerbangan</p>
            <p class="text-lg font-bold text-slate-900">{{ $flight->flight_number }} &middot; {{ $flight->airline?->name }}</p>
            <p class="text-slate-600">
                {{ $flight->originAirport?->code }} &rarr; {{ $flight->destinationAirport?->code }} &middot;
                {{ $flight->departure_time?->format('d M Y, H:i') }} {{ $flight->originAirport?->zoneLabel() }}
            </p>
        </div>
        <div class="flex gap-3">
            <div class="rounded-xl bg-emerald-50 px-4 py-2 text-center">
                <p class="text-xs text-emerald-700">Penumpang Lunas</p>
                <p class="text-xl font-bold text-emerald-700">{{ $totalPaid }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-2 text-center">
                <p class="text-xs text-amber-700">Menunggu Bayar</p>
                <p class="text-xl font-bold text-amber-700">{{ $totalPending }}</p>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <a href="{{ route('admin.flights.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Kembali ke daftar jadwal</a>
    </div>
</div>

@forelse ($passengers as $booking)
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-slate-100 bg-slate-50/60">
            <div class="flex items-center gap-3">
                <span class="font-mono font-bold text-slate-900">{{ $booking->booking_code }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                @if ($booking->payment)
                    <span class="text-xs text-slate-500">{{ $booking->payment->methodLabel() }}</span>
                @endif
            </div>
            <div class="text-sm text-slate-500">
                {{ $booking->total_passengers }} pax &middot;
                <span class="font-semibold text-sky-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 font-semibold">Kursi</th>
                        <th class="px-6 py-3 font-semibold">Gelar</th>
                        <th class="px-6 py-3 font-semibold">Nama Lengkap</th>
                        <th class="px-6 py-3 font-semibold">NIK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($booking->passengers as $pax)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-mono font-bold text-slate-900">{{ $pax->seat_number ?? '-' }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $pax->title ?? '-' }}</td>
                            <td class="px-6 py-3 text-slate-900">{{ $pax->full_name }}</td>
                            <td class="px-6 py-3 font-mono text-slate-500">{{ $pax->maskedNik() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-10 text-center text-slate-500">
        Belum ada penumpang untuk penerbangan ini.
    </div>
@endforelse
@endsection
