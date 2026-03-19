<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];
            $gender = $_POST['gender'];
            $agree = isset($_POST['agree']) ? 'Да' : 'Нет';
            
            echo "<h1 style='color: #ffffff;'>Данные получены</h1>";
            echo "<div style='background: #3d3d3d; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
            echo "<p style='color: #ffffff;'><strong>Имя:</strong> $first_name</p>";
            echo "<p style='color: #ffffff;'><strong>Фамилия:</strong> $last_name</p>";
            echo "<p style='color: #ffffff;'><strong>Email:</strong> $email</p>";
            echo "<p style='color: #ffffff;'><strong>Пол:</strong> $gender</p>";
            echo "<p style='color: #ffffff;'><strong>Согласие:</strong> $agree</p>";
            
            if ($password === $confirm) {
                echo "<p style='color: #4caf50;'><strong>✓ Пароли совпадают</strong></p>";
            } else {
                echo "<p style='color: #f44336;'><strong>✗ Пароли не совпадают</strong></p>";
            }
            echo "</div>";
        } else {
            echo "<p style='text-align: center; color: #ffffff;'>Форма не отправлена</p>";
        }
        ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #ffffff; text-decoration: none;">← Вернуться к форме</a>
        </div>
    </div>
</body>
</html>
