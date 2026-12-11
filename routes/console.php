<?php

use App\Models\Booking;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('bookings:expire', function () {
    $count = Booking::expireOverdue();
    $this->info("{$count} booking dibatalkan karena lewat batas pembayaran.");
})->purpose('Batalkan booking yang tidak dibayar sampai batas waktu dan lepas slotnya');

// Jalankan dengan: php artisan schedule:work (lokal) atau cron schedule:run (server).
Schedule::command('bookings:expire')->everyMinute();
