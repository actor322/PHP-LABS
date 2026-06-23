<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/csrf.php';

// Требуем авторизацию
requireLogin();

$messageId = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user']['id'];

// Получаем сообщение
$message = getMessageById($messageId);

// Проверяем права
if (!$message || $message['user_id'] !== $userId) {
    header('Location: guestbook.php?error=' . urlencode('Сообщение не найдено или у вас нет прав на его редактирование.'));
    exit;
}

$errors = [];

// Обработка формы редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors['_general'] = ['Повторная отправка формы. Обновите страницу.'];
    } else {
        $validator = new Validator($_POST);
        $validator
            ->required('message', 'Сообщение')
            ->minLength('message', 2, 'Сообщение')
            ->maxLength('message', 1000, 'Сообщение');
        
        if ($validator->isValid()) {
            $newText = trim($_POST['message']);
            
            if (updateMessage($messageId, $newText)) {
                header('Location: guestbook.php?success=updated');
                exit;
            } else {
                $errors['_general'] = ['Ошибка при обновлении сообщения.'];
            }
        } else {
            $errors = $validator->getErrors();
        }
    }
}

$pageTitle = 'Редактирование сообщения';
include __DIR__ . '/includes/header.php';
?>

<h2>✏️ Редактирование сообщения</h2>

<?php if (!empty($errors['_general'])): ?>
    <div class="alert alert-error">
        <?php foreach ($errors['_general'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="message-info">
    <p><strong>👤 Автор:</strong> <?= htmlspecialchars($message['username']) ?></p>
    <p><strong>🕐 Создано:</strong> <?= htmlspecialchars($message['created_at']) ?></p>
    <p><strong>🆔 ID:</strong> #<?= $message['id'] ?></p>
</div>

<form method="POST" class="guestbook-form" novalidate>
    <?= csrf_field() ?>
    
    <div class="form-group <?= isset($errors['message']) ? 'has-error' : '' ?>">
        <label for="edit_message">💬 Текст сообщения:</label>
        <textarea id="edit_message" name="message" rows="6"><?= old('message', $message['message']) ?></textarea>
        <div class="char-counter">
            <span class="char-count">0</span>/1000
        </div>
        <?php if (isset($errors['message'])): ?>
            <div class="field-error">
                <?php foreach ($errors['message'] as $error): ?>
                    <span><?= htmlspecialchars($error) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div style="display: flex; gap: 10px;">
        <button type="submit">💾 Сохранить изменения</button>
        <a href="guestbook.php" class="btn-cancel">❌ Отмена</a>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>