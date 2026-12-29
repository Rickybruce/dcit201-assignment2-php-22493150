<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 3: Polymorphism
class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;


    public function __construct(Network $network, string $phone)
    {
        if(!preg_match('/^0\d{9}$/',$phone)){
            throw new InvalidArgumentException("Phone number is not 10 digits starting with 0.");
        }
        $this->network = $network;
        $this->phone = $phone;
    }
    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }
    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }

}