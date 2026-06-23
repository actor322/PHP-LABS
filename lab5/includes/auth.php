<?php
/**
 * Модуль аутентификации и управления пользователями.
 * Лабораторная работа №5.
 */

/**
 * Запускает сессию, если она еще не запущена.
 */
function initSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Настройки безопасности cookie сессии
        session_set_cookie_params([
            'lifetime' => 0,            // До закрытия браузера
            'path' => '/',
            'domain' => '',             // Текущий домен
            'secure' => false,          // true, если используется HTTPS
            'httponly' => true,         // Запрещает доступ к cookie из JavaScript
            'samesite' => 'Lax'         // Защита от CSRF
        ]);
        session_start();
    }
}

/**
 * Возвращает путь к файлу с данными пользователей.
 */
function getUsersFilePath(): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'users.txt';
}

/**
 * Загружает всех пользователей из файла.
 * @return array Массив пользователей, где ключ — логин.
 */
function loadUsers(): array
{
    $filePath = getUsersFilePath();
    if (!file_exists($filePath) || !is_readable($filePath)) {
        return [];
    }
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $users = [];
    foreach ($lines as $line) {
        $user = json_decode($line, true);
        if (is_array($user) && isset($user['username'])) {
            $users[$user['username']] = $user;
        }
    }
    return $users;
}

/**
 * Сохраняет нового пользователя в файл.
 */
function saveUser(string $username, string $passwordHash, string $email = ''): bool
{
    $filePath = getUsersFilePath();
    $userData = [
        'username' => $username,
        'password' => $passwordHash,
        'email' => $email,
        'created_at' => date('Y-m-d H:i:s')
    ];
    $jsonLine = json_encode($userData, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    return (bool)file_put_contents($filePath, $jsonLine, FILE_APPEND | LOCK_EX);
}

/**
 * Проверяет учетные данные пользователя.
 * @return array|null Данные пользователя или null, если аутентификация не удалась.
 */
function authenticateUser(string $username, string $password): ?array
{
    $users = loadUsers();
    if (isset($users[$username])) {
        $user = $users[$username];
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }
    return null;
}

/**
 * Проверяет, авторизован ли текущий пользователь.
 */
function isLoggedIn(): bool
{
    initSession();
    return isset($_SESSION['user']);
}

/**
 * Требует авторизацию. Если пользователь не авторизован, перенаправляет на login.php.
 */
function requireLogin(): void
{
    initSession();
    if (!isLoggedIn()) {
        // Сохраняем запрошенную страницу, чтобы вернуться на нее после входа
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Выполняет вход пользователя в систему.
 */
function loginUser(array $user): void
{
    initSession();
    // Защита от атаки фиксации сессии: создаем новый ID сессии
    session_regenerate_id(true);
    
    // Сохраняем данные пользователя в сессию
    $_SESSION['user'] = [
        'username' => $user['username'],
        'email' => $user['email'] ?? '',
        'login_time' => time()
    ];
}

/**
 * Выполняет выход пользователя из системы.
 */
function logoutUser(): void
{
    initSession();
    // Очищаем данные сессии
    $_SESSION = [];
    // Удаляем cookie сессии
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    // Уничтожаем сессию
    session_destroy();
}