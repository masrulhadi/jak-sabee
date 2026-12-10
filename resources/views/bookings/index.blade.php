@extends('layouts.public')

@section('title', 'Pesanan Saya — Jak Sabee.com')

@section('content')
    <h1 class="text-2xl font-extrabold mb-1">Pesanan Saya</h1>
    <p class="text-sm text-slate-500 mb-6">Riwayat dan status semua pemesanan tiket Anda.</p>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    @forelse ($bookings as $booking)
        @php $leavingSoon = $booking->isPending() && $booking->hasTimedOut(); @endphp
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-bold text-slate-900">{{ $booking->booking_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                    </div>
                    <p class="mt-1 font-semibold">{{ $booking->flight?->airline?->name }} · {{ $booking->flight?->flight_number }}</p>
                    <p class="text-sm text-slate-500">
                        {{ $booking->flight?->originAirport?->code }} → {{ $booking->flight?->destinationAirport?->code }}
                        · {{ $booking->flight?->departure_time?->translatedFormat('d M Y, H:i') }} {{ $booking->flight?->originAirport?->zoneLabel() }}
                        · {{ $booking->total_passengers }} penumpang
                    </p>
                </div>
                <div class="flex items-center justify-between md:justify-end gap-4 md:min-w-[240px]">
                    <div class="text-right">
                        <p class="text-lg font-extrabold text-sky-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-500">{{ $booking->payment?->methodLabel() ?? 'Metode belum dipilih' }}</p>
                    </div>
                    <div class="flex flex-col gap-2">
                        @if ($booking->isPending())
                            <a href="{{ route('payments.show', $booking) }}" class="px-4 py-2 rounded-xl bg-slate-950 text-white text-sm font-semibold text-center hover:bg-slate-800">Lanjutkan Bayar</a>
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                  onsubmit="return confirm('Batalkan pesanan {{ $booking->booking_code }}? Kursi akan dilepas.')">
                                @csrf
                                <button class="w-full px-4 py-2 rounded-xl border border-rose-200 text-rose-600 text-sm font-semibold hover:bg-rose-50">Batalkan</button>
                            </form>
                        @elseif ($booking->isPaid())
                            <a href="{{ route('bookings.ticket', $booking) }}" class="px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold text-center hover:bg-sky-700">Lihat E-Ticket</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-100 p-10 text-center">
            <p class="text-lg font-semibold">Belum ada pesanan</p>
            <p class="text-sm text-slate-500 mt-1">Mulai cari penerbangan dan pesan tiket pertama Anda.</p>
            <a href="{{ route('flights.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-sky-600 text-white text-sm font-semibold">Cari Penerbangan</a>
        </div>
    @endforelse

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
