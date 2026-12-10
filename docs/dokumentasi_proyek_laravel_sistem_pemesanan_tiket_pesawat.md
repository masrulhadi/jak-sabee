# Dokumentasi Perencanaan Proyek: Jak Sabee.com

## Sistem Pemesanan Tiket Pesawat Domestik & Jadwal Keberangkatan Berbasis Web (Laravel)

Dokumen ini merupakan rancangan final yang menggabungkan konsep antarmuka modern (**Tema Desain 1: FlyHigh**) dengan arsitektur backend tangguh (**PRD Jak Sabee.com**) menggunakan **Laravel**, **Laragon**, **MySQL**, **Tailwind CSS**, dan **Alpine.js** di **VS Code**.

## 1. Mind Map Pengerjaan Proyek (Upgraded)

Struktur proyek ditingkatkan dari sekadar CRUD dasar menjadi sistem pemesanan tiket domestik *end-to-end* yang mencakup 38 provinsi dan simulator pembayaran mandiri:

```text
MIND MAP: PROJECT LARAVEL - JAK SABEE.COM (TIKET PESAWAT DOMESTIK)
├── 1. PERSIAPAN & SETUP
│   ├── Instalasi Laravel & Laravel Breeze (Blade + Tailwind + Alpine.js)
│   ├── Setup Repository GitHub (2 Frontend, 2 Backend, 1 PPT & QA)
│   └── Konfigurasi Database MySQL di Laragon (.env)
│
├── 2. BASIS DATA RELASIONAL (7 TABEL)
│   ├── `users` (Role: Admin & Customer)
│   ├── `airports` (38 Bandara Domestik Indonesia + Kode IATA)
│   ├── `airlines` (6 Maskapai Nasional: GA, ID, JT, QG, QZ, IU)
│   ├── `flights` (Jadwal Penerbangan, Rute Bandara, Waktu, Harga Dasar)
│   ├── `flight_seats` (Auto-generate kursi 1A–10F + status lock 15 menit)
│   ├── `bookings` & `passengers` (Kode PNR JSB-XXXXXX & Data NIK Penumpang)
│   └── `payments` (Order ID, Snap Token, VA/QRIS, Status Settlement/Expire)
│
├── 3. FITUR CUSTOMER (PENUMPANG)
│   ├── Pencarian Penerbangan Domestik (One-Way) + Filter Harga & Jam
│   ├── Input Data Penumpang (NIK KTP) & Pilih Kursi Interaktif
│   ├── Checkout dengan Seat Locking 15 Menit (`DB::transaction` + `lockForUpdate`)
│   ├── Pembayaran via Fake Midtrans Snap (BCA/BNI/Mandiri VA & QRIS Simulator)
│   └── Riwayat Pesanan & Cetak E-Ticket Digital (`window.print()`)
│
├── 4. FITUR ADMIN (BACKOFFICE)
│   ├── Dashboard Ringkasan Statistik & Total Pendapatan (`paid`)
│   ├── CRUD Master Bandara (`airports`) & Maskapai (`airlines`)
│   ├── CRUD Jadwal Penerbangan (`flights` + Auto-Generate Kursi)
│   └── Monitoring Transaksi & Manifes Penumpang per Penerbangan
│
├── 5. TAMPILAN (FRONTEND - TEMA FLYHIGH)
│   ├── Hero Banner + Floating Search Card (Dropdown 38 Bandara + Swap)
│   ├── Denah Kursi Kabin Interaktif (Alpine.js)
│   ├── Modal/Halaman Fake Midtrans Snap & Countdown Timer
│   └── Tampilan E-Ticket Boarding Pass & Badge Status
│
└── 6. OUTPUT & PENILAIAN
    ├── Source Code Terintegrasi (100% Jalan Lokal Tanpa API Eksternal)
    ├── Diagram ERD 7 Tabel & Alur Sistem
    ├── Slide Presentasi (PPT)
    └── Demo Aplikasi End-to-End (Simulasi Sukses & Kadaluarsa)
```

## 2. Pembagian Tugas & Git Workflow (2 FE, 2 BE, 1 PPT)

Seluruh temuan teknis baru telah dibagi rata ke dalam komposisi tim **2 Frontend**, **2 Backend**, dan **1 PPT/QA**:

| Peran Tim | Penanggung Jawab | Branch GitHub | Fokus Pengerjaan & Deliverables |
| :--- | :--- | :--- | :--- |
| **Frontend 1** (Public, Search & E-Ticket UI) | Anggota 1 | `feat/fe-public-eticket` | Membangun *Landing Page* **Jak Sabee.com** (adaptasi Desain 1: *Hero Banner* + *Floating Search Card* 38 bandara), halaman Hasil Pencarian + filter harga/jam, halaman Riwayat Pesanan (`/my-bookings`), dan *E-Ticket* siap cetak (`window.print()`). |
| **Frontend 2** (Seat Picker, Snap UI & Admin UI) | Anggota 2 | `feat/fe-booking-admin` | Membangun halaman Form Penumpang dinamis (Nama & NIK sesuai jumlah tiket) + Denah Kursi kabin interaktif (`1A–10F`), antarmuka *Fake Midtrans Snap* & halaman Instruksi VA/QRIS (*countdown timer*), serta layout Admin Panel. |
| **Backend 1** (DB Architect, Auth & Admin CRUD) | Anggota 3 | `feat/be-core-admin` | Setup repo Git & Laravel Breeze, migrasi 7 tabel, Relasi Eloquent, `DatabaseSeeder` (38 Bandara, 6 Maskapai, Akun Default, Jadwal awal), Middleware `AdminMiddleware`, serta Controller CRUD Admin (`airports`, `airlines`, `flights` + *auto-generate* kursi, dan manifes). |
| **Backend 2** (Search, Seat Locking & Payment) | Anggota 4 | `feat/be-booking-engine` | Logika pencarian & filter jadwal tersedia, proses *checkout* dengan `DB::transaction()` + `lockForUpdate()` (kunci kursi 15 menit), pembuatan `snap_token`, logika simulator pembayaran (`settlement` vs `expire`), serta *lazy check* kadaluarsa tanpa *Cron Job*. |
| **PPT & QA** (Dokumentasi, Testing & Presenter) | Anggota 5 | `docs/presentation-qa` | Menyusun Diagram ERD 7 tabel, menyusun *Slide Presentasi (PPT)*, melakukan *Quality Assurance* (menguji skenario *race condition* kursi di 2 tab browser, simulasi kadaluarsa 15 menit, dan cetak E-Ticket). |

## 3. Arsitektur Database & Siklus Status (Upgraded)

### A. Relasi 7 Tabel Utama

```text
+---------------+       +------------------+       +---------------+
|    users      |       |     bookings     |       |   payments    |
+---------------+       +------------------+       +---------------+
| id (PK)       |1-----*| id (PK)          |1-----1| id (PK)       |
| name          |       | user_id (FK)     |       | booking_id(FK)|
| email         |       | flight_id (FK)   |       | order_id      |
| password      |       | booking_code     |       | snap_token    |
| role          |       | total_price      |       | payment_type  |
+---------------+       | status           |       | bank / va_num |
                        | expires_at       |       | trans_status  |
                        +------------------+       | paid_at       |
                          |              |         +---------------+
                          |1             |1
                          v *            v *
+---------------+       +------------------+       +---------------+
|    flights    |       |    passengers    |       | flight_seats  |
+---------------+       +------------------+       +---------------+
| id (PK)       |1-----*| id (PK)          |*-----1| id (PK)       |
| airline_id(FK)|       | booking_id (FK)  |       | flight_id (FK)|
| flight_number |       | flight_seat_id   |       | seat_number   |
| origin_id (FK)|       | full_name        |       | class         |
| dest_id (FK)  |       | id_number (NIK)  |       | is_available  |
| departure_time|       +------------------+       | locked_until  |
| arrival_time  |                                  +---------------+
| base_price    |       +------------------+       +---------------+
| status        |       |     airlines     |       |   airports    |
+---------------+       +------------------+       +---------------+
  |           |         | id (PK)          |       | id (PK)       |
  |           +-------->| code (GA, JT...) |       | iata_code     |
  |                     | name             |       | name          |
  +-------------------->+------------------+       | city          |
   (origin & destination)                          | province      |
                                                   +---------------+
```

### B. Siklus Status Transaksi & Kunci Kursi

| Tahap Transaksi | `bookings.status` | `payments.trans_status` | `flight_seats.is_available` |
| :--- | :--- | :--- | :--- |
| **Sebelum Checkout** | — | — | `true` (Tersedia) |
| **Checkout Berhasil** | `pending` | `pending` | `false` (Terkunci 15 menit via `expires_at`) |
| **Simulator: Bayar Sukses** | `paid` | `settlement` | `false` (Terjual permanen) |
| **Simulator: Gagal / Waktu Habis** | `expired` | `expire` | `true` (Dilepas kembali secara otomatis) |

## 4. Workflow Sistem End-to-End

```text
[ Beranda Jak Sabee.com (/) ]
   │  Pilih Bandara Asal & Tujuan (38 Provinsi), Tanggal, Jumlah Penumpang (One-Way)
   ▼
[ Hasil Pencarian (/flights) ] ──► Filter Harga Termurah / Jam Terawal
   │  Klik "Pilih Tiket" (Wajib Login Customer)
   ▼
[ Form Penumpang & Pilih Kursi (/booking/create) ]
   │  Isi Nama & NIK KTP sesuai jumlah tiket + Pilih Kursi (1A–10F)
   │  Klik "Lanjut Bayar" ──► Kunci Kursi 15 Menit + Generate Snap Token
   ▼
[ Fake Midtrans Snap (/payment/snap/{token}) ]
   │  Pilih Metode: BCA VA / BNI VA / Mandiri VA / QRIS
   ▼
[ Instruksi Pembayaran & Simulator (/payment/instruction/{token}) ]
   │  Tampil Nomor VA / QRIS + Countdown Timer 15 Menit
   │
   ├──► [Klik "Simulasi Bayar Sukses"] ──► Status: PAID / SETTLEMENT
   │                                           │
   │                                           ▼
   │                                    [ E-Ticket Digital (/booking/{id}/ticket) ]
   │                                    (Kode PNR JSB-XXXXXX, QR Code, Cetak PDF)
   │
   └──► [Klik "Simulasi Gagal" / Timer Habis] ──► Status: EXPIRED (Kursi dilepas kembali)
```

## 5. Spesifikasi Design Theme (Adaptasi Desain 1: FlyHigh)

Mempertahankan visual modern **Desain 1 (FlyHigh)** yang disesuaikan dengan kebutuhan data **Jak Sabee.com**:

* **Palet Warna (Tailwind CSS):**
  * **Primary Action:** `slate-950` (`#020617`) untuk tombol utama (*Sign In*, *Cari Penerbangan*, *Pilih Tiket*) dan aksen tab aktif.
  * **Aviation Accent:** `sky-600` (`#0284C7`) & `sky-400` (`#38BDF8`) untuk ikon pesawat, nominal harga, dan efek *hover*.
  * **Canvas & Surface:** `slate-50` untuk latar belakang halaman, `white` dengan `rounded-3xl` dan `shadow-xl` untuk *floating search card*.
  * **Status Badges:** `emerald-100 text-emerald-700` (`Paid / Lunas`), `amber-100 text-amber-700` (`Pending / Menunggu Bayar`), `rose-100 text-rose-700` (`Expired / Kadaluarsa`).
* **Penyesuaian Komponen Form Pencarian:**
  * Menghapus pilihan *Round-Trip* (dikunci khusus *One-Way* sesuai batasan ruang lingkup).
  * Mengubah input Asal & Tujuan menjadi *dropdown* berisi 38 bandara (`BTJ - Banda Aceh`, `CGK - Jakarta`, dll.) lengkap dengan tombol *swap* Alpine.js.

## 6. Blueprint Wireframe Halaman Utama & Baru

### A. Beranda & Pencarian Domestik (`/`)

```text
+-----------------------------------------------------------------------+
| [Logo Jak Sabee.com]      Beranda   Jadwal   Pesanan Saya   [Sign In] |
+-----------------------------------------------------------------------+
|  HERO BANNER (Full Width Aviation Background + Dark Gradient)         |
|  "Terbang Keliling Nusantara Lebih Mudah"                             |
|  Pesan tiket pesawat domestik lintas 38 provinsi dalam hitungan menit.|
|                                                                       |
|  +-----------------------------------------------------------------+  |
|  | [Penerbangan Domestik] | Sekali Jalan (One-Way)                 |  |
|  +-----------------------------------------------------------------+  |
|  | Jumlah Penumpang: [01 Penumpang v]                              |  |
|  |                                                                 |  |
|  | [DARI: BTJ - Banda Aceh v] (<->) [KE: CGK - Jakarta v] [20 Des] |  |
|  |                                                                 |  |
|  |                                          [Cari Penerbangan ->]  |  |
|  +-----------------------------------------------------------------+  |
+-----------------------------------------------------------------------+
```

### B. Form Penumpang & Denah Kursi (`/booking/create`)

```text
+---------------------------------------------------+-------------------+
| 1. PILIH KURSI KABIN (Pilih sesuai jml tiket)     | RINGKASAN PESANAN |
| [ ] Tersedia   [X] Terisi/Terkunci   [*] Pilihan  |                   |
|                                                   | Garuda Indonesia  |
|        A    B    C         D    E    F            | BTJ  --->  CGK    |
|   1   [ ]  [ ]  [X]       [ ]  [ ]  [ ]           | 20 Des 2026       |
|   2   [ ]  [*]  [ ]       [X]  [X]  [ ]           | 08:30 - 11:15 WIB |
|  ...  (Auto-generate hingga baris 10)             | Kursi: 2B         |
|                                                   | ----------------- |
| 2. DATA PENUMPANG (Render dinamis sesuai jml)     | Total Bayar:      |
| Penumpang 1:                                      | Rp 1.450.000      |
| Nama Lengkap (Sesuai KTP) : [___________________] |                   |
| Nomor Induk Kependudukan  : [___________________] | [Lanjut Bayar ->] |
+---------------------------------------------------+-------------------+
```

### C. Fake Midtrans Snap & Simulator (`/payment/instruction/{token}`)

```text
+-----------------------------------------------------------------------+
|  JAK SABEE.COM — MIDTRANS SNAP SIMULATOR      Sisa Waktu: 14:52       |
+-----------------------------------------------------------------------+
|  Order ID: JSB-20261210-8924          Total Tagihan: Rp 1.450.000     |
|                                                                       |
|  Metode Pembayaran: BCA Virtual Account                               |
|  Nomor VA         : [ 8801081234567890 ] (Salin)                      |
|                                                                       |
|  +-----------------------------------------------------------------+  |
|  | PANEL SIMULATOR CALLBACK (Khusus Testing & Demo Lokal)          |  |
|  |                                                                 |  |
|  |   [ ✓ Simulasi Bayar Sukses ]     [ ✕ Simulasi Gagal / Expire ] |  |
|  +-----------------------------------------------------------------+  |
+-----------------------------------------------------------------------+
```

### D. E-Ticket Digital Siap Cetak (`/booking/{id}/ticket`)

```text
+---------------------------------------------------+-------------------+
| JAK SABEE E-TICKET / BOARDING PASS [Status: PAID] | KODE BOOKING      |
| Maskapai: Garuda Indonesia (GA-143)               | #JSB-8924AX       |
|                                                   |                   |
| KEBERANGKATAN             TUJUAN                  | [   QR CODE   ]   |
| BTJ (Banda Aceh)   --->   CGK (Jakarta)           |                   |
| Jam: 08:30 WIB            Jam: 11:15 WIB          | Penumpang & Kursi |
|                                                   | - Budi S. (2B)    |
| Tanggal Terbang: 20 Desember 2026                 | [Cetak E-Ticket]  |
+---------------------------------------------------+-------------------+
```

## 7. Standar Teknis & Keamanan Wajib

1. **Pencegahan Double Booking:** Checkout wajib dibungkus `DB::transaction()` dengan `FlightSeat::whereIn('id', $seatIds)->lockForUpdate()->get()`.
2. **Validasi Kepemilikan:** Tambahkan `abort_if($booking->user_id !== auth()->id(), 403);` pada halaman pembayaran dan E-Ticket.
3. **Lazy Check Kadaluarsa:** Setiap kali halaman instruksi pembayaran atau `/my-bookings` dibuka, sistem otomatis memeriksa `now()->greaterThan($booking->expires_at)` untuk mengubah status `pending` menjadi `expired` dan melepas kursi (`is_available = true`) tanpa perlu *Cron Job* di Laragon.
