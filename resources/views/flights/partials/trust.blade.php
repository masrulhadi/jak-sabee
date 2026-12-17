{{-- Tentang Jak Sabee.com + testimoni penumpang (dipakai beranda & landing). --}}
<section class="mt-16 rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-10">
    <div class="mx-auto mb-10 max-w-xl text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Di balik layar</p>
        <h2 class="mt-1.5 text-2xl font-extrabold text-slate-950 sm:text-3xl">Tentang Jak Sabee.com</h2>
    </div>

    <div class="grid items-center gap-8 lg:grid-cols-2">
        <div class="space-y-4">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-600">
                <span>Rute domestik</span>
                <span class="h-[2px] w-8 bg-sky-600"></span>
            </div>
            <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                Jak Sabee menghubungkan kota-kota di 38 provinsi Indonesia, dari Sabang sampai Merauke,
                dalam satu alur pemesanan yang ringkas.
            </p>
            <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                Bandingkan jadwal enam maskapai nasional, pilih kursi kabin secara langsung, lalu terima
                E-Ticket ber-QR untuk check-in — tanpa biaya tersembunyi.
            </p>

            <dl class="grid grid-cols-3 gap-3 pt-3">
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                    <dt class="sr-only">Bandara domestik</dt>
                    <dd>
                        <p class="text-2xl font-extrabold text-sky-600">{{ count($airports) }}</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Bandara</p>
                        <p class="text-[11px] text-slate-500">Sabang – Merauke</p>
                    </dd>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                    <dt class="sr-only">Maskapai nasional</dt>
                    <dd>
                        <p class="text-2xl font-extrabold text-sky-600">6</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Maskapai</p>
                        <p class="text-[11px] text-slate-500">Rute lengkap</p>
                    </dd>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-sm">
                    <dt class="sr-only">Batas waktu kunci kursi</dt>
                    <dd>
                        <p class="text-2xl font-extrabold text-sky-600">{{ \App\Models\Booking::LOCK_MINUTES }}<span class="text-sm">mnt</span></p>
                        <p class="mt-0.5 text-xs font-bold text-slate-900">Kunci kursi</p>
                        <p class="text-[11px] text-slate-500">Anti double-booking</p>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="group overflow-hidden rounded-3xl border border-slate-100 bg-slate-100 shadow-md">
            <img src="{{ asset('images/about-route.webp') }}" alt="Penerbangan domestik Jak Sabee.com melintasi Nusantara"
                 width="800" height="600" loading="lazy" decoding="async"
                 class="h-72 w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105 sm:h-80">
        </div>
    </div>
</section>

<section class="mt-16 mb-6">
    <div class="mx-auto mb-8 max-w-xl text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Cerita penumpang</p>
        <h2 class="mt-1.5 text-2xl font-extrabold text-slate-950 sm:text-3xl">Pengalaman Terbang Bersama Jak Sabee</h2>
        <p class="mt-1.5 text-sm text-slate-500">Masukan nyata dari penumpang rute domestik.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <figure class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
            <blockquote class="text-sm leading-relaxed text-slate-600">
                “Pemesanan cepat dan lancar, dari cari tiket sampai E-Ticket dengan QR yang siap dipindai saat check-in.”
            </blockquote>
            <figcaption class="mt-5 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-100 text-xs font-bold text-sky-700">TR</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-slate-900">Teuku Muhammad Rizky</p>
                    <p class="text-[11px] text-slate-400">Banda Aceh · BTJ → CGK</p>
                </div>
                <span class="ml-auto inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Terverifikasi
                </span>
            </figcaption>
        </figure>

        <figure class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
            <blockquote class="text-sm leading-relaxed text-slate-600">
                “Denah kursi dan simulasi pembayarannya jelas. Semua biaya terlihat sejak awal, tanpa kejutan.”
            </blockquote>
            <figcaption class="mt-5 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">CA</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-slate-900">Cut Putri Amanda</p>
                    <p class="text-[11px] text-slate-400">Jakarta · CGK → DPS</p>
                </div>
                <span class="ml-auto inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Terverifikasi
                </span>
            </figcaption>
        </figure>

        <figure class="flex flex-col justify-between rounded-3xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg">
            <blockquote class="text-sm leading-relaxed text-slate-600">
                “Kunci kursi bekerja sesuai hitungan. Saya tidak perlu khawatir kursi yang sama terambil orang lain.”
            </blockquote>
            <figcaption class="mt-5 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700">IS</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-slate-900">Ihsan Saputra</p>
                    <p class="text-[11px] text-slate-400">Yogyakarta · CGK → YIA</p>
                </div>
                <span class="ml-auto inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Terverifikasi
                </span>
            </figcaption>
        </figure>
    </div>
</section>