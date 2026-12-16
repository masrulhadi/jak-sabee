# Status Proyek & Rencana Kerja Berikutnya

> **Dokumen status aktif.** Isinya diverifikasi terhadap kode `main` commit `1a8dae4`
> pada **16 Desember 2026**. Sumber kebenaran tetap kode, migrasi, rute, view, dan test —
> bukan dokumen rancangan lama.
>
> **Baseline verifikasi terakhir (16 Desember 2026):** `composer verify` lulus —
> Pint passed, PHPStan 0 error, PHPUnit **99 test / 294 assertion**.
> `npm run build` juga lulus dengan Vite 8.4.2.
> Jangan mengklaim angka lain tanpa menjalankan perintahnya sendiri.

## Cara membaca dokumen ini

Setiap baris punya satu status:

| Status | Arti |
|---|---|
| ✅ **Selesai** | Sudah jalan di kode dan ada test/verifikasi |
| 🟡 **Parsial** | Sebagian jalan, masih ada yang kurang |
| ⬜ **Belum** | Belum ada sama sekali |
| 🔵 **Tambahan** | Tidak ada di docs lama, tapi sudah dikerjakan |
| 📦 **Historis** | Rancangan lama; jangan dipakai sebagai spesifikasi aktif |

---

## 1. Ringkasan: apa yang sudah selesai

**Inti aplikasi sudah jalan end-to-end.** Pencarian → pilih kursi → checkout → bayar → E-Ticket
semuanya bisa dicoba sekarang. Beberapa hal yang sering dikira "belum ada" ternyata sudah ada;
lihat bagian 4.

| Area | Kondisi |
|---|---|
| Autentikasi & role (admin/customer) | ✅ Selesai |
| Master data (bandara, maskapai, jadwal) | ✅ Selesai |
| Pencarian + filter | ✅ Selesai |
| Pemilihan kursi + locking 15 menit | ✅ Selesai |
| Checkout anti double-booking | ✅ Implementasi memakai transaksi + `lockForUpdate()`; uji konkurensi nyata masih backlog |
| Simulator pembayaran VA/QRIS | ✅ Selesai — **simulasi**, bukan payment gateway asli |
| E-Ticket + riwayat + batal | ✅ Selesai — QR E-Ticket masih placeholder teks |
| Admin dashboard + manifest | ✅ Selesai — dashboard menampilkan **8 transaksi terbaru** |
| Kontrol status & delay penerbangan di UI admin | ✅ Selesai — kontrol status di halaman detail, ETD/ETA/kode delay di form edit |
| Audit log booking | ✅ Selesai — **hanya alur booking**; transisi status penerbangan belum diaudit |
| Zona waktu bandara | ✅ Selesai untuk durasi & penjualan; validasi ETD/ETA lintas zona masih backlog |

---

## 2. Perbandingan detail: rancangan vs kode

### 2.1 Basis data — 8 tabel

| Hal | Kenyataan di kode | Catatan |
|---|---|---|
| Jumlah tabel inti | **8 tabel**: `users`, `airports`, `airlines`, `flights`, `flight_seats`, `bookings`, `passengers`, `payments` | Klaim "7 tabel" hanya ada di dokumen rancangan historis |
| Kode bandara | `airports.code` | Bukan `iata_code` |
| Harga penerbangan | `flights.price` | Bukan `base_price` |
| Rute penerbangan | `origin_airport_id` / `destination_airport_id` | Bukan `origin_id` / `dest_id` |
| Status kursi | `flight_seats.status` (`available`/`locked`/`booked`) | Bukan `is_available` |
| ID transaksi pembayaran | `payments.transaction_id` | Bukan `order_id` |
| Status pembayaran | `pending` → `settlement` / `expire` / `cancel` | Mengikuti kode layanan, bukan komentar migrasi lama |
| Metode pembayaran | `va_bca`, `va_bni`, `va_mandiri`, `qris` | Lihat `Payment::METHODS` |
| Zona waktu | Nilai IANA: `Asia/Jakarta`, `Asia/Makassar`, `Asia/Jayapura` | Label tampilan: WIB / WITA / WIT |
| Data demo | **178 bandara** di **38 provinsi**, 6 maskapai | Dihitung dari `AirportSeeder` dan `AirlineSeeder` |

Rincian relasi dan daftar nama kolom ada di `docs/03-arsitektur-database.md`.
Dokumen `01-mindmap-proyek.md` dan `dokumentasi_proyek_laravel_sistem_pemesanan_tiket_pesawat.md`
sudah diberi label **rancangan historis** dan tidak boleh dipakai sebagai skema aktif.

### 2.2 Rute aktif

Rute di bawah adalah yang benar-benar terdaftar di `routes/web.php` (dicek juga dengan
`php artisan route:list --except-vendor`).

| Rute | Fungsi |
|---|---|
| `/` | Landing tamu; user yang sudah login diarahkan ke `/beranda` |
| `/beranda` | Form pencarian |
| `/flights` | Hasil pencarian |
| `GET /booking/{flight}` | Form penumpang + pilih kursi |
| `POST /booking/{flight}` | Checkout dan kunci kursi |
| `/my-bookings` | Riwayat pesanan milik user |
| `GET /booking/{booking}/ticket` | E-Ticket (hanya booking lunas) |
| `POST /booking/{booking}/cancel` | Batalkan booking pending milik sendiri |
| `GET /payment/{booking}` | Pilih metode pembayaran |
| `POST /payment/{booking}/method` | Simpan metode pilihan |
| `GET /payment/{booking}/instruction` | Instruksi + panel simulator |
| `POST /payment/{booking}/success` | Simulasi bayar sukses |
| `POST /payment/{booking}/failure` | Simulasi gagal/expire |
| `/admin/*` | Area admin (middleware `auth` + `AdminMiddleware`) |

Rute lama yang **tidak ada** dan tidak boleh ditulis sebagai rute aktif:
`/booking/create`, `/payment/snap/{token}`, `/payment/instruction/{token}`.

### 2.3 Area admin — kondisi nyata

| Hal | Kondisi |
|---|---|
| Dashboard | Menampilkan statistik dan **8 transaksi terbaru** dari database (`limit(8)`), dengan tautan ke manifes |
| Kontrol status penerbangan | Ada di **halaman detail** (`admin/flights/show`), hanya menampilkan transisi yang sah dari `Flight::TRANSITIONS` |
| Form edit penerbangan | Sudah punya field `etd`, `eta`, dan `delay_code`; validasi kode delay ada di controller |
| Daftar penerbangan | Sudah punya tautan **Detail** menuju halaman kontrol status |
| Halaman monitoring transaksi berfilter status | ⬜ Belum ada. Dashboard hanya menampilkan 8 transaksi terbaru; halaman daftar booking dengan filter status belum dibuat. Catat sebagai kandidat, bukan pekerjaan wajib |

### 2.4 QRIS dan QR E-Ticket — dua hal berbeda

| Hal | Kenyataan |
|---|---|
| QRIS | Hanya **metode pembayaran simulasi**. Halaman instruksi menampilkan kotak teks "QR Code / Simulasi"; tidak ada QR pembayaran yang dibuat, dipindai, atau dikirim ke gateway |
| QR E-Ticket | Hanya **placeholder teks** berisi "QR Code / Simulasi" dan kode booking. Tidak bisa dipindai |
| QR sungguhan | ⬜ **Belum** — tetap backlog prioritas 1 untuk demo |
| Pembayaran asli | ⬜ Tidak ada. Seluruh alur VA/QRIS adalah simulator lokal |

### 2.5 Audit log

Audit log tersedia untuk alur booking melalui `BookingService` dan `LogsAudit`:

- `booking.checkout`
- `booking.paid`
- `booking.expired`
- `booking.payment_failed`
- `booking.cancelled`
- `seats.stale_released`

**Jangan klaim "semua perubahan status diaudit".** Transisi status penerbangan melalui
`Flight::transitionTo()` belum menulis audit setara. Itu backlog, bukan fitur yang sudah ada.

### 2.6 Toolchain — versi yang benar

| Komponen | Versi / fakta |
|---|---|
| PHP | `composer.json` menulis `^8.3`, tetapi paket Symfony di `composer.lock` menuntut `>=8.4.1`. **Minimal efektif: PHP 8.4.1** |
| PHP di CI | **8.5** (`.github/workflows/ci.yml`) |
| PHP lokal yang dipakai verifikasi | 8.5.12 |
| Laravel | 13.47.0 (`composer.lock`) |
| PHPUnit | 12.5.x |
| Node.js | `^20.19.0 || >=22.12.0` (engine Vite 8 & laravel-vite-plugin 3). README memakai 22.12+ |
| Vite | 8.4.2 |
| Tailwind CSS aktif | **3.4.19 via PostCSS** (`postcss.config.js` + `tailwind.config.js`) |
| `@tailwindcss/vite` | 4.3.5 terpasang di `package.json`, tetapi **belum dipakai** di `vite.config.js` |
| Database | MySQL 8 untuk aplikasi; test memakai SQLite `:memory:` |

> **Jangan upgrade Tailwind ke v4 atau menghapus `@tailwindcss/vite` tanpa migrasi dan
> `npm run build` yang lulus.** Saat ini build masih memakai jalur Tailwind v3 + PostCSS.

---

## 3. Backlog aktif

Ini daftar pekerjaan yang **belum selesai** dan sudah diverifikasi di kode. Jangan menandainya
"sudah diperbaiki" sebelum ada perubahan kode + test.

| # | Prioritas | Temuan | Bukti di kode | Dampak |
|---|---|---|---|---|
| 1 | 🔴 P1 | QR E-Ticket sungguhan | `resources/views/bookings/ticket.blade.php` hanya berisi kotak teks | E-Ticket belum bisa dipindai saat demo |
| 2 | 🔴 P1 | Uji anti-double-booking belum membuktikan konkurensi nyata | `BookingFlowTest::test_seat_cannot_be_double_booked()` memanggil checkout dua kali berurutan, bukan dua proses paralel | Race condition nyata belum terbukti; implementasi `lockForUpdate()` tetap dipertahankan |
| 3 | 🔴 P1 | QA skenario expiry 15 menit | Test yang ada memanipulasi `expires_at`, bukan menunggu waktu nyata | Perilaku batas waktu di browser/demo belum diuji end-to-end |
| 4 | 🔴 P1 | Perubahan penerbangan setelah booking `paid` ikut mengubah data tiket yang sudah terbit | `Admin\FlightController::update()` mengubah nomor, rute, jadwal, dan harga meski ada booking paid; `ticket.blade.php` membaca relasi `booking->flight` secara langsung | Tiket lama bisa menampilkan rute/jam/nomor yang berbeda dari saat dibeli; tidak ada snapshot |
| 5 | 🔴 P1 | Hapus/regenerasi kursi bisa ditolak foreign key saat ada booking non-paid | `update()` hanya menjaga booking `paid` sebelum `seats()->delete()`; `destroy()` juga hanya mengecek `paid`. Padahal `passengers.flight_seat_id` dan `bookings.flight_id` memakai `restrictOnDelete` | Admin bisa mendapat error saat menghapus/mengubah kapasitas penerbangan yang masih punya booking pending/expired/cancelled |
| 6 | 🟠 P2 | Validasi ETD/ETA belum memperhitungkan zona waktu | `FlightController::validateDelay()` memakai `Carbon::parse()` tanpa zona bandara; `validateArrivalAfterDeparture()` sudah memakai zona | Penerbangan lintas zona bisa ditolak/diterima secara keliru saat mengisi delay |
| 7 | 🟠 P2 | Aturan harga nol tidak konsisten | Form admin menerima `price` dengan `min:0`; `BookingService::checkout()` menolak `price <= 0` | Admin bisa menyimpan jadwal yang tidak mungkin dijual; error baru muncul saat customer checkout |
| 8 | 🟠 P2 | Transisi status penerbangan belum diaudit | `Flight::transitionTo()` tidak memanggil `LogsAudit` | Riwayat perubahan status operasional tidak setara dengan audit booking |
| 9 | 🟠 P2 | Halaman monitoring transaksi berfilter status | Tidak ada rute/controller/view daftar booking admin; dashboard hanya 8 transaksi terbaru | Kandidat fitur bila ketua menilai perlu; bukan penghalang demo |
| 10 | 🟡 P3 | Migrasi Tailwind v4 | `@tailwindcss/vite` v4 terpasang tetapi belum dipakai; build masih Tailwind v3 + PostCSS | Utang toolchain; jangan dikerjakan tanpa migrasi dan build yang lulus |

---

## 4. Yang sudah selesai — jangan dikerjakan ulang

| Pekerjaan yang dulu tercatat sebagai "sisa" | Kenyataan sekarang |
|---|---|
| Tombol/dropdown ubah status penerbangan | ✅ Ada di `resources/views/admin/flights/show.blade.php`; endpoint `PATCH /admin/flights/{flight}/status` sudah dipakai |
| Field ETD/ETA/kode delay di form edit | ✅ Ada di `resources/views/admin/flights/edit.blade.php`; validasi backend sudah berjalan |
| Dashboard admin masih data contoh | ✅ Sudah memakai 8 booking nyata dari database dan tautan manifes |
| Daftar penerbangan belum punya tautan detail | ✅ Sudah ada tautan **Detail** |
| Halaman pembayaran masih bisa dibuka untuk booking lunas | ✅ Booking `paid` diarahkan ke E-Ticket; booking non-pending diarahkan ke riwayat; `failure()` hanya memproses booking pending |
| Pencarian belum menampilkan delay | ✅ Menampilkan ETD/ETA dan alasan delay |
| Jumlah bandara di landing page hardcode | ✅ Dihitung dari database |
| Regresi kesiapan demo belum diuji | ✅ `tests/Feature/DemoReadinessTest.php` (6 test) |

---

## 5. Cek cepat untuk anggota baru

> [!IMPORTANT]
> Aturan branch berlaku untuk **semua orang, termasuk ketua**: tidak ada yang bekerja langsung
> di `main`. Detail lengkap: `AGENTS.md` bagian 1 dan 3.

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

# 4. Pastikan baseline hijau (99 test / 294 assertion)
composer verify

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

## 6. Keputusan yang perlu diambil ketua

- [ ] **QR E-Ticket:** pakai library JS di browser (tanpa dependency PHP) atau library PHP?
- [ ] **Kebijakan edit penerbangan yang sudah `paid`:** blokir perubahan, atau simpan snapshot
      data penerbangan di booking saat pembayaran?
- [ ] **Penghapusan/regenerasi kursi:** blokir jika ada booking non-paid, atau tangani relasi
      dengan aman?
- [ ] **Halaman monitoring transaksi berfilter status:** diperlukan untuk demo atau cukup
      dashboard 8 transaksi terbaru?
- [ ] **Audit transisi status penerbangan:** wajib untuk Fase 1 atau backlog?
- [ ] **Migrasi Tailwind v4:** kapan dikerjakan, dan siapa yang memverifikasi build?

---

## 7. Catatan kejujuran tentang kondisi proyek

### Yang sudah baik

- Inti transaksi konsisten: perubahan status booking hanya lewat `BookingService`.
- Lazy expiry tanpa cron sudah berjalan dan dilepas juga oleh `sweepStaleLocks()`.
- Audit booking sudah teruji, termasuk larangan mencatat nama/NIK.
- UI admin untuk status dan delay sudah ada, bukan lagi "backend saja".
- Baseline **99 test / 294 assertion** benar-benar dijalankan dengan `composer verify`.

### Yang belum boleh diklaim

- **Jangan klaim semua perubahan status diaudit.** Audit penerbangan belum ada.
- **Jangan klaim QR E-Ticket bisa dipindai.** Itu masih placeholder.
- **Jangan klaim QRIS adalah pembayaran nyata.** Itu simulator.
- **Jangan klaim anti-double-booking sudah diuji dengan dua proses paralel.** Yang ada baru
  pengujian logika berurutan.
- **Jangan klaim dokumentasi lama sudah sepenuhnya selaras.** Dokumen rancangan historis
  dipertahankan dengan label, dan status aktif tetap dokumen ini.
