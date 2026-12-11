<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Profil tutor (1 user tutor = 1 profil) + mata kuliah yang diajarkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('headline', 150);
            $table->text('bio');
            $table->string('education', 150);
            $table->unsignedInteger('price_per_session');            // dalam Rupiah
            $table->unsignedSmallInteger('session_duration')->default(60); // menit: 60 / 90 / 120
            $table->enum('teaching_mode', ['online', 'offline', 'both'])->default('online');
            $table->string('location', 150)->nullable();             // untuk sesi tatap muka
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subject_tutor_profile', function (Blueprint $table) {
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->primary(['subject_id', 'tutor_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_tutor_profile');
        Schema::dropIfExists('tutor_profiles');
    }
};
