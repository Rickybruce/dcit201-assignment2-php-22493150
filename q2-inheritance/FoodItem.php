<?php
declare(strict_types = 1);
// Name: Ricky Bruce Amissah        | Student ID: 22493150      | Question 2: Inheritance
class FoodItem extends Product
{
public String $expiryDate;


    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name,$price,$sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }
    public function getSummary(): string
    {
        return parent::getSummary()." Expiry Date: ".$this->expiryDate;
    }

}