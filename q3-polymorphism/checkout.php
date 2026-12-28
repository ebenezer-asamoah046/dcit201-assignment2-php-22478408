<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf("Amount: GHS %.2f | Payment name: %s | Fee: GHS %.2f | Total: GHS %.2f", $amount, $method->getName(), $fee, $total);
}