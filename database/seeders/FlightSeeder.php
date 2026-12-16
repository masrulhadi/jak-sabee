<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $airports = Airport::pluck('id', 'code');
        $airlines = Airline::pluck('id', 'code');

        // [no, maskapai, asal, tujuan, offset hari, jam berangkat, jam tiba, harga]
        //
        // Catatan: `flights.flight_number` unik, jadi satu nomor hanya boleh
        // memiliki satu baris. Seeder ini memperbarui tanggal baris yang sudah
        // ada agar data demo tidak kedaluwarsa saat dijalankan ulang.
        // Jangan jalankan seeder ini di database produksi.
        $routes = [
            // Rute Aceh & Sumatera
            ['GA-143', 'GA', 'BTJ', 'CGK', 1, '08:30', '11:20', 1850000],
            ['ID-6891', 'ID', 'BTJ', 'CGK', 1, '14:15', '17:05', 1490000],
            ['IU-901', 'IU', 'BTJ', 'KNO', 1, '09:45', '10:50', 680000],
            ['JT-305', 'JT', 'BTJ', 'KNO', 2, '15:30', '16:35', 720000],
            ['GA-142', 'GA', 'CGK', 'BTJ', 2, '07:45', '10:35', 1820000],
            ['QG-914', 'QG', 'KNO', 'CGK', 1, '11:00', '13:25', 1290000],
            ['IU-842', 'IU', 'PDG', 'CGK', 1, '13:10', '15:00', 1050000],
            ['JT-351', 'JT', 'PLM', 'CGK', 1, '16:00', '17:15', 790000],

            // Rute Jawa, Bali & Nusa Tenggara
            ['QG-810', 'QG', 'CGK', 'DPS', 1, '09:00', '11:50', 1150000],
            ['QZ-752', 'QZ', 'CGK', 'DPS', 1, '18:20', '21:10', 980000],
            ['GA-204', 'GA', 'CGK', 'YIA', 1, '10:15', '11:30', 920000],
            ['IU-712', 'IU', 'CGK', 'SUB', 1, '13:00', '14:35', 890000],
            ['ID-6540', 'ID', 'SUB', 'LBJ', 2, '08:00', '09:45', 1340000],

            // Rute Kalimantan, Sulawesi & Papua
            ['GA-562', 'GA', 'CGK', 'BPN', 1, '11:30', '14:45', 1580000],
            ['JT-790', 'JT', 'UPG', 'DJJ', 2, '06:30', '10:45', 2250000],

            // Rute Maluku & Sulawesi Tenggara (demo)
            ['IU-1205', 'IU', 'AMQ', 'BUW', 1, '10:10', '11:05', 950000],
            ['JT-982', 'JT', 'BUW', 'UPG', 1, '13:20', '14:15', 620000],
            ['ID-7790', 'ID', 'AMQ', 'CGK', 1, '07:30', '09:00', 1750000],
            ['GA-648', 'GA', 'CGK', 'AMQ', 2, '13:00', '18:30', 1790000],
        ];

        foreach ($routes as [$flightNo, $airlineCode, $originCode, $destCode, $dayOffset, $depTime, $arrTime, $price]) {
            // Lewati bila bandara/maskapai tidak tersedia
            if (! isset($airports[$originCode], $airports[$destCode], $airlines[$airlineCode])) {
                continue;
            }

            [$depHour, $depMin] = explode(':', $depTime);
            [$arrHour, $arrMin] = explode(':', $arrTime);

            $departure = now()->startOfDay()->addDays($dayOffset)->setTime((int) $depHour, (int) $depMin);
            $arrival = $departure->copy()->setTime((int) $arrHour, (int) $arrMin);

            // Penerbangan malam yang tiba keesokan hari.
            if ($arrival->lessThanOrEqualTo($departure)) {
                $arrival->addDay();
            }

            $flight = Flight::updateOrCreate(
                ['flight_number' => $flightNo],
                [
                    'airline_id' => $airlines[$airlineCode],
                    'origin_airport_id' => $airports[$originCode],
                    'destination_airport_id' => $airports[$destCode],
                    'departure_time' => $departure,
                    'arrival_time' => $arrival,
                    'price' => $price,
                    'total_seats' => 60,
                    'status' => Flight::STATUS_SCHEDULED,
                ]
            );

            $this->ensureSeats($flight);
        }
    }

    /**
     * Generate 60 kursi (10 baris x 6 kolom) bila flight belum punya kursi.
     */
    private function ensureSeats(Flight $flight): void
    {
        if ($flight->seats()->exists()) {
            return;
        }

        $now = now();
        $seats = [];

        for ($row = 1; $row <= 10; $row++) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
                $seats[] = [
                    'flight_id' => $flight->id,
                    'seat_number' => $row.$col,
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
