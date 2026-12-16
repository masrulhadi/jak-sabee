<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data demo untuk Peta Live Keberangkatan.
 *
 * Seeder ini membuat beberapa penerbangan yang sedang berlangsung "sekarang"
 * (di udara, sedang boarding, dan akan berangkat sebentar lagi) supaya peta
 * terlihat hidup saat demo. FlightSeeder tetap membuat jadwal besok; kedua
 * seeder saling melengkapi dan aman dijalankan berulang kali.
 */
class LiveFlightDemoSeeder extends Seeder
{
    public function run(): void
    {
        $airports = Airport::pluck('id', 'code');
        $airlines = Airline::pluck('id', 'code');

        if ($airports->isEmpty() || $airlines->isEmpty()) {
            return;
        }

        // [nomor, maskapai, asal, tujuan, status, jam_berangkat_offset, jam_tiba_offset]
        $routes = [
            ['GA-512', 'GA', 'CGK', 'DPS', Flight::STATUS_DEPARTED, -90, 120],
            ['JT-771', 'JT', 'CGK', 'SUB', Flight::STATUS_DEPARTED, -45, 180],
            ['QG-118', 'QG', 'KNO', 'CGK', Flight::STATUS_BOARDING, -15, 150],
            ['ID-6620', 'ID', 'UPG', 'DJJ', Flight::STATUS_DEPARTED, -120, 240],
            ['QZ-288', 'QZ', 'CGK', 'YIA', Flight::STATUS_SCHEDULED, 45, 180],
            ['IU-903', 'IU', 'DPS', 'AMQ', Flight::STATUS_SCHEDULED, 90, 210],
        ];

        foreach ($routes as [$flightNo, $airlineCode, $originCode, $destCode, $status, $depOffset, $arrOffset]) {
            if (! isset($airports[$originCode], $airports[$destCode], $airlines[$airlineCode])) {
                continue;
            }

            $origin = Airport::find($airports[$originCode]);
            $destination = Airport::find($airports[$destCode]);

            // Jam disimpan sebagai jam dinding lokal band's asal / tujuan.
            $departure = Carbon::now($origin->zone())->addMinutes($depOffset);
            $arrival = Carbon::now($destination->zone())->addMinutes($arrOffset);

            $flight = Flight::updateOrCreate(
                ['flight_number' => $flightNo],
                [
                    'airline_id' => $airlines[$airlineCode],
                    'origin_airport_id' => $airports[$originCode],
                    'destination_airport_id' => $airports[$destCode],
                    'departure_time' => $departure,
                    'arrival_time' => $arrival,
                    'price' => 1_250_000,
                    'total_seats' => 24,
                    'status' => $status,
                ]
            );

            $this->ensureSeats($flight);
        }
    }

    /**
     * Generate kursi (maks 24, format 1A..4F) bila flight belum punya kursi.
     */
    private function ensureSeats(Flight $flight): void
    {
        if ($flight->seats()->exists()) {
            return;
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];
        $now = now();
        $seats = [];

        foreach (range(1, 4) as $row) {
            foreach ($columns as $column) {
                $seats[] = [
                    'flight_id' => $flight->id,
                    'seat_number' => $row.$column,
                    'seat_class' => 'economy',
                    'status' => FlightSeat::STATUS_AVAILABLE,
                    'locked_until' => null,
                    'locked_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        FlightSeat::insert($seats);
    }
}
