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

    /*
    | No cron on your hosting? Leave WEB_CRON on and the hourly housekeeping
    | (freeing slots held by unpaid bookings) runs on normal site traffic.
    | CRON_TOKEN enables https://your-domain/cron/{token} for a free external
    | pinger such as cron-job.org.
    */
    'web_cron' => (bool) env('WEB_CRON', true),
    'cron_token' => env('CRON_TOKEN'),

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
        'assignment_walkthrough' => 'Assignment requirements walkthrough',
        'feedback' => 'Live feedback on your own draft',
    ],

    /*
    | Written feedback services. Clients upload their own work or an
    | assignment brief and get comments back. We never write, rewrite or
    | complete work that will be submitted for a grade.
    | pricing "per_1000" charges rate_cents per started 1,000 words.
    */
    'support_types' => [
        'draft_feedback' => [
            'label' => 'Draft feedback',
            'summary' => 'Comments on a paper, care plan or project you wrote, covering structure, argument, evidence and clarity.',
            'pricing' => 'per_1000',
            'rate_cents' => (int) env('RATE_DRAFT_FEEDBACK_CENTS', 3000),
            'needs' => 'draft',
            'includes' => [
                'Margin comments on structure, argument and use of evidence',
                'A summary of strengths and the top things to revise',
                'Pointers on clarity and academic tone, with examples from your text',
                'Check against your rubric if you upload it',
            ],
        ],
        'apa_review' => [
            'label' => 'APA formatting and citation review',
            'summary' => 'We check your paper against APA 7 and flag what to fix: title page, headings, in-text citations and references.',
            'pricing' => 'per_1000',
            'rate_cents' => (int) env('RATE_APA_REVIEW_CENTS', 2000),
            'needs' => 'draft',
            'includes' => [
                'Title page, headings, margins and page numbers checked',
                'In-text citations matched against your reference list',
                'Reference entries flagged with the APA 7 rule to apply',
                'A short checklist so you can fix future papers yourself',
            ],
        ],
        'research_help' => [
            'label' => 'Research and paper planning help',
            'summary' => 'Help finding and judging sources, building a database search strategy and planning your paper from your own outline or brief.',
            'pricing' => 'flat',
            'rate_cents' => (int) env('RATE_RESEARCH_HELP_CENTS', 6000),
            'needs' => 'brief',
            'includes' => [
                'Suggested databases (CINAHL, PubMed and others), keywords and MeSH terms',
                'A starter list of sources for you to read and evaluate',
                'Tips on judging evidence levels and source quality',
                'Feedback on your own outline or plan, if you upload one',
            ],
        ],
    ],

    'turnarounds' => [
        'standard' => ['label' => 'Standard (5 days)', 'hours' => 120, 'multiplier' => 1.0],
        'priority' => ['label' => 'Priority (3 days)', 'hours' => 72, 'multiplier' => 1.25],
        'rush' => ['label' => 'Rush (48 hours)', 'hours' => 48, 'multiplier' => 1.5],
    ],

    'uploads' => [
        'max_files' => 5,
        'max_kb' => 10240,
        'mimes' => ['pdf', 'doc', 'docx', 'odt', 'rtf', 'txt', 'pptx', 'xlsx'],
        'max_words' => 20000,
    ],

    'citation_styles' => ['APA 7', 'APA 6', 'AMA', 'Other'],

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
