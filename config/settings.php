<?php

define('ROOT_PATH', dirname(__DIR__));


define('TEMPLATES_PATH', ROOT_PATH . '/templates');

return $param = [
    'site' => [
        'name' => 'Mango Craft',
        'base_url' => '',
        'timezone' => 'Europe/Bucharest',
        'items_per_page' => 10,
        'accent' => '#00FF00'
    ],
    'paths' => [
        'content' => ROOT_PATH . '/content',
        'views'   => ROOT_PATH . '/resources/views',
        'public'  => ROOT_PATH . '/public',
        'media'   => ROOT_PATH . '/public/media/uploads'
    ],
    'admin' => [
        'login' => 'admin',
        'password_hash' => password_hash('admin', PASSWORD_DEFAULT),
        'session_key' => 'cyber_team_admin',
        'csrf_key' => 'cyber_team_csrf'
    ]
];