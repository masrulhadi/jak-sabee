@extends('layouts.public')

@section('title', 'Hasil Pencarian — Jak Sabee.com')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    @php
        $searchDate = \Carbon\Carbon::parse($data['date'])->locale('id');
        $editSearchUrl = route('flights.index', [
            'origin' => $origin->id,
            'destination' => $destination->id,
            'date' => $data['date'],
            'passengers' => $passengers,
        ]);
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-slate-500">Hasil pencarian</p>
            <h2 class="text-2xl font-extrabold">
                {{ $origin->code }} <span class="text-slate-400">→</span> {{ $destination->code }}
                <span class="text-base font-medium text-slate-500">· {{ $searchDate->translatedFormat('d F Y') }} · {{ $passengers }} penumpang</span>
            </h2>
            <p class="text-sm text-slate-500">{{ $origin->city }} → {{ $destination->city }}</p>
        </div>
        <a href="{{ $editSearchUrl }}" class="text-sm font-medium text-sky-600 hover:underline">← Ubah pencarian</a>
    </div>

    @if ($flights->isNotEmpty())
        <div class="flex items-center gap-2 mb-4 text-sm">
            <span class="text-slate-500">Urutkan:</span>
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'departure']) }}"
               class="px-3 py-1.5 rounded-full {{ $sort === 'departure' ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Jam Terawal</a>
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'price']) }}"
               class="px-3 py-1.5 rounded-full {{ $sort === 'price' ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Harga Termurah</a>
        </div>
    @endif

    @forelse ($flights as $flight)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="h-11 w-11 shrink-0 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                        {{ $flight->airline?->code }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $flight->airline?->name }} <span class="text-slate-400 font-normal">· {{ $flight->flight_number }}</span></p>

                        @if ($flight->isDelayed() || $flight->etd || $flight->eta)
                            @php $isDelayed = $flight->isDelayed(); @endphp
                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 font-semibold">
                                    {{ $isDelayed ? 'Delay'.($flight->delayMinutes() > 0 ? ' '.$flight->delayMinutes().' menit' : '') : 'Jadwal Diperbarui' }}
                                </span>
                                @if ($flight->delayReason())
                                    <span class="text-slate-500">{{ $flight->delayReason() }}</span>
                                @endif
                                @if ($flight->etd)
                                    <span class="font-semibold text-slate-700">ETD {{ $flight->etd->format('H:i') }} {{ $flight->originAirport?->zoneLabel() }}</span>
                                @endif
                                @if ($flight->eta)
                                    <span class="font-semibold text-slate-700">ETA {{ $flight->eta->format('H:i') }} {{ $flight->destinationAirport?->zoneLabel() }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="mt-1 flex items-center gap-3 text-sm">
                            <span class="font-bold text-lg">{{ $flight->departure_time?->format('H:i') }}</span>
                            <span class="text-slate-400">{{ $flight->originAirport?->code }}</span>
                            <span class="flex-1 min-w-[60px] border-t border-dashed border-slate-300 relative">
                                <span class="absolute -top-2 left-1/2 -translate-x-1/2 text-[10px] text-slate-400 bg-white px-1">{{ $flight->duration }}</span>
                            </span>
                            <span class="text-slate-400">{{ $flight->destinationAirport?->code }}</span>
                            <span class="font-bold text-lg">{{ $flight->arrival_time?->format('H:i') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between md:justify-end gap-4 md:min-w-[220px]">
                    <div class="text-right">
                        <p class="text-xs text-slate-500">Mulai dari</p>
                        <p class="text-xl font-extrabold text-sky-600">Rp {{ number_format($flight->price, 0, ',', '.') }}</p>
                        <p class="text-xs {{ $flight->available_seats <= \App\Models\Flight::LOW_SEATS_THRESHOLD ? 'text-rose-600' : 'text-slate-500' }}">
                            {{ $flight->available_seats }} kursi tersisa
                        </p>
                    </div>
                    <a href="{{ route('bookings.create', ['flight' => $flight->id, 'passengers' => $passengers]) }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-950 text-white text-sm font-semibold hover:bg-slate-800">Pilih Tiket</a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 sm:p-10 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                </svg>
            </div>

            @if ($emptyReason === 'route')
                <h3 class="mt-4 text-lg font-extrabold">Rute langsung belum tersedia</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Data demo belum memiliki penerbangan langsung {{ $origin->code }} → {{ $destination->code }}.
                    @if ($popularRoutes->isNotEmpty())
                        Coba salah satu rute yang sudah tersedia:
                    @else
                        Coba ubah bandara asal atau tujuan.
                    @endif
                </p>
                @if ($popularRoutes->isNotEmpty())
                    <div class="mt-5 flex flex-wrap justify-center gap-2">
                        @foreach ($popularRoutes as $route)
                            <a href="{{ route('flights.search', [
                                    'origin' => $route->origin_airport_id,
                                    'destination' => $route->destination_airport_id,
                                    'date' => \Carbon\Carbon::parse($route->next_departure)->toDateString(),
                                    'passengers' => $passengers,
                                ]) }}"
                               class="rounded-full border border-slate-200 px-3 py-1.5 text-sm text-slate-600 hover:border-sky-400 hover:text-sky-600">
                                {{ $route->originAirport?->code }} → {{ $route->destinationAirport?->code }}
                                <span class="text-xs text-slate-400">{{ $route->originAirport?->city }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            @elseif ($emptyReason === 'date')
                <h3 class="mt-4 text-lg font-extrabold">Tidak ada jadwal pada tanggal ini</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Rute {{ $origin->code }} → {{ $destination->code }} tersedia, tetapi belum ada penerbangan
                    pada {{ $searchDate->translatedFormat('d F Y') }}.
                </p>
            @elseif ($emptyReason === 'seats')
                <h3 class="mt-4 text-lg font-extrabold">Kursi tidak mencukupi</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Penerbangan {{ $origin->code }} → {{ $destination->code }} pada
                    {{ $searchDate->translatedFormat('d F Y') }} tersisa kurang dari
                    {{ $passengers }} kursi. Kurangi jumlah penumpang atau pilih tanggal lain.
                </p>
            @elseif ($emptyReason === 'cutoff')
                <h3 class="mt-4 text-lg font-extrabold">Tiket tidak bisa dipesan</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Jadwal pada tanggal ini sudah melewati batas penjualan
                    {{ \App\Models\Flight::MIN_LEAD_MINUTES }} menit sebelum keberangkatan.
                </p>
            @elseif ($emptyReason === 'not_scheduled')
                <h3 class="mt-4 text-lg font-extrabold">Jadwal tidak dijual</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Penerbangan pada tanggal ini sudah tidak berstatus terjadwal
                    (misalnya dibatalkan atau sudah berangkat).
                </p>
            @else
                <h3 class="mt-4 text-lg font-extrabold">Tidak ada penerbangan tersedia</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Coba ubah tanggal atau pilih rute lain.
                </p>
            @endif

            @if ($alternativeDates->isNotEmpty())
                <p class="mt-5 text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal terdekat</p>
                <div class="mt-2 flex flex-wrap justify-center gap-2">
                    @foreach ($alternativeDates as $alternative)
                        <a href="{{ route('flights.search', [
                                'origin' => $origin->id,
                                'destination' => $destination->id,
                                'date' => $alternative['date'],
                                'passengers' => $passengers,
                            ]) }}"
                           class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:border-sky-400 hover:text-sky-600">
                            <span class="font-semibold">{{ \Carbon\Carbon::parse($alternative['date'])->locale('id')->translatedFormat('d M') }}</span>
                            <span class="ml-1 text-xs text-slate-400">mulai Rp {{ number_format($alternative['price'], 0, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>
            @elseif ($emptyReason === 'date')
                <p class="mx-auto mt-4 max-w-md text-sm text-slate-400">
                    Belum ada jadwal terdekat dalam sepekan. Coba pilih tanggal lain.
                </p>
            @endif

            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <a href="{{ $editSearchUrl }}"
                   class="px-4 py-2 rounded-xl bg-slate-950 text-white text-sm font-semibold hover:bg-slate-800">
                    Ubah pencarian
                </a>
                <a href="{{ route('flights.index') }}"
                   class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-600">
                    Mulai pencarian baru
                </a>
            </div>
        </div>
    @endforelse
@endsection
