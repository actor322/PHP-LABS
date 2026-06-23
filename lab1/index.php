<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №1: Основы PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f4f4f4;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .static-text { color: #333; }
        .dynamic-text { 
            color: #0056b3; 
            font-weight: bold; 
            background-color: #e7f3ff;
            padding: 10px;
            border-left: 4px solid #007bff;
            margin: 15px 0;
        }
        h1, h2 { color: #007bff; }
    </style>
</head>
<body>

    <h1>Добро пожаловать в мир PHP!</h1>
    <p class="static-text">
        Это статический текст, который всегда одинаков. 

    </p>
    <hr>

    <h2>Динамический контент</h2>
    <!-- Встраивание PHP-кода для динамического содержимого -->
    
    <div class="dynamic-text">
        <?php

            echo "<p>Динамический текст</p>";
            
            // Функция date() форматирует дату и время
            $currentDateTime = date('d.m.Y, H:i:s');
            $dayOfWeek = date('l'); // Полное название дня недели
            
            echo "<p>Сегодня: <strong>$dayOfWeek, $currentDateTime</strong>.</p>";
            
            // Дополнительный динамический вывод
            $number = 42;
            $square = $number * $number;
            echo "<p>Небольшое вычисление: Квадрат числа <strong>$number</strong> равен <strong>$square</strong>.</p>";
            
            // Использование краткого синтаксиса 
        ?>
    </div>

    <p>
        Версия PHP на этом сервере: 
        <strong><?= phpversion() ?></strong>.
        <!-- <?= phpversion() ?> — это краткая запись для <?php echo phpversion(); ?> -->
    </p>

</body>
</html>