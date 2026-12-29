<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah        | Student ID: 22493150      | Question 2: Inheritance
class SmartPhone extends ElectronicItem
{
    public int $storageSize;

    public function __construct(string $name, float $price, string $sku,int $warrantyMonths , int $storageSize)
{
        parent:: __construct($name,$price,$sku,$warrantyMonths);
        $this->storageSize = $storageSize;

}

    public function getSummary(): string
    {
        return parent::getSummary()." Storage Size: ".$this->storageSize."GB";
    }
}