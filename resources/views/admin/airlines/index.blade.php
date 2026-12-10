@extends('layouts.admin')

@section('header', 'Kelola Maskapai')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Daftar Maskapai Nasional</h3>
        <a href="{{ route('admin.airlines.create') }}" class="px-4 py-2 bg-slate-950 text-white rounded-xl text-sm font-medium hover:bg-slate-800 transition-colors">
            + Tambah Maskapai
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Kode</th>
                    <th class="px-6 py-4 font-semibold">Nama Maskapai</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($airlines as $airline)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-sky-600">{{ $airline->code }}</td>
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $airline->name }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.airlines.edit', $airline->id) }}" class="text-sky-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.airlines.destroy', $airline->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline" onclick="return confirm('Hapus maskapai ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Belum ada data maskapai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-slate-100">{{ $airlines->links() }}</div>
</div>
@endsection
