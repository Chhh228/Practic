<?php
declare(strict_types=1);

/**
 * Задача 1.2. Товары интернет-магазина (абстрактные классы)
 */

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {
    }

    abstract public function getDeliveryCost(): float;

    abstract public function getCategory(): string;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Использует абстрактный метод, реализованный в наследнике
    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getDeliveryCost(): float
    {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }

    public function getCategory(): string
    {
        return 'Книги';
    }
}

class Appliance extends Product
{
    public function getDeliveryCost(): float
    {
        return max($this->price * 0.05, 500.0);
    }

    public function getCategory(): string
    {
        return 'Бытовая техника';
    }
}

class DigitalProduct extends Product
{
    public function getDeliveryCost(): float
    {
        return 0.0;
    }

    public function getCategory(): string
    {
        return 'Цифровой товар';
    }
}

function printCart(array $products): void
{
    $sum = 0.0;
    foreach ($products as $product) {
        if (!$product instanceof Product) {
            throw new InvalidArgumentException('Корзина должна содержать только объекты Product');
        }
        printf(
            "%s | %s | цена: %s | доставка: %s | итого: %s\n",
            $product->getTitle(),
            $product->getCategory(),
            number_format($product->getPrice(), 2, '.', ' ') . ' руб.',
            number_format($product->getDeliveryCost(), 2, '.', ' ') . ' руб.',
            number_format($product->getTotalPrice(), 2, '.', ' ') . ' руб.'
        );
        $sum += $product->getTotalPrice();
    }
    echo "Общая сумма корзины: " . number_format($sum, 2, '.', ' ') . " руб." . PHP_EOL;
}

// --- Демонстрация ---
$cart = [
    new Book('Чистый код', 850.0),
    new Appliance('Микроволновая печь', 7000.0),
    new DigitalProduct('Электронная лицензия', 1500.0),
];

printCart($cart);
