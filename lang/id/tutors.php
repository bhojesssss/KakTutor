<?php

return [

    'title' => 'Verifikasi Tutor',
    'subtitle' => 'Tinjau profil tutor sebelum tampil ke murid.',
    'search_placeholder' => 'Cari nama, email, atau judul profil',
    'status_filter' => 'Filter status',

    'tabs' => [
        'pending' => 'Menunggu',
        'approved' => 'Terverifikasi',
        'rejected' => 'Ditolak',
        'all' => 'Semua',
    ],

    'table' => [
        'tutor' => 'Tutor',
        'subjects' => 'Mata kuliah',
        'price' => 'Fee/sesi',
        'updated' => 'Diperbarui',
    ],

    'review' => 'Tinjau',
    'more_subjects' => '+:count lagi',

    'empty' => [
        'pending' => [
            'title' => 'Tidak ada yang menunggu',
            'text' => 'Semua profil tutor sudah ditinjau.',
        ],
        'default' => [
            'title' => 'Belum ada tutor di sini',
            'text' => 'Coba buka tab lain atau ubah kata kunci pencarian.',
        ],
    ],

    'show' => [
        'title' => 'Tinjau profil tutor',
        'sections' => [
            'profile' => 'Profil',
            'contact' => 'Kontak',
            'teaching' => 'Detail mengajar',
            'activity' => 'Aktivitas',
            'decision' => 'Keputusan',
        ],
        'submitted' => 'Dikirim',
        'approved_at' => 'Diverifikasi',
        'rating' => 'Rating',
        'no_rating' => 'Belum ada ulasan',
        'reviews' => '{0} belum ada ulasan|{1} 1 ulasan|[2,*] :count ulasan',
        'upcoming_slots' => 'Slot kosong mendatang',
        'completed_sessions' => 'Booking selesai',
        'rejection_reason' => 'Alasan penolakan terakhir',
        'pending_hint' => 'Cek apakah bio menjelaskan pengalaman di mata kuliah yang dipilih dan fee-nya wajar untuk tutor sebaya.',
        'approved_hint' => 'Tutor ini tampil ke murid. Cabut verifikasi kalau profilnya bermasalah.',
        'rejected_hint' => 'Menunggu tutor memperbaiki profil. Kamu tetap bisa langsung menyetujuinya.',
    ],

    'fields' => [
        'phone' => 'Nomor HP',
        'joined' => 'Bergabung',
        'education' => 'Jurusan & angkatan',
        'subjects' => 'Mata kuliah',
        'price' => 'Fee per sesi',
        'duration' => 'Durasi sesi',
        'mode' => 'Cara mengajar',
        'location' => 'Lokasi',
    ],

    'approve' => 'Setujui',
    'reject' => 'Tolak',
    'revoke' => 'Cabut verifikasi',

    'reject_modal' => [
        'title' => 'Tolak profil tutor?',
        'text' => 'Tutor akan melihat catatanmu dan bisa memperbaiki profilnya lalu mengirim ulang.',
        'revoke_title' => 'Cabut verifikasi tutor?',
        'revoke_text' => 'Profilnya tidak tampil ke murid sampai diverifikasi lagi. Booking yang sudah berjalan tidak terpengaruh.',
        'reason' => 'Catatan untuk tutor',
        'reason_placeholder' => 'Contoh: Bio belum menjelaskan pengalamanmu di mata kuliah yang dipilih.',
        'reason_hint' => '10–500 karakter. Tulis apa yang perlu diperbaiki.',
        'submit' => 'Kirim Penolakan',
        'revoke_submit' => 'Cabut Verifikasi',
    ],

    'flash' => [
        'approved' => ':name sudah terverifikasi dan sekarang tampil ke murid.',
        'already_approved' => ':name sudah terverifikasi sebelumnya.',
        'rejected' => 'Profil :name ditolak. Tutor akan melihat catatanmu.',
        'revoked' => 'Verifikasi :name dicabut. Profilnya tidak lagi tampil ke murid.',
    ],

];
