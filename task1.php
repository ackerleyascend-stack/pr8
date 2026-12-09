<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    public function __construct(private float $a, private float $b) {}
    public function area(): float { return $this->a * $this->b; }
    public function perimeter(): float { return 2 * ($this->a + $this->b); }
}

class Circle implements Shape
{
    public function __construct(private float $radius) {}
    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

$shapes = [new Rectangle(4, 5), new Circle(3), new Rectangle(2, 7), new Circle(1.5)];
foreach ($shapes as $shape) {
    printf('%s: площадь %.2f, периметр %.2f<br>', $shape::class, $shape->area(), $shape->perimeter());
}
