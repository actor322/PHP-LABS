<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';

// Требуем авторизацию
requireLogin();

$messageId = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user']['id'];

// Пытаемся удалить сообщение
if (deleteMessage($messageId, $userId)) {
    header('Location: guestbook.php?success=deleted');
} else {
    header('Location: guestbook.php?error=' . urlencode('Не удалось удалить сообщение.'));
}
exit;