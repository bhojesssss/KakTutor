<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['Calculus I', 'calculator', 'Limit, turunan, dan integral dasar beserta penerapannya.'],
            ['Linear Algebra', 'infinity', 'Matriks, determinan, ruang vektor, dan transformasi linear.'],
            ['Discrete Mathematics', 'diagram-3', 'Logika, himpunan, relasi, graf, dan kombinatorika.'],
            ['Statistics & Probability', 'bar-chart-line', 'Statistika deskriptif, peluang, distribusi, dan uji hipotesis.'],
            ['Algorithm & Programming', 'code-slash', 'Dasar pemrograman: percabangan, perulangan, fungsi, dan array.'],
            ['Data Structures', 'braces', 'Linked list, stack, queue, tree, dan graph beserta implementasinya.'],
            ['Object Oriented Programming', 'boxes', 'Class, object, inheritance, polymorphism, dan desain OOP.'],
            ['Database Systems', 'database', 'ERD, normalisasi, dan query SQL dari dasar sampai join.'],
            ['Web Programming', 'globe2', 'HTML, CSS, JavaScript, sampai framework Laravel.'],
            ['Computer Networks', 'hdd-network', 'Model OSI/TCP-IP, subnetting, routing, dan konfigurasi jaringan.'],
            // Contoh mata kuliah nonaktif (tidak tampil ke murid)
            ['Physics I', 'cpu', 'Kinematika, dinamika, dan energi.', false],
        ];

        foreach ($subjects as $row) {
            Subject::create([
                'name' => $row[0],
                'icon' => $row[1],
                'description' => $row[2],
                'is_active' => $row[3] ?? true,
            ]);
        }
    }
}
