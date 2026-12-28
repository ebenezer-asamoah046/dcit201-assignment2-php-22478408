<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

class MobileMoney implements PaymentMethod {
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/',$phone)){
            throw new InvalidArgumentException("Invalid phone number");
        }
    }

    public function getName():string
    {
        return "Mobile Money " . "(".$this->network->value . ")";
    }

    public function getFee(float $amount): float 
    {
        return 0.01 * $amount;
    }
}