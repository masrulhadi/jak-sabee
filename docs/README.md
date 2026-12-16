# Dokumentasi Proyek Jak Sabee.com

**Sistem Pemesanan Tiket Pesawat Domestik & Jadwal Keberangkatan Berbasis Web (Laravel)**

Dokumentasi ini merupakan pemisahan rancangan terbaru proyek Jak Sabee.com. Rancangan mempertahankan tema antarmuka FlyHigh dan menambahkan spesifikasi backend untuk proses pemesanan domestik, penguncian kursi, simulator pembayaran, serta E-Ticket.

## Struktur dokumentasi

| File | Isi |
|---|---|
| `01-mindmap-proyek.md` | Mind map **historis** (rancangan awal; bukan skema implementasi) |
| `dokumentasi_proyek_laravel_sistem_pemesanan_tiket_pesawat.md` | Rancangan historis lengkap (mind map, wireframe, standar awal) |
| `02-pembagian-tugas-tim.md` | Pembagian peran lima anggota dan Git workflow |
| `03-arsitektur-database.md` | Relasi delapan tabel, nama kolom nyata, dan siklus status transaksi |
| `04-workflow-end-to-end.md` | Alur pemesanan dari pencarian hingga pembayaran |
| `05-design-theme.md` | Adaptasi tema FlyHigh untuk Jak Sabee.com |
| `06-wireframe-beranda.md` | Wireframe halaman utama dan pencarian |
| `07-wireframe-booking-kursi.md` | Form penumpang dan denah kursi |
| `08-wireframe-pembayaran.md` | Fake Midtrans Snap dan simulator pembayaran |
| `09-wireframe-e-ticket.md` | E-Ticket / Boarding Pass |
| `10-standar-teknis-keamanan.md` | Pencegahan double booking, kepemilikan, dan lazy expiry |
| `11-status-proyek-dan-rencana-kerja.md` | **Status implementasi nyata vs rancangan, celah yang tersisa, dan tugas berikutnya** |

## Perubahan utama pada rancangan terbaru

- Nama proyek dan produk diperbarui menjadi **Jak Sabee.com**.
- Ruang lingkup difokuskan pada penerbangan domestik *one-way*.
- Model data dikembangkan menjadi **delapan tabel utama** (`users`, `airports`, `airlines`, `flights`, `flight_seats`, `bookings`, `passengers`, `payments`).
- Ditambahkan penguncian kursi selama 15 menit dan simulator pembayaran lokal.
- Alur transaksi membedakan status `pending`, `paid`, `expired`, dan `cancelled`.
- Ditambahkan standar teknis untuk mencegah double booking dan akses booking milik pengguna lain.

## Catatan penggunaan

Dokumen rancangan (terutama `01`, `05`–`09`, dan dokumen panjang) **bukan** bukti bahwa seluruh
fitur telah diimplementasikan atau diuji. Simulator pembayaran ditujukan untuk pengujian dan demo
lokal, bukan integrasi pembayaran produksi. **Status implementasi aktif hanya ada di
`11-status-proyek-dan-rencana-kerja.md`.**
