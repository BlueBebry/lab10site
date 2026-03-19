<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Регистрация</h1>
        
        <form action="action.php" method="POST">
            <div class="form-group">
                <label>Имя:</label>
                <input type="text" name="first_name" placeholder="Введите имя" required>
            </div>
            
            <div class="form-group">
                <label>Фамилия:</label>
                <input type="text" name="last_name" placeholder="Введите фамилию" required>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" placeholder="example@mail.com" required>
            </div>
            
            <div class="form-group">
                <label>Пароль:</label>
                <input type="password" name="password" placeholder="Минимум 6 символов" required>
            </div>
            
            <div class="form-group">
                <label>Подтверждение:</label>
                <input type="password" name="confirm_password" placeholder="Повторите пароль" required>
            </div>
            
            <div class="form-group">
                <label>Пол:</label>
                <select name="gender" required>
                    <option value="">-- Выберите пол --</option>
                    <option value="Мужской">Мужской</option>
                    <option value="Женский">Женский</option>
                </select>
            </div>
            
            <div class="checkbox">
                <label>
                    <input type="checkbox" name="agree" required>
                    Я принимаю условия регистрации
                </label>
            </div>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
    </div>
	    <div style="text-align: center; margin-top: 20px;">
        <a href="calculator.php" style="color: #ffffff;">Перейти к калькулятору</a>
    </div>
</body>
</html>
