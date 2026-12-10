@extends('layouts.admin')

@section('header', 'Tambah Jadwal Penerbangan')

@section('content')
<div class="max-w-3xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <form action="{{ route('admin.flights.store') }}" method="POST" class="space-y-5">
        @csrf

        @if ($errors->any())
            <div class="p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">No. Penerbangan</label>
                <input type="text" name="flight_number" value="{{ old('flight_number') }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" placeholder="GA-143" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Maskapai</label>
                <select name="airline_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    <option value="">-- Pilih Maskapai --</option>
                    @foreach ($airlines as $airline)
                        <option value="{{ $airline->id }}" @selected(old('airline_id') == $airline->id)>{{ $airline->code }} - {{ $airline->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Bandara Asal</label>
                <select name="origin_airport_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    <option value="">-- Pilih Asal --</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" @selected(old('origin_airport_id') == $airport->id)>{{ $airport->iata_code }} - {{ $airport->city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Bandara Tujuan</label>
                <select name="destination_airport_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    <option value="">-- Pilih Tujuan --</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" @selected(old('destination_airport_id') == $airport->id)>{{ $airport->iata_code }} - {{ $airport->city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Keberangkatan</label>
                <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Kedatangan</label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Dasar (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" step="1000"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" placeholder="1450000" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Kursi (1-60)</label>
                <input type="number" name="total_seats" value="{{ old('total_seats', 60) }}" min="1" max="60"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                <p class="text-xs text-slate-500 mt-1">Kursi akan otomatis dibuat (1A&ndash;10F).</p>
            </div>
        </div>

        <div class="flex items-center space-x-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800 transition-colors">Simpan &amp; Generate Kursi</button>
            <a href="{{ route('admin.flights.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
