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

        // [nomor penerbangan, maskapai, asal, tujuan, offset hari, jam berangkat, jam tiba, harga]
        //
        // Catatan: `flights.flight_number` unik, jadi satu nomor hanya boleh
        // memiliki satu baris. Seeder ini memperbarui tanggal baris yang sudah
        // ada agar jadwal contoh tidak kedaluwarsa saat dijalankan ulang.
        // Jangan jalankan seeder ini di database produksi.
        //
        // Jam berangkat/tiba adalah waktu dinding lokal bandara masing-masing,
        // sehingga rute lintas zona (WIB/WITA/WIT) tetap tampil seperti jadwal
        // maskapai sungguhan.
        $routes = [
            // -----------------------------------------------------------------
            // Sumatera & Kepulauan Riau
            // -----------------------------------------------------------------
            ['GA-143', 'GA', 'BTJ', 'CGK', 1, '08:30', '11:20', 1850000],
            ['ID-6891', 'ID', 'BTJ', 'CGK', 1, '14:15', '17:05', 1490000],
            ['ID-6482', 'ID', 'CGK', 'BTJ', 1, '16:40', '19:30', 1720000],
            ['GA-142', 'GA', 'CGK', 'BTJ', 2, '07:45', '10:35', 1820000],
            ['IU-901', 'IU', 'BTJ', 'KNO', 1, '09:45', '10:50', 680000],
            ['JT-305', 'JT', 'BTJ', 'KNO', 2, '15:30', '16:35', 720000],
            ['IU-868', 'IU', 'KNO', 'BTJ', 2, '17:10', '18:15', 700000],
            ['GA-186', 'GA', 'CGK', 'KNO', 1, '06:30', '09:05', 1710000],
            ['QG-914', 'QG', 'KNO', 'CGK', 1, '11:00', '13:25', 1290000],
            ['JT-318', 'JT', 'KNO', 'PDG', 1, '08:15', '09:40', 690000],
            ['ID-6501', 'ID', 'CGK', 'PDG', 1, '07:10', '09:00', 980000],
            ['IU-842', 'IU', 'PDG', 'CGK', 1, '13:10', '15:00', 1050000],
            ['QG-762', 'QG', 'CGK', 'PLM', 1, '08:20', '09:35', 850000],
            ['JT-351', 'JT', 'PLM', 'CGK', 1, '16:00', '17:15', 790000],
            ['JT-292', 'JT', 'CGK', 'PKU', 1, '09:35', '11:20', 1120000],
            ['IU-823', 'IU', 'PKU', 'CGK', 1, '12:10', '13:55', 990000],
            ['QZ-722', 'QZ', 'CGK', 'BTH', 1, '10:05', '11:50', 1030000],
            ['QG-944', 'QG', 'BTH', 'CGK', 2, '13:15', '15:00', 970000],
            ['ID-6520', 'ID', 'CGK', 'TNJ', 1, '10:30', '12:05', 860000],
            ['QG-962', 'QG', 'TNJ', 'CGK', 2, '08:00', '09:35', 890000],
            ['ID-6603', 'ID', 'KNO', 'BTH', 1, '10:20', '11:45', 980000],
            ['ID-6207', 'ID', 'CGK', 'DJB', 1, '11:40', '12:50', 880000],
            ['JT-312', 'JT', 'CGK', 'TKG', 1, '14:20', '15:10', 640000],
            ['QG-748', 'QG', 'CGK', 'PGK', 1, '12:00', '13:05', 720000],
            ['IU-810', 'IU', 'CGK', 'BKS', 1, '09:10', '10:25', 750000],

            // -----------------------------------------------------------------
            // Jawa, Bali & Nusa Tenggara
            // -----------------------------------------------------------------
            ['QG-810', 'QG', 'CGK', 'DPS', 1, '09:00', '11:50', 1150000],
            ['QZ-752', 'QZ', 'CGK', 'DPS', 1, '18:20', '21:10', 980000],
            ['GA-410', 'GA', 'DPS', 'CGK', 1, '16:40', '17:30', 1190000],
            ['GA-204', 'GA', 'CGK', 'YIA', 1, '10:15', '11:30', 920000],
            ['QG-812', 'QG', 'CGK', 'YIA', 1, '15:10', '16:25', 880000],
            ['GA-216', 'GA', 'YIA', 'CGK', 2, '12:30', '13:45', 900000],
            ['GA-222', 'GA', 'CGK', 'SOC', 1, '08:05', '09:20', 860000],
            ['ID-6360', 'ID', 'CGK', 'SRG', 1, '09:25', '10:35', 780000],
            ['IU-712', 'IU', 'CGK', 'SUB', 1, '13:00', '14:35', 890000],
            ['IU-752', 'IU', 'CGK', 'SUB', 1, '18:05', '19:40', 840000],
            ['QG-726', 'QG', 'SUB', 'CGK', 1, '16:10', '17:45', 880000],
            ['ID-6350', 'ID', 'CGK', 'MLG', 1, '07:20', '08:55', 810000],
            ['JT-806', 'JT', 'SUB', 'DPS', 1, '07:00', '09:00', 850000],
            ['QZ-758', 'QZ', 'DPS', 'SUB', 2, '16:20', '16:25', 820000],
            ['QG-878', 'QG', 'YIA', 'DPS', 1, '08:00', '10:25', 930000],
            ['ID-6388', 'ID', 'DPS', 'YIA', 2, '10:00', '10:25', 950000],
            ['IU-768', 'IU', 'CGK', 'LOP', 1, '10:30', '13:20', 1250000],
            ['QG-822', 'QG', 'DPS', 'LOP', 1, '08:45', '09:35', 760000],
            ['JT-884', 'JT', 'LOP', 'DPS', 2, '16:00', '16:50', 740000],
            ['QZ-744', 'QZ', 'DPS', 'LBJ', 1, '07:30', '08:45', 890000],
            ['IU-792', 'IU', 'LBJ', 'DPS', 1, '15:40', '16:55', 870000],
            ['ID-6540', 'ID', 'SUB', 'LBJ', 2, '08:00', '10:30', 1340000],
            ['GA-452', 'GA', 'CGK', 'LBJ', 1, '07:30', '10:50', 1650000],
            ['ID-6450', 'ID', 'LBJ', 'CGK', 2, '12:00', '13:20', 1580000],
            ['QG-850', 'QG', 'LBJ', 'KOE', 2, '09:30', '10:40', 780000],
            ['GA-702', 'GA', 'CGK', 'KOE', 1, '08:00', '12:15', 1890000],
            ['ID-6740', 'ID', 'KOE', 'CGK', 2, '13:15', '15:30', 1830000],

            // -----------------------------------------------------------------
            // Kalimantan
            // -----------------------------------------------------------------
            ['GA-562', 'GA', 'CGK', 'BPN', 1, '11:30', '14:45', 1580000],
            ['QZ-780', 'QZ', 'BPN', 'CGK', 1, '07:15', '08:25', 1520000],
            ['ID-6281', 'ID', 'CGK', 'BDJ', 1, '06:45', '09:45', 1420000],
            ['JT-326', 'JT', 'BDJ', 'CGK', 2, '11:20', '12:25', 1380000],
            ['QG-786', 'QG', 'CGK', 'PNK', 1, '09:40', '11:10', 1150000],
            ['IU-846', 'IU', 'PNK', 'CGK', 1, '13:20', '14:50', 1090000],
            ['JT-338', 'JT', 'CGK', 'PKY', 1, '11:05', '12:40', 1240000],
            ['QG-836', 'QG', 'BPN', 'UPG', 1, '09:15', '10:20', 980000],
            ['JT-548', 'JT', 'BPN', 'TRK', 1, '13:10', '14:35', 1190000],
            ['IU-732', 'IU', 'BDJ', 'BPN', 1, '08:00', '08:55', 760000],
            ['ID-6690', 'ID', 'UPG', 'BDJ', 2, '15:20', '16:05', 820000],
            ['IU-724', 'IU', 'PNK', 'BTH', 2, '09:30', '11:00', 940000],
            ['QG-892', 'QG', 'BTH', 'PNK', 1, '08:00', '09:30', 920000],

            // -----------------------------------------------------------------
            // Sulawesi
            // -----------------------------------------------------------------
            ['GA-612', 'GA', 'CGK', 'UPG', 1, '07:00', '10:15', 1610000],
            ['QZ-796', 'QZ', 'UPG', 'CGK', 1, '14:30', '15:45', 1540000],
            ['GA-586', 'GA', 'CGK', 'MDC', 1, '08:30', '12:55', 2150000],
            ['ID-6270', 'ID', 'MDC', 'CGK', 2, '14:10', '16:30', 1980000],
            ['JT-772', 'JT', 'UPG', 'MDC', 1, '07:45', '09:20', 1120000],
            ['IU-756', 'IU', 'UPG', 'KDI', 1, '10:40', '11:35', 720000],
            ['JT-368', 'JT', 'KDI', 'UPG', 2, '15:10', '16:05', 700000],
            ['ID-6731', 'ID', 'UPG', 'PLW', 1, '08:20', '09:20', 810000],
            ['GA-622', 'GA', 'UPG', 'KOE', 1, '10:00', '11:45', 1050000],
            ['JT-882', 'JT', 'SUB', 'UPG', 1, '09:00', '11:20', 1150000],
            ['IU-784', 'IU', 'UPG', 'SUB', 2, '13:30', '13:50', 1120000],
            ['JT-790', 'JT', 'UPG', 'DJJ', 2, '06:30', '10:45', 2250000],
            ['IU-740', 'IU', 'DJJ', 'UPG', 1, '11:30', '13:05', 2190000],

            // -----------------------------------------------------------------
            // Maluku & Papua
            // -----------------------------------------------------------------
            ['GA-648', 'GA', 'CGK', 'AMQ', 2, '13:00', '18:30', 1790000],
            ['ID-7790', 'ID', 'AMQ', 'CGK', 1, '07:30', '09:00', 1750000],
            ['IU-1205', 'IU', 'AMQ', 'BUW', 1, '10:10', '11:05', 950000],
            ['JT-982', 'JT', 'BUW', 'UPG', 1, '13:20', '14:15', 620000],
            ['IU-760', 'IU', 'AMQ', 'TTE', 1, '07:00', '08:10', 890000],
            ['JT-388', 'JT', 'TTE', 'AMQ', 2, '09:00', '10:10', 870000],
            ['GA-668', 'GA', 'AMQ', 'SOQ', 1, '11:00', '12:20', 1280000],
            ['ID-6770', 'ID', 'SOQ', 'AMQ', 2, '14:00', '15:20', 1250000],
            ['GA-682', 'GA', 'CGK', 'SOQ', 1, '06:00', '11:40', 2580000],
            ['ID-6760', 'ID', 'SOQ', 'CGK', 2, '12:30', '14:00', 2460000],
            ['GA-654', 'GA', 'CGK', 'DJJ', 1, '07:00', '13:30', 2890000],
            ['ID-6780', 'ID', 'DJJ', 'CGK', 2, '14:30', '17:00', 2760000],
            ['GA-676', 'GA', 'CGK', 'TTE', 1, '06:30', '12:15', 2240000],
            ['ID-6790', 'ID', 'TTE', 'CGK', 2, '13:30', '15:15', 2170000],
            ['QG-864', 'QG', 'TTE', 'SOQ', 1, '10:30', '11:20', 940000],
            ['IU-816', 'IU', 'SOQ', 'TTE', 2, '13:00', '13:50', 920000],
            ['JT-786', 'JT', 'TIM', 'DJJ', 1, '08:00', '09:05', 780000],
            ['IU-870', 'IU', 'DJJ', 'WMX', 1, '10:00', '10:50', 690000],
            ['JT-396', 'JT', 'WMX', 'DJJ', 2, '08:00', '08:50', 670000],
            ['QG-842', 'QG', 'SOQ', 'MKW', 1, '09:00', '09:50', 760000],
            ['IU-830', 'IU', 'MKW', 'SOQ', 2, '11:00', '11:50', 740000],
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
