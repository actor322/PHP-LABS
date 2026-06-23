<?php
require_once __DIR__ . '/includes/auth.php';
initSession();

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Валидация
    if (empty($username) || empty($password)) {
        $error = 'Все поля обязательны для заполнения.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Логин должен быть от 3 до 30 символов.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Логин может содержать только латинские буквы, цифры и подчёркивание.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают.';
    } elseif (findUserByUsername($username) !== null) {
        $error = 'Пользователь с таким логином уже существует.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userId = createUser($username, $hash);
        if ($userId) {
            $success = 'Регистрация прошла успешно! Теперь вы можете <a href="login.php">войти</a>.';
        } else {
            $error = 'Ошибка при регистрации. Попробуйте позже.';
        }
    }
}

$pageTitle = 'Регистрация';
include __DIR__ . '/includes/header.php';
?>

<h2>Регистрация нового пользователя</h2>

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
                   placeholder="Придумайте логин">
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required 
                   placeholder="Минимум 6 символов">
        </div>
        <div class="form-group">
            <label for="password_confirm">Подтверждение пароля:</label>
            <input type="password" id="password_confirm" name="password_confirm" required 
                   placeholder="Повторите пароль">
        </div>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p style="margin-top: 15px;">
        Уже есть аккаунт? <a href="login.php">Войдите</a>.
    </p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>