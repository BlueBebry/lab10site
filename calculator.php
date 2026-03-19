<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Калькулятор</h1>
        
        <form method="POST">
            <div class="form-group">
                <label>Число 1:</label>
                <input type="number" name="num1" step="any" required>
            </div>
            
            <div class="form-group">
                <label>Число 2:</label>
                <input type="number" name="num2" step="any" required>
            </div>
            
            <div style="display: flex; gap: 10px; margin: 20px 0;">
                <button type="submit" name="op" value="add" style="flex:1;">+</button>
                <button type="submit" name="op" value="sub" style="flex:1;">-</button>
                <button type="submit" name="op" value="mul" style="flex:1;">×</button>
                <button type="submit" name="op" value="div" style="flex:1;">÷</button>
            </div>
        </form>
        
        <?php
        if (isset($_POST['op'])) {
            $a = $_POST['num1'];
            $b = $_POST['num2'];
            $op = $_POST['op'];
            
            echo "<div style='background: #3d3d3d; padding: 20px; border-radius: 5px; margin-top: 20px;'>";
            echo "<p style='font-size: 18px; color: #ffffff;'><strong>Результат:</strong></p>";
            
            if ($op == 'add') {
                $res = $a + $b;
                echo "<p style='font-size: 24px; color: #ffffff;'>$a + $b = $res</p>";
            }
            elseif ($op == 'sub') {
                $res = $a - $b;
                echo "<p style='font-size: 24px; color: #ffffff;'>$a - $b = $res</p>";
            }
            elseif ($op == 'mul') {
                $res = $a * $b;
                echo "<p style='font-size: 24px; color: #ffffff;'>$a × $b = $res</p>";
            }
            elseif ($op == 'div') {
                if ($b == 0) {
                    echo "<p style='color: #f44336; font-size: 18px;'>Ошибка: деление на ноль!</p>";
                } else {
                    $res = $a / $b;
                    echo "<p style='font-size: 24px; color: #ffffff;'>$a ÷ $b = $res</p>";
                }
            }
            echo "</div>";
        }
        ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #ffffff; text-decoration: none;">← На главную</a>
        </div>
    </div>
</body>
</html>
