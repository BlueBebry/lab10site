<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лаб11</title>
    <link rel="stylesheet" href="">
</head>
<body>
    <?php
        $file = fopen('test.txt', 'w');
        fwrite($file, 'Привет, мир!'); 
        fclose($file);
    ?>
</body>
</html>
