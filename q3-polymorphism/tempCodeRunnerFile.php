<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 3

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$m1 = new MobileMoney(Network::MTN, "0538485388");
$c1 = new CardPayment("74746463737373");
$c2 = new CashPayment();
$b1 = new BankTransfer("Republic Bank");

$payment = [$m1, $c1, $c2, $b1];

$totalFees = 0.0;

foreach ($payment as $method) {
    echo checkout($method, 200.00) . "\n";

    $totalFees += $method->getFee(200.00);
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";


try {
    $invalid = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}