<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Transaksi booking: murid memesan beberapa sesi dari satu tutor untuk satu mata kuliah.
 * Harga per sesi disalin saat booking, supaya perubahan fee tutor tidak mengubah booking lama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // contoh: BK-20261211-0001
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->enum('mode', ['online', 'offline'])->default('online');
            $table->unsignedTinyInteger('session_count');
            $table->unsignedInteger('price_per_session');
            $table->unsignedInteger('total_price');
            $table->enum('status', ['pending_payment', 'waiting_verification', 'confirmed', 'completed', 'cancelled'])
                ->default('pending_payment')->index();
            $table->text('notes')->nullable();              // topik yang ingin dipelajari
            $table->string('meeting_link')->nullable();     // diisi tutor (sesi online)
            $table->string('meeting_location')->nullable(); // diisi tutor (sesi tatap muka)
            $table->string('cancel_reason')->nullable();
            $table->timestamp('payment_due_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
