# Standar Teknis & Keamanan Wajib

Dokumen ini merangkum tiga ketentuan teknis yang dinyatakan wajib dalam rancangan Jak Sabee.com.

## 1. Pencegahan double booking

Checkout wajib dibungkus dengan `DB::transaction()` dan mengunci record kursi yang dipilih menggunakan `lockForUpdate()`.

Contoh pola yang dicantumkan:

```php
DB::transaction(function () use ($seatIds) {
    $seats = FlightSeat::whereIn('id', $seatIds)
        ->lockForUpdate()
        ->get();

    // Lakukan pemeriksaan ketersediaan dan proses booking
    // di dalam transaksi yang sama.
});
```

Tujuannya adalah mencegah dua proses checkout mengambil kursi yang sama secara bersamaan.

## 2. Validasi kepemilikan booking

Halaman pembayaran dan E-Ticket harus memastikan bahwa booking dimiliki oleh pengguna yang sedang login.

Contoh pemeriksaan dari rancangan:

```php
abort_if($booking->user_id !== Auth::id(), 403);
```

> Implementasi memakai `isOwnedBy(Auth::user())` di controller, yang hasilnya setara
> dan lebih mudah diuji.

Pemeriksaan ini mencegah pengguna mengakses pembayaran atau E-Ticket milik akun lain hanya dengan menebak ID booking.

## 3. Lazy check kadaluarsa

Setiap kali halaman instruksi pembayaran atau `/my-bookings` dibuka, sistem memeriksa apakah waktu booking telah melewati `expires_at`.

Kondisi yang dicantumkan:

```php
now()->greaterThan($booking->expires_at)
```

Jika booking masih `pending` dan sudah melewati batas waktu:

1. Ubah status booking menjadi `expired`.
2. Ubah status pembayaran menjadi `expire` sesuai siklus status.
3. Lepaskan kursi dengan mengatur `flight_seats.status = 'available'`.

Rancangan menggunakan pemeriksaan saat halaman diakses sehingga tidak memerlukan Cron Job di Laragon.

> [!NOTE]
> Implementasi sudah memenuhi ketiga standar di atas. Nama kolom nyata berbeda dari rancangan
> (`status`, bukan `is_available`/`trans_status`). Selain lazy check per booking, ada juga
> `sweepStaleLocks()` yang melepas kursi yang kuncinya habis tanpa membuka halamannya.

## Parameter yang perlu diuji QA

- Dua tab/browser mencoba checkout kursi yang sama pada waktu berdekatan.
- Kursi yang sudah terkunci tidak dapat diambil booking lain.
- Booking yang belum dibayar berubah menjadi expired setelah 15 menit.
- Kursi booking expired tersedia kembali.
- Pengguna tidak dapat membuka pembayaran atau E-Ticket milik pengguna lain.
- Booking berstatus paid mempertahankan kursi sebagai terjual permanen.

> Catatan implementasi: contoh di atas merupakan pola teknis yang perlu dilengkapi dengan validasi status, pemeriksaan kepemilikan kursi terhadap penerbangan, dan penanganan kegagalan transaksi saat coding.
