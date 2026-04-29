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

$page = new Page();
$page->render();
