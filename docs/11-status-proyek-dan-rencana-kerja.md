# Status Proyek & Rencana Kerja Berikutnya

> **Dokumen ini menggambarkan kondisi kode `main` yang SEBENARNYA**, bukan rancangan.
> Terakhir diperbarui: 11 Desember 2026 · Commit `1a8752f` · **93 test lolos**.

## Cara membaca dokumen ini

Setiap baris punya satu status:

| Status | Arti |
|---|---|
| ✅ **Selesai** | Sudah jalan di kode dan ada test/verifikasi |
| 🟡 **Parsial** | Sebagian jalan, masih ada yang kurang |
| ⬜ **Belum** | Belum ada sama sekali |
| 🔵 **Tambahan** | Tidak ada di docs lama, tapi sudah dikerjakan |

---

## 1. Ringkasan: apa yang sudah selesai

**Inti aplikasi sudah jalan end-to-end.** Pencarian → pilih kursi → checkout → bayar → E-Ticket semuanya bisa dicoba sekarang.

| Area | Kondisi |
|---|---|
| Autentikasi & role (admin/customer) | ✅ Selesai |
| Master data (bandara, maskapai, jadwal) | ✅ Selesai |
| Pencarian + filter | ✅ Selesai |
| Pemilihan kursi + locking 15 menit | ✅ Selesai |
| Checkout anti double-booking | ✅ Selesai |
| Simulator pembayaran VA/QRIS | ✅ Selesai |
| E-Ticket + riwayat + batal | ✅ Selesai |
| Admin dashboard + manifest | ✅ Selesai |
| Siklus status penerbangan + delay | ✅ Selesai (tambahan) |
| Audit log booking | ✅ Selesai (tambahan) |

---

## 2. Perbandingan detail: docs vs kode

### 2.1 Basis data

| Docs bilang | Kode nyata | Status | Aksi |
|---|---|---|---|
| 7 tabel | **8 tabel** (`users`, `airports`, `airlines`, `flights`, `flight_seats`, `bookings`, `passengers`, `payments`) | ✅ | Docs `03` sudah mencatat keraguan ini; **mulai sekarang tulis 8 tabel** |
| `airports.iata_code` | `airports.code` | ⚠️ beda nama | **Pakai `code`.** Jangan membuat migrasi rename |
| `flights.base_price` | `flights.price` | ⚠️ beda nama | **Pakai `price`** |
| `flights.origin_id` / `dest_id` | `origin_airport_id` / `destination_airport_id` | ⚠️ beda nama | **Pakai yang panjang** |
| `flight_seats.is_available` (bool) | `flight_seats.status` (`available/locked/booked`) | ⚠️ beda model | **Pakai `status`.** Boolean tidak bisa membedakan terkunci vs terjual |
| `flight_seats.class` | `seat_class` | ⚠️ beda nama | Pakai `seat_class` |
| `payments.trans_status` | `payments.status` | ⚠️ beda nama | Pakai `status` |
| `payments.order_id` | `transaction_id` | ⚠️ beda nama | Pakai `transaction_id` |
| `payments.payment_type` + `bank` + `va_num` | `payment_method` saja | ⚠️ lebih ringkas | Nomor VA **dihitung** dari `transaction_id`, tidak disimpan |
| — | `timezone` di `airports` | 🔵 tambahan | WIB/WITA/WIT |
| — | `etd`, `eta`, `delay_code` di `flights` | 🔵 tambahan | Delay tracking |
| **38 bandara** | **178 bandara, 38 provinsi** | ✅ lebih lengkap | Semua provinsi terwakili |
| 6 maskapai (GA, ID, JT, QG, QZ, IU) | 6 maskapai, kode sama | ✅ | — |

> 📌 **ATURAN PALING PENTING UNTUK TIM:**
> ERD di `docs/03` dan dokumentasi utama **BELUM diperbarui** ke nama kolom nyata.
> **Kode adalah sumber kebenaran.** Bila ragu, jalankan `php artisan migrate:status` atau lihat file migrasi.
> **Jangan** membuat migrasi untuk "memperbaiki" nama kolom agar cocok dengan docs lama — itu akan merusak semuanya.

### 2.2 Alur pemesanan

| Fitur | Docs | Kode | Catatan |
|---|---|---|---|
| Landing + beranda | ✅ | ✅ | `/` = landing tamu, `/beranda` = pencarian |
| Dropdown 38 bandara + swap Alpine | ✅ | ✅ | Swap ada di `flights/home.blade.php` |
| Filter harga/jam | ✅ | ✅ | `sort=price` / `sort=departure` |
| Wajib login sebelum pilih tiket | ✅ | ✅ | Grup rute middleware `auth` + `verified` |
| **Rute form booking** | `/booking/create` | **`/booking/{flight}`** | ⚠️ beda rute |
| Pilihan kursi 1A–10F | ✅ | ✅ | Auto-generate, maks 60 kursi |
| Input NIK | ✅ | ✅ | **Wajib 16 digit** (lihat 2.4) |
| Gelar Tuan/Nyonya/Nona | ❌ tidak ada di docs | ✅ ada di kode | 🔵 tambahan |
| Seat locking 15 menit | ✅ | ✅ | `Booking::LOCK_MINUTES = 15` |
| **Rute payment** | `/payment/snap/{token}` | **`/payment/{booking}`** | ⚠️ beda: pakai ID booking, bukan token |
| **Rute instruksi** | `/payment/instruction/{token}` | **`/payment/{booking}/instruction`** | ⚠️ beda |
| Metode VA/QRIS | ✅ | ✅ | BCA, BNI, Mandiri VA + QRIS |
| Simulasi sukses/gagal | ✅ | ✅ | `/payment/{id}/success` & `/failure` |
| E-Ticket | ✅ | ✅ | `/booking/{id}/ticket` |
| Riwayat pesanan | ✅ | ✅ | `/my-bookings` |
| **Batal mandiri** | ❌ tidak ada di docs | ✅ ada | 🔵 `POST /booking/{id}/cancel` |

### 2.3 E-Ticket — yang masih kurang

| Elemen wireframe | Kondisi |
|---|---|
| Status PAID, maskapai, PNR, rute, jam, tanggal | ✅ Ada |
| Nama penumpang + nomor kursi | ✅ Ada |
| Tombol cetak `window.print()` | ✅ Ada |
| **QR Code sungguhan** | ⬜ **Belum** — sekarang hanya kotak berisi teks "QR Code / Simulasi" |
| **Cetak PDF** | ⬜ **Belum** — hanya print browser (sesuai mind map, ini memang acceptable) |

### 2.4 Yang perlu diputuskan, bukan sekadar dikerjakan

**a) NIK vs Paspor.** Docs menyebut "NIK/Paspor", tapi kode **hanya menerima NIK 16 digit** (`'digits:16'`). Untuk demo domestik ini **benar dan cukup**. Jangan ubah kecuali ada kebutuhan nyata.

**b) Status `cancelled` booking.** Docs tidak menyebut pembatalan oleh customer. Kode punya ini sudah jalan. **Biarkan** — ini fitur tambahan yang sehat dan sudah punya audit log. Yang belum ada: refund. Itu masuk Tier 2 (lihat bagian 5).

### 2.5 Standar teknis wajib (`docs/10`)

| Wajib | Kode | Status |
|---|---|---|
| `DB::transaction()` + `lockForUpdate()` | `BookingService::checkout()` baris 62–68 | ✅ |
| Validasi kepemilikan | `isOwnedBy()` → 403 | ✅ (lebih aman dari contoh docs) |
| Lazy expiry `now()->greaterThan($expires_at)` | `Booking::hasTimedOut()` | ✅ |
| Booking expired → kursi dilepas | `releaseIfExpired()` + `sweepStaleLocks()` | ✅ (lebih lengkap: juga lepas kunci basi) |

**Tidak ada yang kurang dari standar wajib.** Keempatnya sudah terpenuhi.

### 2.6 Pembagian tugas (`docs/02`) — sudah tidak relevan apa adanya

Docs membagi per halaman. Kenyataannya, semuanya sudah dikerjakan oleh backend dan **frontend sudah jadi** (Blade). Jadi bila teman Anda mengikuti pembagian docs apa adanya, **mereka akan mengerjakan ulang yang sudah ada.**

Lihat **bagian 4** untuk pembagian ulang.

---

## 3. Perubahan yang WAJIB diketahui tim sebelum ngoding

### 3.1 Total test

**93 test lolos, 258 assertion.** Jangan merge PR yang menurunkan jumlah ini.

```powershell
vendor\bin\phpunit --colors=never
```

### 3.2 Aturan database

- `migrate:fresh --seed` **hanya** di database lokal sendiri. **JANGAN** di DB bersama.
- Test berjalan di SQLite `:memory:` — **tidak pernah** menyentuh MySQL.
- Migrasi harus **aditif**, **bisa rollback**, **aman untuk data lama**.

### 3.3 Status penerbangan

Status sah **hanya**: `scheduled`, `boarding`, `departed`, `landed`, `arrived`, `cancelled`.

> ⚠️ **`delayed` sudah DIHAPUS dari status.** Delay sekarang disimpan di kolom `etd` (beda dari jadwal). Kode lama atau dokumentasi yang memakai `status = 'delayed'` **akan salah**. Transisi divalidasi di `Flight::transitionTo()` — jangan bypass model.

### 3.4 Bahasa dan gaya kode

- Komentar dan pesan error berbahasa **Indonesia**.
- Pakai `Auth::user()` / `Auth::id()`, **bukan** `auth()->check()` (static analyzer false positive).
- Hindari sintaks SQL spesifik DB. Pakai Eloquent/Query Builder.

---

## 4. Rencana kerja tim (mulai besok)

Semua modul **inti sudah jalan**. Fokus sekarang bukan "membangun dari nol", tapi **melengkapi celah** berikut.

### 🔴 Prioritas 1 — wajib untuk demo yang meyakinkan

| # | Tugas | Pemilik disarankan | File terkait | Branch | Status |
|---|---|---|---|---|---|
| 1 | **QR Code sungguhan di E-Ticket** | Frontend 1 | `resources/views/bookings/ticket.blade.php` | `feat/qr-code-eticket` | ⬜ |
| 2 | **QA matrix race condition** (2 tab) | QA | — | `test/race-condition` | ⬜ |
| 3 | **QA skenario expiry 15 menit** | QA | — | `test/expiry-scenario` | ⬜ |
| 4 | **Update ERD + slide PPT ke 8 tabel & nama kolom nyata** | QA | `docs/03` | `docs/update-erd` | ⬜ |

#### Detail Tugas 1 — QR Code

Sekarang tiket hanya menampilkan teks. Untuk demo yang meyakinkan, QR harus bisa **dipindai**.

- **Pilihan A (tanpa dependency PHP):** pakai `qrcode.js` di sisi browser (vanilla JS, render ke `<canvas>`). Isi QR = `booking_code`. **Paling ringan** untuk fase ini.
- **Pilihan B:** pakai library PHP seperti `simplesoftwareio/simple-qrcode`. Butuh `composer require` → **dependency baru**, perlu izin ketua.

> ⚠️ **Keputusan yang perlu diambil ketua:** Pilihan A atau B? Saya sarankan **A** untuk sekarang.

### 🟠 Prioritas 2 — melengkapi backend yang sudah ada

| # | Tugas | Pemilik | Branch | Catatan |
|---|---|---|---|---|
| 5 | **Tombol ubah status penerbangan di UI admin** | Frontend 2 | `feat/admin-flight-status-ui` | Endpoint `PATCH /admin/flights/{id}/status` **sudah jadi**. Tinggal dropdown di `admin/flights/index.blade.php` atau `show.blade.php` |
| 6 | **Field ETD/ETA/kode delay di form edit flight** | Frontend 2 | `feat/admin-delay-form` | Validasi backend **sudah jadi**. Field form **belum** — admin belum bisa isi delay dari UI |
| 7 | **Halaman monitoring transaksi** | Frontend 2 / Backend 1 | `feat/admin-transactions` | Docs minta "monitoring transaksi". Sekarang hanya dashboard angka. Belum ada daftar booking dengan filter status |

> ⚠️ Poin 5 dan 6 adalah **celah fungsional nyata**: backend siap tapi admin belum bisa memakainya dari UI.

### 🟡 Prioritas 3 — perbaikan kualitas

| # | Tugas | Catatan |
|---|---|---|
| 8 | **Rate limit login** | Belum ada. `throttle` middleware sederhana sudah cukup |
| 9 | **Test race condition sungguhan** | Sekarang diuji logika, belum concurrency multi-proses |
| 10 | **Review `AirportController::destroy`** | Sudah dijaga, tapi perlu dipastikan juga tidak ada flight dgn status apa pun |

### 🔵 Fase berikutnya — TIDAK dikerjakan sekarang

Sesuai roadmap yang sudah ditetapkan, **jangan mulai** sebelum Fase 1 di atas selesai:

- **Tier 1:** check-in (H-1 sampai 2 jam), boarding pass PDF + QR, gate, boarding time.
- **Tier 2:** fare class, refund/reschedule, overbooking (**wajib diskusi ketua dulu** — bentrok dengan pemilihan kursi), notifikasi.
- **Tier 3 dan di luar cakupan** (GDS, ATC, crew management penuh, dst.) — abaikan.

---

## 5. Catatan kejujuran tentang kondisi proyek

### Yang sudah sangat baik

- Inti transaksi aman: anti double-booking benar-benar dikunci di DB.
- Lazy expiry tanpa cron sudah benar.
- Audit log sudah ada di semua perubahan status.
- 93 test menjaga regresi.

### Yang perlu diperbaiki tidak lama lagi

1. **Dokumentasi tidak cocok dengan kode.** ERD masih menyebut nama kolom lama. **Ini risiko terbesar** — anggota baru akan bingung. Mulai dari sini.
2. **Backend lebih maju dari UI.** Delay dan ubah status bisa dipanggil via API tapi belum ada tombol.
3. **Frontend masih Blade standar.** Belum ada konsep "siapa mengerjakan frontend apa" karena semuanya sudah ada.

### Rekomendasi untuk ketua

1. **Bekukan nama kolom.** Putuskan bahwa kode adalah kebenaran dan jangan ada rencana rename.
2. **Tetapkan prioritas 1 dan 2** ke anggota yang jelas. Jangan biarkan QA mengerjakan tugas lain — QA harus memulai dari Tugas 2–4.
3. **Adakan review 30 menit sebelum mulai.** Tunjukkan demo yang sudah jalan supaya tim tahu titik awalnya.

---

## 6. Cek cepat untuk anggota baru

> [!IMPORTANT]
> Aturan branch berlaku untuk **semua orang, termasuk ketua**: tidak ada yang bekerja langsung di `main`.
> Detail lengkap: `AGENTS.md` bagian 1 dan 3.

```powershell
# 1. Kloning & setup
git clone https://github.com/masrulhadi/jak-sabee.git
cd jak-sabee
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate

# 2. Nyalakan MySQL di Laragon, buat database `jak_sabee`

# 3. Bangun data demo (LOKAL SAJA)
php artisan migrate:fresh --seed

# 4. Pastikan test hijau (harus 93)
vendor\bin\phpunit --colors=never

# 5. Jalankan
php artisan serve
```

**Setiap kali mulai bekerja** (bukan hanya saat clone):

```powershell
git checkout main
git pull origin main
git checkout -b feat/tugas-yang-dikerjakan
```

Akun demo:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@jaksabee.com` | `password` |
| Customer | `user@jaksabee.com` | `password` |

---

## 7. Checklist keputusan untuk ketua

- [ ] Setujui daftar prioritas di bagian 4.
- [ ] Putuskan QR code: opsi A (JS, tanpa dependency) atau B (library PHP).
- [ ] Tentukan siapa mengerjakan Tugas 5–6 (dropdown status + field delay).
- [ ] Setujui bahwa nama kolom dibekukan sesuai kode.
