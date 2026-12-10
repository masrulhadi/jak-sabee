@extends('layouts.admin')

@section('header', 'Manifes Penumpang')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">Penerbangan</p>
            <p class="text-lg font-bold text-slate-900">{{ $flight->flight_number }} &middot; {{ $flight->airline?->name }}</p>
            <p class="text-slate-600">{{ $flight->originAirport?->iata_code }} &rarr; {{ $flight->destinationAirport?->iata_code }} &middot; {{ $flight->departure_time?->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('admin.flights.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100">Kembali</a>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Kursi</th>
                    <th class="px-6 py-4 font-semibold">Kelas</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold">NIK</th>
                    <th class="px-6 py-4 font-semibold">Penumpang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($seats as $seat)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-slate-900">{{ $seat['seat_number'] }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ ucfirst($seat['seat_class']) }}</td>
                    <td class="px-6 py-4">
                        @if ($seat['status'] === 'booked')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Terisi</span>
                        @elseif ($seat['status'] === 'locked')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Terkunci</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">Kosong</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-mono text-slate-700">{{ $seat['nik'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-900">{{ $seat['passenger_name'] ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada kursi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
