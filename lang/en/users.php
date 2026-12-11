<?php

return [

    'title' => 'Users',
    'subtitle' => 'Manage admin, tutor, and student accounts.',
    'create' => 'Add User',
    'create_title' => 'Add a user',
    'create_subtitle' => 'The new account can log in right away.',
    'edit_title' => 'Edit user',
    'search_placeholder' => 'Search name, email, or phone',
    'roles_filter' => 'Filter by role',

    'table' => [
        'user' => 'User',
        'phone' => 'Phone',
        'role' => 'Role',
        'joined' => 'Joined',
    ],

    'fields' => [
        'name' => 'Full name',
        'email' => 'Email',
        'phone' => 'Phone number',
        'phone_hint' => 'Required for tutors.',
        'role' => 'Role',
        'role_self_hint' => 'You cannot change the role of your own account.',
        'password' => 'Password',
        'password_confirmation' => 'Repeat password',
        'password_hint' => 'At least 8 characters, with letters and numbers.',
        'password_edit_hint' => 'Leave blank to keep the current password.',
        'section_account' => 'Account details',
        'section_security' => 'Password',
    ],

    'tutor_profile' => 'Tutor profile',
    'no_tutor_profile' => 'No profile yet',

    'empty' => [
        'title' => 'No users yet',
        'text' => 'Users who sign up will appear here.',
    ],
    'empty_filtered' => [
        'title' => 'No matching users',
        'text' => 'Try another keyword or reset the filters.',
    ],

    'delete' => [
        'title' => 'Delete this user?',
        'message' => 'The account ":name" will be permanently deleted, along with its tutor profile (if any).',
        'locked_self' => 'You cannot delete your own account.',
        'locked_history' => 'Has booking history, so it cannot be deleted.',
    ],

    'errors' => [
        'role_locked' => 'The role cannot be changed because this user already has booking history.',
    ],

    'flash' => [
        'created' => 'User ":name" has been added.',
        'updated' => '":name" has been updated.',
        'deleted' => 'User ":name" has been deleted.',
        'cannot_delete_self' => 'You cannot delete your own account.',
        'has_history' => 'User ":name" cannot be deleted because they have booking history.',
    ],

];
