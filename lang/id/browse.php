<?php

return [

    'title' => 'Cari Tutor',
    'subtitle' => 'Temukan kakak tingkat yang sudah menguasai mata kuliahmu.',

    'filters' => [
        'title' => 'Filter',
        'search' => 'Cari',
        'search_placeholder' => 'Nama tutor atau topik',
        'subject' => 'Mata kuliah',
        'all_subjects' => 'Semua mata kuliah',
        'mode' => 'Mode belajar',
        'any_mode' => 'Semua mode',
        'price' => 'Fee maksimal',
        'any_price' => 'Berapa saja',
        'price_option' => 'Sampai :price',
        'sort' => 'Urutkan',
        'apply' => 'Terapkan',
        'reset' => 'Reset filter',
        'show' => 'Tampilkan filter',
    ],

    'sorts' => [
        'recommended' => 'Rekomendasi',
        'rating' => 'Rating tertinggi',
        'price_asc' => 'Fee termurah',
        'price_desc' => 'Fee termahal',
        'newest' => 'Tutor terbaru',
    ],

    'results' => '{0} Tidak ada tutor|{1} 1 tutor|[2,*] :count tutor',
    'results_for' => 'untuk :subject',

    'card' => [
        'per_session' => '/ sesi',
        'reviews' => '{0} belum ada ulasan|{1} 1 ulasan|[2,*] :count ulasan',
        'new_tutor' => 'Tutor baru',
        'next_slot' => 'Slot terdekat :date',
        'no_slot' => 'Belum ada slot kosong',
        'open_slots' => '{1} 1 slot kosong|[2,*] :count slot kosong',
        'view' => 'Lihat profil',
        'more_subjects' => '+:count',
    ],

    'empty' => [
        'title' => 'Belum ada tutor yang cocok',
        'text' => 'Coba hapus beberapa filter atau cari mata kuliah lain.',
    ],

    'show' => [
        'back' => 'Daftar tutor',
        'about' => 'Tentang tutor',
        'subjects' => 'Mata kuliah yang diajar',
        'details' => 'Detail sesi',
        'price' => 'Fee per sesi',
        'duration' => 'Durasi sesi',
        'mode' => 'Mode belajar',
        'location' => 'Lokasi tatap muka',
        'reviews_title' => 'Ulasan murid',
        'all_reviews' => 'Lihat semua :count ulasan',
        'no_reviews' => 'Belum ada ulasan. Jadilah murid pertama yang belajar bareng :name!',
        'verified' => 'Terverifikasi',
        'completed_sessions' => '{0} Belum ada sesi selesai|{1} 1 booking selesai|[2,*] :count booking selesai',
    ],

    'booking' => [
        'title' => 'Booking sesi',
        'subject' => 'Mata kuliah',
        'mode' => 'Mode belajar',
        'slots' => 'Pilih slot jadwal',
        'slots_hint' => 'Centang satu atau beberapa slot. 1 slot = 1 sesi (:duration).',
        'no_slots_title' => 'Belum ada slot kosong',
        'no_slots_text' => 'Tutor ini belum membuka jadwal dalam :days hari ke depan. Cek lagi nanti atau cari tutor lain.',
        'notes' => 'Catatan untuk tutor',
        'notes_placeholder' => 'Contoh: Mau bahas latihan soal UTS bab integral.',
        'sessions' => 'Jumlah sesi',
        'price' => 'Fee per sesi',
        'total' => 'Total',
        'submit' => 'Booking Sekarang',
        'submit_count' => 'Booking :count sesi',
        'pay_note' => 'Kamu punya waktu sampai 24 jam untuk membayar setelah booking.',
        'guest_title' => 'Masuk untuk booking',
        'guest_text' => 'Kamu perlu akun murid untuk booking sesi dengan tutor ini.',
        'guest_login' => 'Masuk',
        'guest_register' => 'Daftar sebagai murid',
        'wrong_role' => 'Booking hanya bisa dilakukan dengan akun murid.',
        'location_note' => 'Lokasi tatap muka: :location',
        'selected' => '{0} Belum ada slot dipilih|{1} 1 slot dipilih|[2,*] :count slot dipilih',
    ],

];
