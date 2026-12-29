<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}