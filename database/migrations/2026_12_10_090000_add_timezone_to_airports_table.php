<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Zona waktu bandara. Indonesia terbagi 3 zona:
     *   WIB (Asia/Jakarta)  = UTC+7  → Sumatera, Jawa, Kalimantan Barat & Tengah
     *   WITA (Asia/Makassar) = UTC+8 → Bali, NTB, NTT, Kalimantan Sel./Tim./Utara, Sulawesi, Gorontalo
     *   WIT (Asia/Jayapura)  = UTC+9 → Maluku, Maluku Utara, seluruh Papua
     *
     * Nilainya dipakai untuk menghitung durasi penerbangan lintas zona yang benar.
     */
    public function up(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->string('timezone', 32)->default('Asia/Jakarta')->after('province');
        });
    }

    public function down(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->dropColumn('timezone');
        });
    }
};
