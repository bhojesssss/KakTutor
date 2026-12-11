<?php

return [

    'title_create' => 'Complete your tutor profile',
    'title_edit' => 'Tutor profile',
    'subtitle' => 'This is the profile students see when choosing a tutor.',

    'status' => [
        'none' => [
            'title' => 'Profile not filled in yet',
            'text' => 'Fill in the profile below and submit it. An admin reviews it before students can see it.',
        ],
        'pending' => [
            'title' => 'Under admin review',
            'text' => 'Your profile has been submitted. You can still edit it while you wait.',
        ],
        'approved' => [
            'title' => 'Profile verified',
            'text' => 'Students can see your profile. Changes you save show up right away.',
        ],
        'rejected' => [
            'title' => 'Profile needs changes',
            'text' => 'Fix it based on the admin\'s note, then resubmit it for another review.',
            'note' => 'Admin note',
        ],
    ],

    'sections' => [
        'about' => 'About you',
        'teaching' => 'What you teach',
        'pricing' => 'Fee & teaching mode',
    ],

    'fields' => [
        'headline' => 'Headline',
        'headline_hint' => 'One sentence about how you teach. Example: "Making calculus actually make sense".',
        'education' => 'Major & year',
        'education_placeholder' => 'Computer Science, class of 2022',
        'bio' => 'Bio',
        'bio_hint' => 'Share your grades or experience in these courses and how you teach. 50–2,000 characters.',
        'subjects' => 'Courses you teach',
        'subjects_hint' => 'Pick 1 to 5 courses you really know well.',
        'price' => 'Fee per session',
        'price_hint' => 'Between Rp15,000 and Rp500,000, in multiples of Rp1,000.',
        'duration' => 'Session length',
        'duration_hint' => 'Used for the new schedule slots you create.',
        'teaching_mode' => 'Teaching mode',
        'location' => 'In-person location',
        'location_placeholder' => 'Main library, 3rd floor',
        'location_hint' => 'Required if you teach in person.',
    ],

    'modes' => [
        'online' => 'Over Zoom or Google Meet.',
        'offline' => 'Meet in person on campus.',
        'both' => 'Students choose when booking.',
    ],

    'tips' => [
        'title' => 'Tips for a profile students pick',
        'items' => [
            'Mention the grade you got in the course. Students want to know you really master it.',
            'Explain how you teach, for example starting from the concept and then working through past exam questions.',
            'Set a fair fee for a peer tutor. Most tutors charge Rp50,000–Rp100,000 per session.',
            'Pick a few courses you are strong in rather than many you only half know.',
        ],
    ],

    'submit' => 'Submit for Review',
    'resubmit' => 'Resubmit',

    'validation' => [
        'subjects_required' => 'Pick at least 1 course.',
        'subjects_max' => 'Pick at most 5 courses.',
        'subjects_invalid' => 'One of the courses is not available. Reload the page and pick again.',
        'price_multiple' => 'The fee must be a multiple of Rp1,000.',
        'location_required' => 'A location is required if you teach in person.',
    ],

    'flash' => [
        'submitted' => 'Profile submitted! An admin will review it before students can see it.',
        'resubmitted' => 'Profile resubmitted. An admin will review it again.',
        'updated' => 'Tutor profile updated.',
        'need_approval' => 'You can open schedule slots once an admin has verified your profile.',
        'need_profile' => 'Please complete your tutor profile first.',
    ],

];
