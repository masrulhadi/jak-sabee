@extends('layouts.admin')

@section('header', 'Detail Maskapai')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
    <dl class="space-y-4">
        <div><dt class="text-sm text-slate-500">Kode</dt><dd class="text-lg font-bold text-sky-600 font-mono">{{ $airline->code }}</dd></div>
        <div><dt class="text-sm text-slate-500">Nama</dt><dd class="text-lg font-semibold text-slate-900">{{ $airline->name }}</dd></div>
    </dl>
    <div class="flex items-center space-x-3 mt-8">
        <a href="{{ route('admin.airlines.edit', $airline->id) }}" class="px-5 py-2.5 bg-slate-950 text-white rounded-xl font-medium hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.airlines.index') }}" class="px-5 py-2.5 text-slate-600 rounded-xl hover:bg-slate-100">Kembali</a>
    </div>
</div>
@endsection
