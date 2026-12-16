<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('flight_seat_id')->constrained('flight_seats')->restrictOnDelete();
            $table->string('title', 10); // Tuan | Nyonya | Nona
            $table->string('full_name');
            $table->string('nik', 20);
            $table->string('seat_number', 5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};
