<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

class CashPayment implements PaymentMethod {
    public function getName(): string 
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float 
    {
        return 0.0;
    }
}