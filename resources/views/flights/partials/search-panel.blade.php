{{-- Form pencarian bersama untuk beranda & landing. State Alpine berasal dari
     wrapper halaman (origin, destination, airportIds, swap(), pick()). --}}
<div id="search-card" x-ref="searchPanel" class="relative -mt-12 mx-2 scroll-mt-28 sm:mx-6 z-20">
    <form action="{{ route('flights.search') }}" method="GET"
          :class="highlight ? 'border-sky-300 ring-4 ring-sky-500/25' : 'border-slate-200/80'"
          class="rounded-3xl border bg-white p-5 shadow-xl shadow-slate-900/5 transition-all duration-300 sm:p-7">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 text-xs sm:text-sm">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-950 px-3.5 py-1.5 font-semibold text-white">
                    <svg class="h-3.5 w-3.5 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                    Penerbangan Domestik
                </span>
                <span class="rounded-full bg-sky-50 px-3.5 py-1.5 font-medium text-sky-700">Sekali Jalan</span>
                <span class="rounded-full bg-slate-100 px-3.5 py-1.5 font-medium text-slate-600">Kelas Ekonomi</span>
            </div>
            <span class="text-xs text-slate-400">Harga sudah termasuk pajak bandara</span>
        </div>

        <div class="grid gap-4 md:grid-cols-[1fr_auto_1fr_1fr_auto] md:items-end">
            <div>
                <label for="origin" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Dari (Asal)</label>
                <select id="origin" name="origin" x-model="origin" required
                        class="w-full rounded-xl border-slate-300 bg-slate-50/70 py-2.5 text-sm transition-colors focus:border-sky-600 focus:bg-white focus:ring-sky-600">
                    <option value="">Pilih bandara asal</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport['id'] }}" @selected((int) old('origin', request('origin')) === $airport['id'])>
                            {{ $airport['code'] }} — {{ $airport['city'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-center md:pb-0.5">
                <button type="button" @click="swap()" title="Tukar bandara asal dan tujuan"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-600 shadow-sm transition-all duration-300 hover:scale-105 hover:border-sky-500 hover:bg-sky-50 hover:text-sky-600 active:scale-95">
                    <svg class="h-4 w-4 transition-transform duration-300" :class="swapped ? 'rotate-180' : ''"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4 4 4M17 8v12m0 0 4-4m-4 4-4-4" />
                    </svg>
                    <span class="sr-only">Tukar bandara</span>
                </button>
            </div>

            <div>
                <label for="destination" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Ke (Tujuan)</label>
                <select id="destination" x-ref="destination" name="destination" x-model="destination" required
                        class="w-full rounded-xl border-slate-300 bg-slate-50/70 py-2.5 text-sm transition-colors focus:border-sky-600 focus:bg-white focus:ring-sky-600">
                    <option value="">Pilih bandara tujuan</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport['id'] }}" @selected((int) old('destination', request('destination')) === $airport['id'])>
                            {{ $airport['code'] }} — {{ $airport['city'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</label>
                <input id="date" type="date" name="date" value="{{ old('date', request('date', now()->addDay()->toDateString())) }}"
                       min="{{ now()->toDateString() }}" required
                       class="w-full rounded-xl border-slate-300 bg-slate-50/70 py-2.5 text-sm transition-colors focus:border-sky-600 focus:bg-white focus:ring-sky-600">
            </div>

            <div>
                <label for="passengers" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Penumpang</label>
                <select id="passengers" name="passengers"
                        class="w-full rounded-xl border-slate-300 bg-slate-50/70 py-2.5 text-sm transition-colors focus:border-sky-600 focus:bg-white focus:ring-sky-600">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" @selected((int) old('passengers', request('passengers', 1)) === $i)>{{ $i }} penumpang</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="flex items-center gap-1.5 text-xs text-slate-400">
                <svg class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Kursi ditahan 15 menit selama proses pemesanan.
            </p>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-sky-600/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-sky-700 hover:shadow-lg active:translate-y-0 active:scale-[0.98]">
                Cari Penerbangan
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </div>
    </form>
</div>
