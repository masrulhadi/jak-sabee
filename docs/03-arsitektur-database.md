# Arsitektur Database & Siklus Status

> [!IMPORTANT]
> **Diperbarui 16 Desember 2026 — dokumen ini mengikuti migrasi dan kode nyata.**
> Rancangan awal menyebut tujuh tabel dan nama kolom yang berbeda. Implementasi
> yang berjalan memakai **delapan tabel** dan nama kolom di bawah. **Kode dan migrasi
> adalah sumber kebenaran**: lihat `database/migrations/` bila ada keraguan.
> Jangan membuat migrasi untuk mengubah nama kolom agar cocok dengan rancangan lama.

Implementasi menggunakan **delapan tabel utama**: `users`, `airports`, `airlines`, `flights`, `flight_seats`, `bookings`, `passengers`, dan `payments`.

## A. Relasi delapan tabel

```text
+---------------+       +------------------+       +------------------+
|    users      |       |     bookings     |       |    payments      |
+---------------+       +------------------+       +------------------+
| id (PK)       |1-----*| id (PK)          |1-----1| id (PK)          |
| name          |       | user_id (FK)     |       | booking_id (FK)  |
| email         |       | flight_id (FK)   |       | transaction_id   |
| password      |       | booking_code     |       | payment_method   |
| role          |       | total_passengers |       | amount           |
| phone         |       | total_price      |       | status           |
+---------------+       | status           |       | snap_token       |
                        | expires_at       |       | paid_at          |
                        +------------------+       +------------------+
                          |              |
                          |1             |1
                          v *            v *
+---------------+       +------------------+       +------------------+
|    flights    |       |    passengers    |       |  flight_seats    |
+---------------+       +------------------+       +------------------+
| id (PK)       |1-----*| id (PK)          |*-----1| id (PK)          |
| flight_number |       | booking_id (FK)  |       | flight_id (FK)   |
| airline_id(FK)|       | flight_seat_id   |       | seat_number      |
| origin_       |       | title            |       | seat_class       |
|  airport_id   |       | full_name        |       | status           |
| destination_  |       | nik              |       | locked_until     |
|  airport_id   |       | seat_number      |       | locked_by (FK)   |
| departure_time|       +------------------+       +------------------+
| arrival_time  |
| etd, eta      |       +------------------+       +------------------+
| delay_code    |       |    airlines      |       |    airports      |
| price         |       +------------------+       +------------------+
| total_seats   |       | id (PK)          |       | id (PK)          |
| status        |       | code (GA, JT..)  |       | code (IATA)      |
+---------------+       | name             |       | name             |
  |           |         | logo             |       | city             |
  |           +-------->+------------------+       | province         |
  |                                                | timezone         |
  +----------------------------------------------->+------------------+
     (origin_airport_id & destination_airport_id)
```

## B. Ringkasan fungsi tabel

| Tabel | Fungsi dan kolom penting |
|---|---|
| `users` | Akun pengguna: `role` (`admin`/`customer`), `phone`. |
| `airports` | Bandara domestik: `code` (IATA), nama, kota, provinsi, `timezone`. Nilai `timezone` adalah nama IANA (`Asia/Jakarta`, `Asia/Makassar`, `Asia/Jayapura`); label tampilan WIB/WITA/WIT. |
| `airlines` | Maskapai: `code`, nama, logo. |
| `flights` | Maskapai, bandara asal/tujuan (`origin_airport_id`, `destination_airport_id`), `flight_number`, `departure_time`, `arrival_time`, `price`, `total_seats`, `status`. Tambahan operasional: `etd`, `eta`, `delay_code`. |
| `flight_seats` | Kursi per penerbangan: `seat_number` (1A–10F), `seat_class`, `status` (`available`/`locked`/`booked`), `locked_until`, `locked_by`. |
| `bookings` | Pemilik booking, penerbangan, `booking_code` (PNR), `total_passengers`, `total_price`, `status` (`pending`/`paid`/`expired`/`cancelled`), `expires_at`. |
| `passengers` | Data penumpang: `title`, `full_name`, `nik`, `seat_number`, terhubung ke `booking_id` dan `flight_seat_id`. |
| `payments` | `transaction_id`, `payment_method`, `amount`, `status`, `snap_token`, `paid_at`. Metode: `va_bca`, `va_bni`, `va_mandiri`, `qris`. Status: `pending`, `settlement`, `expire`, `cancel`. |

> Catatan konsistensi: rancangan lama menyebut "tujuh tabel" tetapi diagramnya menampilkan delapan entitas. Implementasi memakai **delapan tabel**, dengan `passengers` terpisah dari `bookings`.

## C. Perbedaan nama kolom: rancangan lama vs implementasi

| Rancangan lama | Implementasi nyata |
|---|---|
| `airports.iata_code` | `airports.code` |
| `flights.base_price` | `flights.price` |
| `flights.origin_id` / `dest_id` | `flights.origin_airport_id` / `destination_airport_id` |
| `flight_seats.class` | `flight_seats.seat_class` |
| `flight_seats.is_available` (boolean) | `flight_seats.status` (`available`/`locked`/`booked`) |
| `payments.trans_status` | `payments.status` |
| `payments.order_id` | `payments.transaction_id` |
| `payments.payment_type`, `bank`, `va_num` | `payments.payment_method`; nomor VA dihitung dari `transaction_id` |

## D. Siklus status transaksi dan penguncian kursi

| Tahap Transaksi | `bookings.status` | `payments.status` | `flight_seats.status` |
|---|---|---|---|
| Sebelum Checkout | — | — | `available` (Tersedia) |
| Checkout Berhasil | `pending` | `pending` | `locked` (Terkunci 15 menit via `expires_at`) |
| Simulator: Bayar Sukses | `paid` | `settlement` | `booked` (Terjual permanen) |
| Simulator: Gagal / Waktu Habis | `expired` | `expire` | `available` (Dilepas kembali otomatis) |
| Dibatalkan pemilik | `cancelled` | `cancel` | `available` (Dilepas kembali) |

## E. Identitas transaksi

- Kode PNR/booking memakai pola `JSB-XXXXXX`.
- Payment menyimpan `transaction_id` dan `snap_token`.
- Metode simulator yang tersedia: BCA Virtual Account, BNI Virtual Account, Mandiri Virtual Account, dan QRIS.
- QRIS dan VA di sini adalah **simulasi**; tidak ada QR pembayaran yang dibuat atau dipindai.

## F. Siklus status penerbangan

`flights.status` yang sah: `scheduled` → `boarding` → `departed` → `landed` → `arrived`.
Pembatalan hanya boleh dari `scheduled` atau `boarding` menjadi `cancelled`.
Transisi divalidasi di `Flight::transitionTo()` memakai `Flight::TRANSITIONS`.

> **`delayed` bukan status.** Penerbangan yang delay tetap `scheduled`; delay disimpan di
> `etd`, `eta`, dan `delay_code`. Komentar status pada file migrasi awal
> (`scheduled | delayed | departed | cancelled`) adalah komentar lama dan tidak dipakai
> sebagai daftar status resmi.
