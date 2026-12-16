<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    /**
     * Halaman pembayaran (Fake Midtrans Snap).
     */
    public function show(Booking $booking)
    {
        $this->guardOwner($booking);

        // Lazy check kadaluarsa setiap halaman dibuka.
        $this->bookings->releaseIfExpired($booking);
        $booking->refresh();

        if ($booking->isPaid()) {
            return redirect()->route('bookings.ticket', $booking)
                ->with('success', 'Pesanan ini sudah lunas. Berikut E-Ticket Anda.');
        }

        if (! $booking->isPending()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Pesanan '.$booking->booking_code.' sudah '.mb_strtolower($booking->statusLabel()).' dan tidak dapat dibayar.');
        }

        $booking->load(['payment', 'passengers', 'flight.airline', 'flight.originAirport', 'flight.destinationAirport']);

        return view('payments.show', [
            'booking' => $booking,
            'methods' => Payment::METHODS,
            'secondsRemaining' => $booking->secondsRemaining(),
        ]);
    }

    /**
     * Pilih metode pembayaran (BCA/BNI/Mandiri VA atau QRIS).
     */
    public function method(Request $request, Booking $booking)
    {
        $this->guardOwner($booking);

        $data = $request->validate([
            'payment_method' => ['required', 'in:'.implode(',', array_keys(Payment::METHODS))],
        ]);

        if (! $booking->isPending()) {
            return redirect()->route('payments.show', $booking)->withErrors(['payment' => 'Booking ini sudah tidak menunggu pembayaran.']);
        }

        $booking->payment?->update(['payment_method' => $data['payment_method']]);

        return redirect()->route('payments.instruction', $booking);
    }

    /**
     * Instruksi pembayaran + panel simulator callback.
     */
    public function instruction(Booking $booking)
    {
        $this->guardOwner($booking);

        $this->bookings->releaseIfExpired($booking);
        $booking->refresh();

        if ($booking->isPaid()) {
            return redirect()->route('bookings.ticket', $booking)
                ->with('success', 'Pesanan ini sudah lunas. Berikut E-Ticket Anda.');
        }

        if (! $booking->isPending()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Pesanan '.$booking->booking_code.' sudah '.mb_strtolower($booking->statusLabel()).' dan tidak dapat dibayar.');
        }

        $booking->load(['payment', 'passengers', 'flight.airline', 'flight.originAirport', 'flight.destinationAirport']);

        if ($booking->payment === null || $booking->payment->payment_method === null) {
            return redirect()->route('payments.show', $booking);
        }

        return view('payments.instruction', [
            'booking' => $booking,
            'payment' => $booking->payment,
            'secondsRemaining' => $booking->secondsRemaining(),
        ]);
    }

    /**
     * Simulator: bayar sukses -> settlement + e-ticket.
     */
    public function success(Booking $booking)
    {
        $this->guardOwner($booking);

        try {
            $this->bookings->simulateSuccess($booking);
        } catch (\RuntimeException $e) {
            return redirect()->route('payments.show', $booking)->withErrors(['payment' => $e->getMessage()]);
        }

        return redirect()->route('bookings.ticket', $booking)
            ->with('success', 'Pembayaran berhasil. E-Ticket Anda sudah terbit.');
    }

    /**
     * Simulator: gagal / expire -> kursi dilepas.
     */
    public function failure(Booking $booking)
    {
        $this->guardOwner($booking);

        $this->bookings->releaseIfExpired($booking);
        $booking->refresh();

        // Hanya booking pending yang boleh diproses sebagai gagal bayar.
        if (! $booking->isPending()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Pesanan '.$booking->booking_code.' tidak sedang menunggu pembayaran.');
        }

        $this->bookings->simulateFailure($booking);

        return redirect()->route('bookings.index')
            ->with('error', 'Pembayaran kadaluarsa. Kursi telah dilepas kembali.');
    }

    private function guardOwner(Booking $booking): void
    {
        abort_unless($booking->isOwnedBy(Auth::user()), 403);
    }
}
