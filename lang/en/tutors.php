<?php

return [

    'title' => 'Tutor Verification',
    'subtitle' => 'Review tutor profiles before students can see them.',
    'search_placeholder' => 'Search name, email, or headline',
    'status_filter' => 'Filter by status',

    'tabs' => [
        'pending' => 'Pending',
        'approved' => 'Verified',
        'rejected' => 'Rejected',
        'all' => 'All',
    ],

    'table' => [
        'tutor' => 'Tutor',
        'subjects' => 'Courses',
        'price' => 'Fee/session',
        'updated' => 'Updated',
    ],

    'review' => 'Review',
    'more_subjects' => '+:count more',

    'empty' => [
        'pending' => [
            'title' => 'Nothing waiting',
            'text' => 'Every tutor profile has been reviewed.',
        ],
        'default' => [
            'title' => 'No tutors here yet',
            'text' => 'Try another tab or change the search keyword.',
        ],
    ],

    'show' => [
        'title' => 'Review tutor profile',
        'sections' => [
            'profile' => 'Profile',
            'contact' => 'Contact',
            'teaching' => 'Teaching details',
            'activity' => 'Activity',
            'decision' => 'Decision',
        ],
        'submitted' => 'Submitted',
        'approved_at' => 'Verified',
        'rating' => 'Rating',
        'no_rating' => 'No reviews yet',
        'reviews' => '{0} no reviews yet|{1} 1 review|[2,*] :count reviews',
        'upcoming_slots' => 'Upcoming open slots',
        'completed_sessions' => 'Completed bookings',
        'rejection_reason' => 'Latest rejection reason',
        'pending_hint' => 'Check that the bio explains their experience in the chosen courses and that the fee is fair for a peer tutor.',
        'approved_hint' => 'Students can see this tutor. Revoke the verification if something is wrong with the profile.',
        'rejected_hint' => 'Waiting for the tutor to fix the profile. You can still approve it right away.',
    ],

    'fields' => [
        'phone' => 'Phone',
        'joined' => 'Joined',
        'education' => 'Major & year',
        'subjects' => 'Courses',
        'price' => 'Fee per session',
        'duration' => 'Session length',
        'mode' => 'Teaching mode',
        'location' => 'Location',
    ],

    'approve' => 'Approve',
    'reject' => 'Reject',
    'revoke' => 'Revoke verification',

    'reject_modal' => [
        'title' => 'Reject this tutor profile?',
        'text' => 'The tutor will see your note and can fix the profile and resubmit it.',
        'revoke_title' => 'Revoke this tutor\'s verification?',
        'revoke_text' => 'Students will not see the profile until it is verified again. Existing bookings are not affected.',
        'reason' => 'Note for the tutor',
        'reason_placeholder' => 'Example: Your bio does not explain your experience in the chosen courses yet.',
        'reason_hint' => '10–500 characters. Say what needs to be fixed.',
        'submit' => 'Send Rejection',
        'revoke_submit' => 'Revoke Verification',
    ],

    'flash' => [
        'approved' => ':name is now verified and visible to students.',
        'already_approved' => ':name was already verified.',
        'rejected' => ':name\'s profile was rejected. The tutor will see your note.',
        'revoked' => ':name\'s verification was revoked. Students can no longer see the profile.',
    ],

];
