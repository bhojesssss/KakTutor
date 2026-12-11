<?php

return [

    'title' => 'My Bookings',
    'subtitle' => 'Every session you have booked.',
    'find_tutor' => 'Find a Tutor',

    'tabs' => [
        'active' => 'Ongoing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'all' => 'All',
    ],

    'sessions' => '{1} 1 session|[2,*] :count sessions',
    'next_session' => 'Next session :date',
    'pay_before' => 'Pay before :date',
    'cancelled_on' => 'Cancelled :date',
    'view' => 'View details',
    'with_tutor' => 'with :name',
    'with_student' => 'by :name',

    // Empty-tab messages (title + text per tab).
    'empty' => [
        'active' => ['title' => 'No ongoing bookings yet', 'text' => 'Find a tutor for your course, pick schedule slots, then book.'],
        'completed' => ['title' => 'No finished sessions yet', 'text' => 'Finished bookings move here. From here you can review your tutor.'],
        'cancelled' => ['title' => 'No cancelled bookings', 'text' => 'Bookings you cancel, or that are cancelled automatically for not being paid, show up here.'],
        'all' => ['title' => 'No bookings yet', 'text' => 'Find a tutor for your course, pick schedule slots, then book.'],
    ],

    'show' => [
        'title' => 'Booking :code',
        'back' => 'My Bookings',
        'created' => 'Created :date',
        'schedule' => 'Session schedule',
        'detail' => 'Booking details',
        'tutor' => 'Tutor',
        'student' => 'Student',
        'subject' => 'Course',
        'mode' => 'Learning mode',
        'location' => 'Location',
        'meeting_link' => 'Meeting link',
        'meeting_pending' => 'Your tutor will post the meeting link here before the first session.',
        'contact' => 'Contact',
        'notes' => 'Note for the tutor',
        'price' => 'Fee per session',
        'total' => 'Total to pay',
        'payment' => 'Payment',
        'pay_to' => 'Transfer to one of these accounts:',
        'account_holder' => 'Account name: :name',
        'amount' => 'Amount to pay',
        'due' => 'Payment deadline',
        'session_done' => 'Done',
        'session_upcoming' => 'Upcoming',
        'tutor_profile' => 'View tutor profile',
        'slots_released' => 'The schedule slots of this booking were released and can be booked by other students.',
        'cancel_info' => 'Cancelled',
    ],

    'status_hint' => [
        'pending_payment' => 'Complete your payment before :due. After that, the booking is cancelled automatically and the slots are released.',
        'waiting_verification' => 'An admin is checking your proof of payment. This usually takes less than 24 hours.',
        'confirmed' => 'Payment received. Your sessions are confirmed with the tutor.',
        'completed' => 'All sessions are done. Thanks for learning with KakTutor!',
        'cancelled' => 'This booking was cancelled.',
        'expired' => 'This booking was cancelled automatically because no payment arrived by :due. Its slots were released to other students.',
    ],

    'cancelled_by' => [
        'student' => 'Cancelled by the student',
        'admin' => 'Cancelled by an admin',
        'system' => 'Cancelled automatically (payment deadline passed)',
    ],

    'cancel' => [
        'button' => 'Cancel Booking',
        'title' => 'Cancel this booking?',
        'text' => 'The schedule slots will be released for other students. This cannot be undone.',
        'admin_text' => 'The schedule slots will be released. If the student already paid, refund them manually outside the app.',
        'reason' => 'Reason for cancelling',
        'reason_placeholder' => 'Example: It clashes with a make-up class.',
        'confirm' => 'Yes, Cancel',
        'student_only_pending' => 'You can only cancel before uploading your proof of payment. After that, contact an admin.',
    ],

    // Tutor side: incoming bookings
    'tutor' => [
        'title' => 'Incoming Bookings',
        'subtitle' => 'Students who booked sessions with you.',
        'earnings' => 'Earnings',
        'needs_link' => 'Needs a meeting link',
        'needs_location' => 'Needs a location',
        'ready_complete' => 'Ready to mark as done',
        'empty' => [
            'active' => ['title' => 'No ongoing bookings yet', 'text' => 'Bookings from students will show up here. Make sure your schedule slots are open.'],
            'completed' => ['title' => 'No finished sessions yet', 'text' => 'Bookings you mark as done move here, together with the student\'s review.'],
            'cancelled' => ['title' => 'No cancelled bookings', 'text' => 'Bookings cancelled by a student or an admin show up here.'],
            'all' => ['title' => 'No bookings yet', 'text' => 'Bookings from students will show up here. Make sure your schedule slots are open.'],
        ],
        'open_schedule' => 'Open Schedule',
        'back' => 'Incoming Bookings',
        'meeting' => 'Session info for the student',
        'meeting_hint_online' => 'Paste the Google Meet / Zoom link you will use for every session in this booking.',
        'meeting_hint_offline' => 'Write a clear meeting place, for example the building and room.',
        'meeting_locked' => 'You can fill in the session info once an admin accepts the student\'s payment.',
        'save_meeting' => 'Save Session Info',
        'complete' => 'Mark as Done',
        'complete_title' => 'Mark this booking as done?',
        'complete_text' => 'Do this after every session has taken place. The student can then leave a review.',
        'complete_locked' => 'You can mark it as done once the last session ends (:date).',
        'status_hint' => [
            'pending_payment' => 'The student has not paid yet. The slots stay locked until :due; if unpaid, they are released automatically.',
            'waiting_verification' => 'The student uploaded a proof of payment and an admin is checking it.',
            'confirmed' => 'Payment received. Prepare the sessions and make sure the student has the link or location.',
            'completed' => 'This booking is done. Thanks for teaching!',
            'cancelled' => 'This booking was cancelled and its slots were released.',
        ],
    ],

    // Admin side: all bookings
    'admin' => [
        'title' => 'All Bookings',
        'subtitle' => 'Monitor every booking transaction on KakTutor.',
        'search_placeholder' => 'Search code, student, or tutor',
        'all_status' => 'All statuses',
        'table' => [
            'booking' => 'Booking',
            'student' => 'Student',
            'tutor' => 'Tutor',
            'total' => 'Total',
            'status' => 'Status',
        ],
        'empty' => 'No matching bookings',
        'back' => 'All Bookings',
        'view_payment' => 'View payment',
        'no_payment' => 'No payment yet.',
    ],

    'validation' => [
        'tutor_unavailable' => 'This tutor is not taking bookings right now.',
        'subject_invalid' => 'Pick a course this tutor teaches.',
        'mode_invalid' => 'This tutor does not teach in that mode.',
        'slots_required' => 'Pick at least one schedule slot.',
        'slots_max' => 'You can book at most :max sessions at once.',
        'slots_invalid' => 'Some slots are invalid. Reload the page and pick again.',
        'slots_too_soon' => 'The :slot slot is too soon. Book at least :hours hours before the session starts.',
        'slots_taken' => '{1} The :slots slot was just booked by another student. Please pick another one.|[2,*] The :slots slots were just booked by other students. Please pick other ones.',
        'student_clash' => 'You already have another session at :slot. Pick a different time.',
        'meeting_link_required' => 'A meeting link is required for online sessions.',
        'meeting_link_url' => 'The meeting link must be a full URL starting with https://.',
        'location_required' => 'A location is required for in-person sessions.',
    ],

    'flash' => [
        'created' => 'Booking :code created! Complete the payment to confirm your sessions.',
        'cancelled' => 'Booking :code cancelled. Its schedule slots were released.',
        'not_cancellable' => 'This booking can no longer be cancelled.',
        'meeting_saved' => 'Session info saved. The student can see it on the booking page.',
        'meeting_locked' => 'Session info can only be filled in after the payment is accepted.',
        'completed' => 'Booking :code marked as done. Thanks for teaching!',
        'not_completable' => 'A booking can only be marked as done after its last session ends.',
    ],

];
