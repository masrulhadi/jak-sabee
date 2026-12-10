<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /**
     * Metode pembayaran yang tersedia pada simulator Midtrans.
     * Key => [label, kategori]
     */
    public const METHODS = [
        'va_bca'     => ['label' => 'BCA Virtual Account', 'type' => 'va'],
        'va_bni'     => ['label' => 'BNI Virtual Account', 'type' => 'va'],
        'va_mandiri' => ['label' => 'Mandiri Virtual Account', 'type' => 'va'],
        'qris'       => ['label' => 'QRIS', 'type' => 'qr'],
    ];

    /** Prefiks nomor Virtual Account per bank (simulasi). */
    public const VA_PREFIXES = [
        'va_bca' => '8801',
        'va_bni' => '8802',
        'va_mandiri' => '8803',
    ];

    protected $fillable = [
        'booking_id',
        'transaction_id',
        'payment_method',
        'amount',
        'status',
        'snap_token',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->payment_method]['label'] ?? strtoupper((string) $this->payment_method);
    }

    public function isVirtualAccount(): bool
    {
        return str_starts_with((string) $this->payment_method, 'va_');
    }

    /**
     * Nomor Virtual Account simulasi yang diturunkan dari transaction_id,
     * sehingga selalu konsisten setiap kali halaman dibuka ulang.
     */
    public function virtualAccountNumber(): ?string
    {
        if (! $this->isVirtualAccount()) {
            return null;
        }

        $prefix = self::VA_PREFIXES[$this->payment_method] ?? '8800';
        $digits = preg_replace('/\D/', '', (string) $this->transaction_id);

        return $prefix . str_pad(substr($digits, -10), 10, '0', STR_PAD_LEFT);
    }

    public function isSettled(): bool
    {
        return $this->status === 'settlement';
    }
}
