<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 2

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$f1 = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2026-12-20");
$f2 = new FoodItem("Milo 500g", 85, "FD-002", "2027-06-15");

$e1 = new ElectronicItem("Bluetooth Speaker", 85, "EL-001", 12);

$s1 = new SmartPhone("Samsung Galaxy S24", 5000, "EL-002", 24, 256);

var_dump($f1->isExpired("2026-12-28"));
var_dump($f2->isExpired("2026-12-28"));

echo $f1->getSummary()."\n";
echo $f2->getSummary()."\n";
echo $e1->getSummary()."\n";
echo $s1->getSummary()."\n";

echo"Discounted Price: GHS ". $s1->applyDiscount(10)."\n";

echo $s1->getSummary()."\n";

echo "Is SmartPhone? ";
var_dump($s1 instanceof SmartPhone);

echo "Is ElectronicItem? ";
var_dump($s1 instanceof ElectronicItem);

echo "Is Product? ";
var_dump($s1 instanceof Product);

try {
     $f1->applyDiscount(-5);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage()."\n";
}

echo "Immediate Parent Class: " . get_parent_class($s1)."\n";

