<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data demo.
     * Daftar akun demo ada di UserSeeder.
     */
    public function run(): void
    {
        $this->call([
            SubjectSeeder::class,
            UserSeeder::class,
            ScheduleSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
