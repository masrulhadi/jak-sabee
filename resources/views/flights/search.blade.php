@extends('layouts.public')

@section('title', 'Hasil Pencarian — Jak Sabee.com')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-slate-500">Hasil pencarian</p>
            <h2 class="text-2xl font-extrabold">
                {{ $origin->code }} <span class="text-slate-400">→</span> {{ $destination->code }}
                <span class="text-base font-medium text-slate-500">· {{ \Carbon\Carbon::parse($data['date'])->translatedFormat('d M Y') }} · {{ $passengers }} penumpang</span>
            </h2>
            <p class="text-sm text-slate-500">{{ $origin->city }} → {{ $destination->city }}</p>
        </div>
        <a href="{{ route('flights.index') }}" class="text-sm font-medium text-sky-600 hover:underline">← Ubah pencarian</a>
    </div>

    <div class="flex items-center gap-2 mb-4 text-sm">
        <span class="text-slate-500">Urutkan:</span>
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'departure']) }}"
           class="px-3 py-1.5 rounded-full {{ $sort === 'departure' ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Jam Terawal</a>
        <a href="{{ request()->fullUrlWithQuery(['sort' => 'price']) }}"
           class="px-3 py-1.5 rounded-full {{ $sort === 'price' ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Harga Termurah</a>
    </div>

    @forelse ($flights as $flight)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="h-11 w-11 shrink-0 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                        {{ $flight->airline?->code }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $flight->airline?->name }} <span class="text-slate-400 font-normal">· {{ $flight->flight_number }}</span></p>

                        @if ($flight->isDelayed() || $flight->status === 'delayed' || $flight->etd || $flight->eta)
                            @php $isDelayed = $flight->isDelayed() || $flight->status === 'delayed'; @endphp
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
                        <p class="text-xs {{ $flight->available_seats <= 10 ? 'text-rose-600' : 'text-slate-500' }}">
                            {{ $flight->available_seats }} kursi tersisa
                        </p>
                    </div>
                    <a href="{{ route('bookings.create', ['flight' => $flight->id, 'passengers' => $passengers]) }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-950 text-white text-sm font-semibold hover:bg-slate-800">Pilih Tiket</a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-100 p-10 text-center">
            <p class="text-lg font-semibold">Tidak ada penerbangan tersedia</p>
            <p class="text-sm text-slate-500 mt-1">Coba ubah tanggal atau pilih rute lain. Tiket tidak dijual dalam 30 menit terakhir sebelum keberangkatan.</p>
            <a href="{{ route('flights.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold">Cari lagi</a>
        </div>
    @endforelse
@endsection
