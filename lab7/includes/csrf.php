<?php
/**
 * Защита от CSRF-атак (Cross-Site Request Forgery).
 * Генерирует и проверяет уникальные токены для форм.
 */

/**
 * Генерирует CSRF-токен и сохраняет его в сессии.
 */
function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Создаёт скрытое поле формы с CSRF-токеном.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

/**
 * Проверяет CSRF-токен из формы.
 */
function csrf_verify(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $token = $_POST['_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    
    // Токен используется один раз, затем перегенерируется
    unset($_SESSION['csrf_token']);
    
    if (empty($token) || empty($sessionToken)) {
        return false;
    }
    
    return hash_equals($sessionToken, $token);
}