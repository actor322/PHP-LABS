<?php
require_once 'includes/auth.php';
initSession();

$error = '';

// Если пользователь уже авторизован, перенаправляем на главную
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Введите логин и пароль.';
    } else {
        $user = authenticateUser($username, $password);
        if ($user) {
            loginUser($user);
            // Перенаправляем туда, откуда пришли, или на главную
            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}

$pageTitle = 'Вход';
include 'includes/header.php';
?>

<h2>Вход в систему</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="auth-form">
    <div class="form-group">
        <label for="username">Логин:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Войти</button>
</form>

<p style="margin-top: 15px;">
    Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a>.
</p>

<?php include 'includes/footer.php'; ?>