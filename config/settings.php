<?php

// Получаем абсолютный путь до корня проекта (на уровень выше config/)
define('ROOT_PATH', dirname(__DIR__));

// Определяем путь до папки templates
define('TEMPLATES_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'templates');
return $param =[
    'site' => [
        'name' => 'Iron Gym',
        'base_url' => '',
        'timezone' => 'Europe/Bucharest',
        'items_per_page' => 10,
        'accent' => '#00FF00'
    ],
    'paths' => [
        'content' => dirname(__DIR__) . '/content',
        'views' => dirname(__DIR__) . '/resources/views',
        'public' => dirname(__DIR__) . '/public',
        'media' => dirname(__DIR__) . '/public/media/uploads'
    ],
    'admin' => [
        'login' => 'admin',

        'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),

        'session_key' => 'iron_gym_admin',
        'csrf_key' => 'iron_gym_csrf'
    ]
];
