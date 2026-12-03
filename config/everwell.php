<?php

return [

    'brand' => env('BRAND_NAME', 'Everwell Nursing Tutor'),
    'domain' => env('BRAND_DOMAIN', 'everwellnursingtutor.com'),
    'support_email' => env('SUPPORT_EMAIL', 'support@everwellnursingtutor.com'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@everwellnursingtutor.com'),

    /*
    | First-session guarantee: if a client's first hour isn't a good fit, they
    | get a full refund or a free session with another tutor. Off by default
    | because it is a business commitment; turn on when you're ready.
    */
    'first_session_guarantee' => (bool) env('FIRST_SESSION_GUARANTEE', false),

    'currency' => env('BOOKING_CURRENCY', 'usd'),

    /*
    | Hourly rates in cents for each pricing tier. Every service belongs to a
    | tier; an individual service can override its tier rate from the admin
    | screen. Change these through the .env file without touching code.
    */
    'tiers' => [
        'foundation' => [
            'label' => 'Foundation',
            'rate_cents' => (int) env('RATE_FOUNDATION_CENTS', 4500),
        ],
        'licensure' => [
            'label' => 'Licensure',
            'rate_cents' => (int) env('RATE_LICENSURE_CENTS', 6000),
        ],
        'advanced' => [
            'label' => 'Advanced',
            'rate_cents' => (int) env('RATE_ADVANCED_CENTS', 8000),
        ],
        'doctoral' => [
            'label' => 'Doctoral',
            'rate_cents' => (int) env('RATE_DOCTORAL_CENTS', 10000),
        ],
    ],

    'booking' => [
        'min_hours' => 1,
        'max_hours' => 10,
        // Earliest a session can start, in hours from now.
        'lead_time_hours' => (int) env('BOOKING_LEAD_TIME_HOURS', 24),
        // How far ahead a client can book, in days.
        'max_days_ahead' => (int) env('BOOKING_MAX_DAYS_AHEAD', 60),
        // Session start times offered, in the client's own time zone.
        'first_slot_hour' => 8,
        'last_slot_hour' => 21,
        // How many tutors can run sessions in the same slot.
        'slot_capacity' => (int) env('BOOKING_SLOT_CAPACITY', 3),
    ],

    'session_types' => [
        'exam_prep' => 'Exam prep and practice questions',
        'concept_tutoring' => 'Course concept tutoring',
        'study_plan' => 'Study plan and coaching',
        'feedback' => 'Feedback on your own draft (you write, we coach)',
    ],

    'timezones' => [
        'America/New_York' => 'Eastern (ET)',
        'America/Chicago' => 'Central (CT)',
        'America/Denver' => 'Mountain (MT)',
        'America/Phoenix' => 'Arizona (MST)',
        'America/Los_Angeles' => 'Pacific (PT)',
        'America/Anchorage' => 'Alaska (AKT)',
        'Pacific/Honolulu' => 'Hawaii (HT)',
    ],

];
