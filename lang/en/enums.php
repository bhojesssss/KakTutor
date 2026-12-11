<?php

return [

    'tutor_status' => [
        'pending' => 'Awaiting verification',
        'approved' => 'Verified',
        'rejected' => 'Rejected',
    ],

    'teaching_mode' => [
        'online' => 'Online',
        'offline' => 'In person',
        'both' => 'Online & in person',
    ],

    'booking_status' => [
        'pending_payment' => 'Awaiting payment',
        'waiting_verification' => 'Awaiting verification',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],

    'payment_status' => [
        'pending' => 'Being checked',
        'verified' => 'Accepted',
        'rejected' => 'Rejected',
    ],

    'payment_method' => [
        'bank_transfer' => 'Bank transfer',
        'ewallet' => 'E-wallet',
    ],

];
