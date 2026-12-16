<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    public const TZ_WIB = 'Asia/Jakarta';

    public const TZ_WITA = 'Asia/Makassar';

    public const TZ_WIT = 'Asia/Jayapura';

    protected $fillable = ['code', 'name', 'city', 'province', 'timezone'];

    /** @return HasMany<Flight, $this> */
    public function departingFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'origin_airport_id');
    }

    /** @return HasMany<Flight, $this> */
    public function arrivingFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'destination_airport_id');
    }

    /**
     * Zona waktu bandara, default WIB bila belum diisi.
     */
    public function zone(): string
    {
        return $this->timezone ?: self::TZ_WIB;
    }

    /**
     * Label singkat zona waktu: WIB / WITA / WIT.
     */
    public function zoneLabel(): string
    {
        return match ($this->zone()) {
            self::TZ_WITA => 'WITA',
            self::TZ_WIT => 'WIT',
            default => 'WIB',
        };
    }

    /**
     * Selisih jam terhadap UTC (7, 8, atau 9).
     */
    public function utcOffsetHours(): int
    {
        return (int) match ($this->zone()) {
            self::TZ_WITA => 8,
            self::TZ_WIT => 9,
            default => 7,
        };
    }

    /**
     * Offset tzinfo Carbon untuk bandara ini.
     */
    public function tz(): \DateTimeZone
    {
        return new \DateTimeZone($this->zone());
    }
}
