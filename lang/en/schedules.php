<?php

return [

    'title' => 'My Schedule',
    'subtitle' => 'Open free slots so students can book sessions with you.',
    'create' => 'Add Slot',
    'create_title' => 'Add a schedule slot',
    'create_subtitle' => 'Each slot lasts :duration, based on your tutor profile.',
    'edit_title' => 'Edit schedule slot',
    'tabs_label' => 'Choose schedule view',

    'tabs' => [
        'upcoming' => 'Upcoming',
        'past' => 'History',
    ],

    'stats' => [
        'open' => 'Open slots',
        'booked' => 'Booked',
        'this_week' => 'Sessions in the next 7 days',
    ],

    'status' => [
        'open' => 'Open',
        'booked' => 'Booked',
        'expired' => 'Unused',
        'done' => 'Held',
    ],

    'today' => 'Today',
    'tomorrow' => 'Tomorrow',
    'booked_by' => ':name · :subject',
    'slots_count' => '{1} 1 slot|[2,*] :count slots',

    'fields' => [
        'date' => 'Date',
        'date_hint' => 'Up to 60 days from today.',
        'start_time' => 'Start time',
        'start_time_hint' => 'In 15-minute steps, for example 14:00 or 14:30.',
        'end_preview' => 'Ends at',
        'weeks' => 'Repeat weekly',
        'weeks_hint' => 'Create the same slot on the same weekday for several weeks at once.',
        'weeks_once' => 'No, just this date',
        'weeks_option' => ':count weeks (:count slots)',
    ],

    'empty' => [
        'upcoming' => [
            'title' => 'No upcoming slots',
            'text' => 'Add a slot so students can start booking sessions with you.',
        ],
        'past' => [
            'title' => 'No history yet',
            'text' => 'Slots whose time has passed will show up here.',
        ],
    ],

    'delete' => [
        'title' => 'Delete this slot?',
        'message' => 'The slot on :date at :time will be deleted and can no longer be booked.',
        'locked' => 'Already booked by a student, so it cannot be edited or deleted.',
    ],

    'validation' => [
        'time_format' => 'Use 15-minute steps, for example 14:00 or 14:30.',
        'too_soon' => 'A slot must start at least 1 hour from now.',
        'past_midnight' => 'A :duration session must end before midnight. Pick an earlier start time.',
        'overlap' => 'Overlaps with your existing :time slot on this date.',
        'date_range' => 'Pick a date between today and :max.',
    ],

    'flash' => [
        'created' => '{1} 1 slot added.|[2,*] :count slots added.',
        'skipped' => 'Slots on :dates were skipped because they overlap with other slots.',
        'updated' => 'Slot updated.',
        'deleted' => 'Slot deleted.',
        'booked' => 'This slot is already booked by a student, so it cannot be edited or deleted.',
        'past' => 'Slots whose time has passed cannot be edited.',
    ],

];
