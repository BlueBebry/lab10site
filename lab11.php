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
        $file = fopen("test.txt", "r");
        while (!feof($file)) {
            $str = fgets($file);
            echo "Содержимое файла: " . $str . "<br>";
        }
        fclose($file);
        rename("test.txt", "mir.txt"); 
        if (!file_exists("folder")) {
            mkdir("folder", 0775); 
        }
        rename("mir.txt", "folder/mir.txt");
        copy("folder/mir.txt", "folder/world.txt");
    ?>
</body>
</html>
