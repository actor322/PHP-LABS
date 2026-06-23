<?php

/**
 * Логирование ошибок базы данных.
 */
function logDatabaseError(string $message, array $context = []): void
{
    $logDir = __DIR__ . '/../data';
    $logFile = $logDir . '/error.log';
    
    $logEntry = date('Y-m-d H:i:s') . ' | ' . $message;
    if (!empty($context)) {
        $logEntry .= ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE);
    }
    $logEntry .= PHP_EOL;
    
    @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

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
        $initialData = ['users' => [], 'messages' => []];
        $result = @file_put_contents($filePath, json_encode($initialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        if ($result === false) {
            logDatabaseError('Не удалось создать файл базы данных', ['path' => $filePath]);
            throw new RuntimeException('Системная ошибка. Попробуйте позже.');
        }
        return $initialData;
    }
    
    if (!is_readable($filePath)) {
        logDatabaseError('Файл базы данных недоступен для чтения', ['path' => $filePath]);
        throw new RuntimeException('Системная ошибка. Попробуйте позже.');
    }
    
    $content = @file_get_contents($filePath);
    if ($content === false) {
        logDatabaseError('Не удалось прочитать файл базы данных', ['path' => $filePath]);
        throw new RuntimeException('Системная ошибка. Попробуйте позже.');
    }
    
    $data = json_decode($content, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        logDatabaseError('Ошибка декодирования JSON', [
            'path' => $filePath,
            'error' => json_last_error_msg()
        ]);
        throw new RuntimeException('База данных повреждена. Обратитесь к администратору.');
    }
    
    if (!is_array($data)) {
        return ['users' => [], 'messages' => []];
    }
    
    // Гарантируем, что ключи существуют
    $data['users'] = $data['users'] ?? [];
    $data['messages'] = $data['messages'] ?? [];
    
    return $data;
}

function saveDatabase(array $data): bool
{
    $filePath = getDatabasePath();
    
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        logDatabaseError('Ошибка кодирования JSON', ['error' => json_last_error_msg()]);
        throw new RuntimeException('Ошибка при сохранении данных.');
    }
    
    $result = @file_put_contents($filePath, $json, LOCK_EX);
    if ($result === false) {
        logDatabaseError('Не удалось записать файл базы данных', ['path' => $filePath]);
        throw new RuntimeException('Ошибка при сохранении данных.');
    }
    
    return true;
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