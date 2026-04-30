<?php
class Worker
{
    public string $name;
    private int $age;
    public float $salary;

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function setAge(int $age): void
    {
        if ($this->checkAge($age)) {
            $this->age = $age;
        } else {
            echo "Вам работать в нашей компании еще рано<br>";
        }
    }

    private function checkAge(int $age): bool
    {
        return $age >= 18;
    }
}

$worker1 = new Worker();
$worker1->name = "Иван";
$worker1->salary = 50000;
$worker1->setAge(25);

$worker2 = new Worker();
$worker2->name = "Мария";
$worker2->salary = 60000;
$worker2->setAge(30);

$worker3 = new Worker();
$worker3->name = "Петя";
$worker3->salary = 30000;
$worker3->setAge(15); // слишком молодой

echo "Имя 1: " . $worker1->getName() . "<br>";
echo "Зарплата 1: " . $worker1->getSalary() . "<br>";
echo "Имя 2: " . $worker2->getName() . "<br>";
echo "Зарплата 2: " . $worker2->getSalary() . "<br>";
echo "Сумма зарплат: " . ($worker1->getSalary() + $worker2->getSalary()) . "<br>";

