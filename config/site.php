<?php

return [
    'name' => env('SITE_NAME', 'Verity'),
    'default_locale' => 'ro',
    'languages' => [
        'ro' => 'site.languages.ro',
        'en' => 'site.languages.en',
        'de' => 'site.languages.de',
    ],
    'phone' => env('SITE_PHONE', '+40 000 000 000'),
    'email' => env('SITE_EMAIL', 'contact@example.com'),
    'services' => [
        ['key' => 'repairs', 'icon' => 'wrench'],
        ['key' => 'upgrades', 'icon' => 'cpu'],
        ['key' => 'networks', 'icon' => 'wifi-high'],
        ['key' => 'data', 'icon' => 'hard-drive'],
    ],
];
