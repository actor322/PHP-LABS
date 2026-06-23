<?php
require_once 'includes/auth.php';
logoutUser();
// После выхода перенаправляем на главную
header('Location: index.php');
exit;