@extends('layouts.public')

@section('title', 'Pembayaran — Jak Sabee.com')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Fake Midtrans Snap</p>
                    <h1 class="text-xl font-extrabold">Pilih Metode Pembayaran</h1>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Sisa Waktu</p>
                    <p class="font-mono font-bold text-rose-600" data-countdown="{{ $secondsRemaining }}">--:--</p>
                </div>
            </div>

            <div class="my-4 rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Kode Booking</span><span class="font-mono font-semibold">{{ $booking->booking_code }}</span></div>
                <div class="flex justify-between mt-1"><span class="text-slate-500">Penerbangan</span><span>{{ $booking->flight?->airline?->name }} · {{ $booking->flight?->flight_number }}</span></div>
                <div class="flex justify-between mt-1"><span class="text-slate-500">Total Tagihan</span><span class="font-bold text-sky-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
            </div>

            <form action="{{ route('payments.method', $booking) }}" method="POST" class="space-y-2">
                @csrf
                @foreach ($methods as $key => $method)
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 cursor-pointer hover:border-sky-500 has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50">
                        <input type="radio" name="payment_method" value="{{ $key }}" required
                               @checked($booking->payment?->payment_method === $key)
                               class="text-sky-600 focus:ring-sky-600">
                        <span class="font-medium text-sm">{{ $method['label'] }}</span>
                        <span class="ml-auto text-xs text-slate-400">{{ strtoupper($method['type']) }}</span>
                    </label>
                @endforeach

                <button type="submit" class="mt-3 w-full py-3 rounded-xl bg-slate-950 text-white font-semibold hover:bg-slate-800">Lanjutkan Pembayaran →</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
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
</script>
@endpush
