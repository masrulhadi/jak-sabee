@extends('layouts.admin')

@section('header', 'Monitoring Transaksi')

@section('content')
<div class="space-y-6">

    {{-- Ringkasan jumlah per status --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $summaryStyles = [
                \App\Models\Booking::STATUS_PENDING => 'bg-amber-50 border-amber-200 text-amber-800',
                \App\Models\Booking::STATUS_PAID => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                \App\Models\Booking::STATUS_EXPIRED => 'bg-rose-50 border-rose-200 text-rose-800',
                \App\Models\Booking::STATUS_CANCELLED => 'bg-slate-50 border-slate-200 text-slate-700',
            ];
        @endphp
        @foreach ([
            \App\Models\Booking::STATUS_PENDING => 'Menunggu Bayar',
            \App\Models\Booking::STATUS_PAID => 'Lunas',
            \App\Models\Booking::STATUS_EXPIRED => 'Kadaluarsa',
            \App\Models\Booking::STATUS_CANCELLED => 'Dibatalkan',
        ] as $key => $label)
            <a href="{{ route('admin.transactions.index', ['status' => $key]) }}"
               class="rounded-2xl border p-5 transition-colors hover:opacity-80 {{ $summaryStyles[$key] }} {{ $status === $key ? 'ring-2 ring-sky-500' : '' }}">
                <p class="text-xs font-medium uppercase tracking-wider">{{ $label }}</p>
                <p class="mt-1 text-3xl font-extrabold">{{ $counts[$key] }}</p>
            </a>
        @endforeach
    </div>

    {{-- Filter & pencarian --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="p-6 border-b border-slate-100 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[220px]">
                <label for="search" class="block text-xs font-medium text-slate-600 mb-1">Cari kode booking, pelanggan, atau no. penerbangan</label>
                <input id="search" name="search" type="text" value="{{ $search }}"
                       class="w-full rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600"
                       placeholder="mis. JSB-ABC123">
            </div>
            <div>
                <label for="status" class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select id="status" name="status" class="rounded-xl border-slate-300 focus:border-sky-600 focus:ring-sky-600">
                    <option value="">Semua status</option>
                    @foreach ([
                        \App\Models\Booking::STATUS_PENDING => 'Menunggu Bayar',
                        \App\Models\Booking::STATUS_PAID => 'Lunas',
                        \App\Models\Booking::STATUS_EXPIRED => 'Kadaluarsa',
                        \App\Models\Booking::STATUS_CANCELLED => 'Dibatalkan',
                    ] as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 bg-sky-600 text-white rounded-xl text-sm font-medium hover:bg-sky-700">Terapkan</button>
            @if ($search !== '' || $status !== null)
                <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Kode PNR</th>
                        <th class="px-6 py-4 font-semibold">Pelanggan</th>
                        <th class="px-6 py-4 font-semibold">Penerbangan</th>
                        <th class="px-6 py-4 font-semibold">Metode</th>
                        <th class="px-6 py-4 font-semibold">Total</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-mono font-medium text-slate-900">{{ $booking->booking_code }}</td>
                            <td class="px-6 py-4">{{ $booking->user?->name ?? '—' }}</td>
                            <td class="px-6 py-4">
                                {{ $booking->flight?->flight_number ?? '—' }}
                                ({{ $booking->flight?->originAirport?->code ?? '?' }} &rarr; {{ $booking->flight?->destinationAirport?->code ?? '?' }})
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->payment?->methodLabel() ?? '—' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    // Class status ditulis statis agar bisa dideteksi Tailwind saat build.
                                    $statusBadge = match ($booking->status) {
                                        \App\Models\Booking::STATUS_PAID => 'bg-emerald-100 text-emerald-700',
                                        \App\Models\Booking::STATUS_PENDING => 'bg-amber-100 text-amber-700',
                                        \App\Models\Booking::STATUS_EXPIRED => 'bg-rose-100 text-rose-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">{{ $booking->statusLabel() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($booking->flight)
                                    <a href="{{ route('admin.flights.manifest', $booking->flight_id) }}"
                                       class="text-sky-600 font-medium hover:underline">Lihat Manifes</a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-slate-500">Tidak ada transaksi yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-slate-100">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
