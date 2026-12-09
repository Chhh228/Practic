<?php
declare(strict_types=1);

/**
 * Задача 2.1. Система уведомлений (интерфейсы)
 */

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;

    public function getChannelName(): string;

    // Причина последней ошибки (нужна для отчёта сервиса)
    public function getLastError(): string;
}

class EmailNotification implements NotificationInterface
{
    private string $lastError = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastError = '';
        if (!str_contains($recipient, '@')) {
            $this->lastError = 'получатель не содержит символ «@»';
            return false;
        }
        if (mb_strlen($message) > self::MAX_LENGTH) {
            $this->lastError = 'сообщение длиннее ' . self::MAX_LENGTH . ' символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'Email';
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}

class SmsNotification implements NotificationInterface
{
    private const SMS_MAX_LENGTH = 70;
    private string $lastError = '';

    public function send(string $recipient, string $message): bool
    {
        $this->lastError = '';
        if (!str_starts_with($recipient, '+')) {
            $this->lastError = 'получатель не начинается с «+»';
            return false;
        }
        if (mb_strlen($message) > self::SMS_MAX_LENGTH) {
            $this->lastError = 'сообщение длиннее ' . self::SMS_MAX_LENGTH . ' символов';
            return false;
        }
        return true;
    }

    public function getChannelName(): string
    {
        return 'SMS';
    }

    public function getLastError(): string
    {
        return $this->lastError;
    }
}

class PushNotification implements NotificationInterface
{
    public function send(string $recipient, string $message): bool
    {
        // Сообщение обрезается до MAX_LENGTH, отправка всегда успешна
        $message = mb_substr($message, 0, self::MAX_LENGTH);
        return true;
    }

    public function getChannelName(): string
    {
        return 'Push';
    }

    public function getLastError(): string
    {
        return '';
    }
}

class NotificationService
{
    /** @param NotificationInterface[] $channels */
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        foreach ($channels as $channel) {
            if (!$channel instanceof NotificationInterface) {
                throw new InvalidArgumentException('Канал должен реализовывать NotificationInterface');
            }
            $ok = $channel->send($recipient, $message);
            echo $channel->getChannelName() . ': '
                . ($ok ? 'успешно' : 'ошибка (' . $channel->getLastError() . ')')
                . PHP_EOL;
        }
    }
}

// --- Демонстрация ---
$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];
$service = new NotificationService();

$short = 'Ваш код: 1234';
$long = str_repeat('Очень длинное сообщение. ', 12); // 300 символов

echo "== Короткое сообщение, получатель user@mail.com ==" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $short);

echo PHP_EOL . "== Короткое сообщение, получатель +79001234567 ==" . PHP_EOL;
$service->sendAll($channels, '+79001234567', $short);

echo PHP_EOL . "== Длинное сообщение (" . mb_strlen($long) . " симв.), получатель user@mail.com ==" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $long);

echo PHP_EOL . "== Длинное сообщение (" . mb_strlen($long) . " симв.), получатель +79001234567 ==" . PHP_EOL;
$service->sendAll($channels, '+79001234567', $long);
