<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/csrf.php';

initSession();

// Если уже авторизован - на главную
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверка CSRF-токена
    if (!csrf_verify()) {
        $errors['_general'] = ['Обнаружена повторная отправка формы. Пожалуйста, обновите страницу.'];
    } else {
        $validator = new Validator($_POST);
        $validator
            ->required('username', 'Логин')
            ->required('password', 'Пароль');
        
        if ($validator->isValid()) {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            
            $user = authenticateUser($username, $password);
            if ($user) {
                loginUser($user);
                $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
                exit;
            } else {
                $errors['_general'] = ['Неверный логин или пароль.'];
            }
        } else {
            $errors = $validator->getErrors();
        }
    }
}

$pageTitle = 'Вход в систему';
include __DIR__ . '/includes/header.php';
?>

<h2>🔑 Вход в систему</h2>

<?php if (!empty($errors['_general'])): ?>
    <div class="alert alert-error">
        <?php foreach ($errors['_general'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" class="auth-form" novalidate>
    <?= csrf_field() ?>
    
    <div class="form-group <?= isset($errors['username']) ? 'has-error' : '' ?>">
        <label for="username">👤 Логин:</label>
        <input type="text" id="username" name="username" 
               value="<?= old('username') ?>"
               placeholder="Введите ваш логин"
               autocomplete="username">
        <?php if (isset($errors['username'])): ?>
            <div class="field-error">
                <?php foreach ($errors['username'] as $error): ?>
                    <span><?= htmlspecialchars($error) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
        <label for="password">🔒 Пароль:</label>
        <input type="password" id="password" name="password" 
               placeholder="Введите ваш пароль"
               autocomplete="current-password">
        <?php if (isset($errors['password'])): ?>
            <div class="field-error">
                <?php foreach ($errors['password'] as $error): ?>
                    <span><?= htmlspecialchars($error) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <button type="submit">🚪 Войти</button>
</form>

<p style="margin-top: 15px;">
    Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a>.
</p>

<?php include __DIR__ . '/includes/footer.php'; ?>