<?php
declare(strict_types=1);

/**
 * Задача 3.1. Скидки через трейт (трейты)
 */

trait DiscountableTrait
{
    // Класс, использующий трейт, обязан предоставить базовую цену
    abstract public function getBasePrice(): float;

    protected float $discountPercent = 0;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException('Скидка должна быть в диапазоне от 0 до 90');
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %s%%: %.2f руб. → %.2f руб.",
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price)
    {
    }

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private float $monthlyPrice,
        private int $months
    ) {
    }

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

// --- Демонстрация ---
$course = new Course(1000);
$course->setDiscount(15);
echo "Курс: " . $course->getDiscountInfo() . PHP_EOL;

$subscription = new Subscription(300, 6);
$subscription->setDiscount(25.5);
echo "Подписка: " . $subscription->getDiscountInfo() . PHP_EOL;

// Обработка недопустимой скидки
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

// Проверка использования трейта
foreach ([$course, $subscription] as $object) {
    $uses = class_uses($object);
    echo get_class($object) . ' использует DiscountableTrait: '
        . (isset($uses[DiscountableTrait::class]) ? 'да' : 'нет') . PHP_EOL;
}
print_r(class_uses($course));
print_r(class_uses($subscription));
