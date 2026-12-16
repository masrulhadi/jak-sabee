# AGENTS.md — Aturan Kerja Jak Sabee.com

Dokumen ini adalah **kontrak kerja** untuk setiap orang (dan AI agent) yang menyentuh repo ini.
Baca seluruhnya **sebelum** menulis kode. Aturan di sini mengalahkan kebiasaan pribadi.

> Repo: `https://github.com/masrulhadi/jak-sabee.git`
> Stack: Laravel 13 · PHP 8.4.1+ · Blade + Tailwind CSS 3 + Alpine · MySQL 8 (Laragon)
> Status saat ini: **99 test lolos, 294 assertion** (diverifikasi 16 Desember 2026 dengan `composer verify`)

---

## 1. ATURAN PALING PENTING

### 1.1 Jangan pernah bekerja langsung di `main`

`main` adalah **cermin kode yang sudah stabil**. Semua orang — termasuk ketua — wajib membuat
branch baru untuk setiap pekerjaan.

```powershell
# Benar
git checkout main
git pull origin main
git checkout -b feat/qr-code-eticket

# SALAH — dilarang
git checkout main
# ...edit file...
git commit -m "..."
git push origin main
```

Aturan lengkap Git ada di **bagian 3**.

### 1.2 Selalu `pull` sebelum mulai

Repo ini aktif dikerjakan beberapa orang. **Kerja dari kode lama = konflik & kerja ganda.**
Jangan hanya `pull` sekali saat clone — lakukan setiap kali mulai sesi kerja.

### 1.3 Kode adalah sumber kebenaran, bukan dokumen rancangan

Dokumen di `docs/` menyimpan **rancangan**, dan sebagian sudah usang. Bila ada perbedaan,
**ikuti kode** dan lihat `docs/11-status-proyek-dan-rencana-kerja.md`.

> ⚠️ **Jangan membuat migrasi untuk mengganti nama kolom** agar cocok dengan dokumen lama.
> Itu akan merusak seluruh relasi. Nama kolom sudah dibekukan.

### 1.4 Jangan menurunkan jumlah test

Sebelum membuat Pull Request, pastikan test **tetap hijau dan tidak berkurang** dari 99.

```powershell
vendor\bin\phpunit --colors=never
```

---

## 2. Alur kerja wajib (dari nol sampai merge)

### 2.1 Persiapkan environment

```powershell
# 1. Pastikan MySQL Laragon menyala (Start All)
php -m | Select-String pdo_mysql

# 2. Sinkronkan kode terbaru
git checkout main
git pull origin main

# 3. Buat branch baru (lihat penamaan di 3.1)
git checkout -b feat/nama-fitur

# 4. Update dependensi bila ada perubahan
composer install
npm install

# 5. Siapkan database LOKAL (aman, hanya di komputer sendiri)
copy .env.example .env    # HANYA bila .env belum ada
php artisan key:generate
php artisan migrate:fresh --seed

# 6. Pastikan baseline test hijau (harus 99)
vendor\bin\phpunit --colors=never

# 7. Jalankan aplikasi
php artisan serve
npm run dev   # di terminal terpisah, bila mengubah tampilan
```

> [!CAUTION]
> `migrate:fresh` / `db:wipe` **hanya** untuk database lokal sendiri.
> Test memakai SQLite `:memory:` (`phpunit.xml`) sehingga **tidak pernah** menyentuh MySQL.

### 2.2 Selama mengerjakan

1. Tulis test untuk setiap perubahan logika.
2. Jalankan test sesering mungkin.
3. Commit kecil-kecil, bukan satu commit raksasa.

### 2.3 Sebelum Pull Request

```powershell
git checkout main
git pull origin main          # ambil perubahan orang lain
git checkout feat/nama-fitur
git rebase main               # rapikan riwayat di atas main terbaru
# selesaikan konflik bila ada
composer verify               # format + analisis statis + semua test
```

> CI di GitHub hanya berjalan saat **Pull Request ke `main`** (`.github/workflows/ci.yml`),
> dan menjalankan perintah yang sama dengan `composer verify`. Pastikan lulus di lokal dulu.

Bila semua hijau:

```powershell
git push -u origin feat/nama-fitur
```

Lalu buka **Pull Request ke `main`** di GitHub.

---

## 3. Aturan Git

### 3.1 Penamaan branch

Format: `<tipe>/<deskripsi-singkat-kebab-case>`

| Tipe | Dipakai untuk | Contoh |
| --- | --- | --- |
| `feat/` | Fitur baru | `feat/qr-code-eticket` |
| `fix/` | Perbaikan bug | `fix/seat-lock-race` |
| `docs/` | Dokumentasi saja | `docs/update-erd` |
| `test/` | Menambah test | `test/expiry-scenario` |
| `chore/` | Tooling, config, dependency | `chore/rate-limit-login` |

Gunakan **huruf kecil** dan **tanda hubung**. Satu branch = satu pekerjaan.

### 3.2 Format pesan commit

Format: `<tipe>(<area>): <ringkasan kalimat perintah>`

```text
feat(ticket): tambah QR code yang bisa dipindai
fix(seat): cegah kursi terambil dua kali saat checkout
docs(erd): selaraskan tabel dengan migrasi nyata
test(booking): tambah skenario expiry 15 menit
```

- Ringkasan **maksimal ~72 karakter**, huruf kecil di awal.
- Bahasa bebas; proyek ini memakai **Indonesia** untuk komentar dan pesan.
- Body opsional, jelaskan **kenapa**, bukan sekadar **apa**.

### 3.3 Yang HARAM di-commit

- `.env` (hanya `.env.example` yang boleh)
- Password asli, kunci API, token
- `vendor/` dan `node_modules/`
- File log (`*.log` sudah di-`gitignore`)

### 3.4 Merge ke `main`

- **Selalu lewat Pull Request.** Tidak ada push langsung ke `main`.
- PR harus: test hijau, tidak menurunkan jumlah test, tidak memuat rahasia.
- Selesaikan review **sebelum** menyentuh `main`.

---

## 4. Pengetahuan teknis proyek (WAJIB dibaca)

### 4.1 Skema database nyata — 8 tabel

```text
users ──< bookings >── flights >── airports (asal)
  │          │  │          │  │
  │          │  │          │  └──> airports (tujuan)
  │          │  │          └─────> airlines
  │          │  │
  │          │  └──< passengers >── flight_seats ──> flights (balik)
  │          │                          │
  │          └──1 payments              │
  └────────────────< bookings (pemilik) │
```

Kolom penting — **pakai nama-nama ini**:

| Tabel | Kolom kunci |
| --- | --- |
| `users` | `role` (`admin`/`customer`), `phone` |
| `airports` | `code` (IATA), `name`, `city`, `province`, `timezone` |
| `airlines` | `code`, `name`, `logo` |
| `flights` | `flight_number`, `airline_id`, `origin_airport_id`, `destination_airport_id`, `departure_time`, `arrival_time`, `etd`, `eta`, `delay_code`, `price`, `total_seats`, `status` |
| `flight_seats` | `seat_number`, `seat_class`, `status`, `locked_until`, `locked_by` |
| `bookings` | `booking_code`, `user_id`, `flight_id`, `total_passengers`, `total_price`, `status`, `expires_at` |
| `passengers` | `booking_id`, `flight_seat_id`, `title`, `full_name`, `nik`, `seat_number` |
| `payments` | `transaction_id`, `payment_method`, `amount`, `status`, `snap_token`, `paid_at` |

> Nama kolom salah yang sering dipakai: ~~`iata_code`~~ → `code`, ~~`base_price`~~ → `price`,
> ~~`is_available`~~ → `status`, ~~`trans_status`~~ → `status`, ~~`order_id`~~ → `transaction_id`.
> Detail lengkap: `docs/03-arsitektur-database.md` bagian C.

### 4.2 Status yang sah

**Booking** (`bookings.status`): `pending` → `paid` / `expired` / `cancelled`

**Pembayaran** (`payments.status`): `pending` → `settlement` / `expire` / `cancel`

**Kursi** (`flight_seats.status`): `available` / `locked` / `booked`

**Penerbangan** (`flights.status`):

```text
scheduled → boarding → departed → landed → arrived
     └──────────┴──→ cancelled   (hanya dari scheduled & boarding)
```

> ⚠️ **`delayed` BUKAN status.** Penerbangan delay tetap `scheduled`.
> Delay disimpan di kolom `etd`, `eta`, dan `delay_code`.

### 4.3 Kode alasan delay (subset IATA)

| Kode | Arti |
| --- | --- |
| 41 | Kerusakan teknis pesawat |
| 71 | Cuaca di bandara keberangkatan |
| 89 | Pembatasan di bandara keberangkatan, termasuk ATC |
| 96 | Keputusan kendali operasi |

Wajib diisi bila ETD mundur dari jadwal. Daftar terpusat di `Flight::DELAY_CODES`.

### 4.4 Konstanta yang tidak boleh di-hardcode

Gunakan konstanta ini, **jangan tulis angkanya langsung**:

| Kebutuhan | Gunakan |
| --- | --- |
| Kunci kursi 15 menit | `Booking::LOCK_MINUTES` |
| Batas penjualan 30 menit sebelum berangkat | `Flight::MIN_LEAD_MINUTES` |
| Maks kursi per transaksi | `BookingService::MAX_SEATS_PER_BOOKING` |
| Gelar penumpang | `BookingService::TITLES` |
| Zona waktu | `Airport::TZ_WIB` / `TZ_WITA` / `TZ_WIT` |
| Metode pembayaran | `Payment::METHODS` |

### 4.5 Arsitektur: logika tinggal di Service, bukan Controller

`Controller` = validasi request + arahkan tampilan.
`Service` = logika bisnis.

Perubahan status booking **hanya** di `app/Services/BookingService.php`:

| Method | Fungsi |
| --- | --- |
| `checkout()` | Kunci kursi + buat booking + payment |
| `releaseIfExpired()` | Lazy expiry satu booking |
| `sweepStaleLocks()` | Lepas semua kunci yang habis |
| `simulateSuccess()` | Tandai lunas |
| `simulateFailure()` | Tandai gagal |
| `cancelByOwner()` | Batalkan oleh pemilik |
| `assertFlightBookable()` | Validasi flight bisa dijual |

Bila ada perubahan status **booking** baru, **wajib** menambahkan audit log (lihat `app/Traits/LogsAudit.php`).
Transisi status penerbangan saat ini belum punya audit setara; itu backlog di `docs/11`, bukan izin
untuk melewati audit pada alur booking.

### 4.6 Keamanan yang tidak boleh dilanggar

1. **Anti double-booking:** `DB::transaction()` + `lockForUpdate()` di `checkout()`.
2. **Kepemilikan:** halaman pembayaran & tiket **wajib** cek `isOwnedBy()` → 403.
3. **Lazy expiry:** tanpa cron. Pakai `now()->greaterThan($expires_at)`.
4. **Jangan pernah** mencatat nama, NIK, atau nomor VA ke log audit.
5. **Admin area** dijaga middleware `AdminMiddleware` (menolak tamu & non-admin).

### 4.7 Zona waktu

- `config/app.php` → **UTC**.
- `departure_time` / `arrival_time` disimpan sebagai **jam dinding lokal bandara**.
- Untuk perbandingan dengan `now()`, gunakan `departureTimeUtc()` / `arrivalTimeUtc()`.
- Jangan membandingkan dua waktu lokal dari bandara berbeda tanpa konversi.

### 4.8 Rute nyata (bukan yang di dokumen lama)

```text
/                        landing (tamu); user login → /beranda
/beranda                 form pencarian
/flights                 hasil pencarian
/booking/{flight}        form penumpang + pilih kursi
/my-bookings             riwayat pesanan
/booking/{booking}/ticket  E-Ticket
/payment/{booking}       halaman pembayaran
/payment/{booking}/instruction
/payment/{booking}/success
/payment/{booking}/failure
/admin/*                 area admin
```

Rute lama yang **tidak ada**: `/booking/create`, `/payment/snap/{token}`,
`/payment/instruction/{token}`.

### 4.9 Gaya kode

- Komentar dan pesan error berbahasa **Indonesia**.
- Pakai facade `Auth::user()` / `Auth::id()` — **bukan** `auth()->check()`
  (memicu false positive static analyzer).
- Gunakan Eloquent / Query Builder. Hindari `ILIKE`, `DATE_FORMAT()`, `IFNULL()`.
- Ikuti struktur, penamaan, dan pola di sekitar file yang Anda ubah.

### 4.10 Perintah berguna

```powershell
composer verify                                 # WAJIB sebelum PR: format + phpstan + test
composer lint                                   # perbaiki format otomatis (Pint)
composer test                                   # semua test saja
composer test:booking                           # test alur booking + siklus penerbangan
composer test:admin                             # test area admin
vendor\bin\phpunit --colors=never              # semua test
vendor\bin\phpunit --filter BookingFlowTest     # satu file
php artisan route:list --except-vendor          # daftar rute nyata
php artisan migrate:status                      # status migrasi
php artisan app:export-data storage/app/backup/data.json
php artisan app:import-data storage/app/backup/data.json
```

Akun demo: `admin@jaksabee.com` / `user@jaksabee.com`, password `password`.

---

## 5. Yang TIDAK boleh dilakukan

| Larangan | Alasan |
| --- | --- |
| Push langsung ke `main` | Semua wajib lewat branch + PR |
| `migrate:fresh` / `db:wipe` di database bersama | Menghapus data semua orang |
| Migrasi untuk rename kolom | Merusak relasi; nama kolom dibekukan |
| Menulis status booking di luar `BookingService` | Audit log akan bolong |
| Menambah dependency tanpa persetujuan ketua | Fase saat ini: tanpa dependency baru |
| Mencatat PII (nama/NIK/VA) ke log | Pelanggaran privasi |
| `git push --force` ke `main` | Menghapus kerja orang lain |
| Commit `.env` atau rahasia | Kebocoran kredensial |
| Menghapus test yang gagal (alih-alih memperbaiki) | Menyembunyikan regresi |

---

## 6. Saat ragu

1. Baca `docs/11-status-proyek-dan-rencana-kerja.md` untuk status terkini.
2. Baca kode dan migrasi — **itulah kebenaran sebenarnya**.
3. Tanya ketua sebelum mengambil keputusan yang mengubah skema atau arsitektur.

> Prinsip proyek ini: **realistis tanpa over-engineering.** Kerjakan yang diminta,
> jangan menambah kompleksitas yang tidak dibutuhkan.
