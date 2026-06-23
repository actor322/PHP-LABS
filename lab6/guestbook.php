<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';
requireLogin();

// Обработка добавления сообщения
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $username = trim($_POST['username'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $userId = $_SESSION['user']['id'] ?? null;
    
    if (empty($username) || empty($message)) {
        $error = 'Пожалуйста, заполните все поля.';
    } elseif (mb_strlen($message) > 1000) {
        $error = 'Сообщение слишком длинное (максимум 1000 символов).';
    } else {
        $newId = addMessage($username, $message, $userId);
        if ($newId) {
            header('Location: guestbook.php?success=added');
            exit;
        } else {
            $error = 'Ошибка при сохранении сообщения.';
        }
    }
}

$pageTitle = 'Гостевая книга';
include __DIR__ . '/includes/header.php';
?>

<h2>Гостевая книга (JSON-хранилище)</h2>

<?php if (isset($_GET['error']) || isset($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_GET['error'] ?? $error ?? '') ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?php
        $successMessages = [
            'added' => '✅ Сообщение успешно добавлено!',
            'updated' => '✏️ Сообщение успешно обновлено!',
            'deleted' => '🗑️ Сообщение успешно удалено!'
        ];
        echo $successMessages[$_GET['success']] ?? 'Операция выполнена успешно!';
        ?>
    </div>
<?php endif; ?>

<!-- Форма добавления сообщения -->
<form method="POST" class="guestbook-form">
    <input type="hidden" name="action" value="add">
    <div class="form-group">
        <label for="msg_username">Ваше имя:</label>
        <input type="text" id="msg_username" name="username" required 
               value="<?= htmlspecialchars($_SESSION['user']['username']) ?>" readonly>
    </div>
    <div class="form-group">
        <label for="msg_text">Сообщение:</label>
        <textarea id="msg_text" name="message" rows="4" required 
                  placeholder="Введите ваше сообщение..."></textarea>
    </div>
    <button type="submit">📝 Отправить сообщение</button>
</form>

<hr>

<?php
// Получаем все сообщения
$allMessages = getMessages();
$messageCount = countMessages();
?>

<h3>📋 Все сообщения (<?= $messageCount ?>)</h3>

<?php if (empty($allMessages)): ?>
    <div class="empty-state">
        <p>📭 Пока нет ни одного сообщения. Будьте первым!</p>
    </div>
<?php else: ?>
    <?php foreach ($allMessages as $msg): ?>
        <div class="message">
            <div class="message-header">
                <strong>👤 <?= htmlspecialchars($msg['username']) ?></strong>
                <span class="message-time">🕐 <?= htmlspecialchars($msg['created_at']) ?></span>
            </div>
            <div class="message-body">
                <?= nl2br(htmlspecialchars($msg['message'])) ?>
            </div>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] === $msg['user_id']): ?>
                <div class="message-actions">
                    <a href="edit_message.php?id=<?= $msg['id'] ?>" class="btn-edit">✏️ Редактировать</a>
                    <a href="delete_message.php?id=<?= $msg['id'] ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Вы уверены, что хотите удалить это сообщение?')">
                       🗑️ Удалить
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>