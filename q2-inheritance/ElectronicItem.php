<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 2

class ElectronicItem extends Product {
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string 
    {
        return sprintf("%s Warranty: %d months", parent::getSummary(), $this->warrantyMonths);
    }
}