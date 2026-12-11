<?php

return [

    'title' => 'Courses',
    'subtitle' => 'Manage the courses tutors can teach.',
    'create' => 'Add Course',
    'create_title' => 'Add a course',
    'create_subtitle' => 'Tutors can pick a new course right away when they fill in their profile.',
    'edit_title' => 'Edit course',
    'search_placeholder' => 'Search name or description',
    'status_all' => 'All statuses',
    'tutors_count' => '{0} No tutors yet|{1} 1 tutor|[2,*] :count tutors',

    'table' => [
        'subject' => 'Course',
        'description' => 'Description',
        'tutors' => 'Tutors',
        'bookings' => 'Bookings',
    ],

    'fields' => [
        'name' => 'Course name',
        'name_hint' => 'Example: Calculus I. The URL slug is generated from the name.',
        'description' => 'Description',
        'description_hint' => 'A short summary of the material, up to 500 characters.',
        'icon' => 'Icon',
        'is_active' => 'Active',
        'is_active_hint' => 'Inactive courses cannot be chosen by tutors and are hidden from students.',
    ],

    'empty' => [
        'title' => 'No courses yet',
        'text' => 'Add the first course so tutors can choose what they teach.',
    ],
    'empty_filtered' => [
        'title' => 'No matching courses',
        'text' => 'Try another keyword or reset the filters.',
    ],

    'delete' => [
        'title' => 'Delete this course?',
        'message' => '":name" will be permanently deleted and removed from every tutor who teaches it.',
        'locked' => 'Already used in bookings, so it cannot be deleted. Deactivate it instead.',
    ],

    'flash' => [
        'created' => 'Course ":name" has been added.',
        'updated' => 'Course ":name" has been updated.',
        'deleted' => 'Course ":name" has been deleted.',
        'in_use' => 'Course ":name" cannot be deleted because it is used in bookings. Deactivate it instead.',
    ],

];
