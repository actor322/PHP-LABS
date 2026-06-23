<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Динамический заголовок страницы -->
    <title><?= isset($pageTitle) ? $pageTitle : 'Мой сайт' ?> | Лабораторная №3</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="main-header">
            <h1>Лабораторная работа №3</h1>
            <p>Многостраничное приложение с шаблонами</p>
        </header>
        
        <!-- Подключаем навигационное меню -->
        <?php include 'nav.php'; ?>
        
        <main class="content">