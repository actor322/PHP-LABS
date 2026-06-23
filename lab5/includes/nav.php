<?php
require_once __DIR__ . '/auth.php';
initSession();
$loggedIn = isLoggedIn();
$currentUser = $loggedIn ? $_SESSION['user']['username'] : '';
?>

<nav class="main-nav">
    <ul>
        <li>
            <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                Главная
            </a>
        </li>
        <li>
            <a href="about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">
                О проекте
            </a>
        </li>
        <li>
            <a href="contact.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">
                Контакты
            </a>
        </li>
        
        <?php if ($loggedIn): ?>
            <!-- Пункты для авторизованных -->
            <li>
                <a href="guestbook.php" class="<?= basename($_SERVER['PHP_SELF']) == 'guestbook.php' ? 'active' : '' ?>">
                    Гостевая книга
                </a>
            </li>
            <li style="margin-left: auto;">
                <span style="color: #1abc9c; padding: 12px 10px; display: block;">
                    👤 <?= htmlspecialchars($currentUser) ?>
                </span>
            </li>
            <li>
                <a href="logout.php" style="color: #e74c3c;">Выйти</a>
            </li>
        <?php else: ?>
            <!-- Пункты для гостей -->
            <li style="margin-left: auto;">
                <a href="login.php" class="<?= basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : '' ?>">
                    Войти
                </a>
            </li>
            <li>
                <a href="register.php" class="<?= basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : '' ?>">
                    Регистрация
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>