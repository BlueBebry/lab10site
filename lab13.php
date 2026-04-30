<?php
class Worker
{
    public string $name;
    public int $age;
    public float $salary;
}

$worker1 = new Worker();
$worker1->name = "Иван";
$worker1->age = 25;
$worker1->salary = 50000;

$worker2 = new Worker();
$worker2->name = "Мария";
$worker2->age = 30;
$worker2->salary = 60000;

echo "Сумма зарплат: " . ($worker1->salary + $worker2->salary) . "<br>";
echo "Сумма возрастов: " . ($worker1->age + $worker2->age) . "<br>";
