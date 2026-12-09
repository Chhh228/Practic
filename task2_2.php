<?php
declare(strict_types=1);

/**
 * Задача 2.2. Валидаторы данных (интерфейсы)
 */

interface ValidatorInterface
{
    public function validate(mixed $value): bool;

    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength)
    {
    }

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || mb_strlen($value) < $this->minLength) {
            $this->error = "Строка должна содержать не менее {$this->minLength} символов";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'MinLengthValidator';
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private float $min, private float $max)
    {
    }

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->error = "Число должно быть в диапазоне [{$this->min}, {$this->max}]";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'RangeValidator';
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = 'Некорректный адрес электронной почты';
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'EmailValidator';
    }
}

/**
 * Прогоняет значение через цепочку валидаторов и выводит протокол.
 * @param (ValidatorInterface&NamedInterface)[] $validators
 */
function runValidation(array $validators, mixed $value): bool
{
    $allOk = true;
    foreach ($validators as $validator) {
        $ok = $validator->validate($value);
        echo '  ' . $validator->getName() . ': '
            . ($ok ? 'OK' : 'ошибка — ' . $validator->getErrorMessage())
            . PHP_EOL;
        $allOk = $allOk && $ok;
    }
    return $allOk;
}

// --- Демонстрация ---
$checks = [
    ['Логин',  [new MinLengthValidator(5)],  ['ivan123', 'ivan']],
    ['Возраст', [new RangeValidator(18, 99)], [25, 17, 120]],
    ['Email',  [new EmailValidator()],       ['user@mail.com', 'user@@mail']],
];

foreach ($checks as [$title, $validators, $values]) {
    echo "== $title ==" . PHP_EOL;
    foreach ($values as $value) {
        echo "Значение: " . var_export($value, true) . PHP_EOL;
        $result = runValidation($validators, $value);
        echo "  Итог: " . ($result ? 'валидно' : 'не валидно') . PHP_EOL;
    }
    echo PHP_EOL;
}
