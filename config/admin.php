<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin sidebar
    |--------------------------------------------------------------------------
    |
    | Each link: route name, label, icon and, when only some people may open
    | it, the ability that is needed.
    |
    */

    'menu' => [
        'Client desk' => [
            ['admin.dashboard', 'Dashboard', 'map', null],
            ['admin.chat.index', 'Live chat', 'chat', null],
            ['admin.leads.index', 'Leads', 'users', null],
            ['admin.consultations.index', 'Consultations', 'calendar', null],
            ['admin.cases.index', 'Cases', 'passport', null],
        ],
        'Website' => [
            ['admin.services.index', 'Services', 'briefcase', null],
            ['admin.packages.index', 'Packages', 'wallet', null],
            ['admin.countries.index', 'Countries', 'globe', null],
            ['admin.programs.index', 'Programs', 'plane', null],
            ['admin.eligibility-forms.index', 'Eligibility forms', 'target', null],
            ['admin.posts.index', 'Blog posts', 'doc', null],
            ['admin.stories.index', 'Success stories', 'star', null],
            ['admin.faqs.index', 'FAQs', 'question', null],
            ['admin.team.index', 'Team', 'handshake', null],
        ],
        'Office' => [
            ['admin.case-stages.index', 'Case stages', 'route', null],
            ['admin.activity-logs.index', 'Activity log', 'clock', null],
            ['admin.users.index', 'Users', 'shield', 'manage-office'],
            ['admin.settings.index', 'Settings', 'settings', 'manage-office'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Page banners
    |--------------------------------------------------------------------------
    |
    | Photo, help line, name and section shown on top of each area.
    |
    */

    'areas' => [
        'chat' => ['ie', 'Visitors waiting on the website. Reply here and they see it straight away.', 'Live chat', 'Client desk'],
        'leads' => ['nz', 'Everyone who checked their eligibility, booked or wrote to you, and what they asked about.', 'Leads', 'Client desk'],
        'consultations' => ['pk', 'Calls and office visits booked from the website.', 'Consultations', 'Client desk'],
        'cases' => ['us', 'Open files. Clients follow the stage you set here in the case tracker.', 'Cases', 'Client desk'],
        'services' => ['au', 'What you offer. Each one has its own page on the website.', 'Services', 'Website'],
        'packages' => ['ie', 'Priced options inside each service. Clients ask for one by name.', 'Packages', 'Website'],
        'countries' => ['au', 'The destinations shown as gates on the website.', 'Countries', 'Website'],
        'programs' => ['nz', 'Visa programmes, their checklists and their eligibility checks.', 'Programs', 'Website'],
        'eligibility-forms' => ['ie', 'The questions and scoring behind each eligibility check.', 'Eligibility forms', 'Website'],
        'posts' => ['au', 'Guides and updates published on the website.', 'Blog posts', 'Website'],
        'stories' => ['us', 'Client journeys, published only with consent.', 'Success stories', 'Website'],
        'faqs' => ['pk', 'Answers shown on the home, about and programme pages.', 'FAQs', 'Website'],
        'team' => ['nz', 'The people clients meet on the about page.', 'Team', 'Website'],
        'case-stages' => ['ie', 'The stops every case passes through, in order.', 'Case stages', 'Office'],
        'activity-logs' => ['us', 'Who changed what, and when.', 'Activity log', 'Office'],
        'users' => ['nz', 'People who can sign in to this office.', 'Users', 'Office'],
        'settings' => ['pk', 'Phone, address and licence shown across the website.', null, 'Office'],
    ],

];
