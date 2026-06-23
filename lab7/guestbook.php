<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/csrf.php';

requireLogin();

$errors = [];

// Обработка добавления сообщения
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!csrf_verify()) {
        $errors['_general'] = ['Повторная отправка формы. Обновите страницу и попробуйте снова.'];
    } else {
        $validator = new Validator($_POST);
        $validator
            ->required('username', 'Имя')
            ->maxLength('username', 50, 'Имя')
            ->required('message', 'Сообщение')
            ->minLength('message', 2, 'Сообщение')
            ->maxLength('message', 1000, 'Сообщение');
        
        if ($validator->isValid()) {
            $username = trim($_POST['username']);
            $message = trim($_POST['message']);
            $userId = $_SESSION['user']['id'] ?? null;
            
            try {
                $newId = addMessage($username, $message, $userId);
                if ($newId) {
                    header('Location: guestbook.php?success=added');
                    exit;
                } else {
                    $errors['_general'] = ['Ошибка при сохранении сообщения.'];
                }
            } catch (RuntimeException $e) {
                $errors['_general'] = [$e->getMessage()];
            }
        } else {
            $errors = $validator->getErrors();
        }
    }
}

$pageTitle = 'Гостевая книга';
include __DIR__ . '/includes/header.php';
?>

<h2>📖 Гостевая книга</h2>

<?php if (!empty($errors['_general'])): ?>
    <div class="alert alert-error">
        <?php foreach ($errors['_general'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_GET['error']) ?>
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
        echo $successMessages[$_GET['success']] ?? 'Операция выполнена!';
        ?>
    </div>
<?php endif; ?>

<!-- Форма добавления -->
<form method="POST" class="guestbook-form" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    
    <div class="form-group <?= isset($errors['username']) ? 'has-error' : '' ?>">
        <label for="msg_username">👤 Ваше имя:</label>
        <input type="text" id="msg_username" name="username" 
               value="<?= old('username', $_SESSION['user']['username']) ?>" 
               readonly>
        <?php if (isset($errors['username'])): ?>
            <div class="field-error">
                <?php foreach ($errors['username'] as $error): ?>
                    <span><?= htmlspecialchars($error) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="form-group <?= isset($errors['message']) ? 'has-error' : '' ?>">
        <label for="msg_text">💬 Сообщение (максимум 1000 символов):</label>
        <textarea id="msg_text" name="message" rows="4" 
                  placeholder="Введите ваше сообщение..."><?= old('message') ?></textarea>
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
    
    <button type="submit">📝 Отправить сообщение</button>
</form>

<hr>

<?php
try {
    $allMessages = getMessages();
    $messageCount = countMessages();
} catch (RuntimeException $e) {
    $allMessages = [];
    $messageCount = 0;
    echo '<div class="alert alert-error">' . htmlspecialchars($e->getMessage()) . '</div>';
}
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
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] === ($msg['user_id'] ?? null)): ?>
                <div class="message-actions">
                    <a href="edit_message.php?id=<?= $msg['id'] ?>" class="btn-edit">✏️ Редактировать</a>
                    <a href="delete_message.php?id=<?= $msg['id'] ?>&token=<?= csrf_token() ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Удалить это сообщение?')">🗑️ Удалить</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>