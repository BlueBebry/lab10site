<?php
declare(strict_types=1);

class Page 
{
    protected string $name = "page";
    protected string $template = "<div><h1>Главная страница</h1><p>Добро пожаловать!</p></div>";

    public function render(): void 
    {
        echo "<div style='text-align:center; font-family: Arial, sans-serif; margin-top: 50px;'>";
        echo $this->template;
        echo "</div>";
    }
}

class CatPage extends Page 
{
    public function __construct() 
    {
        $this->name = "cats";
        $this->template = "
            <h1>Мир котиков 🐾</h1>
            <div style='border: 1px solid #ccc; padding: 15px; border-radius: 10px;'>
                <img src='https://placecats.com/150/150' alt='cat'>
                <p><b>Уют и независимость</b></p>
            </div>";
    }
}

class DogPage extends Page 
{
    public function __construct() 
    {
        $this->name = "dogs";
        $this->template = "
            <h1>Мир собак 🐕</h1>
            <div style='border: 1px solid #ccc; padding: 15px; border-radius: 10px;'>
                <img src='https://placedog.net/150/150' alt='dog'>
                <p><b>Верность и прогулки</b></p>
            </div>";
    }
}

echo "<nav style='text-align:center; padding: 20px; background: #333; color: white;'>";
echo "<a href='?page=page' style='color: white; margin-right: 20px;'>🏠 Главная</a>";
echo "<a href='?page=cats' style='color: white; margin-right: 20px;'>🐱 Коты</a>";
echo "<a href='?page=dogs' style='color: white;'>🐶 Собаки</a>";
echo "</nav>";

$currentPage = $_GET['page'] ?? 'page';

if ($currentPage === 'cats') {
    $view = new CatPage();
} elseif ($currentPage === 'dogs') {
    $view = new DogPage();
} else {
    $view = new Page();
}

$view->render();
