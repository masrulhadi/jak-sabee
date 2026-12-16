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

        {{-- Panel ubah status: hanya transisi yang sah yang ditampilkan. --}}
        <div class="mt-8 rounded-2xl border border-slate-200 p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Ubah Status Penerbangan</p>
                    <p class="text-xs text-slate-500">
                        Status saat ini:
                        @php
                            $statusBadge = match ($flight->status) {
                                \App\Models\Flight::STATUS_SCHEDULED => 'bg-emerald-100 text-emerald-700',
                                \App\Models\Flight::STATUS_BOARDING => 'bg-sky-100 text-sky-700',
                                \App\Models\Flight::STATUS_DEPARTED, \App\Models\Flight::STATUS_LANDED => 'bg-amber-100 text-amber-700',
                                \App\Models\Flight::STATUS_ARRIVED => 'bg-slate-200 text-slate-700',
                                default => 'bg-rose-100 text-rose-700',
                            };
                        @endphp
                        <span class="ml-1 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">{{ ucfirst($flight->status) }}</span>
                    </p>
                </div>
            </div>

            @php $nextStatuses = $flight->allowedNextStatuses(); @endphp

            @if (count($nextStatuses) > 0)
                <form action="{{ route('admin.flights.status', $flight) }}" method="POST" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Status berikutnya</label>
                        <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                            @foreach ($nextStatuses as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2.5 bg-sky-600 text-white rounded-xl text-sm font-medium hover:bg-sky-700">Perbarui Status</button>
                </form>
            @else
                <p class="mt-3 text-sm text-slate-500">Status final — tidak ada transisi berikutnya.</p>
            @endif
        </div>

        @if ($flight->isDelayed() || $flight->etd || $flight->eta)
            <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm">
                <p class="font-semibold text-amber-800">Informasi Delay</p>
                @if ($flight->isDelayed())
                    <p class="mt-1 text-amber-700">Mundur {{ $flight->delayMinutes() }} menit — {{ $flight->delayReason() ?? 'alasan belum diisi' }}</p>
                @endif
                <div class="mt-2 grid grid-cols-2 gap-3 text-slate-700">
                    <p>ETD: <span class="font-semibold">{{ $flight->etd?->format('d M Y, H:i') ?? '—' }}</span> {{ $flight->etd ? $flight->originAirport?->zoneLabel() : '' }}</p>
                    <p>ETA: <span class="font-semibold">{{ $flight->eta?->format('d M Y, H:i') ?? '—' }}</span> {{ $flight->eta ? $flight->destinationAirport?->zoneLabel() : '' }}</p>
                </div>
            </div>
        @endif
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
