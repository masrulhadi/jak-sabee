# Arsitektur Database & Siklus Status

Rancangan menggunakan **tujuh tabel utama**.

## A. Relasi tujuh tabel

```text
+---------------+       +------------------+       +---------------+
|    users      |       |     bookings     |       |   payments    |
+---------------+       +------------------+       +---------------+
| id (PK)       |1-----*| id (PK)          |1-----1| id (PK)       |
| name          |       | user_id (FK)     |       | booking_id(FK)|
| email         |       | flight_id (FK)   |       | order_id      |
| password      |       | booking_code     |       | snap_token    |
| role          |       | total_price      |       | payment_type  |
+---------------+       | status           |       | bank / va_num |
                        | expires_at       |       | trans_status  |
                        +------------------+       | paid_at       |
                          |              |         +---------------+
                          |1             |1
                          v *            v *
+---------------+       +------------------+       +---------------+
|    flights    |       |    passengers    |       | flight_seats  |
+---------------+       +------------------+       +---------------+
| id (PK)       |1-----*| id (PK)          |*-----1| id (PK)       |
| airline_id(FK)|       | booking_id (FK)  |       | flight_id (FK)|
| flight_number |       | flight_seat_id   |       | seat_number   |
| origin_id (FK)|       | full_name        |       | class         |
| dest_id (FK)  |       | id_number (NIK)  |       | is_available  |
| departure_time|       +------------------+       | locked_until  |
| arrival_time  |                                  +---------------+
| base_price    |       +------------------+       +---------------+
| status        |       |     airlines     |       |   airports    |
+---------------+       +------------------+       +---------------+
  |           |         | id (PK)          |       | id (PK)       |
  |           +-------->| code (GA, JT...) |       | iata_code     |
  |                     | name             |       | name          |
  +-------------------->+------------------+       | city          |
   (origin & destination)                          | province      |
                                                   +---------------+
```

## B. Ringkasan fungsi tabel

| Tabel | Fungsi dan atribut yang dicantumkan |
|---|---|
| `users` | Akun pengguna, termasuk `role` Admin atau Customer. |
| `airports` | Bandara domestik, `iata_code`, nama, kota, dan provinsi. |
| `airlines` | Maskapai, kode, dan nama. |
| `flights` | Maskapai, bandara asal/tujuan, nomor penerbangan, waktu, harga dasar, dan status. |
| `flight_seats` | Kursi per penerbangan, kelas, ketersediaan, dan waktu penguncian (`locked_until`). |
| `bookings` | Pemilik booking, penerbangan, kode booking, total harga, status, dan `expires_at`. |
| `passengers` | Data penumpang dan kursi yang terhubung ke booking. |
| `payments` | Order ID, Snap Token, tipe pembayaran, bank/nomor VA, status transaksi, dan waktu pembayaran. |

> Catatan konsistensi: judul rancangan menyebut tujuh tabel utama, tetapi daftar entitas yang ditampilkan juga memisahkan `passengers` dari `bookings`. Secara visual diagram menampilkan delapan entitas: `users`, `airports`, `airlines`, `flights`, `flight_seats`, `bookings`, `passengers`, dan `payments`. Jumlah tabel final perlu dipastikan tim sebelum migrasi dibuat.

## C. Siklus status transaksi dan penguncian kursi

| Tahap Transaksi | `bookings.status` | `payments.trans_status` | `flight_seats.is_available` |
|---|---|---|---|
| Sebelum Checkout | — | — | `true` (Tersedia) |
| Checkout Berhasil | `pending` | `pending` | `false` (Terkunci 15 menit via `expires_at`) |
| Simulator: Bayar Sukses | `paid` | `settlement` | `false` (Terjual permanen) |
| Simulator: Gagal / Waktu Habis | `expired` | `expire` | `true` (Dilepas kembali secara otomatis) |

## D. Identitas transaksi

- Kode PNR/booking dirancang menggunakan pola `JSB-XXXXXX`.
- Payment menyimpan `order_id` dan `snap_token`.
- Metode simulator yang disebut: BCA Virtual Account, BNI Virtual Account, Mandiri Virtual Account, dan QRIS.
