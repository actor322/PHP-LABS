<?php
require_once __DIR__ . '/includes/auth.php';
initSession();
$loggedIn = isLoggedIn();
$pageTitle = 'Главная';
include __DIR__ . '/includes/header.php';
?>

<h2>Добро пожаловать в лабораторную работу №6!</h2>

<?php if ($loggedIn): ?>
    <div class="alert alert-success">
        ✅ Вы вошли как <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>.
        <br>
        <a href="guestbook.php">Перейти в гостевую книгу</a>
    </div>
<?php else: ?>
    <div class="alert">
        ℹ️ Вы не авторизованы.
        <br>
        <a href="login.php">Войдите</a> или <a href="register.php">зарегистрируйтесь</a>, 
        чтобы получить доступ к гостевой книге.
    </div>
<?php endif; ?>

<p>В этой лабораторной работе реализованы CRUD-операции с использованием JSON-файла как хранилища данных.</p>

<h3>Возможности:</h3>
<ul>
    <li>✅ Регистрация и авторизация пользователей</li>
    <li>✅ Создание сообщений в гостевой книге (Create)</li>
    <li>✅ Просмотр всех сообщений (Read)</li>
    <li>✅ Редактирование своих сообщений (Update)</li>
    <li>✅ Удаление своих сообщений (Delete)</li>
</ul>

<?php include __DIR__ . '/includes/footer.php'; ?>