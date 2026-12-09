<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/classes/Loggable.php';

trait JsonExporter
{
    public function describe(): string
    {
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $xml = '';
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<$key>$value</$key>";
        }
        return "<report>$xml</report>";
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public string $title = 'Продажи';
    public int $total = 15000;
}

trait CrudOperations
{
    use Loggable;

    public function create(string $name): void { $this->log("Создано: $name"); }

    public function delete(string $name): void { $this->log("Удалено: $name"); }
}

class Product
{
    use CrudOperations;
}

$report = new Report();
echo htmlspecialchars($report->describe()) . '<br>';
echo htmlspecialchars($report->describeAsXml()) . '<br>';

$product = new Product();
$product->create('Мышь');
$product->delete('Мышь');
$product->log('Прямой вызов метода Loggable');
$product->printLogs();
