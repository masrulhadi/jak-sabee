<div align="center">

# ✈️ Jak Sabee.com

**Sistem Pemesanan Tiket Pesawat Domestik Indonesia**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)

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
| Database | MySQL 8 via **Laragon** (lokal) |

## 📦 Cakupan Sistem & Database

- **178 bandara** dari **38 provinsi** di Indonesia (semua provinsi terwakili)
- **6 maskapai:** Garuda Indonesia, Batik Air, Lion Air, Citilink, Indonesia AirAsia, Super Air Jet

### 8 Tabel Inti

| Tabel | Fungsi |
| :--- | :--- |
| `users` | Akun pengguna (`admin` & `customer`) |
| `airports` | Master bandara: kode IATA (`code`), nama, kota, provinsi, zona waktu |
| `airlines` | Master maskapai: kode IATA, nama, logo |
| `flights` | Jadwal, rute asal/tujuan, waktu terbang, harga (`price`), kapasitas kursi, status + delay (ETD/ETA) |
| `flight_seats` | Inventaris kursi per penerbangan (`available`, `locked`, `booked`) |
| `bookings` | Transaksi, kode *booking* (PNR), total tagihan, batas waktu bayar |
| `passengers` | Identitas penumpang (NIK, nama lengkap, nomor kursi) |
| `payments` | Log pembayaran, metode, status transaksi, waktu pelunasan |

## 👥 Tim & Branch

> [!IMPORTANT]
> **Status per 11 Desember 2026:** seluruh modul inti **sudah diimplementasikan dan lolos 93 test**.
> Pembagian di bawah adalah *kepemilikan area kode*, bukan pekerjaan yang harus dibangun dari nol.
> Untuk tugas konkret yang masih tersisa, baca **`docs/11-status-proyek-dan-rencana-kerja.md`**.

| Anggota | Fokus Modul | Area Kode |
| :--- | :--- | :--- |
| **1 (Ketua)** | Core database, Models, Seeders, Auth, Middleware, integrasi repo | `main` (hanya merge PR) |
| **2** | Admin Panel: dashboard statistik, CRUD bandara/maskapai/jadwal, *auto-generate* kursi, monitoring transaksi | `resources/views/admin/` |
| **3** | Beranda, pencarian jadwal, filter rute | `resources/views/flights/` |
| **4** | Form penumpang, denah kursi interaktif, *seat locking* | `BookingService`, `resources/views/bookings/` |
| **5** | Simulasi pembayaran (Fake Midtrans Snap), E-Ticket, riwayat pesanan | `resources/views/payments/`, `ticket.blade.php` |

> [!IMPORTANT]
> **Tidak ada yang bekerja langsung di `main` — termasuk ketua.**
> Setiap pekerjaan memakai **branch baru** dengan format `<tipe>/<deskripsi>`
> (contoh: `feat/qr-code-eticket`, `fix/seat-lock-race`), lalu membuat **Pull Request** ke `main`.
> Aturan lengkap: `AGENTS.md` bagian 1 dan 3.

---

## 🚀 Panduan Setup

Panduan untuk **Windows + Laragon**.

### 1. Nyalakan MySQL (wajib)

1. Buka **Laragon**, klik **Start All** sehingga MySQL berjalan.
2. Pastikan ekstensi `pdo_mysql` aktif (bawaan Laragon):

   ```powershell
   php -m | Select-String pdo_mysql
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

### 3. Buat Database & Konfigurasi `.env`

Buat database kosong bernama **`jak_sabee`** (via HeidiSQL / phpMyAdmin), lalu:

```powershell
copy .env.example .env
php artisan key:generate
```

Konfigurasi database default sudah menggunakan MySQL lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jak_sabee
DB_USERNAME=root
DB_PASSWORD=
```

> [!NOTE]
> Karena database lokal hanya dipakai di komputer masing-masing, `migrate:fresh --seed` **aman** dijalankan untuk membangun ulang seluruh tabel dan data demo.

> [!WARNING]
> Jangan pernah meng-*commit* file `.env` atau password asli ke repository.

### 4. Masuk ke Branch & Jalankan Aplikasi

> [!IMPORTANT]
> **Jangan bekerja di `main`.** Buat branch baru untuk setiap pekerjaan — termasuk ketua.
> Lakukan `git pull origin main` **setiap kali** mulai sesi kerja.

```powershell
git checkout main
git pull origin main
git checkout -b feat/nama-fitur-kamu
php artisan serve
```

Buka <http://127.0.0.1:8000>. Saat mengubah tampilan, jalankan `npm run dev` di terminal terpisah.

Aturan branch, format commit, dan alur Pull Request lengkap ada di **`AGENTS.md`**.

---

## 🚧 Aturan Kerja Tim

> [!CAUTION]
> `migrate:fresh` / `db:wipe` **hanya** boleh dijalankan pada database lokal masing-masing. Jangan pernah menjalankannya pada database bersama (mis. Supabase) karena seluruh data anggota lain akan terhapus.

1. **Gunakan Eloquent / Query Builder standar.** Hindari sintaks khusus satu database seperti `ILIKE` (PostgreSQL), `DATE_FORMAT()`, atau `IFNULL()` (MySQL) agar kode tetap portabel.
2. **Perbarui kode secara rutin.** Jalankan `git pull origin main` sebelum mulai ngoding.
3. **Test wajib hijau sebelum merge.** Jalankan `vendor\bin\phpunit --colors=never` — saat ini **93 test**. Jangan merge PR yang menurunkan angka ini.
4. **Migrasi harus aditif, bisa di-rollback, dan aman untuk data lama.**

---

## 🎯 Persiapan Demo

Seluruh tim sudah menggunakan **MySQL lokal**, sehingga demo dapat berjalan *offline* tanpa internet. Cukup:

1. Nyalakan **MySQL** di Laragon.
2. Pastikan `.env` mengarah ke MySQL seperti pada langkah setup.
3. Cek koneksi, lalu bangun ulang data demo:

   ```powershell
   php artisan config:clear
   php artisan db:show
   php artisan migrate:fresh --seed
   ```

### Memindahkan Data Antar Database

Bila perlu menyalin data ke database lain (mis. dari Supabase ke MySQL), gunakan dua perintah bawaan aplikasi:

```powershell
# Di database sumber: ekspor semua tabel ke JSON
php artisan app:export-data storage/app/backup/data.json

# Di database tujuan: impor (setelah migrate)
php artisan app:import-data storage/app/backup/data.json
```

## 🔑 Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@jaksabee.com` | `password` |
| **Customer** | `user@jaksabee.com` | `password` |

> Akun ini dibuat oleh *seeder* dan hanya untuk keperluan *development* serta demo.