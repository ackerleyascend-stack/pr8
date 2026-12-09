<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/classes/Loggable.php';

trait Timestampable
{
    private string $createdAt = '';

    public function setCreatedAt(): void { $this->createdAt = date('d.m.Y H:i:s'); }

    public function getCreatedAt(): string { return $this->createdAt; }
}

class Order
{
    use Loggable, Timestampable;

    public function __construct(private string $item)
    {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$item}");
    }
}

class User
{
    use Loggable;
}

$order = new Order('Ноутбук');
echo 'Заказ создан: ' . $order->getCreatedAt() . '<br>';
$order->printLogs();

$user = new User();
$user->log('Пользователь вошёл в систему');
$user->printLogs();
