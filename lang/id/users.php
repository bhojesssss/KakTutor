<?php

return [

    'title' => 'Pengguna',
    'subtitle' => 'Kelola akun admin, tutor, dan murid.',
    'create' => 'Tambah Pengguna',
    'create_title' => 'Tambah pengguna',
    'create_subtitle' => 'Akun baru bisa langsung dipakai untuk masuk.',
    'edit_title' => 'Ubah pengguna',
    'search_placeholder' => 'Cari nama, email, atau nomor HP',
    'roles_filter' => 'Filter peran',

    'table' => [
        'user' => 'Pengguna',
        'phone' => 'Nomor HP',
        'role' => 'Peran',
        'joined' => 'Bergabung',
    ],

    'fields' => [
        'name' => 'Nama lengkap',
        'email' => 'Email',
        'phone' => 'Nomor HP',
        'phone_hint' => 'Wajib untuk tutor.',
        'role' => 'Peran',
        'role_self_hint' => 'Kamu tidak bisa mengubah peran akunmu sendiri.',
        'password' => 'Kata sandi',
        'password_confirmation' => 'Ulangi kata sandi',
        'password_hint' => 'Minimal 8 karakter, berisi huruf dan angka.',
        'password_edit_hint' => 'Kosongkan kalau tidak ingin mengganti kata sandi.',
        'section_account' => 'Data akun',
        'section_security' => 'Kata sandi',
    ],

    'tutor_profile' => 'Profil tutor',
    'no_tutor_profile' => 'Belum isi profil',

    'empty' => [
        'title' => 'Belum ada pengguna',
        'text' => 'Pengguna yang mendaftar akan muncul di sini.',
    ],
    'empty_filtered' => [
        'title' => 'Tidak ada pengguna yang cocok',
        'text' => 'Coba kata kunci lain atau reset filter.',
    ],

    'delete' => [
        'title' => 'Hapus pengguna?',
        'message' => 'Akun ":name" akan dihapus permanen beserta profil tutornya (kalau ada).',
        'locked_self' => 'Kamu tidak bisa menghapus akunmu sendiri.',
        'locked_history' => 'Sudah punya riwayat booking, jadi tidak bisa dihapus.',
    ],

    'errors' => [
        'role_locked' => 'Peran tidak bisa diubah karena pengguna ini sudah punya riwayat booking.',
    ],

    'flash' => [
        'created' => 'Pengguna ":name" berhasil ditambahkan.',
        'updated' => 'Data ":name" berhasil diperbarui.',
        'deleted' => 'Pengguna ":name" berhasil dihapus.',
        'cannot_delete_self' => 'Kamu tidak bisa menghapus akunmu sendiri.',
        'has_history' => 'Pengguna ":name" tidak bisa dihapus karena sudah punya riwayat booking.',
    ],

];
