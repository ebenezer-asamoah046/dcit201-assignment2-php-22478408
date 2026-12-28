<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 2

class SmartPhone extends ElectronicItem {
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageSize){
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string 
    {
        return sprintf("%s Storage: %d GB", parent::getSummary(), $this->storageSize);
    }
}