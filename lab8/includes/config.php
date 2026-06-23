<?php
/**
 * Конфигурация приложения.
 */
return [
    'app' => [
        'name' => 'Лабораторная работа №8',
        'debug' => true,
        'timezone' => 'Europe/Moscow',
    ],
    'database' => [
        'path' => __DIR__ . '/../data/database.json',
    ],
    'session' => [
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    'security' => [
        'password_min_length' => 6,
    ],
    'logging' => [
        'enabled' => true,
        'path' => __DIR__ . '/../logs/app.log',
    ],
];