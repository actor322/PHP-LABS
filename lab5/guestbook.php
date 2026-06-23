<?php
require_once 'includes/auth.php';
requireLogin(); // Эта функция перенаправит на login.php, если пользователь не авторизован

$pageTitle = 'Гостевая книга';
// ... остальной код
$pageTitle = 'Гостевая книга';
include 'includes/header.php';
?>

<h2>Гостевая книга</h2>
<p>Оставьте свое сообщение. Оно будет сохранено на сервере.</p>

<!-- Форма отправки сообщения -->
<form method="POST" action="save_message.php" class="guestbook-form">
    <div class="form-group">
        <label for="username">Ваше имя:</label>
        <input type="text" id="username" name="username" required placeholder="Представьтесь">
    </div>
    <div class="form-group">
        <label for="message">Сообщение:</label>
        <textarea id="message" name="message" rows="4" required placeholder="Текст вашего сообщения..."></textarea>
    </div>
    <button type="submit">Отправить</button>
</form>

<hr>

<h3>Все сообщения (<?= countMessages() ?>):</h3>

<?php
$messages = getMessages();

if (empty($messages)) {
    echo '<p>Пока нет ни одного сообщения. Будьте первым!</p>';
} else {
    // Выводим сообщения в обратном порядке (новые сверху)
    $messages = array_reverse($messages);
    foreach ($messages as $msg) {
        // Функция htmlspecialchars() защищает от XSS-атак
        $safeName = htmlspecialchars($msg['username']);
        $safeMessage = nl2br(htmlspecialchars($msg['message']));
        $safeTime = htmlspecialchars($msg['time']);
        
        echo <<<HTML
        <div class="message">
            <div class="message-header">
                <strong>{$safeName}</strong> 
                <span class="message-time">{$safeTime}</span>
            </div>
            <div class="message-body">{$safeMessage}</div>
        </div>
        HTML;
    }
}

// --- Функции для работы с файлом ---

/**
 * Возвращает путь к файлу с данными.
 */
function getDataFilePath(): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'messages.txt';
}

/**
 * Читает сообщения из файла и возвращает их в виде массива.
 */
function getMessages(): array
{
    $filePath = getDataFilePath();
    
    // Если файл не существует, возвращаем пустой массив
    if (!file_exists($filePath) || !is_readable($filePath)) {
        return [];
    }
    
    // Читаем файл построчно в массив. FILE_IGNORE_NEW_LINES убирает символы переноса строки
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if (empty($lines)) {
        return [];
    }
    
    $messages = [];
    foreach ($lines as $line) {
        // Каждое сообщение хранится как JSON-объект в одной строке
        $decoded = json_decode($line, true);
        if (is_array($decoded)) {
            $messages[] = $decoded;
        }
    }
    return $messages;
}

/**
 * Подсчитывает количество сообщений.
 */
function countMessages(): int
{
    return count(getMessages());
}
?>

<?php include 'includes/footer.php'; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Сообщение успешно сохранено!</div>
<?php endif; ?>