<?php
declare(strict_types = 1);
// Name: Ricky Bruce Amissah        | Student ID: 22493150      | Question 2: Inheritance
class Product
{

    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getSummary(): string
    {
        $summary = sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
        return $summary;
    }
    public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= ($percent / 100) * $this->price;
    }
}