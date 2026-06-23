<?php
/**
 * Работа с JSON-хранилищем.
 */

/**
 * Загружает конфигурацию.
 */
function getConfig(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}

/**
 * Загружает базу данных.
 */
function loadDatabase(): array
{
    $config = getConfig();
    $filePath = $config['database']['path'];
    
    if (!file_exists($filePath)) {
        $initialData = ['users' => [], 'messages' => []];
        file_put_contents($filePath, json_encode($initialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $initialData;
    }
    
    $content = file_get_contents($filePath);
    $data = json_decode($content, true);
    
    if (!is_array($data)) {
        return ['users' => [], 'messages' => []];
    }
    
    return $data;
}

/**
 * Сохраняет базу данных.
 */
function saveDatabase(array $data): bool
{
    $config = getConfig();
    $filePath = $config['database']['path'];
    
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return (bool)file_put_contents($filePath, $json, LOCK_EX);
}

/**
 * Поиск пользователя по логину.
 */
function findUserByUsername(string $username): ?array
{
    $db = loadDatabase();
    foreach ($db['users'] as $user) {
        if ($user['username'] === $username) {
            return $user;
        }
    }
    return null;
}

/**
 * Создание пользователя.
 */
function createUser(string $username, string $passwordHash): ?int
{
    $db = loadDatabase();
    
    $maxId = 0;
    foreach ($db['users'] as $user) {
        if ($user['id'] > $maxId) $maxId = $user['id'];
    }
    $newId = $maxId + 1;
    
    $db['users'][] = [
        'id' => $newId,
        'username' => $username,
        'password' => $passwordHash,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return saveDatabase($db) ? $newId : null;
}

/**
 * Получение всех сообщений.
 */
function getMessages(): array
{
    $db = loadDatabase();
    $messages = $db['messages'];
    
    usort($messages, function ($a, $b) {
        return strtotime($b['created_at'] ?? '0') - strtotime($a['created_at'] ?? '0');
    });
    
    return $messages;
}

/**
 * Получение сообщения по ID.
 */
function getMessageById(int $id): ?array
{
    $db = loadDatabase();
    foreach ($db['messages'] as $msg) {
        if ($msg['id'] === $id) return $msg;
    }
    return null;
}

/**
 * Добавление сообщения.
 */
function addMessage(string $username, string $message, ?int $userId = null): ?int
{
    $db = loadDatabase();
    
    $maxId = 0;
    foreach ($db['messages'] as $msg) {
        if ($msg['id'] > $maxId) $maxId = $msg['id'];
    }
    $newId = $maxId + 1;
    
    $db['messages'][] = [
        'id' => $newId,
        'username' => $username,
        'message' => $message,
        'user_id' => $userId,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return saveDatabase($db) ? $newId : null;
}

/**
 * Обновление сообщения.
 */
function updateMessage(int $id, string $newText): bool
{
    $db = loadDatabase();
    
    foreach ($db['messages'] as $key => $msg) {
        if ($msg['id'] === $id) {
            $db['messages'][$key]['message'] = $newText;
            return saveDatabase($db);
        }
    }
    
    return false;
}

/**
 * Удаление сообщения.
 */
function deleteMessage(int $id, int $userId): bool
{
    $db = loadDatabase();
    
    foreach ($db['messages'] as $key => $msg) {
        if ($msg['id'] === $id && $msg['user_id'] === $userId) {
            unset($db['messages'][$key]);
            $db['messages'] = array_values($db['messages']);
            return saveDatabase($db);
        }
    }
    
    return false;
}

/**
 * Количество сообщений.
 */
function countMessages(): int
{
    $db = loadDatabase();
    return count($db['messages']);
}