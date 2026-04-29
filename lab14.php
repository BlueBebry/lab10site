<?php
declare(strict_types=1);

class Page 
{
    protected string $name = "page";
    protected string $template = "<div><h1>Главная страница</h1><p>Добро пожаловать!</p></div>";

    public function render(): void 
    {
        echo $this->template;
    }
}

class CatPage extends Page 
{
    public function __construct() 
    {
        $this->name = "cats";
        $this->template = "
            <h1>Мир котиков 🐾</h1>
            <div style='border: 1px solid #ccc; padding: 15px;'>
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
            <div style='border: 1px solid #ccc; padding: 15px;'>
                <img src='https://placedog.net/150/150' alt='dog'>
                <p><b>Верность и прогулки</b></p>
            </div>";
    }
}

$page = new Page();
$page->render();
