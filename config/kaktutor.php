<?php

/*
|--------------------------------------------------------------------------
| Pengaturan khusus KakTutor
|--------------------------------------------------------------------------
| Rekening tujuan pembayaran yang ditampilkan ke murid. Ini data DEMO untuk
| tugas kuliah, bukan rekening sungguhan. Ganti lewat .env bila perlu.
*/

return [

    'payment_accounts' => [
        [
            'method' => 'bank_transfer',
            'provider' => env('KT_BANK_NAME', 'Bank BCA'),
            'number' => env('KT_BANK_NUMBER', '123 456 7890'),
            'holder' => env('KT_BANK_HOLDER', 'KakTutor Indonesia (demo)'),
        ],
        [
            'method' => 'ewallet',
            'provider' => env('KT_EWALLET_NAME', 'GoPay / OVO / DANA'),
            'number' => env('KT_EWALLET_NUMBER', '0812 0000 0000'),
            'holder' => env('KT_EWALLET_HOLDER', 'KakTutor (demo)'),
        ],
    ],

];
