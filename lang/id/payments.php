<?php

return [

    // Form upload bukti bayar (murid)
    'upload' => [
        'title' => 'Unggah bukti bayar',
        'method' => 'Metode pembayaran',
        'sender_name' => 'Nama pengirim',
        'sender_hint' => 'Sesuai nama di rekening / akun e-wallet yang dipakai.',
        'amount' => 'Nominal yang ditransfer',
        'amount_hint' => 'Harus sama persis dengan total tagihan: :total.',
        'proof' => 'Foto / screenshot bukti bayar',
        'proof_hint' => 'Format JPG, PNG, atau PDF. Maksimal 2 MB.',
        'submit' => 'Kirim Bukti Bayar',
        'resubmit_title' => 'Pembayaran sebelumnya ditolak',
        'resubmit_text' => 'Catatan admin:',
    ],

    'submitted' => [
        'title' => 'Bukti bayar terkirim',
        'sent_at' => 'Dikirim :date',
        'view_proof' => 'Lihat bukti',
    ],

    // Halaman admin
    'title' => 'Verifikasi Pembayaran',
    'subtitle' => 'Cek bukti bayar murid sebelum sesi dikonfirmasi ke tutor.',
    'search_placeholder' => 'Cari kode booking atau nama murid',
    'tabs' => [
        'pending' => 'Perlu dicek',
        'verified' => 'Diterima',
        'rejected' => 'Ditolak',
        'all' => 'Semua',
    ],
    'table' => [
        'booking' => 'Booking',
        'student' => 'Murid',
        'amount' => 'Nominal',
        'method' => 'Metode',
        'sent' => 'Dikirim',
        'status' => 'Status',
    ],
    'review' => 'Cek',
    'empty' => [
        'pending' => 'Tidak ada pembayaran yang perlu dicek',
        'default' => 'Belum ada pembayaran di sini',
        'text' => 'Bukti bayar yang diunggah murid akan muncul di sini.',
    ],

    'show' => [
        'title' => 'Pembayaran :code',
        'back' => 'Verifikasi Pembayaran',
        'proof' => 'Bukti bayar',
        'open_proof' => 'Buka ukuran penuh',
        'pdf_proof' => 'Bukti bayar berupa PDF.',
        'payment' => 'Data pembayaran',
        'booking' => 'Data booking',
        'amount_match' => 'Sesuai tagihan',
        'amount_mismatch' => 'Tidak sesuai tagihan (:total)',
        'bill' => 'Total tagihan',
        'tutor' => 'Tutor',
        'student' => 'Murid',
        'sessions' => 'Sesi',
        'first_session' => 'Sesi pertama',
        'decision' => 'Keputusan',
        'decision_hint' => 'Pastikan nominal, nama pengirim, dan tanggal transfer di bukti bayar sesuai.',
        'verified_by' => 'Dicek oleh :name, :date',
        'admin_note' => 'Catatan admin',
        'history' => 'Riwayat pembayaran booking ini',
        'not_actionable' => 'Booking ini sudah :status, jadi pembayaran tidak bisa diproses lagi.',
    ],

    'approve' => 'Terima Pembayaran',
    'reject' => 'Tolak',
    'reject_modal' => [
        'title' => 'Tolak pembayaran?',
        'text' => 'Booking kembali ke status menunggu pembayaran dan murid diminta mengunggah ulang bukti bayar.',
        'note' => 'Alasan penolakan',
        'note_placeholder' => 'Contoh: Nominal transfer kurang Rp50.000 dari total tagihan.',
        'confirm' => 'Ya, Tolak',
    ],

    'validation' => [
        'amount_mismatch' => 'Nominal harus sama dengan total tagihan (:total).',
        'not_payable' => 'Booking ini tidak sedang menunggu pembayaran.',
    ],

    'flash' => [
        'uploaded' => 'Bukti bayar terkirim! Admin akan mengeceknya segera.',
        'approved' => 'Pembayaran :code diterima. Sesi sudah terkonfirmasi.',
        'rejected' => 'Pembayaran :code ditolak. Murid diminta mengunggah ulang.',
        'not_pending' => 'Pembayaran ini sudah diproses sebelumnya.',
    ],

];
