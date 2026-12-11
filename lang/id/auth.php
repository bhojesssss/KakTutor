<?php

return [

    /*
    | Pesan bawaan Laravel
    */
    'failed' => 'Email atau kata sandi salah.',
    'password' => 'Kata sandi salah.',
    'throttle' => 'Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.',

    /*
    | Halaman masuk
    */
    'login' => [
        'title' => 'Masuk',
        'heading' => 'Selamat datang kembali',
        'subheading' => 'Masuk untuk lanjut belajar atau mengajar.',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'remember' => 'Ingat saya',
        'submit' => 'Masuk',
        'no_account' => 'Belum punya akun?',
        'register_link' => 'Daftar sekarang',
        'success' => 'Selamat datang kembali, :name!',
    ],

    /*
    | Halaman daftar
    */
    'register' => [
        'title' => 'Daftar',
        'heading' => 'Buat akun KakTutor',
        'subheading' => 'Gratis. Pilih dulu kamu mau belajar atau mengajar.',
        'role_label' => 'Saya ingin',
        'role_student' => 'Belajar',
        'role_student_desc' => 'Cari tutor dan booking sesi belajar.',
        'role_tutor' => 'Jadi tutor',
        'role_tutor_desc' => 'Ajarkan mata kuliah yang kamu kuasai.',
        'name' => 'Nama lengkap',
        'email' => 'Email',
        'phone' => 'Nomor HP',
        'phone_hint' => 'Wajib untuk tutor, opsional untuk murid. Dipakai untuk koordinasi sesi.',
        'password' => 'Kata sandi',
        'password_hint' => 'Minimal 8 karakter, berisi huruf dan angka.',
        'password_confirmation' => 'Ulangi kata sandi',
        'submit' => 'Buat Akun',
        'have_account' => 'Sudah punya akun?',
        'login_link' => 'Masuk di sini',
        'success_student' => 'Akun berhasil dibuat. Selamat datang, :name!',
        'success_tutor' => 'Akun tutor berhasil dibuat. Langkah berikutnya: lengkapi profil tutormu.',
        'side_title' => 'Satu tempat untuk belajar bareng kakak tingkat.',
        'side_points' => [
            'Fee dan jadwal kosong tutor terlihat dari awal.',
            'Booking beberapa sesi sekaligus.',
            'Pembayaran diverifikasi admin, jadi lebih aman.',
        ],
    ],

    'logout' => [
        'success' => 'Kamu sudah keluar. Sampai jumpa lagi!',
    ],

];
