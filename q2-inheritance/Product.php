<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 2

class Product {
    public function __construct(protected string $name, protected float $price, private string $sku)
    {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->getSku(), $this->getPrice());
    }

    public function applyDiscount(float $percent): float 
    {
        if ($percent < 0 || $percent > 100){
            throw new InvalidArgumentException("Invalid percent");
        }
        $newprice =((100-$percent)/100) * $this->price;
        return $this->price = $newprice;
    }

    
}