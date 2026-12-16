# Peta Kode — Jak Sabee.com

> **Baca file ini sebelum menyentuh kode.** Tujuannya satu: kamu tidak perlu menebak
> "file mana yang harus diubah" dan "test mana yang akan pecah".
> Aturan kerja lengkap tetap di `AGENTS.md`. Dokumen ini hanya peta jalan.

## Cara pakai

1. Cari tugasmu di tabel **Peta per area** di bawah.
2. Baca dulu kolom *Wajib dibaca*, baru buka kolom *Boleh diubah*.
3. Setelah selesai, jalankan test yang tertulis di kolom *Test yang relevan*.
4. Verifikasi akhir: `composer verify`.

Kalau tugasmu **tidak ada** di tabel, berhenti dan tanya. Jangan mengarang area baru.

---

## Peta per area

| Kalau tugasnya… | Wajib dibaca dulu | Boleh diubah | Test yang relevan | Jangan sentuh |
|---|---|---|---|---|
| Status booking (checkout, bayar, batal, expiry) | `app/Services/BookingService.php`, `app/Models/Booking.php`, `app/Traits/LogsAudit.php` | `BookingService.php`, tambah test | `tests/Feature/BookingFlowTest.php`, `AuditLogVerificationTest.php` | Controller lain, migrasi |
| Denah kursi & seat locking | `BookingService.php` (`checkout`, `sweepStaleLocks`), `app/Models/FlightSeat.php` | `resources/views/bookings/create.blade.php`, `BookingService.php` | `BookingFlowTest.php` | Skema `flight_seats` |
| Form penumpang (NIK, gelar) | `BookingService::TITLES`, `MAX_SEATS_PER_BOOKING`, `app/Models/Passenger.php` | `resources/views/bookings/create.blade.php` | `BookingFlowTest.php` | Aturan validasi NIK 16 digit (ada di controller/service) |
| Pencarian & filter penerbangan | `app/Http/Controllers/FlightController.php`, `resources/views/flights/home.blade.php`, `search.blade.php` | View + query di `FlightController` | `FlightZoneTest.php` | `flights` migrasi |
| Pembayaran simulasi (VA/QRIS) | `PaymentController.php`, `app/Models/Payment.php` (`METHODS`) | `resources/views/payments/*` | `BookingFlowTest.php` | Perhitungan nomor VA (dihitung dari `transaction_id`); QRIS tetap simulasi |
| E-Ticket & riwayat pesanan | `resources/views/bookings/ticket.blade.php`, `index.blade.php` | View + `BookingController::ticket/index` | `BookingFlowTest.php` | Cek kepemilikan `isOwnedBy()`; QR tiket masih placeholder teks |
| Landing & beranda | `resources/views/welcome.blade.php`, `flights/home.blade.php`, `routes/web.php` | View saja | `AdminSmokeTest.php` (rute publik) | Rute di `routes/web.php` |
| Admin: bandara | `app/Http/Controllers/Admin/AirportController.php`, `app/Models/Airport.php` (`TZ_*`) | Controller admin + `resources/views/admin/airports/*` | `AirportTimezoneFormTest.php`, `AdminHardeningTest.php` | `airports` migrasi |
| Admin: maskapai | `Admin/AirlineController.php`, `app/Models/Airline.php` | Controller admin + `resources/views/admin/airlines/*` | `AdminSmokeTest.php` | `airlines` migrasi |
| Admin: jadwal & manifest | `Admin/FlightController.php`, `app/Models/Flight.php` | Controller admin + `resources/views/admin/flights/*` | `AdminSmokeTest.php`, `FlightLifecycleTest.php` | Auto-generate kursi (logika di service/controller admin) |
| Siklus status penerbangan & delay | `app/Models/Flight.php` (`STATUSES`/`DELAY_CODES`/`MIN_LEAD_MINUTES`) | `Flight.php`, view admin | `FlightLifecycleTest.php`, `FlightZoneTest.php` | Status `delayed` (tidak ada; pakai `scheduled` + `delay_code`) |
| Dashboard admin | `Admin/DashboardController.php`, `resources/views/admin/dashboard.blade.php` | View + query agregat | `AdminSmokeTest.php` | `admin/layouts` |
| Login/registrasi/profil | Breeze bawaan (`app/Http/Controllers/Auth/*`) | Hati-hati; ubah seminimal mungkin | `tests/Feature/Auth/*`, `ProfileTest.php` | Logika Breeze inti |

---

## Alur data (ringkas)

```
User ── booking ──► BookingService::checkout()
                       ├─ lock kursi (flight_seats.status=locked, locked_until)
                       ├─ buat bookings (status=pending, expires_at)
                       ├─ buat passengers
                       └─ buat payments (status=pending)
                     │
Pembayaran ──► PaymentController ──► BookingService::simulateSuccess()
                                       ├─ bookings.status=paid
                                       ├─ flight_seats.status=booked
                                       └─ payments.status=settlement
```

Baca `docs/04-workflow-end-to-end.md` untuk detail alurnya.

## Peta folder

| Folder | Isi | Siapa yang biasanya menyentuh |
|---|---|---|
| `app/Services/` | Logika bisnis (`BookingService`) | **Hanya lewat sini** untuk status booking |
| `app/Http/Controllers/` | Validasi request + arahkan view | Sesuai modul |
| `app/Models/` | Relasi, konstanta, scope | Perlu kehati-hatian tinggi |
| `app/Traits/` | `LogsAudit` | Jangan diubah tanpa alasan kuat |
| `resources/views/` | Blade + Tailwind + Alpine | Paling aman untuk tugas UI |
| `routes/web.php` | Semua rute nyata | Konfirmasi dulu sebelum menambah |
| `database/migrations/` | Skema (nama kolom **dibekukan**) | **Jangan** rename kolom |
| `tests/Feature/` | Test alur nyata (mayoritas) | Tambah test di sini |

## Perintah verifikasi

```powershell
composer verify          # format + analisis statis + semua test (wajib sebelum PR)
composer test            # semua test saja (99+ test)
composer test:booking    # BookingFlowTest + FlightLifecycleTest
composer test:admin      # semua test berawalan Admin
composer lint            # Pint, perbaiki format otomatis
```

## Tiga jebakan yang paling sering kena

1. **Nama kolom.** `code` (bukan `iata_code`), `price` (bukan `base_price`),
   `status` (bukan `is_available`), `transaction_id` (bukan `order_id`).
   Lihat `AGENTS.md` §4.1.
2. **Status di luar service.** Menulis `$booking->status = 'paid'` di controller
   akan membuat audit log bolong. Semua perubahan status **booking** lewat `BookingService`.
   Transisi status penerbangan lewat `Flight::transitionTo()` dan belum diaudit.
3. **Zona waktu.** `departure_time` adalah jam dinding lokal bandara. Untuk
   membandingkan dengan `now()`, pakai `departureTimeUtc()` / `arrivalTimeUtc()`.
