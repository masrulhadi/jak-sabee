<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flight extends Model
{
    /** Penjualan ditutup berapa menit sebelum keberangkatan. */
    public const MIN_LEAD_MINUTES = 30;

    /** Ambang kursi menipis untuk peringatan di UI. */
    public const LOW_SEATS_THRESHOLD = 10;

    protected $fillable = [
        'flight_number',
        'airline_id',
        'origin_airport_id',
        'destination_airport_id',
        'departure_time',
        'arrival_time',
        'price',
        'total_seats',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime',
            'arrival_time' => 'datetime',
            'price' => 'integer',
            'total_seats' => 'integer',
        ];
    }

    // ---------------------------------------------------------------------
    // Relasi
    // ---------------------------------------------------------------------

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(FlightSeat::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // ---------------------------------------------------------------------
    // Scope
    // ---------------------------------------------------------------------

    /**
     * Penerbangan yang masih bisa dijual: tidak dibatalkan dan masih di atas
     * batas check-in. Karena departure_time adalah waktu lokal bandara,
     * kita filter di PHP agar akurat lintas zona.
     */
    public function scopeSellable(Builder $query): Builder
    {
        return $query->where('status', '!=', 'cancelled');
    }

    // ---------------------------------------------------------------------
    // Atribut turunan
    // ---------------------------------------------------------------------

    /**
     * Durasi penerbangan sebenarnya, memperhitungkan perbedaan zona waktu
     * kedua bandara (WIB / WITA / WIT). Contoh: CGK 09:00 WIB -> DPS 11:50 WITA
     * = 1 jam 50 menit (bukan 2 jam 50 menit).
     */
    public function durationMinutes(): int
    {
        if (! $this->departure_time || ! $this->arrival_time) {
            return 0;
        }

        $departureUtc = $this->departureTimeUtc();
        $arrivalUtc = $this->arrivalTimeUtc();

        return max(0, (int) $departureUtc->diffInMinutes($arrivalUtc));
    }

    /**
     * Waktu keberangkatan sebagai instan UTC absolut.
     * `departure_time` tersimpan sebagai waktu lokal bandara asal; method ini
     * menempelkan zona bandara lalu mengonversi ke UTC agar perbandingan
     * dengan now() valid lintas zona.
     */
    public function departureTimeUtc(): ?\Carbon\Carbon
    {
        if (! $this->departure_time) {
            return null;
        }

        $tz = $this->originAirport?->zone() ?? Airport::TZ_WIB;

        return $this->asLocalInstant($this->departure_time, $tz);
    }

    /**
     * Waktu ketibaan sebagai instan UTC absolut.
     */
    public function arrivalTimeUtc(): ?\Carbon\Carbon
    {
        if (! $this->arrival_time) {
            return null;
        }

        $tz = $this->destinationAirport?->zone() ?? Airport::TZ_WIB;

        return $this->asLocalInstant($this->arrival_time, $tz);
    }

    /**
     * Angka waktu tersimpan dibaca sebagai jam dinding di zona $tz, lalu
     * diubah ke instan UTC. Penting: menggunakan format() supaya TIDAK
     * menggeser angka (setTimezone() biasa akan menambah/mengurangi jam).
     */
    private function asLocalInstant(\Carbon\CarbonInterface $value, string $tz): \Carbon\Carbon
    {
        $local = \Carbon\Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $value->format('Y-m-d H:i:s'),
            $tz
        );

        return $local->setTimezone(config('app.timezone'));
    }

    /**
     * Sisa menit sampai keberangkatan (dari sekarang), bila negatif = sudah lewat.
     */
    public function minutesUntilDeparture(): ?int
    {
        $departure = $this->departureTimeUtc();

        if ($departure === null) {
            return null;
        }

        return (int) round(now()->diffInMinutes($departure, false));
    }

    /**
     * Durasi siap tampil, mis. "1j 50m".
     */
    protected function duration(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->departure_time || ! $this->arrival_time) {
                return '-';
            }

            $minutes = $this->durationMinutes();

            if ($minutes < 60) {
                return $minutes . ' menit';
            }

            return intdiv($minutes, 60) . 'j ' . ($minutes % 60) . 'm';
        });
    }

    /**
     * Apakah penerbangan melewati tengah malam (tiba keesokan hari).
     */
    public function arrivesNextDay(): bool
    {
        if (! $this->departure_time || ! $this->arrival_time) {
            return false;
        }

        return $this->arrival_time->toDateString() !== $this->departure_time->toDateString();
    }

    // ---------------------------------------------------------------------
    // Kursi
    // ---------------------------------------------------------------------

    /**
     * Kursi yang masih bisa dipesan (tersedia, atau kuncinya sudah lewat).
     */
    public function availableSeatCount(): int
    {
        return $this->seats()->selectable()->count();
    }

    /**
     * Jumlah kursi tersedia yang sudah dihitung sebelumnya (mencegah N+1).
     */
    public function seatsLeft(): int
    {
        return (int) ($this->seats_count ?? $this->availableSeatCount());
    }

    /**
     * Bandingkan sisa kursi dengan kebutuhan penumpang.
     */
    public function hasEnoughSeats(int $needed = 1): bool
    {
        return $this->seatsLeft() >= $needed;
    }

    /**
     * Apakah tiket masih bisa dijual / dibeli saat ini.
     */
    public function isSellable(): bool
    {
        $minutes = $this->minutesUntilDeparture();

        return $this->status !== 'cancelled'
            && $minutes !== null
            && $minutes > self::MIN_LEAD_MINUTES;
    }
}
