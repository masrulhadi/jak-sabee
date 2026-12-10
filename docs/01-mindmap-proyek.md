# Mind Map Pengerjaan Proyek — Jak Sabee.com

**Sistem Pemesanan Tiket Pesawat Domestik & Jadwal Keberangkatan Berbasis Web**

Struktur proyek ditingkatkan dari CRUD dasar menjadi sistem pemesanan tiket domestik end-to-end yang mencakup cakupan bandara domestik dan simulator pembayaran mandiri.

```text
MIND MAP: PROJECT LARAVEL - JAK SABEE.COM (TIKET PESAWAT DOMESTIK)
├── 1. PERSIAPAN & SETUP
│   ├── Instalasi Laravel & Laravel Breeze (Blade + Tailwind + Alpine.js)
│   ├── Setup Repository GitHub (2 Frontend, 2 Backend, 1 PPT & QA)
│   └── Konfigurasi Database MySQL di Laragon (.env)
│
├── 2. BASIS DATA RELASIONAL (7 TABEL)
│   ├── users (Role: Admin & Customer)
│   ├── airports (38 Bandara Domestik Indonesia + Kode IATA)
│   ├── airlines (6 Maskapai Nasional: GA, ID, JT, QG, QZ, IU)
│   ├── flights (Jadwal, Rute Bandara, Waktu, Harga Dasar)
│   ├── flight_seats (Auto-generate kursi 1A–10F + status lock 15 menit)
│   ├── bookings & passengers (Kode PNR JSB-XXXXXX & Data NIK Penumpang)
│   └── payments (Order ID, Snap Token, VA/QRIS, Status Settlement/Expire)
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

## Catatan ruang lingkup

- Sistem berfokus pada penerbangan domestik dengan tipe perjalanan *one-way*.
- Rancangan menyebut 38 bandara domestik dan enam maskapai nasional: GA, ID, JT, QG, QZ, dan IU.
- Pembayaran menggunakan simulator lokal; rancangan menyatakan aplikasi berjalan tanpa API eksternal.
