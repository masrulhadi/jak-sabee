# Pembagian Tugas Tim & Git Workflow

> [!IMPORTANT]
> **Status per 16 Desember 2026:** seluruh modul inti sudah diimplementasikan.
> Baseline terverifikasi: **99 test / 294 assertion** (`composer verify`).
> Tabel di bawah adalah **kepemilikan area kode**, bukan pekerjaan yang harus dibangun dari nol.
> Daftar pekerjaan aktif hanya ada di `docs/11-status-proyek-dan-rencana-kerja.md`.
>
> **Aturan branch berlaku untuk semua orang, termasuk ketua:** tidak ada yang bekerja langsung di `main`.
> Setiap pekerjaan (termasuk yang kecil) memakai branch baru dengan format
> `<tipe>/<deskripsi>` — lihat `AGENTS.md` bagian 3. Satu branch = satu pekerjaan.

Komposisi tim terdiri dari **2 Frontend**, **2 Backend**, dan **1 PPT/QA**.

| Peran Tim | Penanggung Jawab | Area Kode | Fokus Pengerjaan & Deliverables |
|---|---|---|---|
| **Frontend 1** (Public, Search & E-Ticket UI) | Anggota 1 | `resources/views/flights/`, `resources/views/bookings/index.blade.php`, `resources/views/bookings/ticket.blade.php` | Landing page, hasil pencarian + filter, riwayat pesanan, E-Ticket siap cetak. **Sisa:** QR Code sungguhan (sekarang masih placeholder teks). |
| **Frontend 2** (Seat Picker, Payment & Admin UI) | Anggota 2 | `resources/views/bookings/create.blade.php`, `resources/views/payments/`, `resources/views/admin/` | Form penumpang + denah kursi, simulator pembayaran, layout admin. **Sudah ada:** kontrol status di halaman detail dan field ETD/ETA/kode delay di form edit. **Sisa opsional:** halaman monitoring transaksi berfilter status (hanya bila dibutuhkan). |
| **Backend 1** (DB Architect, Auth & Admin CRUD) | Anggota 3 | `app/Models/`, `database/`, `app/Http/Controllers/Admin/`, `app/Http/Middleware/` | Migrasi, relasi Eloquent, seeder, `AdminMiddleware`, CRUD admin. |
| **Backend 2** (Search, Seat Locking & Payment) | Anggota 4 | `app/Services/BookingService.php`, `app/Http/Controllers/BookingController.php`, `PaymentController.php` | Pencarian, checkout dengan lock, simulator pembayaran, lazy expiry. |
| **PPT & QA** (Dokumentasi, Testing & Presenter) | Anggota 5 | `tests/`, `docs/` | ERD 8 tabel, slide PPT, QA race condition & expiry, cetak E-Ticket. |

Branch dibuat **per tugas**, bukan per orang. Contoh: `feat/qr-code-eticket`, `test/expiry-scenario`.

> Jangan mengerjakan ulang tombol ubah status penerbangan, field ETD/ETA/kode delay, atau
> dashboard transaksi: ketiganya sudah ada di kode. Cek bagian 4 pada `docs/11` sebelum mulai.

## Fokus pengujian lintas peran

- Uji benturan pemilihan kursi dari dua tab browser.
- Uji status pembayaran berhasil dan kadaluarsa.
- Uji cetak E-Ticket.
- Pastikan integrasi frontend dan backend dilakukan sebelum demo.
