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
        <!-- Новый пункт меню -->
        <li>
            <a href="guestbook.php" class="<?= basename($_SERVER['PHP_SELF']) == 'guestbook.php' ? 'active' : '' ?>">
                Гостевая книга
            </a>
        </li>
    </ul>
</nav>