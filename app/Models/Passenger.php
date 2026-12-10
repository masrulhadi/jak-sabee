<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passenger extends Model
{
    protected $fillable = [
        'booking_id',
        'flight_seat_id',
        'title',
        'full_name',
        'nik',
        'seat_number',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function flightSeat(): BelongsTo
    {
        return $this->belongsTo(FlightSeat::class);
    }

    /**
     * NIK disamarkan untuk privasi pada halaman publik/E-Ticket:
     * 1171011508990001 -> 1171********0001
     */
    public function maskedNik(): string
    {
        $nik = (string) $this->nik;
        $len = strlen($nik);

        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        if ($len <= 8) {
            return substr($nik, 0, 2) . str_repeat('*', $len - 4) . substr($nik, -2);
        }

        return substr($nik, 0, 4) . str_repeat('*', $len - 8) . substr($nik, -4);
    }
}
