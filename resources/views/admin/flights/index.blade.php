@extends('layouts.admin')

@section('header', 'Kelola Jadwal Penerbangan')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Daftar Jadwal Penerbangan</h3>
        <a href="{{ route('admin.flights.create') }}" class="px-4 py-2 bg-slate-950 text-white rounded-xl text-sm font-medium hover:bg-slate-800 transition-colors">
            + Tambah Jadwal
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">No. Penerbangan</th>
                    <th class="px-6 py-4 font-semibold">Rute</th>
                    <th class="px-6 py-4 font-semibold">Keberangkatan</th>
                    <th class="px-6 py-4 font-semibold">Harga</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($flights as $flight)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-sky-600">{{ $flight->flight_number }}</td>
                    <td class="px-6 py-4">
                        <span class="font-medium text-slate-900">{{ $flight->originAirport?->code }}</span>
                        <span class="text-slate-400 mx-1">&rarr;</span>
                        <span class="font-medium text-slate-900">{{ $flight->destinationAirport?->code }}</span>
                        <span class="block text-xs text-slate-500">{{ $flight->airline?->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $flight->departure_time?->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $badge = match($flight->status) {
                                'active', 'scheduled' => 'bg-emerald-100 text-emerald-700',
                                'cancelled', 'full' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($flight->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.flights.show', $flight->id) }}" class="text-slate-600 hover:underline">Detail</a>
                        <a href="{{ route('admin.flights.manifest', $flight->id) }}" class="text-slate-600 hover:underline">Manifes</a>
                        <a href="{{ route('admin.flights.edit', $flight->id) }}" class="text-sky-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.flights.destroy', $flight->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline" onclick="return confirm('Hapus jadwal ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada jadwal penerbangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-slate-100">{{ $flights->links() }}</div>
</div>
@endsection
