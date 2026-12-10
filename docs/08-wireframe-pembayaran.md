# Wireframe — Fake Midtrans Snap & Simulator Pembayaran

**Rute instruksi pembayaran:** `/payment/instruction/{token}`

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

## Metode dan hasil simulasi

Metode yang dicantumkan dalam rancangan:

- BCA Virtual Account.
- BNI Virtual Account.
- Mandiri Virtual Account.
- QRIS.

| Aksi simulator | Hasil yang diharapkan |
|---|---|
| Simulasi Bayar Sukses | `bookings.status = paid` dan `payments.trans_status = settlement`. |
| Simulasi Gagal / Timer Habis | `bookings.status = expired` dan `payments.trans_status = expire`; kursi dilepas kembali. |

> Simulator ini dirancang khusus untuk testing dan demo lokal. Tampilan/nomor VA atau QRIS simulasi bukan bukti transaksi pembayaran sungguhan.
