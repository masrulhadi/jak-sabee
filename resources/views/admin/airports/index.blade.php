@extends('layouts.admin')

@section('header', 'Kelola Bandara')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Daftar Bandara Domestik</h3>
        <a href="{{ route('admin.airports.create') }}" class="px-4 py-2 bg-slate-950 text-white rounded-xl text-sm font-medium hover:bg-slate-800 transition-colors">
            + Tambah Bandara
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">IATA</th>
                    <th class="px-6 py-4 font-semibold">Nama Bandara</th>
                    <th class="px-6 py-4 font-semibold">Kota</th>
                    <th class="px-6 py-4 font-semibold">Provinsi</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($airports as $airport)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-sky-600">{{ $airport->code }}</td>
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $airport->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $airport->city }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $airport->province }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.airports.edit', $airport->id) }}" class="text-sky-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.airports.destroy', $airport->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline" onclick="return confirm('Hapus bandara ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data bandara.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-slate-100">
        {{ $airports->links() }}
    </div>
</div>
@endsection
