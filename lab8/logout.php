<?php
require_once __DIR__ . '/includes/auth.php';

// Выполняем выход
logoutUser();

// Перенаправляем на главную
header('Location: index.php');
exit;