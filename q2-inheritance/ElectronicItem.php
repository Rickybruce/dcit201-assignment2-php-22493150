<?php
declare(strict_types = 1);
// Name: Ricky Bruce Amissah        | Student ID: 22493150      | Question 2: Inheritance
class ElectronicItem extends Product
{
    protected int $warrantyMonths;


    public function __construct(string $name, float $price, string $sku,int $warrantyMonths)
    {
        parent::__construct($name,$price,$sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()." Warranty: ".$this->warrantyMonths. " months";
    }
}