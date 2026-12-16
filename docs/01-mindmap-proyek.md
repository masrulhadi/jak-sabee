# Mind Map Pengerjaan Proyek — Jak Sabee.com

> [!WARNING]
> **Rancangan historis — bukan skema implementasi.**
> Dokumen ini menyimpan mind map awal. Nama tabel/kolom, jumlah bandara, dan daftar fitur di
> bawah **bukan spesifikasi aktif**. Acuan implementasi: `03-arsitektur-database.md`,
> `04-workflow-end-to-end.md`, dan `11-status-proyek-dan-rencana-kerja.md`.
> Jangan membuat migrasi untuk menyesuaikan kode dengan dokumen ini.

## Sistem Pemesanan Tiket Pesawat Domestik & Jadwal Keberangkatan Berbasis Web

Struktur proyek ditingkatkan dari CRUD dasar menjadi sistem pemesanan tiket domestik end-to-end yang mencakup cakupan bandara domestik dan simulator pembayaran mandiri.

```text
MIND MAP: PROJECT LARAVEL - JAK SABEE.COM (TIKET PESAWAT DOMESTIK)
├── 1. PERSIAPAN & SETUP
│   ├── Instalasi Laravel & Laravel Breeze (Blade + Tailwind + Alpine.js)
│   ├── Setup Repository GitHub (2 Frontend, 2 Backend, 1 PPT & QA)
│   └── Konfigurasi Database MySQL di Laragon (.env)
│
├── 2. BASIS DATA RELASIONAL (RANCANGAN AWAL: 7 TABEL; IMPLEMENTASI: 8 TABEL)
│   ├── users (Role: Admin & Customer)
│   ├── airports (Rancangan: 38 bandara; implementasi: 178 bandara/38 provinsi)
│   ├── airlines (6 Maskapai Nasional: GA, ID, JT, QG, QZ, IU)
│   ├── flights (Jadwal, Rute Bandara, Waktu, Harga Dasar)
│   ├── flight_seats (Auto-generate kursi 1A–10F + status lock 15 menit)
│   ├── bookings & passengers (Kode PNR JSB-XXXXXX & Data NIK Penumpang)
│   └── payments (Rancangan: Order ID; implementasi: transaction_id + payment_method)
│
├── 3. FITUR CUSTOMER (PENUMPANG)
│   ├── Pencarian Penerbangan Domestik (One-Way) + Filter Harga & Jam
│   ├── Input Data Penumpang (NIK KTP) & Pilih Kursi Interaktif
│   ├── Checkout dengan Seat Locking 15 Menit (DB::transaction + lockForUpdate)
│   ├── Pembayaran via Fake Midtrans Snap (BCA/BNI/Mandiri VA & QRIS Simulator)
│   └── Riwayat Pesanan & Cetak E-Ticket Digital (window.print())
│
├── 4. FITUR ADMIN (BACKOFFICE)
│   ├── Dashboard Ringkasan Statistik & Total Pendapatan (paid)
│   ├── CRUD Master Bandara (airports) & Maskapai (airlines)
│   ├── CRUD Jadwal Penerbangan (flights + Auto-Generate Kursi)
│   └── Manifes Penumpang per Penerbangan + 8 transaksi terbaru di dashboard
│       (halaman monitoring berfilter status belum ada)
│
├── 5. TAMPILAN (FRONTEND - TEMA FLYHIGH)
│   ├── Hero Banner + Floating Search Card (Dropdown 38 Bandara + Swap)
│   ├── Denah Kursi Kabin Interaktif (Alpine.js)
│   ├── Modal/Halaman Fake Midtrans Snap & Countdown Timer
│   └── Tampilan E-Ticket Boarding Pass & Badge Status
│
└── 6. OUTPUT & PENILAIAN
    ├── Source Code Terintegrasi (100% Jalan Lokal Tanpa API Eksternal)
    ├── Diagram ERD (rancangan awal 7 tabel; implementasi 8 tabel) & Alur Sistem
    ├── Slide Presentasi (PPT)
    └── Demo Aplikasi End-to-End (Simulasi Sukses & Kadaluarsa)
```

## Catatan ruang lingkup

- Sistem berfokus pada penerbangan domestik dengan tipe perjalanan *one-way*.
- Rancangan menyebut 38 bandara domestik; implementasi memiliki **178 bandara di 38 provinsi**.
- Rancangan menyebut enam maskapai nasional: GA, ID, JT, QG, QZ, dan IU.
- Pembayaran menggunakan simulator lokal (VA/QRIS simulasi); tidak ada payment gateway asli.
- QR E-Ticket pada rancangan belum diimplementasikan sebagai QR yang bisa dipindai — masih placeholder teks.
