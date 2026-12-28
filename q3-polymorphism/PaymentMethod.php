<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

interface PaymentMethod{
    public function getName(): string;

    public function getFee(float $amount): float;
}