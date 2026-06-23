<?php
/**
 * Работа с JSON-файлом как с базой данных.
 * Поддерживает CRUD-операции для пользователей и сообщений.
 */

/**
 * Возвращает путь к файлу базы данных.
 */
function getDatabasePath(): string
{
    return __DIR__ . '/../data/database.json';
}

/**
 * Загружает все данные из JSON-файла.
 */
function loadDatabase(): array
{
    $filePath = getDatabasePath();
    
    if (!file_exists($filePath)) {
        // Если файла нет, создаём с начальной структурой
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
 * Сохраняет данные в JSON-файл.
 */
function saveDatabase(array $data): bool
{
    $filePath = getDatabasePath();
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return (bool)file_put_contents($filePath, $json, LOCK_EX);
}

// ==========================================
// CRUD для пользователей
// ==========================================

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
 * Поиск пользователя по ID.
 */
function findUserById(int $id): ?array
{
    $db = loadDatabase();
    foreach ($db['users'] as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }
    return null;
}

/**
 * Создание нового пользователя.
 */
function createUser(string $username, string $passwordHash): ?int
{
    $db = loadDatabase();
    
    // Проверяем, что пользователь не существует
    if (findUserByUsername($username) !== null) {
        return null;
    }
    
    // Генерируем новый ID (максимальный существующий + 1)
    $maxId = 0;
    foreach ($db['users'] as $user) {
        if ($user['id'] > $maxId) {
            $maxId = $user['id'];
        }
    }
    $newId = $maxId + 1;
    
    // Создаём запись
    $newUser = [
        'id' => $newId,
        'username' => $username,
        'password' => $passwordHash,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $db['users'][] = $newUser;
    
    if (saveDatabase($db)) {
        return $newId;
    }
    
    return null;
}

// ==========================================
// CRUD для сообщений
// ==========================================

/**
 * Получение всех сообщений, отсортированных по дате (новые сверху).
 */
function getMessages(): array
{
    $db = loadDatabase();
    $messages = $db['messages'];
    
    // Сортируем по created_at в обратном порядке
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
        if ($msg['id'] === $id) {
            return $msg;
        }
    }
    return null;
}

/**
 * Добавление нового сообщения.
 */
function addMessage(string $username, string $message, ?int $userId = null): ?int
{
    $db = loadDatabase();
    
    $maxId = 0;
    foreach ($db['messages'] as $msg) {
        if ($msg['id'] > $maxId) {
            $maxId = $msg['id'];
        }
    }
    $newId = $maxId + 1;
    
    $newMessage = [
        'id' => $newId,
        'username' => $username,
        'message' => $message,
        'user_id' => $userId,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $db['messages'][] = $newMessage;
    
    if (saveDatabase($db)) {
        return $newId;
    }
    
    return null;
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
            // Переиндексируем массив
            $db['messages'] = array_values($db['messages']);
            return saveDatabase($db);
        }
    }
    
    return false;
}

/**
 * Подсчёт количества сообщений.
 */
function countMessages(): int
{
    $db = loadDatabase();
    return count($db['messages']);
}