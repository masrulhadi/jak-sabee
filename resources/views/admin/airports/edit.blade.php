@extends('layouts.admin')

@section('header', 'Edit Bandara')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <form action="{{ route('admin.airports.update', $airport->id) }}" method="POST" class="space-y-5">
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

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode IATA</label>
            <input type="text" name="code" maxlength="3" value="{{ old('code', $airport->code) }}"
                class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 uppercase" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bandara</label>
            <input type="text" name="name" value="{{ old('name', $airport->name) }}"
                class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kota</label>
                <input type="text" name="city" value="{{ old('city', $airport->city) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Provinsi</label>
                <input type="text" name="province" value="{{ old('province', $airport->province) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Zona Waktu</label>
            <select name="timezone" class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600">
                @foreach (['Asia/Jakarta' => 'WIB (UTC+7)', 'Asia/Makassar' => 'WITA (UTC+8)', 'Asia/Jayapura' => 'WIT (UTC+9)'] as $zone => $label)
                    <option value="{{ $zone }}" @selected(old('timezone', $airport->timezone ?? 'Asia/Jakarta') === $zone)>{{ $label }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Dipakai untuk menghitung jam dan durasi penerbangan.</p>
        </div>

        <div class="flex items-center space-x-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800 transition-colors">Perbarui</button>
            <a href="{{ route('admin.airports.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
