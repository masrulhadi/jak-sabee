<div align="center">

# ✈️ Jak Sabee.com

**Sistem Pemesanan Tiket Pesawat Domestik Indonesia**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/Dev-Supabase-3FCF8E?logo=supabase&logoColor=white)
![MySQL](https://img.shields.io/badge/Demo-MySQL-4479A1?logo=mysql&logoColor=white)

</div>

Aplikasi web pemesanan tiket pesawat domestik dengan alur transaksi *end-to-end*: pencarian rute antar-38 provinsi, pemilihan kursi interaktif dengan *seat locking*, simulasi *payment gateway*, penerbitan E-Ticket, dan manajemen operasional maskapai.

```mermaid
flowchart LR
    A[Cari penerbangan] --> B[Pilih kursi<br/>locked]
    B --> C[Data penumpang]
    C --> D[Simulasi pembayaran]
    D --> E[E-Ticket terbit<br/>booked]
```

## 📑 Daftar Isi

- [Tech Stack](#-tech-stack)
- [Cakupan Sistem & Database](#-cakupan-sistem--database)
- [Tim & Branch](#-tim--branch)
- [Panduan Setup](#-panduan-setup)
- [Aturan Kerja Tim](#-aturan-kerja-tim)
- [Persiapan Demo](#-persiapan-demo)
- [Akun Demo](#-akun-demo)

---

## 🧰 Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Laravel Blade, Tailwind CSS, Vite |
| Database *development* (tim) | PostgreSQL via **Supabase** (Session Pooler) |
| Database demo (presentasi) | MySQL via **Laragon** (lokal) |

## 📦 Cakupan Sistem & Database

- **38 bandara utama** dari seluruh provinsi di Indonesia
- **6 maskapai:** Garuda Indonesia, Batik Air, Lion Air, Citilink, Indonesia AirAsia, Super Air Jet

### 8 Tabel Inti

| Tabel | Fungsi |
| :--- | :--- |
| `users` | Akun pengguna (`admin` & `customer`) |
| `airports` | Master bandara: kode IATA, nama, kota, provinsi |
| `airlines` | Master maskapai: kode IATA, nama, logo |
| `flights` | Jadwal, rute asal/tujuan, waktu terbang, harga dasar, kapasitas kursi |
| `flight_seats` | Inventaris kursi per penerbangan (`available`, `locked`, `booked`) |
| `bookings` | Transaksi, kode *booking* (PNR), total tagihan, batas waktu bayar |
| `passengers` | Identitas penumpang (NIK/Paspor, nama lengkap, nomor kursi) |
| `payments` | Log pembayaran, metode, status transaksi, waktu pelunasan |

## 👥 Tim & Branch

| Anggota | Fokus Modul | Branch |
| :--- | :--- | :--- |
| **1 (Ketua)** | Core database, Models, Seeders, Auth, Middleware, integrasi repo | `main` |
| **2** | Admin Panel: dashboard statistik, CRUD bandara/maskapai/jadwal, *auto-generate* kursi, monitoring transaksi | `feat/admin-panel` |
| **3** | Beranda, pencarian jadwal, filter rute | `feat/flight-search` |
| **4** | Form penumpang, denah kursi interaktif, *seat locking* | `feat/booking-seat` |
| **5** | Simulasi pembayaran (Fake Midtrans Snap), E-Ticket, riwayat pesanan | `feat/payment-eticket` |

> [!IMPORTANT]
> Anggota 2–5 bekerja di *branch* masing-masing, lalu membuat **Pull Request** ke `main` setelah fitur selesai diuji.

---

## 🚀 Panduan Setup

Panduan untuk **Windows + Laragon**.

### 1. Aktifkan Ekstensi PostgreSQL (wajib)

1. Buka **Laragon** → **Menu** (ikon gerigi) → **PHP** → **Extensions**.
2. Centang **`pdo_pgsql`** dan **`pgsql`**.
3. Klik **Stop**, lalu **Start All**.
4. Pastikan ekstensi terbaca:

   ```powershell
   php -m | Select-String pgsql
   ```

### 2. Clone & Install Dependensi

Jalankan di terminal Laragon (`C:\Laragon\www`):

```powershell
git clone https://github.com/masrulhadi/jak-sabee.git
cd jak-sabee
composer install
npm install
npm run build
```

### 3. Konfigurasi `.env`

```powershell
copy .env.example .env
php artisan key:generate
```

Isi `DB_PASSWORD` dengan kredensial Supabase yang dibagikan di grup tim:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-1-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.gfjnsuigewopqhurcxho
DB_PASSWORD='PASSWORD_SUPABASE_TIM'
```

> [!WARNING]
> Jangan pernah meng-*commit* file `.env` atau password asli ke repository.

### 4. Masuk ke Branch & Jalankan Aplikasi

```powershell
git checkout -b nama-branch-kamu
php artisan serve
```

Buka <http://127.0.0.1:8000>. Saat mengubah tampilan, jalankan `npm run dev` di terminal terpisah.

---

## 🚧 Aturan Kerja Tim

> [!CAUTION]
> **Dilarang** menjalankan `php artisan migrate:fresh`, `migrate:refresh`, `migrate:reset`, atau `db:wipe` saat terhubung ke Supabase. Database dipakai bersama, sehingga data anggota lain akan terhapus.

1. **Gunakan Eloquent / Query Builder standar.** Hindari sintaks khusus satu database seperti `ILIKE` (PostgreSQL), `DATE_FORMAT()`, atau `IFNULL()` (MySQL) agar kode tetap berjalan saat demo.
2. **Perbarui kode secara rutin.** Jalankan `git pull origin main` sebelum mulai ngoding.

---

## 🎯 Persiapan Demo

Sebelum presentasi, pindahkan koneksi laptop presenter ke **MySQL Laragon** agar aplikasi bisa berjalan secara *offline*.

1. Nyalakan **MySQL** di Laragon, lalu buat database kosong **`jak_sabee`** (via HeidiSQL / phpMyAdmin).
2. Di file `.env`, komentari blok Supabase dan aktifkan konfigurasi MySQL:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jak_sabee
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Bersihkan cache konfigurasi dan **pastikan koneksi sudah MySQL**:

   ```powershell
   php artisan config:clear
   php artisan db:show
   ```

4. Setelah yakin, bangun tabel dan isi data demo:

   ```powershell
   php artisan migrate:fresh --seed
   ```

## 🔑 Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@jaksabee.com` | `password` |
| **Customer** | `user@jaksabee.com` | `password` |

> Akun ini dibuat oleh *seeder* dan hanya untuk keperluan *development* serta demo.