@extends('layouts.admin')

@section('header', 'Detail Penerbangan')

@section('content')
<div class="max-w-3xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <dl class="grid grid-cols-2 gap-6">
        <div><dt class="text-sm text-slate-500">No. Penerbangan</dt><dd class="text-lg font-bold text-sky-600 font-mono">{{ $flight->flight_number }}</dd></div>
        <div><dt class="text-sm text-slate-500">Maskapai</dt><dd class="text-slate-900">{{ $flight->airline?->name }}</dd></div>
        <div><dt class="text-sm text-slate-500">Rute</dt><dd class="text-slate-900">{{ $flight->originAirport?->iata_code }} &rarr; {{ $flight->destinationAirport?->iata_code }}</dd></div>
        <div><dt class="text-sm text-slate-500">Status</dt><dd class="text-slate-900">{{ ucfirst($flight->status) }}</dd></div>
        <div><dt class="text-sm text-slate-500">Keberangkatan</dt><dd class="text-slate-900">{{ $flight->departure_time?->format('d M Y, H:i') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Kedatangan</dt><dd class="text-slate-900">{{ $flight->arrival_time?->format('d M Y, H:i') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Harga Dasar</dt><dd class="text-slate-900">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</dd></div>
        <div><dt class="text-sm text-slate-500">Kapasitas</dt><dd class="text-slate-900">{{ $flight->total_seats }} kursi</dd></div>
    </dl>
    <div class="flex items-center space-x-3 mt-8">
        <a href="{{ route('admin.flights.edit', $flight->id) }}" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.flights.manifest', $flight->id) }}" class="px-5 py-2.5 bg-sky-600 text-white rounded-xl font-medium hover:bg-sky-700">Lihat Manifes</a>
        <a href="{{ route('admin.flights.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100">Kembali</a>
    </div>
</div>
@endsection
