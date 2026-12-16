<div align="center">

# ✈️ Jak Sabee.com

**Sistem Pemesanan Tiket Pesawat Domestik Indonesia**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)

</div>

Aplikasi web untuk memesan tiket pesawat domestik *one-way*: cari jadwal, pilih kursi, isi data penumpang, bayar lewat simulator, lalu terima E-Ticket. Admin mengelola bandara, maskapai, jadwal, dan manifest penumpang.

> [!NOTE]
> Pembayaran hanya **simulasi** (meniru Midtrans Snap). Tidak ada uang atau *payment gateway* asli.
> QRIS hanya pilihan metode simulasi. QR di halaman pembayaran dan E-Ticket adalah **placeholder teks**,
> belum berupa QR yang bisa dipindai.

| Saya ingin… | Baca bagian |
| :--- | :--- |
| Menjalankan aplikasi | [Mulai Cepat](#-mulai-cepat) |
| Memahami alurnya | [Cara Kerja](#-cara-kerja) |
| Menulis kode | [Peta Kode](#-peta-kode) dan [Kontribusi](#-kontribusi) |
| Bekerja sebagai AI agent | [Panduan AI Agent](#-panduan-ai-agent) |

---

## 🚀 Mulai Cepat

Panduan untuk **Windows + Laragon**.

### Prasyarat

| Kebutuhan | Versi | Keterangan |
| :--- | :--- | :--- |
| PHP | **8.4.1+** | `composer.json` menulis `^8.3`, tetapi paket Symfony di `composer.lock` menuntut `>=8.4.1`. CI memakai 8.5 |
| Composer | 2.x | |
| Node.js | **22.12+** | Mengikuti engine Vite 8 dan laravel-vite-plugin: `^20.19.0 \|\| >=22.12.0` |
| MySQL | 8 | Bawaan Laragon |

### Instalasi pertama

1. Buka Laragon, klik **Start All**.
2. Buat database kosong bernama **`jak_sabee`** (HeidiSQL atau phpMyAdmin).
3. Jalankan di terminal Laragon (`C:\laragon\www`):

```powershell
git clone https://github.com/masrulhadi/jak-sabee.git
cd jak-sabee
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed   # membuat tabel + data demo
npm run build
php artisan serve
```

4. Buka <http://127.0.0.1:8000>.

Konfigurasi database di `.env.example` sudah sesuai Laragon (`root` tanpa password, port `3306`).

> [!CAUTION]
> `migrate:fresh` menghapus seluruh tabel. Jalankan **hanya** pada database lokal milik sendiri.

### Akun demo

| Peran | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@jaksabee.com` | `password` |
| Customer | `user@jaksabee.com` | `password` |

Akun ini dibuat oleh *seeder* dan hanya untuk *development* serta demo.

---

## 🔄 Cara Kerja

### Peran pengguna

| Peran | Yang bisa dilakukan |
| :--- | :--- |
| **Tamu** | Melihat *landing page*, mencari jadwal, daftar akun |
| **Customer** | Memesan, membayar, membatalkan pesanan yang belum lunas, melihat riwayat dan E-Ticket |
| **Admin** | Dashboard statistik, CRUD bandara/maskapai/jadwal, ubah status dan delay, manifest penumpang |

### Alur pemesanan

```mermaid
sequenceDiagram
    actor U as Customer
    participant W as Controller
    participant S as BookingService
    participant DB as MySQL

    U->>W: Cari rute, tanggal, jumlah penumpang
    W-->>U: Daftar penerbangan yang masih dijual
    U->>W: Pilih kursi dan isi data penumpang
    W->>S: checkout()
    S->>DB: Kunci kursi, buat booking, penumpang, payment
    S-->>U: Batas bayar 15 menit
    U->>W: Pilih metode (VA / QRIS)
    alt Simulasi sukses
        W->>S: simulateSuccess()
        S->>DB: booking paid, kursi booked
        W-->>U: E-Ticket terbit
    else Simulasi gagal atau waktu habis
        W->>S: simulateFailure() / releaseIfExpired()
        S->>DB: booking expired, kursi dilepas
    end
```

### Aturan bisnis

| Aturan | Nilai |
| :--- | :--- |
| Lama kursi dikunci / batas bayar | 15 menit |
| Penjualan ditutup | 30 menit sebelum keberangkatan |
| Kursi per transaksi | Maksimal 6 |
| Kursi per penerbangan | Maksimal 60 (baris 1–10, kolom A–F) |
| Data penumpang | Gelar (Tuan/Nyonya/Nona), nama min. 3 karakter, NIK 16 digit dan tidak boleh ganda |
| Metode pembayaran | VA BCA, VA BNI, VA Mandiri, QRIS |
| Kode pesanan (PNR) | `JSB-XXXXXX` |

**Kedaluwarsa tanpa cron (*lazy expiry*).** Status diperiksa saat dibutuhkan, misalnya ketika halaman pembayaran atau riwayat dibuka. Kunci kursi yang habis juga disapu saat pencarian dan checkout. Karena itu, data di database bisa masih terlihat `pending` sampai ada yang mengakses halamannya.

**Anti *double-booking*.** `checkout()` memakai `DB::transaction()` dan `lockForUpdate()`, sehingga dua orang tidak bisa mengambil kursi yang sama.

### Siklus status

**Booking** (`bookings.status`):

```mermaid
stateDiagram-v2
    [*] --> pending: checkout
    pending --> paid: bayar sukses
    pending --> expired: waktu habis / bayar gagal
    pending --> cancelled: dibatalkan pemilik
```

| Booking | Payment | Kursi |
| :--- | :--- | :--- |
| `pending` | `pending` | `locked` |
| `paid` | `settlement` | `booked` |
| `expired` | `expire` | `available` |
| `cancelled` | `cancel` | `available` |

**Penerbangan** (`flights.status`):

```mermaid
stateDiagram-v2
    [*] --> scheduled
    scheduled --> boarding
    boarding --> departed
    departed --> landed
    landed --> arrived
    scheduled --> cancelled
    boarding --> cancelled
```

Hanya penerbangan `scheduled` yang dijual.

> [!IMPORTANT]
> **`delayed` bukan status.** Penerbangan yang delay tetap `scheduled`. Delay dicatat di `etd`, `eta`, dan `delay_code`. Kode wajib diisi bila ETD mundur: `41` teknis, `71` cuaca, `89` pembatasan bandara/ATC, `96` keputusan operasi.

### Halaman utama

| URL | Fungsi | Akses |
| :--- | :--- | :--- |
| `/` | *Landing page* (yang sudah login diarahkan ke `/beranda`) | Publik |
| `/beranda` | Form pencarian | Publik |
| `/flights` | Hasil pencarian | Publik |
| `/booking/{flight}` | Pilih kursi + data penumpang | Login |
| `/payment/{booking}` | Pilih metode pembayaran | Pemilik |
| `/payment/{booking}/instruction` | Instruksi + simulator | Pemilik |
| `/my-bookings` | Riwayat pesanan | Login |
| `/booking/{booking}/ticket` | E-Ticket (hanya yang lunas) | Pemilik |
| `/admin/dashboard` | Area admin | Admin |

Daftar lengkap: `php artisan route:list --except-vendor`.

---

## 🗺 Peta Kode

**Stack:** Laravel 13, Blade, Alpine.js, Tailwind CSS 3 (via PostCSS), Vite 8, MySQL 8.
Test memakai SQLite `:memory:`.

> [!NOTE]
> Paket `@tailwindcss/vite` v4 ada di `package.json`, tetapi **belum dipakai** di
> `vite.config.js`. Build saat ini memakai Tailwind CSS 3 + PostCSS. Jangan upgrade ke
> Tailwind v4 atau menghapus paket itu tanpa migrasi dan `npm run build` yang lulus.

```text
app/
├── Services/BookingService.php   # logika bisnis & perubahan status booking
├── Http/Controllers/             # validasi request + pilih view
│   └── Admin/                    # panel admin
├── Http/Middleware/AdminMiddleware.php
├── Models/                       # relasi & konstanta aturan bisnis
├── Traits/LogsAudit.php          # audit log
└── Console/Commands/             # ekspor/impor data, backfill zona waktu
database/{migrations,seeders}/    # skema & data demo
resources/views/
├── flights/                      # beranda & hasil pencarian
├── bookings/                     # form kursi, riwayat, E-Ticket
├── payments/                     # simulator pembayaran
└── admin/                        # panel admin
routes/web.php                    # semua rute aplikasi
tests/Feature/                    # test alur
docs/                             # rancangan & status proyek
```

### Database: 8 tabel inti

```mermaid
erDiagram
    users ||--o{ bookings : memiliki
    airlines ||--o{ flights : mengoperasikan
    airports ||--o{ flights : "asal & tujuan"
    flights ||--o{ flight_seats : punya
    flights ||--o{ bookings : dipesan
    bookings ||--|{ passengers : berisi
    bookings ||--|| payments : dibayar
    flight_seats ||--o{ passengers : ditempati
```

| Tabel | Kolom kunci |
| :--- | :--- |
| `users` | `role` (`admin`/`customer`), `phone` |
| `airports` | `code` (IATA), `name`, `city`, `province`, `timezone` |
| `airlines` | `code`, `name`, `logo` |
| `flights` | `flight_number`, `departure_time`, `arrival_time`, `etd`, `eta`, `delay_code`, `price`, `total_seats`, `status` |
| `flight_seats` | `seat_number`, `seat_class`, `status`, `locked_until`, `locked_by` |
| `bookings` | `booking_code`, `total_passengers`, `total_price`, `status`, `expires_at` |
| `passengers` | `flight_seat_id`, `title`, `full_name`, `nik`, `seat_number` |
| `payments` | `transaction_id`, `payment_method`, `amount`, `status`, `paid_at` |

Data *seeder* mencakup **178 bandara** di **38 provinsi** dan **6 maskapai**: Garuda Indonesia, Batik Air, Lion Air, Citilink, Indonesia AirAsia, Super Air Jet.

> [!WARNING]
> **Zona waktu:** `departure_time` dan `arrival_time` disimpan sebagai jam lokal bandara (WIB/WITA/WIT), sedangkan aplikasi memakai UTC. Untuk membandingkan dengan `now()`, pakai `departureTimeUtc()` atau `arrivalTimeUtc()`.

---

## 🤝 Kontribusi

Aturan lengkap ada di [`AGENTS.md`](AGENTS.md), dan berlaku untuk semua orang.

### Alur kerja

**Tidak ada yang bekerja langsung di `main`, termasuk ketua.** Satu pekerjaan = satu branch.

```powershell
git checkout main
git pull origin main
git checkout -b feat/nama-fitur

# ...kerjakan dan commit...

git fetch origin
git rebase origin/main
composer verify          # format + analisis statis + test
git push -u origin feat/nama-fitur
```

Lalu buka **Pull Request** ke `main`. CI berjalan otomatis pada PR.

| Hal | Format | Contoh |
| :--- | :--- | :--- |
| Branch | `<tipe>/<deskripsi>` | `fix/seat-lock-race` |
| Commit | `<tipe>(<area>): <ringkasan>` | `feat(ticket): tambah QR code` |
| Tipe | `feat`, `fix`, `docs`, `test`, `chore` | |

### Aturan kode

- Perubahan status booking **hanya** lewat `BookingService`, disertai audit log.
- Gunakan konstanta, bukan angka langsung: `Booking::LOCK_MINUTES`, `Flight::MIN_LEAD_MINUTES`, `BookingService::MAX_SEATS_PER_BOOKING`.
- Gunakan Eloquent / Query Builder. Hindari `ILIKE`, `DATE_FORMAT()`, `IFNULL()`.
- Komentar dan pesan error berbahasa Indonesia. Pakai `Auth::user()` / `Auth::id()`.
- Halaman pembayaran dan tiket wajib mengecek `isOwnedBy()`.
- Migrasi harus aditif, bisa di-*rollback*, dan aman untuk data lama. **Jangan rename kolom.**
- Jangan mencatat nama, NIK, atau nomor VA ke log.
- Jangan menambah *dependency* tanpa persetujuan ketua.
- Jangan commit `.env`, password, atau token.

### Perintah harian

| Perintah | Fungsi |
| :--- | :--- |
| `composer verify` | **Wajib sebelum PR** |
| `composer test` | Semua test |
| `composer test:booking` | Test booking + siklus penerbangan |
| `composer test:admin` | Test admin |
| `composer lint` | Rapikan format (Pint) |
| `npm run dev` | *Live reload* saat mengubah tampilan |

Jumlah test tidak boleh berkurang, dan test yang gagal harus diperbaiki, bukan dihapus.

### Tim dan area kode

Modul inti sudah diimplementasikan. Tabel ini menunjukkan **kepemilikan area**, bukan daftar pekerjaan dari nol. Sisa tugas ada di [status proyek](docs/11-status-proyek-dan-rencana-kerja.md).

| Anggota | Fokus | Area kode |
| :--- | :--- | :--- |
| 1 (Ketua) | Database, model, seeder, auth, middleware, integrasi | `main` (hanya merge PR) |
| 2 | Panel admin | `resources/views/admin/` |
| 3 | Beranda, pencarian, filter | `resources/views/flights/` |
| 4 | Form penumpang, denah kursi, *seat locking* | `BookingService`, `resources/views/bookings/` |
| 5 | Pembayaran, E-Ticket, riwayat | `resources/views/payments/`, `ticket.blade.php` |

---

## 🤖 Panduan AI Agent

**Urutan baca sebelum mengubah apa pun:**

1. [`AGENTS.md`](AGENTS.md): aturan wajib.
2. [`docs/agent/peta-kode.md`](docs/agent/peta-kode.md): file yang boleh diubah dan test terkait per jenis tugas.
3. [`docs/agent/done-criteria.md`](docs/agent/done-criteria.md): syarat tugas dianggap selesai.

**Prinsip:**

- **Kode dan migrasi adalah sumber kebenaran.** Sebagian dokumen rancangan di `docs/` sudah usang.
- Buat branch dulu. Jangan *push* ke `main`.
- Kerjakan hanya yang diminta. Bila perlu mengubah skema atau arsitektur, tanyakan ke ketua.
- Laporkan hasil `composer verify` apa adanya.

**Nama kolom yang sering salah ditebak:**

| Salah | Benar |
| :--- | :--- |
| `iata_code` | `code` |
| `base_price` | `price` |
| `is_available` | `status` |
| `trans_status` | `status` |
| `order_id` | `transaction_id` |

---

## 🎯 Demo

Demo memakai MySQL lokal. Setelah dependensi terpasang dan aset di-*build*, bangun ulang data pada **hari demo**:

```powershell
php artisan config:clear
php artisan db:show                  # pastikan mengarah ke database lokal
php artisan migrate:fresh --seed
php artisan serve
```

> [!TIP]
> Jadwal demo dibuat relatif terhadap tanggal *seeding* (**H+1 dan H+2**), dan hanya untuk rute tertentu. Saat mencari, pilih tanggal besok, misalnya **Banda Aceh (BTJ) → Jakarta (CGK)**.

### Memindahkan data antar database

```powershell
# Di database sumber
php artisan app:export-data storage/app/backup/data.json

# Di database tujuan (setelah migrate)
php artisan app:import-data storage/app/backup/data.json
```

File ekspor dapat berisi data pribadi. Jangan di-commit.

---

## 🩺 Masalah Umum

| Gejala | Solusi |
| :--- | :--- |
| `composer install` menolak versi PHP | Ganti PHP di Laragon ke 8.4.1 atau lebih baru |
| Koneksi database ditolak | Pastikan MySQL menyala dan database `jak_sabee` ada |
| Error tabel `sessions` / `cache` tidak ada | Jalankan `php artisan migrate` |
| Tampilan tanpa style | Jalankan `npm run build` |
| Hasil pencarian kosong | Pilih tanggal H+1/H+2, atau *seed* ulang |

---

## 📚 Dokumentasi Lanjutan

- [Indeks dokumentasi](docs/README.md)
- [Arsitektur database](docs/03-arsitektur-database.md)
- [Workflow end-to-end](docs/04-workflow-end-to-end.md)
- [Standar teknis & keamanan](docs/10-standar-teknis-keamanan.md)
- [Status proyek & rencana kerja](docs/11-status-proyek-dan-rencana-kerja.md)
