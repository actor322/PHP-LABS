<?php
require_once __DIR__ . '/includes/auth.php';
initSession();
$loggedIn = isLoggedIn();
$pageTitle = 'Главная страница';
include __DIR__ . '/includes/header.php';
?>

<h2>Добро пожаловать в лабораторную работу №8!</h2>

<?php if ($loggedIn): ?>
    <div class="alert alert-success">
        ✅ Вы вошли как <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>.
        <br>
        <a href="guestbook.php">Перейти в гостевую книгу</a>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        ℹ️ Вы не авторизованы.
        <br>
        <a href="login.php">Войдите</a> или <a href="register.php">зарегистрируйтесь</a>, 
        чтобы получить доступ к гостевой книге.
    </div>
<?php endif; ?>

<p>
    Это финальная версия веб-приложения, разработанного в рамках лабораторных работ 
    по курсу веб-программирования.
</p>

<h3>Реализованные возможности:</h3>
<ul class="feature-list">
    <li>✅ Регистрация и авторизация пользователей</li>
    <li>✅ CRUD-операции для сообщений гостевой книги</li>
    <li>✅ Серверная валидация данных</li>
    <li>✅ Защита от CSRF-атак</li>
    <li>✅ Обработка ошибок</li>
    <li>✅ Хранение данных в JSON-формате</li>
    <li>✅ Адаптивный интерфейс</li>
</ul>

<h3>Использованные технологии:</h3>
<div class="tech-grid">
    <div class="tech-card">
        <strong>🐘 PHP 8.2+</strong>
        <p>Серверный язык</p>
    </div>
    <div class="tech-card">
        <strong>📊 JSON</strong>
        <p>Хранилище данных</p>
    </div>
    <div class="tech-card">
        <strong>🎨 HTML5 & CSS3</strong>
        <p>Интерфейс</p>
    </div>
    <div class="tech-card">
        <strong>📜 JavaScript</strong>
        <p>Клиентская логика</p>
    </div>
    <div class="tech-card">
        <strong>🔒 Сессии PHP</strong>
        <p>Аутентификация</p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>