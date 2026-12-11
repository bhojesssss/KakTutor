<?php

return [

    'title' => 'Jadwal Saya',
    'subtitle' => 'Buka slot kosong supaya murid bisa booking sesi denganmu.',
    'create' => 'Tambah Slot',
    'create_title' => 'Tambah slot jadwal',
    'create_subtitle' => 'Setiap slot berdurasi :duration, sesuai profil tutormu.',
    'edit_title' => 'Ubah slot jadwal',
    'tabs_label' => 'Pilih tampilan jadwal',

    'tabs' => [
        'upcoming' => 'Mendatang',
        'past' => 'Riwayat',
    ],

    'stats' => [
        'open' => 'Slot kosong',
        'booked' => 'Sudah dibooking',
        'this_week' => 'Sesi 7 hari ke depan',
    ],

    'status' => [
        'open' => 'Kosong',
        'booked' => 'Dibooking',
        'expired' => 'Tidak terpakai',
        'done' => 'Terlaksana',
    ],

    'today' => 'Hari ini',
    'tomorrow' => 'Besok',
    'booked_by' => ':name · :subject',
    'slots_count' => '{1} 1 slot|[2,*] :count slot',

    'fields' => [
        'date' => 'Tanggal',
        'date_hint' => 'Paling jauh 60 hari dari hari ini.',
        'start_time' => 'Jam mulai',
        'start_time_hint' => 'Kelipatan 15 menit, misalnya 14:00 atau 14:30.',
        'end_preview' => 'Selesai pukul',
        'weeks' => 'Ulangi tiap minggu',
        'weeks_hint' => 'Buat slot yang sama di hari yang sama untuk beberapa minggu sekaligus.',
        'weeks_once' => 'Tidak, hanya tanggal ini',
        'weeks_option' => ':count minggu (:count slot)',
    ],

    'empty' => [
        'upcoming' => [
            'title' => 'Belum ada slot mendatang',
            'text' => 'Tambah slot supaya murid bisa mulai booking sesi denganmu.',
        ],
        'past' => [
            'title' => 'Belum ada riwayat',
            'text' => 'Slot yang waktunya sudah lewat akan muncul di sini.',
        ],
    ],

    'delete' => [
        'title' => 'Hapus slot ini?',
        'message' => 'Slot :date pukul :time akan dihapus dan tidak bisa dibooking lagi.',
        'locked' => 'Sudah dibooking murid, jadi tidak bisa diubah atau dihapus.',
    ],

    'validation' => [
        'time_format' => 'Gunakan jam kelipatan 15 menit, misalnya 14:00 atau 14:30.',
        'too_soon' => 'Slot harus dimulai paling cepat 1 jam dari sekarang.',
        'past_midnight' => 'Sesi :duration harus selesai sebelum tengah malam. Pilih jam mulai yang lebih awal.',
        'overlap' => 'Bentrok dengan slot :time yang sudah ada di tanggal ini.',
        'date_range' => 'Pilih tanggal antara hari ini dan :max.',
    ],

    'flash' => [
        'created' => '{1} 1 slot berhasil ditambahkan.|[2,*] :count slot berhasil ditambahkan.',
        'skipped' => 'Slot pada :dates dilewati karena bentrok dengan slot lain.',
        'updated' => 'Slot berhasil diperbarui.',
        'deleted' => 'Slot berhasil dihapus.',
        'booked' => 'Slot ini sudah dibooking murid, jadi tidak bisa diubah atau dihapus.',
        'past' => 'Slot yang waktunya sudah lewat tidak bisa diubah.',
    ],

];
