@extends('layouts.admin')

@section('header', 'Edit Jadwal Penerbangan')

@section('content')
<div class="max-w-3xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <form action="{{ route('admin.flights.update', $flight->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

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
                <input type="text" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Maskapai</label>
                <select name="airline_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    @foreach ($airlines as $airline)
                        <option value="{{ $airline->id }}" @selected(old('airline_id', $flight->airline_id) == $airline->id)>{{ $airline->code }} - {{ $airline->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Bandara Asal</label>
                <select name="origin_airport_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" @selected(old('origin_airport_id', $flight->origin_airport_id) == $airport->id)>{{ $airport->code }} - {{ $airport->city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Bandara Tujuan</label>
                <select name="destination_airport_id" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" @selected(old('destination_airport_id', $flight->destination_airport_id) == $airport->id)>{{ $airport->code }} - {{ $airport->city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Keberangkatan</label>
                <input type="datetime-local" name="departure_time" value="{{ old('departure_time', $flight->departure_time?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Kedatangan</label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time', $flight->arrival_time?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Dasar (Rp)</label>
                <input type="number" name="price" value="{{ old('price', (float) $flight->price) }}" min="0" step="1000"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Kursi (1-60)</label>
                <input type="number" name="total_seats" value="{{ old('total_seats', $flight->total_seats ?? 60) }}" min="1" max="60"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
                <p class="text-xs text-rose-600 mt-1">Perhatian: menyimpan akan me-reset semua kursi penerbangan ini.</p>
            </div>
        </div>

        {{-- Delay opsional: kosongkan ETD untuk menghapus delay. --}}
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 space-y-4">
            <div>
                <p class="text-sm font-semibold text-amber-800">Delay Penerbangan (opsional)</p>
                <p class="text-xs text-amber-700">Isi ETD bila keberangkatan mundur. Kode alasan wajib diisi saat ETD lebih lambat dari jadwal.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ETD (Perkiraan Berangkat)</label>
                    <input type="datetime-local" name="etd" value="{{ old('etd', $flight->etd?->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ETA (Perkiraan Tiba)</label>
                    <input type="datetime-local" name="eta" value="{{ old('eta', $flight->eta?->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Alasan Delay</label>
                <select name="delay_code" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600">
                    <option value="">— Tidak ada delay —</option>
                    @foreach (\App\Models\Flight::DELAY_CODES as $code => $reason)
                        <option value="{{ $code }}" @selected((string) old('delay_code', $flight->delay_code) === (string) $code)>
                            {{ $code }} — {{ $reason }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-amber-700 mt-1">ETA hanya berlaku bila ETD diisi, dan harus setelah ETD.</p>
            </div>
        </div>

        <div class="flex items-center space-x-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800 transition-colors">Perbarui</button>
            <a href="{{ route('admin.flights.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
