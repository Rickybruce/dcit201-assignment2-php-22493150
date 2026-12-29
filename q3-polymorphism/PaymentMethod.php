<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}