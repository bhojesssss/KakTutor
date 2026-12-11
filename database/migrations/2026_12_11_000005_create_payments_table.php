<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pembayaran booking (upload bukti, diverifikasi admin).
 * Satu booking bisa punya beberapa percobaan bayar kalau bukti sebelumnya ditolak.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->enum('method', ['bank_transfer', 'ewallet']);
            $table->string('sender_name', 100);
            $table->string('proof_path'); // disimpan di disk privat, bukan folder public
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->string('admin_note')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
