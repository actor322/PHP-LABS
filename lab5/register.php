<?php
require_once 'includes/auth.php';
initSession();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // Валидация
    if (empty($username) || empty($password)) {
        $error = 'Логин и пароль обязательны для заполнения.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Логин должен быть от 3 до 30 символов.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Логин может содержать только латинские буквы, цифры и знак подчеркивания.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Пароли не совпадают.';
    } else {
        // Проверяем, не занят ли логин
        $users = loadUsers();
        if (isset($users[$username])) {
            $error = 'Пользователь с таким логином уже существует.';
        } else {
            // Хешируем пароль
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if (saveUser($username, $passwordHash)) {
                $success = 'Регистрация прошла успешно! Теперь вы можете <a href="login.php">войти</a>.';
            } else {
                $error = 'Ошибка при сохранении данных. Попробуйте позже.';
            }
        }
    }
}

$pageTitle = 'Регистрация';
include 'includes/header.php';
?>

<h2>Регистрация</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php else: ?>
    <form method="POST" class="auth-form">
        <div class="form-group">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username" required 
                   value="<?= htmlspecialchars($username ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">Подтверждение пароля:</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p style="margin-top: 15px;">
        Уже есть аккаунт? <a href="login.php">Войдите</a>.
    </p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>