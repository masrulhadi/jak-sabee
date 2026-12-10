@extends('layouts.admin')

@section('header', 'Detail Penerbangan')

@section('content')
@php
    $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
    $statusStyle = [
        'available' => 'bg-white border border-slate-200 text-slate-600',
        'locked'    => 'bg-amber-100 border border-amber-300 text-amber-700',
        'booked'    => 'bg-slate-800 text-white',
    ];
@endphp

<div class="grid gap-6 xl:grid-cols-[1.1fr_1fr]">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
        <dl class="grid grid-cols-2 gap-6">
            <div><dt class="text-sm text-slate-500">No. Penerbangan</dt><dd class="text-lg font-bold text-sky-600 font-mono">{{ $flight->flight_number }}</dd></div>
            <div><dt class="text-sm text-slate-500">Maskapai</dt><dd class="text-slate-900">{{ $flight->airline?->name }}</dd></div>
            <div><dt class="text-sm text-slate-500">Rute</dt><dd class="text-slate-900">{{ $flight->originAirport?->code }} &rarr; {{ $flight->destinationAirport?->code }}</dd></div>
            <div><dt class="text-sm text-slate-500">Status</dt><dd class="text-slate-900">{{ ucfirst($flight->status) }}</dd></div>
            <div><dt class="text-sm text-slate-500">Keberangkatan</dt><dd class="text-slate-900">{{ $flight->departure_time?->format('d M Y, H:i') }} {{ $flight->originAirport?->zoneLabel() }}</dd></div>
            <div><dt class="text-sm text-slate-500">Kedatangan</dt><dd class="text-slate-900">{{ $flight->arrival_time?->format('d M Y, H:i') }} {{ $flight->destinationAirport?->zoneLabel() }}</dd></div>
            <div><dt class="text-sm text-slate-500">Durasi</dt><dd class="text-slate-900">{{ $flight->duration }}</dd></div>
            <div><dt class="text-sm text-slate-500">Kapasitas</dt><dd class="text-slate-900">{{ $flight->total_seats }} kursi</dd></div>
            <div><dt class="text-sm text-slate-500">Harga Dasar</dt><dd class="text-slate-900 font-semibold text-sky-600">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</dd></div>
        </dl>
        <div class="flex items-center space-x-3 mt-8">
            <a href="{{ route('admin.flights.edit', $flight->id) }}" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800">Edit</a>
            <a href="{{ route('admin.flights.manifest', $flight->id) }}" class="px-5 py-2.5 bg-sky-600 text-white rounded-xl font-medium hover:bg-sky-700">Lihat Manifes</a>
            <a href="{{ route('admin.flights.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100">Kembali</a>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold">Denah Kursi</h2>
            <div class="flex gap-3 text-xs text-slate-500">
                <span class="flex items-center gap-1"><span class="h-3 w-3 rounded bg-white border border-slate-200"></span>Tersedia</span>
                <span class="flex items-center gap-1"><span class="h-3 w-3 rounded bg-amber-300"></span>Terkunci</span>
                <span class="flex items-center gap-1"><span class="h-3 w-3 rounded bg-slate-800"></span>Terjual</span>
            </div>
        </div>

        <div class="max-w-sm mx-auto">
            <div class="grid grid-cols-6 gap-2 text-center text-[11px] font-semibold text-slate-400 mb-1">
                @foreach (['A', 'B', 'C'] as $c) <span>{{ $c }}</span> @endforeach
                <span></span>
                @foreach (['D', 'E', 'F'] as $c) <span>{{ $c }}</span> @endforeach
            </div>
            @foreach ($seatMap as $row => $seatsInRow)
                <div class="grid grid-cols-6 gap-2 mb-1.5">
                    @foreach ($cols as $col)
                        @php $seat = $seatsInRow[$col] ?? null; @endphp
                        @if ($seat)
                            <div class="h-9 rounded-lg flex items-center justify-center text-[11px] font-medium {{ $statusStyle[$seat->status] ?? 'bg-slate-100 text-slate-400' }}"
                                 title="{{ $seat->seat_number }} · {{ ucfirst($seat->status) }}{{ $seat->passenger ? ' · ' . $seat->passenger->full_name : '' }}">
                                {{ $seat->seat_number }}
                            </div>
                        @else
                            <div class="h-9 rounded-lg bg-slate-50"></div>
                        @endif
                        @if ($col === 'C')
                            <span class="col-span-6 h-2 block sm:hidden"></span>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
