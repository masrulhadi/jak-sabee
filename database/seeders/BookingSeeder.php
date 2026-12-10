<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\Passenger;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'user@jaksabee.com')->first();
        $flight1 = Flight::where('flight_number', 'GA-143')->first();
        $flight2 = Flight::where('flight_number', 'QG-810')->first();

        // 1. Transaksi LUNAS (PAID) — 2 Penumpang (Siap Cetak E-Ticket)
        if ($customer && $flight1) {
            $seat1A = FlightSeat::where('flight_id', $flight1->id)->where('seat_number', '1A')->first();
            $seat1B = FlightSeat::where('flight_id', $flight1->id)->where('seat_number', '1B')->first();

            $bookingPaid = Booking::create([
                'booking_code' => 'JSB8921A',
                'user_id' => $customer->id,
                'flight_id' => $flight1->id,
                'total_passengers' => 2,
                'total_price' => $flight1->price * 2,
                'status' => 'paid',
                'expires_at' => null,
            ]);

            Passenger::create([
                'booking_id' => $bookingPaid->id,
                'flight_seat_id' => $seat1A->id,
                'title' => 'Tuan',
                'full_name' => 'Teuku Muhammad Rizky',
                'nik' => '1171011508990001',
                'seat_number' => '1A',
            ]);

            Passenger::create([
                'booking_id' => $bookingPaid->id,
                'flight_seat_id' => $seat1B->id,
                'title' => 'Nyonya',
                'full_name' => 'Cut Putri Amanda',
                'nik' => '1171024803000002',
                'seat_number' => '1B',
            ]);

            Payment::create([
                'booking_id' => $bookingPaid->id,
                'transaction_id' => 'TRX-JSB-' . now()->format('Ymd') . '-001',
                'payment_method' => 'va_bca',
                'amount' => $bookingPaid->total_price,
                'status' => 'success',
                'snap_token' => 'snap-demo-paid-001',
                'paid_at' => now()->subMinutes(20),
            ]);

            $seat1A->update(['status' => 'booked']);
            $seat1B->update(['status' => 'booked']);
        }

        // 2. Transaksi MENUNGGU PEMBAYARAN (PENDING) — 1 Penumpang (Kursi Terkunci)
        if ($customer && $flight2) {
            $seat3C = FlightSeat::where('flight_id', $flight2->id)->where('seat_number', '3C')->first();

            $bookingPending = Booking::create([
                'booking_code' => 'JSB4410B',
                'user_id' => $customer->id,
                'flight_id' => $flight2->id,
                'total_passengers' => 1,
                'total_price' => $flight2->price,
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15),
            ]);

            Passenger::create([
                'booking_id' => $bookingPending->id,
                'flight_seat_id' => $seat3C->id,
                'title' => 'Tuan',
                'full_name' => 'Penumpang Demo',
                'nik' => '3174011205980003',
                'seat_number' => '3C',
            ]);

            Payment::create([
                'booking_id' => $bookingPending->id,
                'transaction_id' => 'TRX-JSB-' . now()->format('Ymd') . '-002',
                'payment_method' => 'qris',
                'amount' => $bookingPending->total_price,
                'status' => 'pending',
                'snap_token' => 'snap-demo-pending-002',
                'paid_at' => null,
            ]);

            $seat3C->update([
                'status' => 'locked',
                'locked_until' => now()->addMinutes(15),
                'locked_by' => $customer->id,
            ]);
        }
    }
}