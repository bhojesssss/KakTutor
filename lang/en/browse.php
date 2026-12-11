<?php

return [

    'title' => 'Find a Tutor',
    'subtitle' => 'Find a senior student who has mastered your course.',

    'filters' => [
        'title' => 'Filters',
        'search' => 'Search',
        'search_placeholder' => 'Tutor name or topic',
        'subject' => 'Course',
        'all_subjects' => 'All courses',
        'mode' => 'Learning mode',
        'any_mode' => 'Any mode',
        'price' => 'Maximum fee',
        'any_price' => 'Any price',
        'price_option' => 'Up to :price',
        'sort' => 'Sort by',
        'apply' => 'Apply',
        'reset' => 'Reset filters',
        'show' => 'Show filters',
    ],

    'sorts' => [
        'recommended' => 'Recommended',
        'rating' => 'Highest rating',
        'price_asc' => 'Lowest fee',
        'price_desc' => 'Highest fee',
        'newest' => 'Newest tutors',
    ],

    'results' => '{0} No tutors|{1} 1 tutor|[2,*] :count tutors',
    'results_for' => 'for :subject',

    'card' => [
        'per_session' => '/ session',
        'reviews' => '{0} no reviews yet|{1} 1 review|[2,*] :count reviews',
        'new_tutor' => 'New tutor',
        'next_slot' => 'Next slot :date',
        'no_slot' => 'No open slots yet',
        'open_slots' => '{1} 1 open slot|[2,*] :count open slots',
        'view' => 'View profile',
        'more_subjects' => '+:count',
    ],

    'empty' => [
        'title' => 'No matching tutors yet',
        'text' => 'Try removing some filters or searching for another course.',
    ],

    'show' => [
        'back' => 'All tutors',
        'about' => 'About the tutor',
        'subjects' => 'Courses taught',
        'details' => 'Session details',
        'price' => 'Fee per session',
        'duration' => 'Session length',
        'mode' => 'Learning mode',
        'location' => 'In-person location',
        'reviews_title' => 'Student reviews',
        'all_reviews' => 'See all :count reviews',
        'no_reviews' => 'No reviews yet. Be the first student to learn with :name!',
        'verified' => 'Verified',
        'completed_sessions' => '{0} No completed sessions yet|{1} 1 completed booking|[2,*] :count completed bookings',
    ],

    'booking' => [
        'title' => 'Book sessions',
        'subject' => 'Course',
        'mode' => 'Learning mode',
        'slots' => 'Pick schedule slots',
        'slots_hint' => 'Tick one or more slots. 1 slot = 1 session (:duration).',
        'no_slots_title' => 'No open slots',
        'no_slots_text' => 'This tutor has no open slots in the next :days days. Check back later or find another tutor.',
        'notes' => 'Note for the tutor',
        'notes_placeholder' => 'Example: I want to go through midterm practice questions on integrals.',
        'sessions' => 'Sessions',
        'price' => 'Fee per session',
        'total' => 'Total',
        'submit' => 'Book Now',
        'submit_count' => 'Book :count sessions',
        'pay_note' => 'You have up to 24 hours to pay after booking.',
        'guest_title' => 'Log in to book',
        'guest_text' => 'You need a student account to book sessions with this tutor.',
        'guest_login' => 'Log in',
        'guest_register' => 'Sign up as a student',
        'wrong_role' => 'Only student accounts can make bookings.',
        'location_note' => 'In-person location: :location',
        'selected' => '{0} No slots selected|{1} 1 slot selected|[2,*] :count slots selected',
    ],

];
