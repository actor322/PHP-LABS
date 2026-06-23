<?php
require_once __DIR__ . '/includes/auth.php';
initSession();
$pageTitle = 'О проекте';
include __DIR__ . '/includes/header.php';
?>

<h2>ℹ️ О проекте</h2>

<div class="about-section">
    <h3>📋 Описание</h3>
    <p>
        Это веб-приложение разработано в рамках лабораторных работ по курсу 
        "Веб-программирование" и представляет собой полноценное приложение 
        с регистрацией пользователей, авторизацией и гостевой книгой.
    </p>
    
    <h3>🔧 Технологии</h3>
    <div class="tech-grid">
        <div class="tech-card">
            <strong>🐘 PHP 8.2+</strong>
            <p>Серверный язык программирования</p>
        </div>
        <div class="tech-card">
            <strong>📊 JSON</strong>
            <p>Формат хранения данных</p>
        </div>
        <div class="tech-card">
            <strong>🎨 HTML5 & CSS3</strong>
            <p>Интерфейс пользователя</p>
        </div>
        <div class="tech-card">
            <strong>📜 JavaScript</strong>
            <p>Клиентская валидация и UX</p>
        </div>
        <div class="tech-card">
            <strong>🔒 Сессии PHP</strong>
            <p>Аутентификация пользователей</p>
        </div>
    </div>
    
    <h3>✅ Реализованный функционал</h3>
    <ul class="feature-list">
        <li>Регистрация новых пользователей с валидацией данных</li>
        <li>Авторизация и управление сессиями</li>
        <li>Защита страниц от неавторизованного доступа</li>
        <li>Гостевая книга с CRUD-операциями</li>
        <li>Серверная валидация всех входящих данных</li>
        <li>Защита от CSRF-атак</li>
        <li>Обработка ошибок и логирование</li>
    </ul>
    
    <h3>🔐 Безопасность</h3>
    <ul>
        <li>Пароли хешируются алгоритмом bcrypt</li>
        <li>Все пользовательские данные экранируются при выводе</li>
        <li>CSRF-токены для всех форм</li>
        <li>Служебные файлы защищены от прямого доступа</li>
        <li>Конфигурация отделена от кода</li>
    </ul>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>