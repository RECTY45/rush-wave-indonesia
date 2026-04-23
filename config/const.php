<?php

return [
    'roles' => [
        'superadmin',
        'developer',
        'admin',
        'user',
    ],

    'visible_roles' => [
        'superadmin',
        'admin',
        'user',
    ],

    "logo" => [
        "light" => env("LOGO_LIGHT", 'rushwave/logo/LOGO 1.svg'),
        "transparent" => env("LOGO_TRANSPARENT", 'rushwave/logo/LOGO 2.svg'),
        "dark" => env('LOGO_DARK', 'rushwave/logo/LOGO 3.svg'),
    ],

    'app_name' => env('APP_NAME', 'Rush Wave Indonesia'),

    'developer_user' => [
        'muhbintang650@gmail.com',
        'feryfadulrahman@gmail.com',
        'akbar@gmail.com',
        'ugha@gmail.com',
    ],
];
