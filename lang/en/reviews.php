<?php

return [

    'title' => 'My Reviews',
    'subtitle' => 'Share how your sessions went so other students can pick the right tutor.',

    'stars' => '{1} 1 star|[2,*] :count stars',
    'rating_labels' => [
        1 => 'Not helpful',
        2 => 'Fair',
        3 => 'Somewhat helpful',
        4 => 'Helpful',
        5 => 'Very helpful',
    ],

    'form' => [
        'title' => 'Write a review',
        'text' => 'How was your :subject session with :name?',
        'edit_title' => 'Edit review',
        'rating' => 'Rating',
        'rating_hint' => 'Choose 1–5 stars.',
        'comment' => 'Tell us about your experience',
        'comment_placeholder' => 'For example: how clearly they explained, how prepared they were, punctuality…',
        'comment_hint' => 'Required if you give 1–2 stars, so the tutor knows what to improve.',
        'submit' => 'Submit review',
        'update' => 'Save changes',
        'public_note' => 'Your review appears on the tutor\'s profile with your name and photo.',
    ],

    'yours' => 'Your review',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'edited' => 'edited',
    'for_booking' => ':subject with :name',
    'booking_link' => 'View booking',
    'delete_modal' => [
        'title' => 'Delete this review?',
        'text' => 'Your review and rating will be removed from the tutor\'s profile. You can write a new review for this booking later.',
        'confirm' => 'Yes, delete review',
    ],

    'pending' => [
        'title' => 'Waiting for your review',
        'text' => 'These sessions are finished. Your review helps the tutor and other students.',
        'write' => 'Write review',
        'finished_on' => 'Finished :date',
    ],
    'written' => 'Reviews you have written',
    'empty' => [
        'title' => 'No reviews yet',
        'text' => 'Once a session is finished, you can rate and review the tutor.',
    ],

    'summary' => [
        'title' => 'Rating summary',
        'based_on' => '{0} No reviews yet|{1} from 1 review|[2,*] from :count reviews',
        'row' => ':stars: :count reviews',
    ],

    'tutor' => [
        'title' => 'Reviews Received',
        'subtitle' => 'What students say about your sessions.',
        'filter' => 'Filter by rating',
        'all' => 'All',
        'empty' => 'No reviews yet',
        'empty_text' => 'Reviews appear after students rate a finished booking.',
        'empty_filtered' => 'No reviews with this rating.',
        'no_comment' => 'The student left a rating without a comment.',
        'latest' => 'Latest reviews',
        'see_all' => 'See all reviews',
    ],

    'booking_review' => 'Student review',
    'booking_no_review' => 'The student has not reviewed this booking yet.',

    'validation' => [
        'comment_required' => 'Tell us what could be better so the tutor can improve (required for 1–2 stars).',
    ],

    'flash' => [
        'created' => 'Thank you! Your review is now on the tutor\'s profile.',
        'updated' => 'Review updated.',
        'deleted' => 'Review deleted.',
        'already' => 'You have already reviewed this booking.',
        'not_reviewable' => 'You can only review a booking after it is finished.',
    ],

];
