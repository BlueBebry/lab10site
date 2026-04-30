<?php
echo "<h1>Лаба 12</h1>";

// Задание 1 - исключение при открытии файла
echo "<h2>Задание 1</h2>";
try {
    $file = fopen('несуществующий_файл.txt', 'r');
    if (!$file) {
        throw new Exception("Ошибка: не удалось открыть файл");
    }
} catch (Exception $e) {
    echo "Поймано исключение: " . $e->getMessage() . "<br>";
}

// Задание 2 - деление на ноль, запись в лог
echo "<h2>Задание 2</h2>";
try {
    $a = 10;
    $b = 0;
    if ($b == 0) {
        throw new Exception("Деление на ноль невозможно");
    }
    echo $a / $b;
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
    file_put_contents('log.txt', date('Y-m-d H:i:s') . " " . $e->getMessage() . "\n", FILE_APPEND);
    echo "Ошибка записана в log.txt<br>";
}

// Задание 3 - несуществующий элемент массива
echo "<h2>Задание 3</h2>";
try {
    $countries = ['Spain' => 'Madrid', 'Russia' => 'Moscow'];
    $key = 'Germany';
    if (!isset($countries[$key])) {
        throw new Exception("Ключ '$key' не существует в массиве");
    }
    echo $countries[$key];
} catch (Exception $e) {
    echo "Поймано исключение: " . $e->getMessage() . "<br>";
}

// Задание 4 - timestamp
echo "<h2>Задание 4</h2>";
echo "15 марта 2025, 10:25:00 в timestamp: " . mktime(10, 25, 0, 3, 15, 2025) . "<br>";

// Задание 5 - разница дат
echo "<h2>Задание 5</h2>";
$diff = time() - mktime(8, 5, 59, 10, 2, 1990);
echo "Разница между 2 октября 1990 и сейчас: $diff секунд<br>";

// Задание 6 - текущая дата
echo "<h2>Задание 6</h2>";
echo "Текущая дата: " . date('Y.m.d H:i:s') . "<br>";

// Задание 7 - 1 сентября
echo "<h2>Задание 7</h2>";
echo "1 сентября текущего года: " . date('Y.m.d', mktime(0, 0, 0, 9, 1)) . "<br>";

// Задание 8 - день недели
echo "<h2>Задание 8</h2>";
$days = ['Воскресенье','Понедельник','Вторник','Среда','Четверг','Пятница','Суббота'];
echo "2 февраля 2000 был: " . $days[date('w', mktime(0, 0, 0, 2, 2, 2000))] . "<br>";

// Задание 9 - массив дней недели
echo "<h2>Задание 9</h2>";
$week = ['Воскресенье','Понедельник','Вторник','Среда','Четверг','Пятница','Суббота'];
echo "Сегодня: " . $week[date('w')] . "<br>";
echo "12.06.2016: " . $week[date('w', mktime(0, 0, 0, 6, 12, 2016))] . "<br>";

// Задание 10 - сравнение дат
echo "<h2>Задание 10</h2>";
$date1 = strtotime('2025-01-15');
$date2 = strtotime('2024-06-20');
echo "Большая дата: " . date('Y-m-d', max($date1, $date2)) . "<br>";

// Задание 11 - формат даты
echo "<h2>Задание 11</h2>";
$date = '2025-12-31';
echo "Преобразованная дата: " . date('d-m-Y', strtotime($date)) . "<br>";

// Задание 12 - прибавить/отнять дни
echo "<h2>Задание 12</h2>";
$date = date_create('2000-02-03');
date_modify($date, '+2 days');
echo "После +2 дней: " . date_format($date, 'd.m.Y') . "<br>";
date_modify($date, '+1 month +3 days');
echo "После +1 месяц +3 дня: " . date_format($date, 'd.m.Y') . "<br>";
date_modify($date, '+1 year');
echo "После +1 год: " . date_format($date, 'd.m.Y') . "<br>";
date_modify($date, '-3 days');
echo "После -3 дня: " . date_format($date, 'd.m.Y') . "<br>";

// Задание 13 - дней до Нового года
echo "<h2>Задание 13</h2>";
$newYear = mktime(0, 0, 0, 1, 1, date('Y') + 1);
$daysLeft = ceil(($newYear - time()) / 86400);
echo "Дней до Нового года: $daysLeft<br>";
?>
