<?php
abstract class Figure {
    protected float $area = 0;
    protected string $color = 'white';
    protected int $sidesCount = 0;

    abstract public function infoAbout(): string;
}

interface ShapeInterface {
    public function getArea(): float;
}

class Rectangle extends Figure implements ShapeInterface {
    private float $a;
    private float $b;
    protected int $sidesCount = 4;

    public function __construct(float $a, float $b) {
        $this->a = $a;
        $this->b = $b;
    }

    public function getArea(): float {
        return $this->a * $this->b;
    }

    public function infoAbout(): string {
        return "Это класс прямоугольника. У него {$this->sidesCount} стороны.";
    }
}

class Square extends Figure implements ShapeInterface {
    private float $a;
    protected int $sidesCount = 4;

    public function __construct(float $a) {
        $this->a = $a;
    }

    public function getArea(): float {
        return $this->a * $this->a;
    }

    public function infoAbout(): string {
        return "Это класс квадрата. У него {$this->sidesCount} стороны.";
    }
}

class Triangle extends Figure implements ShapeInterface {
    private float $a;
    private float $b;
    private float $c;
    protected int $sidesCount = 3;

    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getArea(): float {
        $p = ($this->a + $this->b + $this->c) / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function infoAbout(): string {
        return "Это класс треугольника. У него {$this->sidesCount} стороны.";
    }
}

$rect1 = new Rectangle(5, 10);
$rect2 = new Rectangle(3, 7);

$sq1 = new Square(5);
$sq2 = new Square(8);

$tri1 = new Triangle(3, 4, 5);
$tri2 = new Triangle(6, 8, 10);

echo "<h2>Rectangle</h2>";
echo $rect1->infoAbout() . "<br>";
echo "Площадь 1: " . $rect1->getArea() . "<br>";
echo $rect2->infoAbout() . "<br>";
echo "Площадь 2: " . $rect2->getArea() . "<br>";

echo "<h2>Square</h2>";
echo $sq1->infoAbout() . "<br>";
echo "Площадь 1: " . $sq1->getArea() . "<br>";
echo $sq2->infoAbout() . "<br>";
echo "Площадь 2: " . $sq2->getArea() . "<br>";

echo "<h2>Triangle</h2>";
echo $tri1->infoAbout() . "<br>";
echo "Площадь 1: " . round($tri1->getArea(), 2) . "<br>";
echo $tri2->infoAbout() . "<br>";
echo "Площадь 2: " . round($tri2->getArea(), 2) . "<br>";
?>
