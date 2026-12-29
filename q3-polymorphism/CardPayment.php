<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 3: Polymorphism
class CardPayment implements PaymentMethod
{

    public function __construct(private string $cardNumber)
    {}

    public function getName(): string
    {
        $last4Digit = substr($this->cardNumber, -4);
        return "Card( ************".$last4Digit." )";
    }
    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}