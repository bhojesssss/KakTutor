<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Slot jadwal tutor. 1 slot = 1 sesi.
 * booking_id NULL berarti slot masih kosong.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['tutor_profile_id', 'date', 'start_time']);
            $table->index(['date', 'booking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
