<?php
/**
 * Инициализация приложения.
 * Загружает конфигурацию, запускает сессию, устанавливает обработчики ошибок.
 */

// Загружаем конфигурацию
$config = require __DIR__ . '/config.php';

// Устанавливаем часовой пояс
date_default_timezone_set($config['app']['timezone']);

// Настройка отображения ошибок в зависимости от режима
if ($config['app']['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
}

// Запуск сессии
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params($config['session']);
    session_start();
}

/**
 * Функция для получения значения из конфигурации.
 */
function config(string $key, $default = null)
{
    global $config;
    $keys = explode('.', $key);
    $value = $config;
    
    foreach ($keys as $k) {
        if (!is_array($value) || !isset($value[$k])) {
            return $default;
        }
        $value = $value[$k];
    }
    
    return $value;
}