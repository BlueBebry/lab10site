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
        $filename = "folder/world.txt";
        if (file_exists($filename)) {
            $sizeInBytes = filesize($filename);
            $sizeInMb = $sizeInBytes / (1024 * 1024);
            $sizeInGb = $sizeInMb / 1024;

            echo "Размер файла $filename:<br/>";
            echo "В байтах: $sizeInBytes<br/>";
            echo "В мегабайтах: " . round($sizeInMb, 6) . "<br/>";
            echo "В гигабайтах: " . round($sizeInGb, 10) . "<br/>";
        }
        $fileToDelete = "folder/world.txt";
        if (file_exists($fileToDelete)) {
            unlink($fileToDelete);
            echo "Файл $fileToDelete успешно удален.<br>";
        }
        echo "Проверка world.txt: " . (file_exists("folder/world.txt") ? "Существует" : "Не существует") . "<br>";
        echo "Проверка mir.txt: " . (file_exists("folder/mir.txt") ? "Существует" : "Не существует") . "<br>";

        if (!file_exists("test")) {
            mkdir("test", 0775);
        }
        if (file_exists("test")) {
            rename("test", "www");
        }
        if (file_exists("www")) {
            rmdir("www");
        }
        $dirs = ['images', 'documents', 'scripts'];
        if (!file_exists("test")) mkdir("test", 0775);

        foreach ($dirs as $dirName) {
            $path = "test/" . $dirName;
            if (!file_exists($path)) {
                mkdir($path, 0775);
                echo "Создана папка: $path <br>";
            }
        }
        echo "Список JPG файлов:<br>";
        $jpgFiles = glob("*.jpg");
        if ($jpgFiles) {
            foreach ($jpgFiles as $filename) {
                echo $filename . "<br>";
            }
        } else {
            echo "JPG файлы не найдены.<br>";
        }
    ?>
</body>
</html>
