<?php

return [
    'name' => 'White House The Gym',
    'brand_message' => 'Your Second Home',
    'environment' => getenv('APP_ENV') ?: 'local',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'Europe/Rome',
    'base_url' => rtrim(getenv('APP_URL') ?: 'http://localhost/WhiteGym', '/'),
    'currency' => 'EUR',
    'roles' => [
        'admin' => 'admin',
        'member' => 'member',
        'trainer' => 'trainer',
    ],
    'upload_max_bytes' => 10485760,
];
