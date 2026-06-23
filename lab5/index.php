<?php
require_once __DIR__ . '/includes/auth.php';
initSession();
$loggedIn = isLoggedIn();
$pageTitle = 'Главная страница';
include __DIR__ . '/includes/header.php';
?>

<h2>Добро пожаловать!</h2>

<?php if ($loggedIn): ?>
    <div class="alert alert-success">
        Вы вошли как <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>. 
        Вам доступна <a href="guestbook.php">гостевая книга</a>.
    </div>
<?php else: ?>
    <div class="alert" style="background-color: #fff3cd; color: #856404; border: 1px solid #ffc107;">
        Вы не авторизованы. 
        <a href="login.php">Войдите</a> или 
        <a href="register.php">зарегистрируйтесь</a>, чтобы оставлять сообщения в гостевой книге.
    </div>
<?php endif; ?>

<p>
    Это главная страница нашего многостраничного веб-приложения 
    с системой авторизации.
</p>
<p>
    Теперь часть функционала доступна только после входа в систему.
</p>

<?php include __DIR__ . '/includes/footer.php'; ?>