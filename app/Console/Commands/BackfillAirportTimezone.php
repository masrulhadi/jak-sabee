<?php

namespace App\Console\Commands;

use App\Models\Airport;
use Illuminate\Console\Command;

class BackfillAirportTimezone extends Command
{
    protected $signature = 'airports:backfill-timezone {--dry-run : Tampilkan saja tanpa menulis ke DB}';

    protected $description = 'Isi kolom timezone bandara berdasarkan provinsinya (WIB/WITA/WIT)';

    /** Provinsi yang memakai WITA (Asia/Makassar). */
    private const WITA = [
        'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat',
        'Sulawesi Selatan', 'Sulawesi Tenggara',
    ];

    /** Provinsi yang memakai WIT (Asia/Jayapura). */
    private const WIT = [
        'Maluku', 'Maluku Utara',
        'Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Tengah',
        'Papua Pegunungan', 'Papua Selatan',
    ];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $updated = 0;
        $counts = ['Asia/Jakarta' => 0, 'Asia/Makassar' => 0, 'Asia/Jayapura' => 0];

        Airport::query()->chunkById(200, function ($airports) use ($dry, &$updated, &$counts) {
            foreach ($airports as $airport) {
                $tz = $this->resolve($airport->province);
                $counts[$tz]++;

                if ($airport->timezone === $tz) {
                    continue;
                }

                if (! $dry) {
                    $airport->forceFill(['timezone' => $tz])->saveQuietly();
                }

                $updated++;
            }
        });

        $this->table(
            ['Zona', 'Jumlah Bandara', 'Offset'],
            [
                ['Asia/Jakarta (WIB)', $counts['Asia/Jakarta'], 'UTC+7'],
                ['Asia/Makassar (WITA)', $counts['Asia/Makassar'], 'UTC+8'],
                ['Asia/Jayapura (WIT)', $counts['Asia/Jayapura'], 'UTC+9'],
            ]
        );

        $this->info(($dry ? '[DRY RUN] ' : '') . "Selesai. {$updated} bandara diperbarui.");

        return self::SUCCESS;
    }

    private function resolve(?string $province): string
    {
        if (in_array($province, self::WIT, true)) {
            return 'Asia/Jayapura';
        }

        if (in_array($province, self::WITA, true)) {
            return 'Asia/Makassar';
        }

        return 'Asia/Jakarta';
    }
}
