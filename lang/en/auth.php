<?php

return [

    /*
    | Laravel default messages
    */
    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    /*
    | Login page
    */
    'login' => [
        'title' => 'Log in',
        'heading' => 'Welcome back',
        'subheading' => 'Log in to keep learning or teaching.',
        'email' => 'Email',
        'password' => 'Password',
        'remember' => 'Remember me',
        'submit' => 'Log in',
        'no_account' => "Don't have an account?",
        'register_link' => 'Sign up now',
        'success' => 'Welcome back, :name!',
    ],

    /*
    | Register page
    */
    'register' => [
        'title' => 'Sign up',
        'heading' => 'Create your KakTutor account',
        'subheading' => "It's free. First, tell us whether you want to learn or teach.",
        'role_label' => 'I want to',
        'role_student' => 'Learn',
        'role_student_desc' => 'Find a tutor and book study sessions.',
        'role_tutor' => 'Teach',
        'role_tutor_desc' => 'Teach the courses you have mastered.',
        'name' => 'Full name',
        'email' => 'Email',
        'phone' => 'Phone number',
        'phone_hint' => 'Required for tutors, optional for students. Used to coordinate sessions.',
        'password' => 'Password',
        'password_hint' => 'At least 8 characters, with letters and numbers.',
        'password_confirmation' => 'Repeat password',
        'submit' => 'Create Account',
        'have_account' => 'Already have an account?',
        'login_link' => 'Log in here',
        'success_student' => 'Your account is ready. Welcome, :name!',
        'success_tutor' => 'Your tutor account is ready. Next step: complete your tutor profile.',
        'side_title' => 'One place to study with senior students.',
        'side_points' => [
            "See each tutor's fee and open slots up front.",
            'Book several sessions at once.',
            'Payments are verified by an admin, so they are safer.',
        ],
    ],

    'logout' => [
        'success' => 'You have logged out. See you again!',
    ],

];
