<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 2

require_once 'Product.php';

class FoodItem extends Product {
    public function __construct(string $name, float $price, string $sku, private string $expiryDate){
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    
    public function getSummary(): string
    {
        return sprintf("%s Expiry: %s", parent::getSummary(), $this->expiryDate);
    }

    public function getSku(): string
{
    return $this->sku;
}
}