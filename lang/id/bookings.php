<?php

return [

    'title' => 'Booking Saya',
    'subtitle' => 'Semua sesi yang pernah kamu booking.',
    'find_tutor' => 'Cari Tutor',

    'tabs' => [
        'active' => 'Berjalan',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'all' => 'Semua',
    ],

    'sessions' => '{1} 1 sesi|[2,*] :count sesi',
    'next_session' => 'Sesi berikutnya :date',
    'pay_before' => 'Bayar sebelum :date',
    'cancelled_on' => 'Dibatalkan :date',
    'view' => 'Lihat detail',
    'with_tutor' => 'bersama :name',
    'with_student' => 'oleh :name',

    // Pesan saat tab kosong (title + text per tab).
    'empty' => [
        'active' => ['title' => 'Belum ada booking yang berjalan', 'text' => 'Cari tutor sesuai mata kuliahmu, pilih slot jadwal, lalu booking.'],
        'completed' => ['title' => 'Belum ada sesi yang selesai', 'text' => 'Booking yang sudah selesai pindah ke sini. Dari sini kamu bisa memberi ulasan untuk tutornya.'],
        'cancelled' => ['title' => 'Tidak ada booking yang dibatalkan', 'text' => 'Booking yang kamu batalkan, atau yang batal otomatis karena tidak dibayar, akan muncul di sini.'],
        'all' => ['title' => 'Belum ada booking', 'text' => 'Cari tutor sesuai mata kuliahmu, pilih slot jadwal, lalu booking.'],
    ],

    'show' => [
        'title' => 'Booking :code',
        'back' => 'Booking Saya',
        'created' => 'Dibuat :date',
        'schedule' => 'Jadwal sesi',
        'detail' => 'Rincian booking',
        'tutor' => 'Tutor',
        'student' => 'Murid',
        'subject' => 'Mata kuliah',
        'mode' => 'Mode belajar',
        'location' => 'Lokasi',
        'meeting_link' => 'Link meeting',
        'meeting_pending' => 'Tutor akan mengirim link meeting di sini sebelum sesi pertama.',
        'contact' => 'Kontak',
        'notes' => 'Catatan untuk tutor',
        'price' => 'Fee per sesi',
        'total' => 'Total bayar',
        'payment' => 'Pembayaran',
        'pay_to' => 'Transfer ke salah satu rekening berikut:',
        'account_holder' => 'a.n. :name',
        'amount' => 'Jumlah yang harus dibayar',
        'due' => 'Batas waktu pembayaran',
        'session_done' => 'Selesai',
        'session_upcoming' => 'Mendatang',
        'tutor_profile' => 'Lihat profil tutor',
        'slots_released' => 'Slot jadwal booking ini sudah dilepas dan bisa dibooking murid lain.',
        'cancel_info' => 'Dibatalkan',
    ],

    'status_hint' => [
        'pending_payment' => 'Selesaikan pembayaran sebelum :due. Kalau lewat, booking dibatalkan otomatis dan slot dilepas.',
        'waiting_verification' => 'Bukti bayarmu sedang dicek admin. Biasanya kurang dari 1×24 jam.',
        'confirmed' => 'Pembayaran diterima. Sesi sudah terkonfirmasi dengan tutor.',
        'completed' => 'Semua sesi sudah selesai. Terima kasih sudah belajar di KakTutor!',
        'cancelled' => 'Booking ini dibatalkan.',
        'expired' => 'Booking dibatalkan otomatis karena pembayaran tidak masuk sampai :due. Slot jadwalnya sudah dilepas untuk murid lain.',
    ],

    'cancelled_by' => [
        'student' => 'Dibatalkan oleh murid',
        'admin' => 'Dibatalkan oleh admin',
        'system' => 'Dibatalkan otomatis (lewat batas bayar)',
    ],

    'cancel' => [
        'button' => 'Batalkan Booking',
        'title' => 'Batalkan booking ini?',
        'text' => 'Slot jadwal akan dilepas dan bisa dibooking murid lain. Pembatalan tidak bisa diurungkan.',
        'admin_text' => 'Slot jadwal akan dilepas. Kalau murid sudah membayar, pengembalian dana dilakukan manual di luar aplikasi.',
        'reason' => 'Alasan pembatalan',
        'reason_placeholder' => 'Contoh: Jadwal bentrok dengan kelas pengganti.',
        'confirm' => 'Ya, Batalkan',
        'student_only_pending' => 'Booking hanya bisa kamu batalkan sebelum mengunggah bukti bayar. Setelah itu, hubungi admin.',
    ],

    // Sisi tutor: booking yang masuk
    'tutor' => [
        'title' => 'Booking Masuk',
        'subtitle' => 'Murid yang membooking sesimu.',
        'earnings' => 'Pendapatan',
        'needs_link' => 'Perlu link meeting',
        'needs_location' => 'Perlu lokasi',
        'ready_complete' => 'Siap ditandai selesai',
        'empty' => [
            'active' => ['title' => 'Belum ada booking yang berjalan', 'text' => 'Booking dari murid akan muncul di sini. Pastikan slot jadwalmu sudah dibuka.'],
            'completed' => ['title' => 'Belum ada sesi yang selesai', 'text' => 'Booking yang sudah kamu tandai selesai pindah ke sini, lengkap dengan ulasan dari murid.'],
            'cancelled' => ['title' => 'Tidak ada booking yang dibatalkan', 'text' => 'Booking yang dibatalkan murid atau admin akan muncul di sini.'],
            'all' => ['title' => 'Belum ada booking', 'text' => 'Booking dari murid akan muncul di sini. Pastikan slot jadwalmu sudah dibuka.'],
        ],
        'open_schedule' => 'Buka Jadwal',
        'back' => 'Booking Masuk',
        'meeting' => 'Info sesi untuk murid',
        'meeting_hint_online' => 'Tempel link Google Meet / Zoom yang akan dipakai untuk semua sesi booking ini.',
        'meeting_hint_offline' => 'Tulis tempat ketemu yang jelas, misalnya gedung dan ruangannya.',
        'meeting_locked' => 'Info sesi bisa diisi setelah pembayaran murid diterima admin.',
        'save_meeting' => 'Simpan Info Sesi',
        'complete' => 'Tandai Selesai',
        'complete_title' => 'Tandai booking selesai?',
        'complete_text' => 'Lakukan ini setelah semua sesi berlangsung. Murid lalu bisa memberi ulasan.',
        'complete_locked' => 'Bisa ditandai selesai setelah sesi terakhir berakhir (:date).',
        'status_hint' => [
            'pending_payment' => 'Murid belum membayar. Slot tetap terkunci sampai :due; kalau tidak dibayar, slot dilepas otomatis.',
            'waiting_verification' => 'Murid sudah mengunggah bukti bayar dan admin sedang mengeceknya.',
            'confirmed' => 'Pembayaran diterima. Siapkan sesinya dan pastikan murid sudah mendapat link atau lokasi.',
            'completed' => 'Booking selesai. Terima kasih sudah mengajar!',
            'cancelled' => 'Booking ini dibatalkan dan slotnya sudah dilepas.',
        ],
    ],

    // Sisi admin: semua booking
    'admin' => [
        'title' => 'Semua Booking',
        'subtitle' => 'Pantau semua transaksi booking di KakTutor.',
        'search_placeholder' => 'Cari kode, murid, atau tutor',
        'all_status' => 'Semua status',
        'table' => [
            'booking' => 'Booking',
            'student' => 'Murid',
            'tutor' => 'Tutor',
            'total' => 'Total',
            'status' => 'Status',
        ],
        'empty' => 'Tidak ada booking yang cocok',
        'back' => 'Semua Booking',
        'view_payment' => 'Lihat pembayaran',
        'no_payment' => 'Belum ada pembayaran.',
    ],

    'validation' => [
        'tutor_unavailable' => 'Tutor ini sedang tidak menerima booking.',
        'subject_invalid' => 'Pilih mata kuliah yang diajar tutor ini.',
        'mode_invalid' => 'Tutor ini tidak mengajar dengan mode tersebut.',
        'slots_required' => 'Pilih minimal satu slot jadwal.',
        'slots_max' => 'Maksimal :max sesi dalam satu booking.',
        'slots_invalid' => 'Ada slot yang tidak valid. Muat ulang halaman lalu pilih lagi.',
        'slots_too_soon' => 'Slot :slot terlalu mepet. Booking paling lambat :hours jam sebelum sesi dimulai.',
        'slots_taken' => '{1} Slot :slots baru saja dibooking murid lain. Pilih slot lain, ya.|[2,*] Slot :slots baru saja dibooking murid lain. Pilih slot lain, ya.',
        'student_clash' => 'Kamu sudah punya sesi lain di :slot. Pilih jam yang berbeda.',
        'meeting_link_required' => 'Link meeting wajib diisi untuk sesi online.',
        'meeting_link_url' => 'Link meeting harus berupa URL lengkap yang diawali https://.',
        'location_required' => 'Lokasi wajib diisi untuk sesi tatap muka.',
    ],

    'flash' => [
        'created' => 'Booking :code berhasil dibuat! Selesaikan pembayaran agar sesi dikonfirmasi.',
        'cancelled' => 'Booking :code dibatalkan. Slot jadwalnya sudah dilepas.',
        'not_cancellable' => 'Booking ini sudah tidak bisa dibatalkan.',
        'meeting_saved' => 'Info sesi disimpan. Murid bisa melihatnya di halaman booking.',
        'meeting_locked' => 'Info sesi baru bisa diisi setelah pembayaran diterima.',
        'completed' => 'Booking :code ditandai selesai. Terima kasih sudah mengajar!',
        'not_completable' => 'Booking baru bisa ditandai selesai setelah sesi terakhir berakhir.',
    ],

];
