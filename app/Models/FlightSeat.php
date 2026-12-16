<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FlightSeat extends Model
{
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_LOCKED = 'locked';

    public const STATUS_BOOKED = 'booked';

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

    // ---------------------------------------------------------------------
    // Scope
    // ---------------------------------------------------------------------

    /**
     * Kursi yang bisa dipilih: kosong, atau terkunci tapi kuncinya sudah habis.
     */
    public function scopeSelectable(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', self::STATUS_AVAILABLE)
                ->orWhere(function (Builder $q2) {
                    $q2->where('status', self::STATUS_LOCKED)
                        ->where(function (Builder $q3) {
                            $q3->whereNull('locked_until')->orWhere('locked_until', '<=', now());
                        });
                });
        });
    }

    /**
     * Kursi yang habis masa kuncinya — kandidat untuk dilepas otomatis.
     */
    public function scopeStaleLocks(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_LOCKED)
            ->whereNotNull('locked_until')
            ->where('locked_until', '<=', now());
    }

    // ---------------------------------------------------------------------
    // Status efektif
    // ---------------------------------------------------------------------

    /**
     * Status efektif: kunci yang sudah lewat waktunya dianggap tersedia.
     */
    public function effectiveStatus(): string
    {
        if ($this->status === self::STATUS_LOCKED && $this->locked_until && now()->greaterThan($this->locked_until)) {
            return self::STATUS_AVAILABLE;
        }

        return (string) $this->status;
    }

    public function isBooked(): bool
    {
        return $this->effectiveStatus() === self::STATUS_BOOKED;
    }

    public function isSelectable(): bool
    {
        return $this->effectiveStatus() === self::STATUS_AVAILABLE;
    }

    /**
     * Baris kursi (1-10) untuk pengelompokan denah kabin.
     */
    public function row(): int
    {
        return (int) preg_replace('/\D/', '', (string) $this->seat_number);
    }

    /**
     * Kolom kursi (A-F).
     */
    public function column(): string
    {
        return (string) preg_replace('/[^A-Za-z]/', '', (string) $this->seat_number);
    }
}
