<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';
requireLogin();

$messageId = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user']['id'];

// Получаем сообщение
$message = getMessageById($messageId);

// Проверяем, существует ли сообщение и принадлежит ли оно пользователю
if (!$message || $message['user_id'] !== $userId) {
    header('Location: guestbook.php?error=' . urlencode('Сообщение не найдено или у вас нет прав на его редактирование.'));
    exit;
}

$error = '';

// Обработка формы редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newText = trim($_POST['message'] ?? '');
    
    if (empty($newText)) {
        $error = 'Сообщение не может быть пустым.';
    } elseif (mb_strlen($newText) > 1000) {
        $error = 'Сообщение слишком длинное (максимум 1000 символов).';
    } else {
        if (updateMessage($messageId, $newText)) {
            header('Location: guestbook.php?success=updated');
            exit;
        } else {
            $error = 'Ошибка при обновлении сообщения.';
        }
    }
}

$pageTitle = 'Редактирование сообщения';
include __DIR__ . '/includes/header.php';
?>

<h2>✏️ Редактирование сообщения</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="message-info">
    <p><strong>Автор:</strong> <?= htmlspecialchars($message['username']) ?></p>
    <p><strong>Создано:</strong> <?= htmlspecialchars($message['created_at']) ?></p>
</div>

<form method="POST" class="guestbook-form">
    <div class="form-group">
        <label for="edit_message">Текст сообщения:</label>
        <textarea id="edit_message" name="message" rows="6" required><?= htmlspecialchars($message['message']) ?></textarea>
    </div>
    <button type="submit">💾 Сохранить изменения</button>
    <a href="guestbook.php" class="btn-cancel">❌ Отмена</a>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>