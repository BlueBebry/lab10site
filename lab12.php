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

