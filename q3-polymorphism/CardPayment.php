<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

class CardPayment implements PaymentMethod {
    public function __construct(private string $cardNumber)
    {

    }

    public function getName(): string 
    {
        return "Card Payment(****" . substr($this->cardNumber, -4). ")";
    }

    public function getFee(float $amount): float 
    {
        return 0.025 * $amount;
    }
}