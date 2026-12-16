<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 12)->unique(); // Kode PNR 6-8 karakter
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('flight_id')->constrained('flights')->restrictOnDelete();
            $table->unsignedInteger('total_passengers');
            $table->unsignedBigInteger('total_price');
            $table->string('status')->default('pending'); // pending | paid | expired | cancelled
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
