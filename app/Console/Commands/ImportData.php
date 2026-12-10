<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Impor data dari berkas JSON hasil `app:export-data`.
 * Menjaga ID asli agar relasi antar tabel tetap benar.
 */
class ImportData extends Command
{
    protected $signature = 'app:import-data {file : Path berkas JSON sumber} {--force : Timpa tabel tujuan yang sudah berisi data}';

    protected $description = 'Impor semua tabel aplikasi dari berkas JSON';

    public function handle(): int
    {
        $file = $this->argument('file');

        if (! is_file($file)) {
            $this->error("Berkas tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        $data = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);

        // Periksa hak cipta data: semua tabel harus kosong kecuali --force.
        if (! $this->option('force')) {
            foreach (ExportData::TABLES as $table) {
                $existing = DB::table($table)->count();
                if ($existing > 0) {
                    $this->error("Tabel '{$table}' sudah berisi {$existing} baris. Jalankan dengan --force untuk menimpa.");

                    return self::FAILURE;
                }
            }
        }

        // MySQL menolak TRUNCATE pada tabel yang direferensikan FK, jadi
        // kosongkan dengan DELETE dan matikan pemeriksaan FK sementara.
        $isMysql = DB::getDriverName() === 'mysql';
        if ($isMysql) {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        }

        try {
            DB::transaction(function () use ($data) {
                // Urutan terbalik: anak dulu, induk belakangan.
                foreach (array_reverse(ExportData::TABLES) as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->delete();
                    }
                }

                foreach (ExportData::TABLES as $table) {
                    if (! array_key_exists($table, $data)) {
                        $this->warn("Lewati '{$table}': tidak ada di berkas.");
                        continue;
                    }

                    if (! Schema::hasTable($table)) {
                        $this->warn("Lewati '{$table}': tabel tidak ada di database tujuan.");
                        continue;
                    }

                    $rows = $data[$table];

                    foreach (array_chunk($rows, 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }

                    $this->line(str_pad($table, 15) . ' : ' . count($rows) . ' baris');
                }
            });
        } finally {
            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            }
        }

        // Sinkronkan auto-increment MySQL agar ID baru tidak bentrok.
        if (DB::getDriverName() === 'mysql') {
            foreach (ExportData::TABLES as $table) {
                if (! Schema::hasTable($table) || ! in_array('id', $data[$table][0] ?? [], true)) {
                    continue;
                }
                $max = (int) DB::table($table)->max('id');
                if ($max > 0) {
                    DB::statement("ALTER TABLE `{$table}` AUTO_INCREMENT = " . ($max + 1));
                }
            }
            $this->line('Auto-increment disinkronkan.');
        }

        $this->info('Impor selesai ke ' . DB::getDriverName() . '.');

        return self::SUCCESS;
    }
}
