# Workflow Sistem End-to-End — Jak Sabee.com

```text
[ Landing Page Jak Sabee.com (/) ] ──(sudah login)──► Beranda (/beranda)
   | Pilih Bandara Asal & Tujuan, Tanggal, Jumlah Penumpang (One-Way)
   v
[ Hasil Pencarian (/flights) ] ---> Filter Harga Termurah / Jam Terawal
   | Klik "Pilih Tiket" (Wajib Login Customer)
   v
[ Form Penumpang & Pilih Kursi (/booking/{flight}) ]
   | Isi Nama & NIK KTP sesuai jumlah tiket + Pilih Kursi (1A–10F)
   | Klik "Lanjut Bayar" ---> Kunci Kursi 15 Menit + Snap Token
   v
[ Halaman Pembayaran (/payment/{booking}) ]
   | Pilih Metode: BCA VA / BNI VA / Mandiri VA / QRIS
   v
[ Instruksi Pembayaran & Simulator (/payment/{booking}/instruction) ]
   | Tampil Nomor VA / QRIS + Countdown Timer 15 Menit
   |
   +--> [Simulasi Bayar Sukses] ---> Status: PAID / SETTLEMENT
   |                                           |
   |                                           v
   |                                    [ E-Ticket Digital (/booking/{booking}/ticket) ]
   |                                    (Kode PNR JSB-XXXXXX, placeholder QR, Cetak)
   |
   +--> [Simulasi Gagal / Timer Habis] ---> Status: EXPIRED (Kursi dilepas kembali)
```

> [!NOTE]
> Rute di atas adalah rute nyata. Rancangan lama menyebut `/booking/create`,
> `/payment/snap/{token}`, dan `/payment/instruction/{token}` — ketiganya **tidak dipakai**.
> Halaman pembayaran memakai ID booking, bukan token.
>
> **QRIS = simulasi pembayaran.** Halaman instruksi hanya menampilkan kotak teks
> "QR Code / Simulasi"; tidak ada QR pembayaran yang dibuat atau dipindai.
> **QR E-Ticket = placeholder teks**, bukan QR yang bisa dipindai. QR sungguhan masih backlog.

## Tahapan proses

1. **Beranda:** Customer memilih bandara asal dan tujuan, tanggal, serta jumlah penumpang. Tipe perjalanan dibatasi *one-way*.
2. **Hasil pencarian:** Sistem menampilkan jadwal dan menyediakan filter harga termurah atau jam terawal.
3. **Login:** Customer wajib login sebelum memilih tiket.
4. **Form penumpang dan kursi:** Customer mengisi nama dan NIK sesuai jumlah tiket, lalu memilih kursi pada denah `1A–10F`.
5. **Checkout:** Sistem mengunci kursi selama 15 menit dan membuat Snap Token.
6. **Metode pembayaran:** Customer memilih BCA VA, BNI VA, Mandiri VA, atau QRIS pada simulator.
7. **Hasil pembayaran:**
   - Jika simulasi berhasil, status menjadi `PAID` / `SETTLEMENT` dan E-Ticket tersedia.
   - Jika simulasi gagal atau waktu habis, status menjadi `EXPIRED` dan kursi dilepas kembali.

## Alur admin

Admin mengelola statistik dan pendapatan transaksi berstatus `paid`, master bandara, master maskapai,
jadwal penerbangan, serta manifes penumpang per penerbangan.

- Dashboard menampilkan **8 transaksi terbaru** dari database, bukan data contoh.
- Kontrol ubah status penerbangan ada di **halaman detail**; hanya transisi yang sah yang ditampilkan.
- Form edit penerbangan sudah menyediakan `etd`, `eta`, dan `delay_code`.
- Halaman daftar transaksi dengan filter status **belum ada**; dashboard hanya menampilkan 8 terbaru.
  Halaman itu dicatat sebagai kandidat backlog, bukan fitur yang sudah jadi.
