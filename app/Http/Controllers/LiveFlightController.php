<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Peta Live Keberangkatan.
 *
 * Posisi pesawat dihitung secara matematis dari koordinat bandara asal dan
 * tujuan (lihat config/flight_map.php). Modul ini READ-ONLY: tidak mengubah
 * status apa pun, tidak menulis ke database, dan tidak menyentuh alur booking.
 */
class LiveFlightController extends Controller
{
    /**
     * Halaman peta live.
     */
    public function page(): View
    {
        return view('flights.map', [
            'pollSeconds' => (int) config('flight_map.poll_seconds', 10),
            'center' => $this->indonesiaCenter(),
        ]);
    }

    /**
     * Data posisi pesawat (JSON) untuk refresh berkala di browser.
     */
    public function positions(Request $request): JsonResponse
    {
        $now = now();
        $coordinates = config('flight_map.coordinates', []);
        $airborneStatuses = config('flight_map.airborne_statuses', []);
        $upcomingWindow = (int) config('flight_map.upcoming_minutes', 180);

        $flights = Flight::query()
            ->with(['airline', 'originAirport', 'destinationAirport'])
            ->get();

        /** @var list<array<string, mixed>> $items */
        $items = [];

        foreach ($flights as $flight) {
            $origin = $coordinates[$flight->originAirport?->code] ?? null;
            $destination = $coordinates[$flight->destinationAirport?->code] ?? null;

            // Tanpa koordinat, pesawat tidak bisa digambar di peta.
            if (! $origin || ! $destination) {
                continue;
            }

            $departure = $flight->effectiveDepartureTimeUtc();
            $arrival = $flight->effectiveArrivalTimeUtc();

            if (! $departure || ! $arrival) {
                continue;
            }

            $isAirborne = in_array($flight->status, $airborneStatuses, true);
            $minutesToDeparture = (int) $now->diffInMinutes($departure, false);

            // Penerbangan terjadwal yang akan berangkat dalam window dekat:
            // ditampilkan masih di landed asal.
            $isUpcoming = ! $isAirborne
                && $flight->status === Flight::STATUS_SCHEDULED
                && $minutesToDeparture >= -30
                && $minutesToDeparture <= $upcomingWindow;

            if (! $isAirborne && ! $isUpcoming) {
                continue;
            }

            $progress = $isAirborne
                ? $this->progressBetween($now, $departure, $arrival)
                : 0.0;

            // Sudah mendarat / selesai: tidak digambar.
            if ($isAirborne && $progress >= 1.0) {
                continue;
            }

            $position = $this->interpolate($origin, $destination, $progress);

            $items[] = [
                'id' => $flight->id,
                'flight_number' => $flight->flight_number,
                'airline' => $flight->airline?->name,
                'origin_code' => $flight->originAirport?->code,
                'origin_city' => $flight->originAirport?->city,
                'destination_code' => $flight->destinationAirport?->code,
                'destination_city' => $flight->destinationAirport?->city,
                'status' => $flight->status,
                'phase' => $isAirborne ? 'airborne' : 'upcoming',
                'lat' => round($position['lat'], 5),
                'lng' => round($position['lng'], 5),
                'bearing' => $position['bearing'],
                'progress' => (int) round($progress * 100),
                'altitude' => $this->altitudeKm($progress),
                'departure_time' => $flight->effectiveDepartureTime()?->format('H:i'),
                'departure_zone' => $flight->originAirport?->zoneLabel(),
                'arrival_time' => $flight->effectiveArrivalTime()?->format('H:i'),
                'arrival_zone' => $flight->destinationAirport?->zoneLabel(),
                'delay_minutes' => $flight->delayMinutes(),
                'delay_reason' => $flight->delayReason(),
                'seats_left' => $flight->seatsLeft(),
                'total_seats' => $flight->total_seats,
            ];
        }

        usort($items, fn ($a, $b) => $a['progress'] <=> $b['progress']);

        return response()->json([
            'generated_at' => $now->toIso8601String(),
            'count' => count($items),
            'flights' => $items,
        ]);
    }

    /**
     * Pusat peta ( Indonesia ).
     */
    private function indonesiaCenter(): array
    {
        return ['lat' => -2.5, 'lng' => 118.0, 'zoom' => 5];
    }

    /**
     * Progres perjalanan 0..1 antara keberangkatan dan ketibaan efektif.
     */
    private function progressBetween(\DateTimeInterface $now, \DateTimeInterface $departure, \DateTimeInterface $arrival): float
    {
        $total = $arrival->getTimestamp() - $departure->getTimestamp();

        if ($total <= 0) {
            return 0.0;
        }

        $elapsed = $now->getTimestamp() - $departure->getTimestamp();

        return max(0.0, min(1.0, $elapsed / $total));
    }

    /**
     * Interpolasi posisi pada lintasan bola besar (great circle) antara dua
     * koordinat, sekaligus menghitung arah pesawat (bearing).
     *
     * @param  array{lat: float, lng: float}  $origin
     * @param  array{lat: float, lng: float}  $destination
     * @return array{lat: float, lng: float, bearing: float}
     */
    private function interpolate(array $origin, array $destination, float $progress): array
    {
        $bearing = $this->bearingBetween($origin, $destination);

        if ($progress <= 0.0) {
            return ['lat' => $origin['lat'], 'lng' => $origin['lng'], 'bearing' => $bearing];
        }

        if ($progress >= 1.0) {
            return ['lat' => $destination['lat'], 'lng' => $destination['lng'], 'bearing' => $bearing];
        }

        $lat1 = deg2rad((float) $origin['lat']);
        $lng1 = deg2rad((float) $origin['lng']);
        $lat2 = deg2rad((float) $destination['lat']);
        $lng2 = deg2rad((float) $destination['lng']);

        // Vektor unit pada bola.
        $x1 = cos($lat1) * cos($lng1);
        $y1 = cos($lat1) * sin($lng1);
        $z1 = sin($lat1);

        $x2 = cos($lat2) * cos($lng2);
        $y2 = cos($lat2) * sin($lng2);
        $z2 = sin($lat2);

        // Sudut busur antara dua titik.
        $dot = min(1.0, max(-1.0, $x1 * $x2 + $y1 * $y2 + $z1 * $z2));
        $omega = acos($dot);

        if ($omega < 1e-9) {
            return ['lat' => $origin['lat'], 'lng' => $origin['lng'], 'bearing' => $bearing];
        }

        $sinOmega = sin($omega);
        $a = sin((1 - $progress) * $omega) / $sinOmega;
        $b = sin($progress * $omega) / $sinOmega;

        $x = $a * $x1 + $b * $x2;
        $y = $a * $y1 + $b * $y2;
        $z = $a * $z1 + $b * $z2;

        $lat = rad2deg(atan2($z, sqrt($x * $x + $y * $y)));
        $lng = rad2deg(atan2($y, $x));

        return [
            'lat' => $lat,
            'lng' => $lng,
            'bearing' => $bearing,
        ];
    }

    /**
     * Arah pesawat dari asal ke tujuan (derajat, 0 = utara).
     */
    private function bearingBetween(array $origin, array $destination): float
    {
        $lat1 = deg2rad((float) $origin['lat']);
        $lat2 = deg2rad((float) $destination['lat']);
        $deltaLng = deg2rad((float) $destination['lng'] - (float) $origin['lng']);

        $y = sin($deltaLng) * cos($lat2);
        $x = cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($deltaLng);

        $bearing = rad2deg(atan2($y, $x));

        return fmod($bearing + 360, 360);
    }

    /**
     * Ketinggian simulasi (km): naik lalu turun seperti penerbangan nyata.
     */
    private function altitudeKm(float $progress): int
    {
        if ($progress <= 0.0) {
            return 0;
        }

        return (int) round(11000 * sin($progress * M_PI));
    }
}
