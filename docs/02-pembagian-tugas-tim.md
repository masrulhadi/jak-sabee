# Pembagian Tugas Tim & Git Workflow

Komposisi tim terdiri dari **2 Frontend**, **2 Backend**, dan **1 PPT/QA**.

| Peran Tim | Penanggung Jawab | Branch GitHub | Fokus Pengerjaan & Deliverables |
|---|---|---|---|
| **Frontend 1** (Public, Search & E-Ticket UI) | Anggota 1 | `feat/fe-public-eticket` | Membangun Landing Page Jak Sabee.com (adaptasi Desain 1: Hero Banner + Floating Search Card 38 bandara), halaman Hasil Pencarian + filter harga/jam, halaman Riwayat Pesanan (`/my-bookings`), dan E-Ticket siap cetak (`window.print()`). |
| **Frontend 2** (Seat Picker, Snap UI & Admin UI) | Anggota 2 | `feat/fe-booking-admin` | Membangun Form Penumpang dinamis (Nama & NIK sesuai jumlah tiket) + Denah Kursi kabin interaktif (`1A–10F`), antarmuka Fake Midtrans Snap & halaman Instruksi VA/QRIS (countdown timer), serta layout Admin Panel. |
| **Backend 1** (DB Architect, Auth & Admin CRUD) | Anggota 3 | `feat/be-core-admin` | Setup repo Git & Laravel Breeze, migrasi 7 tabel, Relasi Eloquent, `DatabaseSeeder` (38 Bandara, 6 Maskapai, Akun Default, Jadwal awal), Middleware `AdminMiddleware`, serta Controller CRUD Admin (`airports`, `airlines`, `flights` + auto-generate kursi, dan manifes). |
| **Backend 2** (Search, Seat Locking & Payment) | Anggota 4 | `feat/be-booking-engine` | Logika pencarian & filter jadwal tersedia, checkout dengan `DB::transaction()` + `lockForUpdate()` (kunci kursi 15 menit), pembuatan `snap_token`, logika simulator pembayaran (`settlement` vs `expire`), serta lazy check kadaluarsa tanpa Cron Job. |
| **PPT & QA** (Dokumentasi, Testing & Presenter) | Anggota 5 | `docs/presentation-qa` | Menyusun Diagram ERD 7 tabel, Slide Presentasi (PPT), QA untuk skenario race condition kursi di 2 tab browser, simulasi kadaluarsa 15 menit, dan cetak E-Ticket. |

## Fokus pengujian lintas peran

- Uji benturan pemilihan kursi dari dua tab browser.
- Uji status pembayaran berhasil dan kadaluarsa.
- Uji cetak E-Ticket.
- Pastikan integrasi frontend dan backend dilakukan sebelum demo.
