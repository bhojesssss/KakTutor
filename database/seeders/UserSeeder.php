<?php

namespace Database\Seeders;

use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun demo (semua kata sandinya: password)
 *   admin@kaktutor.test       -> Admin
 *   tutor@kaktutor.test       -> Tutor terverifikasi (Rani Aulia)
 *   tutor.baru@kaktutor.test  -> Tutor yang belum mengisi profil
 *   yoga@kaktutor.test        -> Tutor yang menunggu verifikasi admin
 *   bayu@kaktutor.test        -> Tutor yang profilnya ditolak admin
 *   murid@kaktutor.test       -> Murid (Budi Santoso)
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::factory()->admin()->create([
            'name' => 'Admin KakTutor',
            'email' => 'admin@kaktutor.test',
        ]);

        // Murid
        User::factory()->student()->create([
            'name' => 'Budi Santoso',
            'email' => 'murid@kaktutor.test',
        ]);
        User::factory()->student()->count(9)->create();

        // Tutor + profilnya
        foreach ($this->tutors() as $data) {
            $user = User::factory()->tutor()->create([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $profile = $user->tutorProfile()->create([
                'headline' => $data['headline'],
                'bio' => $data['bio'],
                'education' => $data['education'],
                'price_per_session' => $data['price'],
                'session_duration' => $data['duration'],
                'teaching_mode' => $data['mode'],
                'location' => $data['location'] ?? null,
                'status' => $data['status'],
                'rejection_reason' => $data['rejection_reason'] ?? null,
                'approved_at' => $data['status'] === TutorStatus::Approved ? now()->subMonths(2) : null,
            ]);

            $profile->subjects()->attach(Subject::whereIn('name', $data['subjects'])->pluck('id'));
        }

        // Tutor yang baru daftar dan belum mengisi profil
        User::factory()->tutor()->create([
            'name' => 'Andi Saputra',
            'email' => 'tutor.baru@kaktutor.test',
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function tutors(): array
    {
        return [
            [
                'name' => 'Rani Aulia',
                'email' => 'tutor@kaktutor.test',
                'headline' => 'Bikin kalkulus dan matematika diskrit terasa masuk akal',
                'education' => 'Teknik Informatika, angkatan 2022',
                'bio' => "Dapat nilai A di Calculus I, Linear Algebra, dan Discrete Mathematics. Sudah dua semester jadi tutor sebaya di himpunan.\n\nSaya biasanya mulai dari konsep pakai contoh sederhana, baru masuk ke soal ujian tahun lalu. Bawa soal yang bikin kamu bingung, kita bahas sampai kamu bisa mengerjakannya sendiri.",
                'price' => 75000,
                'duration' => 60,
                'mode' => TeachingMode::Online,
                'status' => TutorStatus::Approved,
                'subjects' => ['Calculus I', 'Linear Algebra', 'Discrete Mathematics'],
            ],
            [
                'name' => 'Fajar Nugroho',
                'email' => 'fajar@kaktutor.test',
                'headline' => 'Asisten lab basis data, siap bantu dari ERD sampai query',
                'education' => 'Sistem Informasi, angkatan 2021',
                'bio' => "Asisten praktikum Database Systems selama tiga semester dan pernah magang sebagai web developer.\n\nCocok untuk kamu yang mau latihan normalisasi, nulis query SQL, atau ngerjain tugas besar web pakai Laravel.",
                'price' => 90000,
                'duration' => 90,
                'mode' => TeachingMode::Both,
                'location' => 'Perpustakaan pusat, lantai 3',
                'status' => TutorStatus::Approved,
                'subjects' => ['Database Systems', 'Web Programming'],
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@kaktutor.test',
                'headline' => 'Belajar ngoding pelan-pelan sampai bisa sendiri',
                'education' => 'Teknik Informatika, angkatan 2022',
                'bio' => "Suka banget ngajarin dasar pemrograman. Kita akan banyak live coding dan debugging bareng supaya kamu paham alur programnya, bukan cuma hafal sintaks.\n\nBahasa: C, Python, dan Java.",
                'price' => 80000,
                'duration' => 60,
                'mode' => TeachingMode::Online,
                'status' => TutorStatus::Approved,
                'subjects' => ['Algorithm & Programming', 'Data Structures', 'Object Oriented Programming'],
            ],
            [
                'name' => 'Kevin Wijaya',
                'email' => 'kevin@kaktutor.test',
                'headline' => 'Statistika tanpa takut rumus',
                'education' => 'Statistika, angkatan 2021',
                'bio' => "Fokus ke pemahaman kapan pakai rumus yang mana. Ada latihan soal dan ringkasan materi di setiap sesi.\n\nLebih suka ketemu langsung supaya bisa coret-coret bareng di papan.",
                'price' => 65000,
                'duration' => 60,
                'mode' => TeachingMode::Offline,
                'location' => 'Ruang diskusi gedung B',
                'status' => TutorStatus::Approved,
                'subjects' => ['Statistics & Probability', 'Calculus I'],
            ],
            [
                'name' => 'Salsabila Rahman',
                'email' => 'salsa@kaktutor.test',
                'headline' => 'Jaringan komputer dan web dari dasar',
                'education' => 'Teknik Komputer, angkatan 2022',
                'bio' => "Pernah jadi asisten praktikum Computer Networks. Bisa bantu subnetting, konfigurasi router di Packet Tracer, sampai bikin website pertama kamu.",
                'price' => 70000,
                'duration' => 90,
                'mode' => TeachingMode::Both,
                'location' => 'Lab jaringan, gedung C',
                'status' => TutorStatus::Approved,
                'subjects' => ['Computer Networks', 'Web Programming'],
            ],
            [
                'name' => 'Yoga Prasetyo',
                'email' => 'yoga@kaktutor.test',
                'headline' => 'Aljabar linear step by step',
                'education' => 'Matematika, angkatan 2023',
                'bio' => 'Baru mulai jadi tutor. Dapat nilai A di Linear Algebra dan Discrete Mathematics.',
                'price' => 60000,
                'duration' => 60,
                'mode' => TeachingMode::Online,
                'status' => TutorStatus::Pending,
                'subjects' => ['Linear Algebra', 'Discrete Mathematics'],
            ],
            [
                'name' => 'Bayu Kurniawan',
                'email' => 'bayu@kaktutor.test',
                'headline' => 'Les statistik',
                'education' => 'Statistika, angkatan 2024',
                'bio' => 'Bisa ngajar statistik.',
                'price' => 250000,
                'duration' => 60,
                'mode' => TeachingMode::Online,
                'status' => TutorStatus::Rejected,
                'rejection_reason' => 'Bio terlalu singkat dan fee terlalu tinggi untuk tutor sebaya. Ceritakan pengalaman belajarmu di mata kuliah ini, lalu kirim ulang.',
                'subjects' => ['Statistics & Probability'],
            ],
        ];
    }
}
