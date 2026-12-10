@extends('layouts.public')

@section('title', 'Pilih Kursi & Data Penumpang — Jak Sabee.com')

@section('content')
    @php
        $seatMap = $seats->groupBy('row')->sortKeys();
        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];
    @endphp

    @if ($errors->any())
        <div class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-xl text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    {{-- Data untuk Alpine --}}
    <div id="booking-data" data-passengers="{{ $passengerCount }}" data-price="{{ (int) $flight->price }}" class="hidden"></div>

    <div x-data="seatPicker(@js($seatMap->map(fn ($s) => $s->map(fn ($x) => ['id' => $x['id'], 'seat' => $x['seat_number'], 'status' => $x['status']])->values())->all()), {{ $passengerCount }}, {{ (int) $flight->price }})">

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-6">
                {{-- 1. Denah Kursi --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <h2 class="font-bold text-lg">1. Pilih Kursi Kabin</h2>
                    <p class="text-sm text-slate-500">Pilih <span x-text="need"></span> kursi sesuai jumlah penumpang.</p>

                    <div class="flex flex-wrap items-center gap-4 mt-4 text-xs">
                        <span class="flex items-center gap-1.5"><span class="inline-block h-4 w-4 rounded border border-slate-300 bg-white"></span> Tersedia</span>
                        <span class="flex items-center gap-1.5"><span class="inline-block h-4 w-4 rounded bg-slate-300"></span> Terisi</span>
                        <span class="flex items-center gap-1.5"><span class="inline-block h-4 w-4 rounded bg-amber-400"></span> Terkunci</span>
                        <span class="flex items-center gap-1.5"><span class="inline-block h-4 w-4 rounded bg-sky-600"></span> Pilihan Anda</span>
                    </div>

                    <div class="mt-6 max-w-sm mx-auto">
                        <div class="text-center text-xs uppercase tracking-widest text-slate-400 mb-2">Depan</div>
                        <div class="flex justify-center gap-6 mb-2 text-xs font-semibold text-slate-400">
                            <p>A B C</p>
                            <p>D E F</p>
                        </div>
                        @foreach ($seatMap as $row => $rowSeats)
                            <div class="flex items-center justify-center gap-2 mb-1.5">
                                <span class="w-5 text-right text-xs text-slate-400">{{ $row }}</span>
                                @foreach ($columns as $col)
                                    @php $seat = $rowSeats->firstWhere('column', $col); @endphp
                                    @if ($seat)
                                        @if ($seat['status'] === 'booked')
                                            <button type="button" disabled class="h-9 w-9 rounded-lg bg-slate-300 text-slate-500 text-xs cursor-not-allowed">{{ $seat['seat_number'] }}</button>
                                        @elseif ($seat['status'] === 'locked')
                                            <button type="button" disabled class="h-9 w-9 rounded-lg bg-amber-400 text-white text-xs cursor-not-allowed">{{ $seat['seat_number'] }}</button>
                                        @else
                                            <button type="button" @click="toggle({{ $seat['id'] }}, '{{ $seat['seat_number'] }}')"
                                                :class="selected.includes({{ $seat['id'] }}) ? 'bg-sky-600 text-white border-sky-600' : 'bg-white border-slate-300 text-slate-600 hover:border-sky-500'"
                                                class="h-9 w-9 rounded-lg border text-xs font-medium transition">{{ $seat['seat_number'] }}</button>
                                        @endif
                                    @endif
                                    @if ($col === 'C')<span class="w-4"></span>@endif
                                @endforeach
                            </div>
                        @endforeach
                        <div class="text-center text-xs uppercase tracking-widest text-slate-400 mt-2">Belakang</div>
                    </div>
                </div>

                {{-- 2. Data Penumpang --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <h2 class="font-bold text-lg">2. Data Penumpang</h2>
                    <p class="text-sm text-slate-500">Isi nama sesuai KTP dan NIK (16 digit).</p>

                    <div class="mt-4 space-y-4">
                        <template x-for="(p, i) in passengers" :key="i">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-sm font-semibold mb-3">Penumpang <span x-text="i + 1"></span></p>
                                <div class="grid gap-3 sm:grid-cols-[110px_1fr_1fr]">
                                    <div>
                                        <label class="block text-xs text-slate-500 mb-1">Gelar</label>
                                        <select :name="`passengers[${i}][title]`" class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                                            <option value="Tuan">Tuan</option>
                                            <option value="Nyonya">Nyonya</option>
                                            <option value="Nona">Nona</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-slate-500 mb-1">Nama Lengkap (KTP)</label>
                                        <input :name="`passengers[${i}][full_name]`" required class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600" placeholder="Nama sesuai KTP">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-slate-500 mb-1">NIK (16 digit)</label>
                                        <input :name="`passengers[${i}][nik]`" x-model="niks[i]" @input="niks[i] = niks[i].replace(/\D/g,'').slice(0,16)" maxlength="16" inputmode="numeric" required class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600" placeholder="16 digit NIK">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="lg:sticky lg:top-24 h-fit">
                <form action="{{ route('bookings.store', $flight) }}" method="POST" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    @csrf
                    <h2 class="font-bold text-lg mb-4">Ringkasan Pesanan</h2>

                    <p class="font-semibold">{{ $flight->airline?->name }}</p>
                    <p class="text-sm text-slate-500">{{ $flight->flight_number }} · {{ $flight->originAirport?->code }} → {{ $flight->destinationAirport?->code }}</p>
                    <p class="text-sm text-slate-500">{{ $flight->departure_time?->translatedFormat('d M Y · H:i') }} {{ $flight->originAirport?->zoneLabel() }}</p>

                    <div class="mt-4 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Kursi</span>
                            <span class="font-medium" x-text="selectedLabels.length ? selectedLabels.join(', ') : '—'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Penumpang</span><span class="font-medium">{{ $passengerCount }} orang</span></div>
                    </div>

                    <template x-for="id in selected" :key="id">
                        <input type="hidden" name="seat_ids[]" :value="id">
                    </template>

                    <div class="border-t border-slate-100 my-4"></div>
                    <div class="flex justify-between items-end">
                        <span class="text-sm text-slate-500">Total Bayar</span>
                        <span class="text-xl font-extrabold text-sky-600" x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
                    </div>

                    <button type="submit" :disabled="selected.length !== need"
                            :class="selected.length !== need ? 'opacity-50 cursor-not-allowed' : 'hover:bg-slate-800'"
                            class="mt-4 w-full py-3 rounded-xl bg-slate-950 text-white font-semibold">
                        Lanjut Bayar →
                    </button>
                    <p class="mt-2 text-xs text-slate-500 text-center">Kursi dikunci selama 15 menit setelah Anda melanjutkan.</p>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function seatPicker(seatRows, need, price) {
    const flat = seatRows.flat();
    return {
        need, price,
        selected: [],
        selectedLabels: [],
        niks: Array.from({ length: need }, () => ''),
        get passengers() { return Array.from({ length: this.need }, (_, i) => i); },
        get total() { return this.selected.length * this.price; },
        toggle(id, label) {
            const i = this.selected.indexOf(id);
            if (i >= 0) {
                this.selected.splice(i, 1);
                this.selectedLabels.splice(i, 1);
                return;
            }
            if (this.selected.length >= this.need) return;
            this.selected.push(id);
            this.selectedLabels.push(label);
        },
    };
}
</script>
@endpush
