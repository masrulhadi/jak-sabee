<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookings)
    {
    }

    /**
     * Form penumpang + pemilihan kursi untuk satu penerbangan.
     */
    public function create(Request $request, Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);

        try {
            $this->bookings->assertFlightBookable($flight);
        } catch (\RuntimeException $e) {
            return redirect()->route('flights.index')->withErrors(['flight' => $e->getMessage()]);
        }

        // Pastikan kursi yang kuncinya sudah habis dilepas dulu (tanpa cron).
        $this->bookings->sweepStaleLocks($flight);

        $passengers = max(1, min(BookingService::MAX_SEATS_PER_BOOKING, (int) $request->query('passengers', 1)));

        $seats = $flight->seats()->orderBy('id')->get()->map(fn (FlightSeat $seat) => [
            'id' => $seat->id,
            'seat_number' => $seat->seat_number,
            'row' => $seat->row(),
            'column' => $seat->column(),
            'status' => $seat->effectiveStatus(),
        ]);

        // Tidak boleh memilih lebih banyak kursi dari yang tersedia.
        $available = $seats->where('status', FlightSeat::STATUS_AVAILABLE)->count();
        $passengers = min($passengers, $available);

        if ($passengers < 1) {
            return redirect()->route('flights.index')
                ->withErrors(['flight' => 'Maaf, kursi untuk penerbangan ini sudah habis.']);
        }

        return view('bookings.create', [
            'flight' => $flight,
            'seats' => $seats,
            'passengerCount' => $passengers,
            'availableSeats' => $available,
        ]);
    }

    /**
     * Simpan booking (kunci kursi 15 menit) lalu arahkan ke pembayaran.
     */
    public function store(Request $request, Flight $flight)
    {
        $data = $request->validate([
            'seat_ids' => ['required', 'array', 'min:1', 'max:' . BookingService::MAX_SEATS_PER_BOOKING],
            'seat_ids.*' => ['required', 'integer', 'distinct'],
            'passengers' => ['required', 'array', 'min:1', 'max:' . BookingService::MAX_SEATS_PER_BOOKING],
            'passengers.*.title' => ['required', Rule::in(BookingService::TITLES)],
            'passengers.*.full_name' => ['required', 'string', 'min:3', 'max:100'],
            'passengers.*.nik' => ['required', 'digits:16', 'distinct'],
        ], [
            'seat_ids.required' => 'Pilih kursi terlebih dahulu.',
            'passengers.*.title.required' => 'Gelar (Tuan/Nyonya/Nona) penumpang wajib dipilih.',
            'passengers.*.full_name.required' => 'Nama lengkap penumpang wajib diisi.',
            'passengers.*.nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'passengers.*.nik.distinct' => 'Tidak boleh ada dua penumpang dengan NIK yang sama.',
        ]);

        if (count($data['seat_ids']) !== count($data['passengers'])) {
            return back()->withErrors(['seat_ids' => 'Jumlah kursi yang dipilih harus sama dengan jumlah penumpang.'])->withInput();
        }

        try {
            $booking = $this->bookings->checkout(Auth::user(), $flight, $data['seat_ids'], $data['passengers']);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['seat_ids' => $e->getMessage()])->withInput();
        }

        return redirect()->route('payments.show', $booking)
            ->with('success', 'Kursi berhasil dikunci. Selesaikan pembayaran dalam 15 menit.');
    }

    /**
     * Riwayat pesanan milik user.
     */
    public function index()
    {
        $bookings = Booking::with(['flight.airline', 'flight.originAirport', 'flight.destinationAirport', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        // Lazy check kadaluarsa sebelum ditampilkan.
        foreach ($bookings as $booking) {
            $this->bookings->releaseIfExpired($booking);
        }
        $bookings->load('payment');

        return view('bookings.index', compact('bookings'));
    }

    /**
     * E-Ticket siap cetak.
     */
    public function ticket(Booking $booking)
    {
        abort_unless($booking->isOwnedBy(Auth::user()), 403);

        $this->bookings->releaseIfExpired($booking);

        if (! $booking->isPaid()) {
            abort(403, 'E-Ticket hanya tersedia untuk pesanan yang sudah lunas.');
        }

        $booking->load([
            'passengers.flightSeat',
            'flight.airline',
            'flight.originAirport',
            'flight.destinationAirport',
            'payment',
        ]);

        return view('bookings.ticket', compact('booking'));
    }

    /**
     * Batalkan booking pending milik user; kursi langsung dilepas.
     */
    public function cancel(Booking $booking)
    {
        abort_unless($booking->isOwnedBy(Auth::user()), 403);

        try {
            $this->bookings->cancelByOwner($booking);
        } catch (\RuntimeException $e) {
            return redirect()->route('bookings.index')->with('error', $e->getMessage());
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Pesanan ' . $booking->booking_code . ' telah dibatalkan dan kursi dilepas kembali.');
    }
}
