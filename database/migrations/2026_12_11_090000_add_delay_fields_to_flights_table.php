<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fase 1: siklus status penerbangan + delay.
     *
     * - departure_time / arrival_time tetap menjadi JADWAL ASLI (tidak ditimpa).
     * - etd / eta menyimpan perkiraan terbaru bila terjadi delay.
     * - delay_code menyimpan kode alasan IATA (41, 71, 89, 96).
     *
     * Semua kolom nullable sehingga data lama tetap valid tanpa backfill.
     */
    public function up(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dateTime('etd')->nullable()->after('arrival_time');
            $table->dateTime('eta')->nullable()->after('etd');
            $table->unsignedSmallInteger('delay_code')->nullable()->after('eta');
        });
    }

    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn(['etd', 'eta', 'delay_code']);
        });
    }
};
