# Design Theme — Jak Sabee.com

## Arah visual

Mempertahankan visual modern **Desain 1 (FlyHigh)** yang disesuaikan dengan kebutuhan data **Jak Sabee.com**.

## Palet warna

| Elemen | Token / Warna | Kode | Penggunaan |
|---|---|---|---|
| Primary Action | `slate-950` | `#020617` | Tombol utama (Sign In, Cari Penerbangan, Pilih Tiket) dan tab aktif. |
| Aviation Accent | `sky-600` | `#0284C7` | Ikon pesawat dan nominal harga. |
| Aviation Accent | `sky-400` | `#38BDF8` | Aksen dan efek hover. |
| Canvas | `slate-50` | — | Latar belakang halaman. |
| Surface | `white` | `#FFFFFF` | Floating search card dengan `rounded-3xl` dan `shadow-xl`. |

## Status badges

| Status | Class |
|---|---|
| Paid / Lunas | `emerald-100 text-emerald-700` |
| Pending / Menunggu Bayar | `amber-100 text-amber-700` |
| Expired / Kadaluarsa | `rose-100 text-rose-700` |

## Penyesuaian komponen pencarian

- Pilihan *Round-Trip* dihapus; sistem dibatasi khusus *One-Way*.
- Input asal dan tujuan menggunakan dropdown bandara domestik, dengan contoh `BTJ - Banda Aceh` dan `CGK - Jakarta`.
- Dropdown dilengkapi tombol *swap* menggunakan Alpine.js.
- Hero Banner menggunakan latar aviasi dan *dark gradient*.
- Floating Search Card menjadi elemen utama pencarian.
- Denah kursi kabin menggunakan interaksi Alpine.js.
- Halaman pembayaran menampilkan countdown timer.
- E-Ticket menggunakan tampilan Boarding Pass dan badge status.
