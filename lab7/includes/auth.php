<?php
/**
 * Модуль аутентификации пользователей.
 */
require_once __DIR__ . '/database.php';

/**
 * Запуск сессии с настройками безопасности.
 */
function initSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

/**
 * Проверка учётных данных пользователя.
 */
function authenticateUser(string $username, string $password): ?array
{
    $user = findUserByUsername($username);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return null;
}

/**
 * Проверка, авторизован ли пользователь.
 */
function isLoggedIn(): bool
{
    initSession();
    return isset($_SESSION['user']);
}

/**
 * Требование авторизации: перенаправляет на страницу входа.
 */
function requireLogin(): void
{
    initSession();
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Вход пользователя в систему.
 */
function loginUser(array $user): void
{
    initSession();
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'login_time' => time()
    ];
}

/**
 * Выход пользователя из системы.
 */
function logoutUser(): void
{
    initSession();
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}