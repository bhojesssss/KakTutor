<?php

namespace Database\Seeders;

use App\Models\TutorProfile;
use Illuminate\Database\Seeder;

/**
 * Slot jadwal kosong untuk 14 hari ke depan bagi setiap tutor yang sudah terverifikasi.
 */
class ScheduleSeeder extends Seeder
{
    /** Jam favorit tiap tutor (berdasarkan urutan id). */
    private const TIMES = [
        ['13:00', '16:00'],
        ['10:00', '15:00'],
        ['09:00', '19:00'],
        ['14:00', '16:00'],
        ['10:00', '18:30'],
    ];

    public function run(): void
    {
        TutorProfile::approved()->orderBy('id')->get()->each(function (TutorProfile $tutor, int $index) {
            $times = self::TIMES[$index % count(self::TIMES)];

            for ($day = 1; $day <= 14; $day++) {
                $date = today()->addDays($day);

                // Variasi: tidak semua hari ada slot, dan hari Minggu libur.
                if ($date->isSunday() || ($day + $index) % 3 === 0) {
                    continue;
                }

                foreach ($times as $time) {
                    $start = $date->copy()->setTimeFromTimeString($time);

                    $tutor->schedules()->create([
                        'date' => $date->toDateString(),
                        'start_time' => $start->format('H:i:s'),
                        'end_time' => $start->copy()->addMinutes($tutor->session_duration)->format('H:i:s'),
                    ]);
                }
            }
        });
    }
}
