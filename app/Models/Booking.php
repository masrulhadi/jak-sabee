<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    /** Batas waktu pembayaran dalam menit. */
    public const LOCK_MINUTES = 15;

    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'total_passengers',
        'total_price',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(Passenger::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }

    /**
     * Sisa detik sampai batas pembayaran. 0 bila sudah lewat / tidak ada.
     */
    public function secondsRemaining(): int
    {
        if (! $this->expires_at) {
            return 0;
        }

        return max(0, now()->diffInSeconds($this->expires_at, false));
    }

    public function hasTimedOut(): bool
    {
        return $this->expires_at !== null && now()->greaterThan($this->expires_at);
    }

    /**
     * Badge warna Bootstrap/Tailwind untuk status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'emerald-100 text-emerald-700',
            self::STATUS_PENDING => 'amber-100 text-amber-700',
            default => 'rose-100 text-rose-700',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Lunas',
            self::STATUS_PENDING => 'Menunggu Bayar',
            self::STATUS_EXPIRED => 'Kadaluarsa',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * Buat kode PNR berformat JSB-XXXXXX (unik).
     */
    public static function generateCode(): string
    {
        do {
            $code = 'JSB-'.strtoupper(Str::random(6));
            $code = preg_replace('/[^A-Z0-9\-]/', '', $code);
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }
}
