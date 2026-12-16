@extends('layouts.public')

@section('title', 'Instruksi Pembayaran — Jak Sabee.com')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="max-w-2xl mx-auto space-y-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Midtrans Snap Simulator</p>
                    <h1 class="text-xl font-extrabold">{{ $payment->methodLabel() }}</h1>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Sisa Waktu</p>
                    <p class="font-mono font-bold text-rose-600" data-countdown="{{ $secondsRemaining }}">--:--</p>
                </div>
            </div>

            <div class="my-4 rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Order ID</span><span class="font-mono font-semibold">{{ $payment->transaction_id }}</span></div>
                <div class="flex justify-between mt-1"><span class="text-slate-500">Kode Booking</span><span class="font-mono font-semibold">{{ $booking->booking_code }}</span></div>
                <div class="flex justify-between mt-1"><span class="text-slate-500">Total Tagihan</span><span class="font-bold text-sky-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
            </div>

            @if ($payment->isVirtualAccount())
                <div class="rounded-xl border border-sky-200 bg-sky-50 p-4">
                    <p class="text-xs text-sky-700">Nomor Virtual Account (simulasi)</p>
                    <div class="flex items-center justify-between mt-1">
                        <p class="font-mono text-xl font-bold tracking-wider text-slate-900">{{ $payment->virtualAccountNumber() }}</p>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $payment->virtualAccountNumber() }}'); this.textContent='Tersalin';"
                                class="text-sm font-semibold text-sky-700 hover:underline">Salin</button>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Bayar sebelum batas waktu. Nomor ini tidak nyata dan hanya untuk demo.</p>
                </div>
            @else
                <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-center">
                    <p class="text-xs text-sky-700 mb-2">QRIS (simulasi)</p>
                    <div id="qris-code" class="mx-auto p-2 bg-white border border-slate-200 rounded-lg w-fit"></div>
                    <p class="mt-2 font-mono text-xs font-semibold text-slate-600">{{ $payment->transaction_id }}</p>
                    <p class="text-xs text-slate-500 mt-2">Pindai dengan aplikasi pembayaran. QR ini simulasi, tidak terhubung ke gateway mana pun.</p>
                </div>
            @endif

            {{-- Panel Simulator Callback --}}
            <div class="mt-5 rounded-xl border-2 border-dashed border-slate-300 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-3">Panel Simulator Callback (Khusus Testing &amp; Demo Lokal)</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <form action="{{ route('payments.success', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button class="w-full py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700">✓ Simulasi Bayar Sukses</button>
                    </form>
                    <form action="{{ route('payments.failure', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button class="w-full py-3 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700">✕ Simulasi Gagal / Expire</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('bookings.index') }}" class="text-sm text-slate-500 hover:underline">Bayar nanti (dari Pesanan Saya)</a>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Skrip QR hanya dimuat untuk metode QRIS. --}}
@if (! $payment->isVirtualAccount())
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
@endif
<script>
document.querySelectorAll('[data-countdown]').forEach(el => {
    let s = parseInt(el.dataset.countdown, 10) || 0;
    const tick = () => {
        const m = String(Math.floor(s / 60)).padStart(2, '0');
        const x = String(s % 60).padStart(2, '0');
        el.textContent = `${m}:${x}`;
        if (s <= 0) { clearInterval(t); return; }
        s--;
    };
    tick();
    const t = setInterval(tick, 1000);
});

@if (! $payment->isVirtualAccount())
    // QRIS simulasi: isi QR memuat merchant, transaction_id, dan nominal
    // agar terlihat informatif saat dipindai, tanpa mengirim ke gateway.
    (function () {
        const container = document.getElementById('qris-code');
        if (!container || typeof QRCode === 'undefined') return;
        container.innerHTML = '';
        new QRCode(container, {
            text: @json('JAKSABEE.QRIS.'.$payment->transaction_id.'.'.((int) $booking->total_price)),
            width: 144,
            height: 144,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    })();
@endif
</script>
@endpush
