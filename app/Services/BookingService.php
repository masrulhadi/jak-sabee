<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\User;
use App\Traits\LogsAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BookingService
{
    use LogsAudit;

    /** Jarak minimal sebelum keberangkatan untuk membeli tiket (menit). */
    public const MIN_LEAD_MINUTES = 30;

    /** Maksimal kursi per satu transaksi. */
    public const MAX_SEATS_PER_BOOKING = 6;

    /** Judul gelar penumpang yang diterima. */
    public const TITLES = ['Tuan', 'Nyonya', 'Nona'];

    /**
     * Proses checkout: kunci kursi + buat booking + payment dalam satu transaksi.
     *
     * @param  array<int,int>          $seatIds    ID FlightSeat yang dipilih
     * @param  array<int,array{title?:string,full_name:string,nik:string}>  $passengers
     *
     * @throws RuntimeException bila kursi tidak valid / sudah diambil orang lain
     */
    public function checkout(User $user, Flight $flight, array $seatIds, array $passengers): Booking
    {
        $seatIds = array_values(array_unique(array_map('intval', $seatIds)));
        $passengers = array_values($passengers);

        if (empty($seatIds)) {
            throw new RuntimeException('Pilih kursi terlebih dahulu.');
        }

        if (count($seatIds) > self::MAX_SEATS_PER_BOOKING) {
            throw new RuntimeException('Maksimal ' . self::MAX_SEATS_PER_BOOKING . ' kursi per transaksi.');
        }

        if (count($seatIds) !== count($passengers)) {
            throw new RuntimeException('Jumlah kursi dan data penumpang tidak cocok.');
        }

        $this->assertPassengersValid($passengers);
        $this->assertFlightBookable($flight);

        // Lepas kursi milik booking lama yang sudah kedaluwarsa agar tidak
        // menghalangi checkout ini.
        $this->sweepStaleLocks($flight);

        /** @var Booking $booking */
        $booking = DB::transaction(function () use ($user, $flight, $seatIds, $passengers) {
            // Kunci baris kursi agar dua checkout tidak mengambil kursi yang sama.
            $seats = FlightSeat::query()
                ->where('flight_id', $flight->id)
                ->whereIn('id', $seatIds)
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($seatIds)) {
                throw new RuntimeException('Sebagian kursi tidak ditemukan pada penerbangan ini.');
            }

            foreach ($seats as $seat) {
                if (! $this->isSeatSelectable($seat)) {
                    throw new RuntimeException("Kursi {$seat->seat_number} sudah tidak tersedia. Silakan pilih kursi lain.");
                }
            }

            // Ambil ulang flight dengan lock agar harga & kuota konsisten.
            $lockedFlight = Flight::whereKey($flight->id)->lockForUpdate()->first();

            if (! $lockedFlight || (float) $lockedFlight->price <= 0) {
                throw new RuntimeException('Harga tiket tidak valid.');
            }

            $price = (int) $lockedFlight->price;
            $booking = Booking::create([
                'booking_code' => Booking::generateCode(),
                'user_id' => $user->id,
                'flight_id' => $lockedFlight->id,
                'total_passengers' => count($seatIds),
                'total_price' => $price * count($seatIds),
                'status' => Booking::STATUS_PENDING,
                'expires_at' => now()->addMinutes(Booking::LOCK_MINUTES),
            ]);

            foreach ($seats->values() as $index => $seat) {
                $p = $passengers[$index];

                Passenger::create([
                    'booking_id' => $booking->id,
                    'flight_seat_id' => $seat->id,
                    // Kolom title bersifat NOT NULL pada skema lama; fallback aman.
                    'title' => $p['title'] ?? 'Tuan',
                    'full_name' => trim($p['full_name']),
                    'nik' => preg_replace('/\D/', '', (string) $p['nik']),
                    'seat_number' => $seat->seat_number,
                ]);

                $seat->update([
                    'status' => FlightSeat::STATUS_LOCKED,
                    'locked_until' => now()->addMinutes(Booking::LOCK_MINUTES),
                    'locked_by' => $user->id,
                ]);
            }

            Payment::create([
                'booking_id' => $booking->id,
                'transaction_id' => $this->generateTransactionId(),
                'payment_method' => null,
                'amount' => $booking->total_price,
                'status' => 'pending',
                'snap_token' => 'snap-' . Str::random(24),
                'paid_at' => null,
            ]);

            return $booking;
        });

        // Audit hanya setelah transaksi commit, agar tidak ada jejak untuk
        // booking yang batal tersimpan. Tanpa data pribadi penumpang.
        $this->audit('booking.checkout', [
            'booking_code' => $booking->booking_code,
            'flight_id' => $booking->flight_id,
            'seat_ids' => $seatIds,
            'total_price' => $booking->total_price,
            'passenger_count' => $booking->total_passengers,
        ]);

        return $booking;
    }

    /**
     * Lazy check: jika booking pending sudah melewati expires_at, batalkan
     * dan lepaskan kursinya. Dipanggil setiap kali halaman booking/payment dibuka
     * sehingga tidak memerlukan cron job.
     */
    public function releaseIfExpired(Booking $booking): bool
    {
        if (! $booking->isPending() || ! $booking->hasTimedOut()) {
            return false;
        }

        $released = DB::transaction(function () use ($booking) {
            $fresh = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $fresh || ! $fresh->isPending() || ! $fresh->hasTimedOut()) {
                return false;
            }

            $fresh->update(['status' => Booking::STATUS_EXPIRED]);
            $fresh->payment?->update(['status' => 'expire']);
            $this->releaseSeatsFor($fresh);

            return true;
        });

        if ($released) {
            $this->audit('booking.expired', [
                'booking_code' => $booking->booking_code,
            ]);
        }

        return $released;
    }

    /**
     * Sweep ringan: lepaskan kursi yang kuncinya sudah habis.
     * Dipanggil sebelum checkout & saat daftar kursi dimuat, agar kursi
     * tidak "terjebak" bila pengguna menutup browser tanpa memesan ulang.
     */
    public function sweepStaleLocks(?Flight $flight = null): int
    {
        $released = 0;

        FlightSeat::query()
            ->when($flight, fn ($q) => $q->where('flight_id', $flight->id))
            ->staleLocks()
            ->chunkById(200, function ($seats) use (&$released) {
                $ids = $seats->pluck('id');
                $released += FlightSeat::whereIn('id', $ids)->update([
                    'status' => FlightSeat::STATUS_AVAILABLE,
                    'locked_until' => null,
                    'locked_by' => null,
                ]);
            });

        if ($released > 0) {
            $this->audit('seats.stale_released', [
                'flight_id' => $flight?->id,
                'released_count' => $released,
            ]);
        }

        return $released;
    }

    /**
     * Konfirmasi pembayaran (simulator Midtrans "Simulasi Bayar Sukses").
     */
    public function simulateSuccess(Booking $booking): void
    {
        if (! $booking->isPending()) {
            throw new RuntimeException('Booking ini sudah tidak bisa dibayar.');
        }

        if ($booking->hasTimedOut()) {
            $this->releaseIfExpired($booking);
            throw new RuntimeException('Batas waktu pembayaran telah habis.');
        }

        $transactionId = DB::transaction(function () use ($booking) {
            $fresh = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $fresh->isPending()) {
                throw new RuntimeException('Booking ini sudah tidak bisa dibayar.');
            }

            $fresh->update(['status' => Booking::STATUS_PAID]);
            $fresh->payment?->update(['status' => 'settlement', 'paid_at' => now()]);

            FlightSeat::whereIn('id', $fresh->passengers()->pluck('flight_seat_id'))
                ->update([
                    'status' => FlightSeat::STATUS_BOOKED,
                    'locked_until' => null,
                    'locked_by' => null,
                ]);

            return $fresh->payment?->transaction_id;
        });

        $this->audit('booking.paid', [
            'booking_code' => $booking->booking_code,
            'transaction_id' => $transactionId,
        ]);
    }

    /**
     * Gagalkan pembayaran secara sengaja (simulator "Simulasi Gagal").
     */
    public function simulateFailure(Booking $booking): void
    {
        if (! $booking->isPending()) {
            return;
        }

        $changed = DB::transaction(function () use ($booking) {
            $fresh = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $fresh->update(['status' => Booking::STATUS_EXPIRED]);
            $fresh->payment?->update(['status' => 'expire']);
            $this->releaseSeatsFor($fresh);

            return true;
        });

        if ($changed) {
            $this->audit('booking.payment_failed', [
                'booking_code' => $booking->booking_code,
            ]);
        }
    }

    /**
     * Pembatalan oleh pemilik booking (belum lunas). Kursi langsung dilepas
     * agar tidak menunggu 15 menit. Booking yang sudah lunas tidak bisa
     * dibatalkan dari sini.
     */
    public function cancelByOwner(Booking $booking): void
    {
        if ($booking->isPaid()) {
            throw new RuntimeException('Pesanan yang sudah lunas tidak dapat dibatalkan dari halaman ini.');
        }

        if (! $booking->isPending()) {
            return;
        }

        $cancelled = DB::transaction(function () use ($booking) {
            $fresh = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $fresh->isPending()) {
                return false;
            }

            $fresh->update(['status' => Booking::STATUS_CANCELLED]);
            $fresh->payment?->update(['status' => 'cancel']);
            $this->releaseSeatsFor($fresh);

            return true;
        });

        if ($cancelled) {
            $this->audit('booking.cancelled', [
                'booking_code' => $booking->booking_code,
            ]);
        }
    }

    /**
     * Lepaskan kursi milik booking agar bisa dipesan lagi.
     */
    public function releaseSeatsFor(Booking $booking): void
    {
        $seatIds = $booking->passengers()->pluck('flight_seat_id')->filter();
        if ($seatIds->isEmpty()) {
            return;
        }

        FlightSeat::whereIn('id', $seatIds)
            ->where('status', FlightSeat::STATUS_LOCKED)
            ->update([
                'status' => FlightSeat::STATUS_AVAILABLE,
                'locked_until' => null,
                'locked_by' => null,
            ]);
    }

    /**
     * Kursi bisa dipilih jika kosong, atau masih terkunci tapi kuncinya sudah kedaluwarsa.
     */
    public function isSeatSelectable(FlightSeat $seat): bool
    {
        if ($seat->status === FlightSeat::STATUS_AVAILABLE) {
            return true;
        }

        if ($seat->status === FlightSeat::STATUS_LOCKED) {
            return $seat->locked_until === null || now()->greaterThan($seat->locked_until);
        }

        return false;
    }

    /**
     * Validasi penerbangan masih bisa dipesan sekarang.
     */
    public function assertFlightBookable(Flight $flight): void
    {
        if ($flight->status === Flight::STATUS_CANCELLED) {
            throw new RuntimeException('Penerbangan ini sudah dibatalkan.');
        }

        if ($flight->status !== Flight::STATUS_SCHEDULED) {
            throw new RuntimeException('Penjualan tiket sudah ditutup karena penerbangan tidak lagi berstatus terjadwal.');
        }

        if ($flight->departure_time === null) {
            throw new RuntimeException('Jadwal penerbangan tidak valid.');
        }

        // Check-in ditutup 30 menit sebelum keberangkatan (waktu lokal bandara).
        $minutes = $flight->minutesUntilDeparture();

        if ($minutes === null || $minutes <= self::MIN_LEAD_MINUTES) {
            throw new RuntimeException('Penjualan tiket untuk penerbangan ini sudah ditutup (batas 30 menit sebelum keberangkatan).');
        }
    }

    /**
     * Validasi data penumpang: NIK 16 digit dan unik dalam satu booking,
     * nama tidak boleh duplikat, dan judul harus valid.
     *
     * @param  array<int,array{title?:string,full_name:string,nik:string}>  $passengers
     */
    public function assertPassengersValid(array $passengers): void
    {
        $niks = [];

        foreach ($passengers as $index => $p) {
            $no = $index + 1;
            $nik = preg_replace('/\D/', '', (string) ($p['nik'] ?? ''));
            $name = trim((string) ($p['full_name'] ?? ''));

            if (strlen($nik) !== 16) {
                throw new RuntimeException("NIK penumpang {$no} harus terdiri dari 16 digit angka.");
            }

            if (isset($niks[$nik])) {
                throw new RuntimeException("NIK penumpang {$no} duplikat — setiap penumpang wajib berbeda.");
            }
            $niks[$nik] = true;

            if (mb_strlen($name) < 3) {
                throw new RuntimeException("Nama lengkap penumpang {$no} minimal 3 karakter.");
            }

            if (! empty($p['title']) && ! in_array($p['title'], self::TITLES, true)) {
                throw new RuntimeException("Gelar penumpang {$no} tidak valid.");
            }
        }
    }

    private function generateTransactionId(): string
    {
        do {
            $id = 'TRX-' . strtoupper(Str::random(10));
        } while (Payment::where('transaction_id', $id)->exists());

        return $id;
    }
}
