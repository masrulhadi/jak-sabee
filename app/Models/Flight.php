<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $available_seats Kursi yang masih bisa dipilih. Hanya terisi
 *                                     pada query pencarian (alias selectRaw), bukan kolom tabel.
 */
class Flight extends Model
{
    /** Penjualan ditutup berapa menit sebelum keberangkatan. */
    public const MIN_LEAD_MINUTES = 30;

    /** Ambang kursi menipis untuk peringatan di UI. */
    public const LOW_SEATS_THRESHOLD = 10;

    // ---------------------------------------------------------------------
    // Status penerbangan
    // ---------------------------------------------------------------------

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_BOARDING = 'boarding';

    public const STATUS_DEPARTED = 'departed';

    public const STATUS_LANDED = 'landed';

    public const STATUS_ARRIVED = 'arrived';

    public const STATUS_CANCELLED = 'cancelled';

    /** Semua status yang sah, berurutan sesuai alur operasional. */
    public const STATUSES = [
        self::STATUS_SCHEDULED,
        self::STATUS_BOARDING,
        self::STATUS_DEPARTED,
        self::STATUS_LANDED,
        self::STATUS_ARRIVED,
        self::STATUS_CANCELLED,
    ];

    /**
     * Peta transisi status yang diizinkan.
     * Delay TIDAK menjadi status; penerbangan delay tetap `scheduled`
     * sehingga masih bisa lanjut ke `boarding`.
     */
    public const TRANSITIONS = [
        self::STATUS_SCHEDULED => [self::STATUS_BOARDING, self::STATUS_CANCELLED],
        self::STATUS_BOARDING => [self::STATUS_DEPARTED, self::STATUS_CANCELLED],
        self::STATUS_DEPARTED => [self::STATUS_LANDED],
        self::STATUS_LANDED => [self::STATUS_ARRIVED],
        self::STATUS_ARRIVED => [],
        self::STATUS_CANCELLED => [],
    ];

    // ---------------------------------------------------------------------
    // Kode alasan delay (subset IATA)
    // ---------------------------------------------------------------------

    public const DELAY_CODE_TECHNICAL = 41;

    public const DELAY_CODE_WEATHER_DEPARTURE = 71;

    public const DELAY_CODE_RESTRICTION_DEPARTURE = 89;

    public const DELAY_CODE_OPERATIONAL_CONTROL = 96;

    /** Daftar kode delay yang dipakai sistem beserta artinya. */
    public const DELAY_CODES = [
        self::DELAY_CODE_TECHNICAL => 'Kerusakan teknis pesawat',
        self::DELAY_CODE_WEATHER_DEPARTURE => 'Cuaca di bandara keberangkatan',
        self::DELAY_CODE_RESTRICTION_DEPARTURE => 'Pembatasan di bandara keberangkatan, termasuk ATC',
        self::DELAY_CODE_OPERATIONAL_CONTROL => 'Keputusan kendali operasi',
    ];

    protected $fillable = [
        'flight_number',
        'airline_id',
        'origin_airport_id',
        'destination_airport_id',
        'departure_time',
        'arrival_time',
        'etd',
        'eta',
        'delay_code',
        'price',
        'total_seats',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime',
            'arrival_time' => 'datetime',
            'etd' => 'datetime',
            'eta' => 'datetime',
            'delay_code' => 'integer',
            'price' => 'integer',
            'total_seats' => 'integer',
        ];
    }

    // ---------------------------------------------------------------------
    // Relasi
    // ---------------------------------------------------------------------

    /** @return BelongsTo<Airline, $this> */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    /** @return BelongsTo<Airport, $this> */
    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    /** @return BelongsTo<Airport, $this> */
    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    /** @return HasMany<FlightSeat, $this> */
    public function seats(): HasMany
    {
        return $this->hasMany(FlightSeat::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // ---------------------------------------------------------------------
    // Scope
    // ---------------------------------------------------------------------

    /**
     * Penerbangan yang masih bisa dijual: hanya status `scheduled`.
     * Karena departure_time adalah waktu lokal bandara, filter batas
     * check-in dilakukan di PHP (lihat isSellable()).
     */
    public function scopeSellable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SCHEDULED);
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
    public function departureTimeUtc(): ?Carbon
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
    public function arrivalTimeUtc(): ?Carbon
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
    private function asLocalInstant(CarbonInterface $value, string $tz): Carbon
    {
        $local = Carbon::createFromFormat(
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
                return $minutes.' menit';
            }

            return intdiv($minutes, 60).'j '.($minutes % 60).'m';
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
     * Hanya untuk status `scheduled` dan masih di atas batas check-in.
     * Penerbangan yang delay tetap `scheduled`, jadi tetap bisa dijual.
     */
    public function isSellable(): bool
    {
        if ($this->status !== self::STATUS_SCHEDULED) {
            return false;
        }

        $minutes = $this->minutesUntilDeparture();

        return $minutes !== null
            && $minutes > self::MIN_LEAD_MINUTES;
    }

    // ---------------------------------------------------------------------
    // Transisi status
    // ---------------------------------------------------------------------

    /**
     * Apakah perpindahan ke status $target diizinkan dari status saat ini?
     * Transisi ke status yang sama dianggap tidak valid.
     */
    public function canTransitionTo(string $target): bool
    {
        $allowed = self::TRANSITIONS[$this->status] ?? [];

        return in_array($target, $allowed, true);
    }

    /**
     * Ubah status bila transisinya sah. Menolak transisi tidak valid agar
     * aturan ini tidak bergantung pada UI.
     *
     * @throws \InvalidArgumentException
     */
    public function transitionTo(string $target): static
    {
        if (! in_array($target, self::STATUSES, true)) {
            throw new \InvalidArgumentException("Status penerbangan '{$target}' tidak dikenal.");
        }

        if (! $this->canTransitionTo($target)) {
            throw new \InvalidArgumentException(
                "Transisi status '{$this->status}' -> '{$target}' tidak diizinkan."
            );
        }

        $this->update(['status' => $target]);

        return $this;
    }

    /**
     * Daftar status tujuan yang mungkin dari status saat ini.
     *
     * @return array<int,string>
     */
    public function allowedNextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    // ---------------------------------------------------------------------
    // Delay (ETD / ETA)
    // ---------------------------------------------------------------------

    /**
     * Waktu keberangkatan efektif: ETD bila delay, selain itu jadwal asli.
     * Perbandingan tetap memakai jam dinding lokal seperti departure_time.
     */
    public function effectiveDepartureTime(): ?Carbon
    {
        return $this->etd ?? $this->departure_time;
    }

    /**
     * Waktu ketibaan efektif: ETA bila ada, selain itu jadwal asli.
     */
    public function effectiveArrivalTime(): ?Carbon
    {
        return $this->eta ?? $this->arrival_time;
    }

    /**
     * Waktu keberangkatan efektif sebagai instan UTC absolut (ETD bila delay).
     * Dipakai untuk menghitung posisi pesawat pada peta live.
     */
    public function effectiveDepartureTimeUtc(): ?Carbon
    {
        if ($this->effectiveDepartureTime() === null) {
            return null;
        }

        $tz = $this->originAirport?->zone() ?? Airport::TZ_WIB;

        return $this->asLocalInstant($this->effectiveDepartureTime(), $tz);
    }

    /**
     * Waktu ketibaan efektif sebagai instan UTC absolut (ETA bila delay).
     */
    public function effectiveArrivalTimeUtc(): ?Carbon
    {
        if ($this->effectiveArrivalTime() === null) {
            return null;
        }

        $tz = $this->destinationAirport?->zone() ?? Airport::TZ_WIB;

        return $this->asLocalInstant($this->effectiveArrivalTime(), $tz);
    }

    /**
     * Apakah penerbangan sedang delay (ETD berbeda dari jadwal asli).
     */
    public function isDelayed(): bool
    {
        return $this->etd !== null
            && $this->departure_time !== null
            && $this->etd->ne($this->departure_time);
    }

    /**
     * Selisih delay dalam menit (positif = mundur).
     */
    public function delayMinutes(): int
    {
        if (! $this->isDelayed()) {
            return 0;
        }

        return (int) $this->departure_time->diffInMinutes($this->etd, false);
    }

    /**
     * Arti kode delay, atau null bila tidak ada/kode tidak dikenal.
     */
    public function delayReason(): ?string
    {
        if ($this->delay_code === null) {
            return null;
        }

        return self::DELAY_CODES[$this->delay_code] ?? null;
    }
}
