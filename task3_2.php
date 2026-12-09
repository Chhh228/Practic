<?php
declare(strict_types=1);

/**
 * Задача 3.2. Конфликты и абстрактные методы трейтов (трейты)
 */

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", array_map(fn($item) => "<p>$item</p>", $data));
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    // Почему трейт может объявлять абстрактный метод, хотя сам не является классом:
    // код трейта копируется в класс, который его подключает, и после этого выполняется
    // как часть этого класса. Абстрактный метод — это требование к будущему классу:
    // трейт может вызывать $this->getId(), не зная, где хранится id, а компилятор
    // гарантирует, что подключивший класс этот метод реализовал.
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    // Без блока insteadof код не скомпилируется: HtmlRenderTrait и PlainRenderTrait
    // содержат методы с одинаковыми именами (render и getFormat). PHP не знает, какой
    // из них взять, поэтому выдаёт Fatal error (конфликт методов трейтов), пока
    // конфликт не разрешён явно.
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Меняем видимость метода трейта на private
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id)
    {
    }

    // Реализация метода, требуемого IdentifiableTrait
    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): void
    {
        echo $this->getLabel() . PHP_EOL;
    }
}

// --- Демонстрация ---
$doc = new Document(42);
$data = ['Первая строка', 'Вторая строка', 'Третья строка'];

echo "Формат (основной): " . $doc->getFormat() . PHP_EOL;
echo $doc->render($data) . PHP_EOL . PHP_EOL;

echo "Формат (текстовый): " . $doc->getPlainFormat() . PHP_EOL;
echo $doc->renderPlain($data) . PHP_EOL . PHP_EOL;

echo "ID: " . $doc->getId() . PHP_EOL;
$doc->printLabel();

// $doc->getLabel(); // Fatal error: Call to private method Document::getLabel() from global scope
