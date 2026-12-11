<?php

return [

    'title' => 'Mata Kuliah',
    'subtitle' => 'Kelola daftar mata kuliah yang bisa diajarkan tutor.',
    'create' => 'Tambah Mata Kuliah',
    'create_title' => 'Tambah mata kuliah',
    'create_subtitle' => 'Mata kuliah baru langsung bisa dipilih tutor saat mengisi profil.',
    'edit_title' => 'Ubah mata kuliah',
    'search_placeholder' => 'Cari nama atau deskripsi',
    'status_all' => 'Semua status',
    'tutors_count' => '{0} Belum ada tutor|{1} 1 tutor|[2,*] :count tutor',

    'table' => [
        'subject' => 'Mata kuliah',
        'description' => 'Deskripsi',
        'tutors' => 'Tutor',
        'bookings' => 'Booking',
    ],

    'fields' => [
        'name' => 'Nama mata kuliah',
        'name_hint' => 'Contoh: Calculus I. Slug URL dibuat otomatis dari nama.',
        'description' => 'Deskripsi',
        'description_hint' => 'Ringkasan materi, maksimal 500 karakter.',
        'icon' => 'Ikon',
        'is_active' => 'Aktif',
        'is_active_hint' => 'Mata kuliah nonaktif tidak bisa dipilih tutor dan tidak tampil ke murid.',
    ],

    'empty' => [
        'title' => 'Belum ada mata kuliah',
        'text' => 'Tambahkan mata kuliah pertama supaya tutor bisa memilih apa yang mereka ajarkan.',
    ],
    'empty_filtered' => [
        'title' => 'Tidak ada mata kuliah yang cocok',
        'text' => 'Coba kata kunci lain atau reset filter.',
    ],

    'delete' => [
        'title' => 'Hapus mata kuliah?',
        'message' => '":name" akan dihapus permanen dan dilepas dari semua tutor yang mengajarkannya.',
        'locked' => 'Sudah dipakai di booking, jadi tidak bisa dihapus. Nonaktifkan saja.',
    ],

    'flash' => [
        'created' => 'Mata kuliah ":name" berhasil ditambahkan.',
        'updated' => 'Mata kuliah ":name" berhasil diperbarui.',
        'deleted' => 'Mata kuliah ":name" berhasil dihapus.',
        'in_use' => 'Mata kuliah ":name" tidak bisa dihapus karena sudah dipakai di booking. Nonaktifkan saja.',
    ],

];
