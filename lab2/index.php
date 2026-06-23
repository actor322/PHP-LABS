<?php
$name = '';
$birthYear = '';
$errorMessage = '';
$resultMessage = '';

// Проверяем, был ли запрос отправлен методом POST.
// $_SERVER["REQUEST_METHOD"] содержит метод текущего запроса.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   
    // Используем оператор объединения с null (??) для избежания ошибок, 
    // если поле вдруг не было отправлено.
    $name = $_POST['user_name'] ?? '';
    $birthYear = $_POST['birth_year'] ?? '';

    // Шаг 5: Проверка заполненности полей на стороне сервера
    if (empty(trim($name)) || empty(trim($birthYear))) {
        $errorMessage = 'Пожалуйста, заполните все поля формы.';
    } 
    // Дополнительная проверка: год рождения должен быть числом
    elseif (!is_numeric($birthYear) || $birthYear < 1900 || $birthYear > 2026) {
        $errorMessage = 'Год рождения должен быть числом от 1900 до 2026.';
    } 
    else {
        
        $currentYear = (int)date('Y');
        $age = $currentYear - (int)$birthYear;
        
        // Формируем персонализированное сообщение с помощью условной логики
        $greeting = "Здравствуйте, <strong>" . htmlspecialchars($name) . "</strong>!";
        $ageMessage = "Вам сейчас $age лет (или исполнится в этом году).";
        
        if ($age < 18) {
            $advice = "Вы еще очень молоды, вся жизнь впереди! Учитесь и развивайтесь.";
        } elseif ($age < 60) {
            $advice = "Вы находитесь в самом продуктивном возрасте. Ставьте амбициозные цели!";
        } else {
            $advice = "У вас огромный жизненный опыт. Наслаждайтесь каждым днем и делитесь мудростью.";
        }
        
        // Собираем итоговое сообщение для вывода
        $resultMessage = "<p>$greeting</p><p>$ageMessage</p><p>$advice</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №2: Обработка форм</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 20px auto; padding: 15px; background: #f9f9f9; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: #d32f2f; background: #fde0e0; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .success { color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>

    <h1>Лабораторная работа №2</h1>
    <h2>Ввод и обработка данных</h2>

    <!--- Шаг 2, 3: HTML-форма с методом POST и атрибутами name у полей --->
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        
        <div class="form-group">
            <label for="user_name">Ваше имя:</label>
            <input type="text" id="user_name" name="user_name" placeholder="Введите имя"
                   value="<?php echo htmlspecialchars($name); ?>">
            <!--- value заполняется, чтобы при ошибке пользователь не терял введенные данные --->
        </div>

        <div class="form-group">
            <label for="birth_year">Ваш год рождения:</label>
            <input type="number" id="birth_year" name="birth_year" placeholder="Например, 2000"
                   value="<?php echo htmlspecialchars($birthYear); ?>">
        </div>

        <button type="submit">Отправить данные</button>
    </form>

    <hr>

    <!--- Шаг 6, 7: Вывод результата или ошибок --->
    <h2>Результат обработки:</h2>
    
    <div>
        <?php
        // Выводим сообщение об ошибке, если оно есть
        if (!empty($errorMessage)) {
            echo "<div class='error'>$errorMessage</div>";
        }
        
        // Выводим успешный результат, если он есть
        if (!empty($resultMessage)) {
            echo "<div class='success'>$resultMessage</div>";
        }
        
        // Если скрипт запущен впервые и данных нет, показываем заглушку
        if (empty($errorMessage) && empty($resultMessage)) {
            echo "<p>Здесь будет отображен результат после отправки формы.</p>";
        }
        ?>
    </div>

</body>
</html>