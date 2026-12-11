<?php

return [

    'title_create' => 'Lengkapi profil tutor',
    'title_edit' => 'Profil tutor',
    'subtitle' => 'Profil inilah yang dilihat murid saat memilih tutor.',

    'status' => [
        'none' => [
            'title' => 'Profil belum diisi',
            'text' => 'Isi profil di bawah lalu kirim. Admin akan meninjaunya sebelum profilmu tampil ke murid.',
        ],
        'pending' => [
            'title' => 'Sedang ditinjau admin',
            'text' => 'Profilmu sudah terkirim. Selama menunggu, kamu masih bisa memperbaikinya.',
        ],
        'approved' => [
            'title' => 'Profil terverifikasi',
            'text' => 'Profilmu tampil ke murid. Perubahan yang kamu simpan langsung terlihat.',
        ],
        'rejected' => [
            'title' => 'Profil perlu diperbaiki',
            'text' => 'Perbaiki sesuai catatan admin, lalu kirim ulang supaya ditinjau lagi.',
            'note' => 'Catatan admin',
        ],
    ],

    'sections' => [
        'about' => 'Tentang kamu',
        'teaching' => 'Yang kamu ajarkan',
        'pricing' => 'Fee & cara mengajar',
    ],

    'fields' => [
        'headline' => 'Judul profil',
        'headline_hint' => 'Satu kalimat yang menggambarkan cara kamu mengajar. Contoh: "Bikin kalkulus terasa masuk akal".',
        'education' => 'Jurusan & angkatan',
        'education_placeholder' => 'Teknik Informatika, angkatan 2022',
        'bio' => 'Bio',
        'bio_hint' => 'Ceritakan nilai atau pengalamanmu di mata kuliah ini dan cara kamu mengajar. 50–2.000 karakter.',
        'subjects' => 'Mata kuliah yang diajar',
        'subjects_hint' => 'Pilih 1 sampai 5 mata kuliah yang benar-benar kamu kuasai.',
        'price' => 'Fee per sesi',
        'price_hint' => 'Antara Rp15.000 dan Rp500.000, kelipatan Rp1.000.',
        'duration' => 'Durasi per sesi',
        'duration_hint' => 'Dipakai untuk slot jadwal yang baru kamu buat.',
        'teaching_mode' => 'Cara mengajar',
        'location' => 'Lokasi tatap muka',
        'location_placeholder' => 'Perpustakaan pusat, lantai 3',
        'location_hint' => 'Wajib kalau kamu mengajar tatap muka.',
    ],

    'modes' => [
        'online' => 'Lewat Zoom atau Google Meet.',
        'offline' => 'Bertemu langsung di kampus.',
        'both' => 'Murid memilih saat booking.',
    ],

    'tips' => [
        'title' => 'Tips profil yang dilirik murid',
        'items' => [
            'Sebutkan nilai yang kamu dapat di mata kuliah itu. Murid ingin tahu kamu benar-benar menguasainya.',
            'Jelaskan cara kamu mengajar, misalnya mulai dari konsep lalu bahas soal ujian tahun lalu.',
            'Pasang fee yang wajar untuk tutor sebaya. Kebanyakan tutor memasang Rp50.000–Rp100.000 per sesi.',
            'Pilih mata kuliah yang sedikit tapi kuat, daripada banyak tapi setengah-setengah.',
        ],
    ],

    'submit' => 'Kirim untuk Verifikasi',
    'resubmit' => 'Kirim Ulang',

    'validation' => [
        'subjects_required' => 'Pilih minimal 1 mata kuliah.',
        'subjects_max' => 'Pilih maksimal 5 mata kuliah.',
        'subjects_invalid' => 'Ada mata kuliah yang tidak tersedia. Muat ulang halaman lalu pilih lagi.',
        'price_multiple' => 'Fee harus kelipatan Rp1.000.',
        'location_required' => 'Lokasi wajib diisi kalau kamu mengajar tatap muka.',
    ],

    'flash' => [
        'submitted' => 'Profil terkirim! Admin akan meninjaunya dulu sebelum profilmu tampil ke murid.',
        'resubmitted' => 'Profil dikirim ulang. Admin akan meninjaunya lagi.',
        'updated' => 'Profil tutor berhasil diperbarui.',
        'need_approval' => 'Jadwal bisa dibuka setelah profilmu diverifikasi admin.',
        'need_profile' => 'Lengkapi profil tutormu dulu, ya.',
    ],

];
