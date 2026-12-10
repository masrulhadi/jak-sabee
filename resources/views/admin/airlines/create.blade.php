@extends('layouts.admin')

@section('header', 'Tambah Maskapai')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <form action="{{ route('admin.airlines.store') }}" method="POST" class="space-y-5">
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

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Maskapai (2 huruf)</label>
            <input type="text" name="code" maxlength="2" value="{{ old('code') }}"
                class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600 uppercase" placeholder="GA" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Maskapai</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600" placeholder="Garuda Indonesia" required>
        </div>

        <div class="flex items-center space-x-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800 transition-colors">Simpan</button>
            <a href="{{ route('admin.airlines.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
