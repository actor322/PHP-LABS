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
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверка CSRF-токена
    if (!csrf_verify()) {
        $errors['_general'] = ['Обнаружена повторная отправка формы. Пожалуйста, обновите страницу и попробуйте снова.'];
    } else {
        // Создаём валидатор
        $validator = new Validator($_POST);
        
        $validator
            ->required('username', 'Логин')
            ->minLength('username', 3, 'Логин')
            ->maxLength('username', 30, 'Логин')
            ->regex(
                'username',
                '/^[a-zA-Z0-9_]+$/',
                'Логин может содержать только латинские буквы, цифры и знак подчёркивания.',
                'Логин'
            )
            ->required('password', 'Пароль')
            ->minLength('password', 6, 'Пароль')
            ->maxLength('password', 100, 'Пароль')
            ->required('password_confirm', 'Подтверждение пароля')
            ->matches('password', 'password_confirm', 'Пароли');
        
        if ($validator->isValid()) {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            
            // Проверка на существующего пользователя
            if (findUserByUsername($username) !== null) {
                $errors['username'] = ['Пользователь с таким логином уже существует.'];
            } else {
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $userId = createUser($username, $hash);
                    
                    if ($userId) {
                        $success = 'Регистрация прошла успешно! Теперь вы можете <a href="login.php">войти</a>.';
                        // Очищаем POST-данные, чтобы форма не показывала старые значения
                        $_POST = [];
                    } else {
                        $errors['_general'] = ['Ошибка при регистрации. Попробуйте позже.'];
                    }
                } catch (RuntimeException $e) {
                    $errors['_general'] = [$e->getMessage()];
                }
            }
        } else {
            $errors = $validator->getErrors();
        }
    }
}

$pageTitle = 'Регистрация';
include __DIR__ . '/includes/header.php';
?>

<h2>📝 Регистрация нового пользователя</h2>

<?php if (!empty($errors['_general'])): ?>
    <div class="alert alert-error">
        <?php foreach ($errors['_general'] as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php else: ?>
    <form method="POST" class="auth-form" novalidate>
        <?= csrf_field() ?>
        
        <div class="form-group <?= isset($errors['username']) ? 'has-error' : '' ?>">
            <label for="username">👤 Логин:</label>
            <input type="text" id="username" name="username" 
                   value="<?= old('username') ?>"
                   placeholder="Придумайте логин (3-30 символов)">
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
                   placeholder="Минимум 6 символов">
            <?php if (isset($errors['password'])): ?>
                <div class="field-error">
                    <?php foreach ($errors['password'] as $error): ?>
                        <span><?= htmlspecialchars($error) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="form-group <?= isset($errors['password_confirm']) ? 'has-error' : '' ?>">
            <label for="password_confirm">🔒 Подтверждение пароля:</label>
            <input type="password" id="password_confirm" name="password_confirm" 
                   placeholder="Повторите пароль">
            <?php if (isset($errors['password_confirm'])): ?>
                <div class="field-error">
                    <?php foreach ($errors['password_confirm'] as $error): ?>
                        <span><?= htmlspecialchars($error) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <button type="submit">✅ Зарегистрироваться</button>
    </form>
    
    <p style="margin-top: 15px;">
        Уже есть аккаунт? <a href="login.php">Войдите</a>.
    </p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>