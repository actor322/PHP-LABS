<?php
// --- Обработка ошибок и валидация (Шаг 7, 8) ---

require_once 'includes/auth.php';
requireLogin();

// ... остальной код обработки формы
// Проверяем, что запрос пришел методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Если не POST, перенаправляем на гостевую
    header('Location: guestbook.php');
    exit;
}

// Получаем и очищаем данные от пробелов по краям
$username = trim($_POST['username'] ?? '');
$message = trim($_POST['message'] ?? '');

// Проверка на пустые поля
if (empty($username) || empty($message)) {
    // Возвращаемся с сообщением об ошибке (простой способ через GET-параметр)
    header('Location: guestbook.php?error=' . urlencode('Пожалуйста, заполните все поля.'));
    exit;
}

// Проверка на максимальную длину (защита от слишком длинных сообщений)
if (mb_strlen($username) > 50 || mb_strlen($message) > 1000) {
    header('Location: guestbook.php?error=' . urlencode('Слишком длинное имя или сообщение.'));
    exit;
}

// --- Формирование данных и запись в файл (Шаг 4, 5) ---

// Формируем массив с данными одного сообщения
$messageData = [
    'username' => $username,
    'message' => $message,
    'time' => date('d.m.Y H:i:s'), // Добавляем временную метку
    'ip' => $_SERVER['REMOTE_ADDR'] // Можно сохранить IP (опционально)
];

// Преобразуем в JSON для хранения в одной строке файла
$jsonLine = json_encode($messageData, JSON_UNESCAPED_UNICODE) . PHP_EOL;

// Путь к файлу
$dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
$filePath = $dataDir . DIRECTORY_SEPARATOR . 'messages.txt';

// Проверяем, существует ли директория data, и права на запись
if (!is_dir($dataDir)) {
    // Пытаемся создать директорию, если её нет
    if (!mkdir($dataDir, 0755, true)) {
        die('Ошибка сервера: не удалось создать директорию для данных.');
    }
}

// Проверяем, можно ли писать в файл/директорию
if (is_file($filePath) && !is_writable($filePath)) {
    die('Ошибка сервера: нет прав на запись в файл данных.');
}

if (!is_dir($dataDir) || !is_writable($dataDir)) {
    die('Ошибка сервера: нет прав на запись в директорию данных.');
}

// Используем флаги для file_put_contents:
// FILE_APPEND - дозапись в конец файла
// LOCK_EX - эксклюзивная блокировка файла на время записи (защита от race condition)
$result = file_put_contents($filePath, $jsonLine, FILE_APPEND | LOCK_EX);

if ($result === false) {
    // Перенаправляем с ошибкой, если запись не удалась
    header('Location: guestbook.php?error=' . urlencode('Не удалось сохранить сообщение. Попробуйте позже.'));
    exit;
}

// Успех! Перенаправляем обратно на гостевую книгу
header('Location: guestbook.php?success=1');
exit;