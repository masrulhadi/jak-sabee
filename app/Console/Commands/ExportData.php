<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Ekspor seluruh data aplikasi ke satu berkas JSON.
 * Dipakai untuk memindahkan data antar database (mis. PostgreSQL -> MySQL).
 */
class ExportData extends Command
{
    protected $signature = 'app:export-data {file : Path berkas JSON tujuan}';

    protected $description = 'Ekspor semua tabel aplikasi ke berkas JSON';

    /**
     * Urutan penting: tabel induk dulu, anak belakangan (untuk impor).
     */
    public const TABLES = [
        'users',
        'airports',
        'airlines',
        'flights',
        'flight_seats',
        'bookings',
        'passengers',
        'payments',
    ];

    public function handle(): int
    {
        $file = $this->argument('file');
        $out = [];
        $counts = [];

        foreach (self::TABLES as $table) {
            $rows = DB::table($table)->orderBy('id')->get();
            $out[$table] = $rows->map(fn ($r) => (array) $r)->all();
            $counts[$table] = count($out[$table]);
        }

        $dir = dirname($file);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        file_put_contents($file, json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info('Sumber DB : ' . config('database.default') . ' @ ' . config('database.connections.' . config('database.default') . '.host'));
        $this->info('Tujuan    : ' . $file);

        $this->table(['Tabel', 'Baris'], collect($counts)->map(fn ($n, $t) => [$t, $n])->values()->all());

        return self::SUCCESS;
    }
}
