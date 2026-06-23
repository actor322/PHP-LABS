<?php
require_once __DIR__ . '/includes/auth.php';
initSession();
$pageTitle = 'Контакты';
include __DIR__ . '/includes/header.php';
?>

<h2>📞 Контактная информация</h2>

<div class="contact-grid">
    <div class="contact-card">
        <h3>🏫 Учебное заведение</h3>
        <p>Кафедра информационных технологий</p>
    </div>
    
    <div class="contact-card">
        <h3>📍 Адрес</h3>
        <p>Учебный корпус №4, аудитория 404</p>
    </div>
    
    <div class="contact-card">
        <h3>📧 Электронная почта</h3>
        <p><a href="mailto:example@university.edu">example@university.edu</a></p>
    </div>
    
    <div class="contact-card">
        <h3>🕐 Часы консультаций</h3>
        <p>Понедельник – Пятница</p>
        <p>14:00 – 16:00</p>
    </div>
    
    <div class="contact-card">
        <h3>📱 Телефон</h3>
        <p>+7 (XXX) XXX-XX-XX</p>
    </div>
</div>

<div class="note" style="margin-top: 30px;">
    <h3>📝 Примечание</h3>
    <p>
        Если у вас возникли вопросы по лабораторным работам или веб-программированию,
        вы можете обратиться к преподавателю в указанные часы или отправить вопрос 
        по электронной почте.
    </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>