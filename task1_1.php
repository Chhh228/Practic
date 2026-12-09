<?php
declare(strict_types=1);

/**
 * Задача 1.1. Геометрические фигуры (абстрактные классы)
 */

abstract class Figure
{
    // Абстрактные методы: только сигнатуры, реализацию обязаны дать наследники
    abstract public function area(): float;

    abstract public function perimeter(): float;

    // Конкретный метод: общая логика для всех фигур
    public function info(): string
    {
        return sprintf("[%s]: S = %.2f, P = %.2f", static::class, $this->area(), $this->perimeter());
    }

    // Статический метод для сортировки по площади
    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area(); // -1, 0 или 1
    }
}

class Square extends Figure
{
    public function __construct(private float $side)
    {
    }

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
        if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException("Треугольник с такими сторонами не существует");
        }
    }

    public function area(): float
    {
        // Формула Герона
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius)
    {
    }

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius; // длина окружности
    }
}

// --- Демонстрация ---

// $f = new Figure();
// Результат: Fatal error: Uncaught Error: Cannot instantiate abstract class Figure.
// Абстрактный класс нельзя инстанцировать напрямую: у него есть методы без реализации.

$figures = [
    new Square(5),
    new Triangle(3, 4, 5),
    new Circle(2),
    new Square(1.5),
    new Triangle(6, 7, 8),
    new Circle(0.5),
];

usort($figures, [Figure::class, 'compareByArea']);

echo "Фигуры, отсортированные по площади (по возрастанию):" . PHP_EOL;
foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}
