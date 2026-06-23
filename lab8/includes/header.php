<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Лаб. №8' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="main-header">
            <h1>🔬 Лабораторная работа №8</h1>
            <p>Финальная версия приложения</p>
        </header>
        
        <?php include __DIR__ . '/nav.php'; ?>
        
        <main class="content">