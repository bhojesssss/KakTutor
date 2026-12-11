<?php

return [

    'title' => 'Ulasan Saya',
    'subtitle' => 'Ceritakan pengalaman belajarmu supaya murid lain bisa memilih tutor yang cocok.',

    'stars' => '{1} 1 bintang|[2,*] :count bintang',
    'rating_labels' => [
        1 => 'Kurang membantu',
        2 => 'Cukup',
        3 => 'Lumayan membantu',
        4 => 'Membantu',
        5 => 'Sangat membantu',
    ],

    'form' => [
        'title' => 'Beri ulasan',
        'text' => 'Bagaimana sesi :subject bersama :name?',
        'edit_title' => 'Ubah ulasan',
        'rating' => 'Rating',
        'rating_hint' => 'Pilih 1–5 bintang.',
        'comment' => 'Ceritakan pengalamanmu',
        'comment_placeholder' => 'Misalnya: cara menjelaskan, kesiapan materi, ketepatan waktu…',
        'comment_hint' => 'Wajib diisi kalau kamu memberi 1–2 bintang, supaya tutor tahu apa yang perlu diperbaiki.',
        'submit' => 'Kirim ulasan',
        'update' => 'Simpan perubahan',
        'public_note' => 'Ulasan tampil di profil tutor bersama nama dan fotomu.',
    ],

    'yours' => 'Ulasanmu',
    'edit' => 'Ubah',
    'delete' => 'Hapus',
    'edited' => 'diubah',
    'for_booking' => ':subject bersama :name',
    'booking_link' => 'Lihat booking',
    'delete_modal' => [
        'title' => 'Hapus ulasan ini?',
        'text' => 'Ulasan dan ratingmu akan hilang dari profil tutor. Kamu bisa menulis ulasan baru untuk booking ini nanti.',
        'confirm' => 'Ya, hapus ulasan',
    ],

    'pending' => [
        'title' => 'Menunggu ulasanmu',
        'text' => 'Sesi berikut sudah selesai. Ulasanmu membantu tutor dan murid lain.',
        'write' => 'Tulis ulasan',
        'finished_on' => 'Selesai :date',
    ],
    'written' => 'Ulasan yang sudah kamu tulis',
    'empty' => [
        'title' => 'Belum ada ulasan',
        'text' => 'Setelah sesi belajarmu selesai, kamu bisa memberi rating dan ulasan untuk tutornya.',
    ],

    'summary' => [
        'title' => 'Ringkasan rating',
        'based_on' => '{0} Belum ada ulasan|{1} dari 1 ulasan|[2,*] dari :count ulasan',
        'row' => ':stars: :count ulasan',
    ],

    'tutor' => [
        'title' => 'Ulasan Diterima',
        'subtitle' => 'Apa kata murid tentang sesi mengajarmu.',
        'filter' => 'Saring rating',
        'all' => 'Semua',
        'empty' => 'Belum ada ulasan',
        'empty_text' => 'Ulasan muncul setelah murid menilai booking yang sudah selesai.',
        'empty_filtered' => 'Tidak ada ulasan dengan rating ini.',
        'no_comment' => 'Murid hanya memberi rating tanpa komentar.',
        'latest' => 'Ulasan terbaru',
        'see_all' => 'Lihat semua ulasan',
    ],

    'booking_review' => 'Ulasan murid',
    'booking_no_review' => 'Murid belum memberi ulasan untuk booking ini.',

    'validation' => [
        'comment_required' => 'Ceritakan apa yang kurang supaya tutor bisa memperbaiki (wajib untuk rating 1–2).',
    ],

    'flash' => [
        'created' => 'Terima kasih! Ulasanmu sudah tampil di profil tutor.',
        'updated' => 'Ulasan berhasil diperbarui.',
        'deleted' => 'Ulasan dihapus.',
        'already' => 'Kamu sudah memberi ulasan untuk booking ini.',
        'not_reviewable' => 'Ulasan hanya bisa diberikan setelah booking selesai.',
    ],

];
