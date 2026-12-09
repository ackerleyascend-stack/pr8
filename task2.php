<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    private array $logs = [];

    public function __construct(public string $title, public string $text) {}

    public function log(string $message): void { $this->logs[] = $message; }

    public function getLogs(): array { return $this->logs; }

    public function save(): bool
    {
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed
    {
        $this->log("Загрузка статьи №$id");
        return ['id' => $id, 'title' => 'Заглушка', 'text' => ''];
    }
}

function process(Storable $item): void
{
    echo $item->save() ? 'Сохранено<br>' : 'Ошибка сохранения<br>';
}

$article = new Article('PHP', 'Интерфейсы');
$article->log('Статья создана');
process($article);
echo '<pre>' . print_r($article->load(7), true) . print_r($article->getLogs(), true) . '</pre>';
