# Wireframe — Fake Midtrans Snap & Simulator Pembayaran

**Rute instruksi pembayaran:** `/payment/{booking}/instruction`

> Rancangan lama menyebut `/payment/instruction/{token}`; implementasi memakai ID booking, bukan token.

```text
+-----------------------------------------------------------------------+
|  JAK SABEE.COM — MIDTRANS SNAP SIMULATOR      Sisa Waktu: 14:52       |
+-----------------------------------------------------------------------+
|  Transaction ID: TRX-XXXXXXXXXX        Total Tagihan: Rp 1.450.000    |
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

## Metode dan hasil simulasi

Metode yang dicantumkan dalam rancangan:

- BCA Virtual Account.
- BNI Virtual Account.
- Mandiri Virtual Account.
- QRIS.

| Aksi simulator | Hasil yang diharapkan |
|---|---|
| Simulasi Bayar Sukses | `bookings.status = paid` dan `payments.status = settlement`. |
| Simulasi Gagal / Timer Habis | `bookings.status = expired` dan `payments.status = expire`; kursi dilepas kembali. |

> **QRIS di halaman ini hanya simulasi pembayaran.** Kotak "QR Code / Simulasi" adalah
> placeholder teks, bukan QR pembayaran yang bisa dipindai. Nomor VA juga tidak nyata.
> Tidak ada payment gateway atau transaksi uang sungguhan di balik layar ini.
