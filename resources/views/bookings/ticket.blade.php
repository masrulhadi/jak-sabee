@extends('layouts.public')

@section('title', 'E-Ticket ' . $booking->booking_code . ' — Jak Sabee.com')

@section('content')
    @php
        $flight = $booking->flight;
        $segments = $booking->passengers->map(fn ($p) => $p->seat_number)->filter()->implode(', ');
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-4 print:hidden">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                <span class="text-sm text-slate-500">E-Ticket · {{ $booking->booking_code }}</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-sm">Pesanan Saya</a>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-950 text-white text-sm font-semibold">Cetak E-Ticket</button>
            </div>
        </div>

        <div id="eticket" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-br from-slate-950 to-sky-900 text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-sky-300">E-Ticket / Boarding Pass</p>
                        <p class="text-2xl font-extrabold mt-1"><span class="text-sky-400">Jak</span> Sabee<span class="text-slate-400">.com</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-300">Kode Booking</p>
                        <p class="font-mono text-xl font-bold">{{ $booking->booking_code }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="flex items-center justify-between">
                    <p class="font-semibold">{{ $flight?->airline?->name }} <span class="text-slate-400 font-normal">· {{ $flight?->flight_number }}</span></p>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Keberangkatan</p>
                        <p class="text-2xl font-extrabold">{{ $flight?->originAirport?->code }}</p>
                        <p class="text-sm text-slate-500">{{ $flight?->originAirport?->city }}</p>
                        <p class="mt-1 font-mono font-semibold">{{ $flight?->departure_time?->format('H:i') }} {{ $flight?->originAirport?->zoneLabel() }}</p>
                        <p class="text-xs text-slate-500">{{ $flight?->departure_time?->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Tujuan</p>
                        <p class="text-2xl font-extrabold">{{ $flight?->destinationAirport?->code }}</p>
                        <p class="text-sm text-slate-500">{{ $flight?->destinationAirport?->city }}</p>
                        <p class="mt-1 font-mono font-semibold">{{ $flight?->arrival_time?->format('H:i') }} {{ $flight?->destinationAirport?->zoneLabel() }}</p>
                        <p class="text-xs text-slate-500">{{ $flight?->arrival_time?->translatedFormat('d F Y') }}</p>
                    </div>
                </div>
                <p class="mt-4 text-center text-sm text-slate-500">{{ $flight?->originAirport?->code }} <span class="text-slate-300">———✈———</span> {{ $flight?->destinationAirport?->code }}</p>

                <div class="border-t border-dashed border-slate-200 my-6"></div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Penumpang & Kursi</p>
                        <ul class="space-y-2">
                            @foreach ($booking->passengers as $passenger)
                                <li class="flex items-center justify-between text-sm">
                                    <span class="font-medium">{{ $passenger->title ? $passenger->title . ' ' : '' }}{{ $passenger->full_name }}</span>
                                    <span class="font-mono font-bold text-sky-600">{{ $passenger->seat_number }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div id="qr-code" class="p-2 bg-white border border-slate-200 rounded-lg"></div>
                        <span class="mt-1.5 font-mono text-xs font-semibold text-slate-600">{{ $booking->booking_code }}</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center text-xs">
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-400">Kursi</p><p class="font-bold text-slate-800">{{ $segments ?: '-' }}</p></div>
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-400">Penumpang</p><p class="font-bold text-slate-800">{{ $booking->total_passengers }}</p></div>
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-400">Metode</p><p class="font-bold text-slate-800">{{ $booking->payment?->methodLabel() }}</p></div>
                    <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-400">Total</p><p class="font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p></div>
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">Tunjukkan E-Ticket ini beserta identitas (KTP) saat check-in. E-Ticket simulasi, bukan tiket penerbangan sungguhan.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<style>
@media print {
    body { background: #fff !important; }
    header, footer, .print\:hidden { display: none !important; }
    main { max-width: 100% !important; padding: 0 !important; }
    #eticket { border: none !important; box-shadow: none !important; }
    #qr-code { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
<script src="{{ asset('js/qrcode.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const qrContainer = document.getElementById('qr-code');
        if (qrContainer && typeof QRCode !== 'undefined') {
            qrContainer.innerHTML = '';
            new QRCode(qrContainer, {
                text: @json($booking->booking_code),
                width: 128,
                height: 128,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    });
</script>
@endpush