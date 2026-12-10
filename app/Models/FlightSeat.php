<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FlightSeat extends Model
{
    protected $fillable = [
        'flight_id',
        'seat_number',
        'seat_class',
        'status',
        'locked_until',
        'locked_by',
    ];

    protected function casts(): array
    {
        return [
            'locked_until' => 'datetime',
        ];
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function passenger(): HasOne
    {
        return $this->hasOne(Passenger::class);
    }
}
