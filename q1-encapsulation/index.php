<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 1

require_once "StudentRecord.php";

$s1 = new StudentRecord("24845535", "Ebenezer");

var_dump($s1->addScore("DCIT 201", 89));
var_dump($s1->addScore("MATH 121", 75));
var_dump($s1->addScore("STAT 101", 89));

var_dump($s1->addScore("DCIT 202", 105));
var_dump($s1->addScore("DCIT 201", 91));
var_dump($s1->addScore("DCIT201", 80));

var_dump($s1->getScore("DCIT 201"));
var_dump($s1->getScore("DCIT 202"));
var_dump($s1->getCourseCount());

echo "Average: " . $s1->getAverage() . "\n";

echo "DCIT 201 Grade: ". $s1->getGrade("DCIT 201") . "\n";
echo "MATH 121 Grade: ". $s1->getGrade("MATH 121") . "\n";
echo "STAT 101 Grade: ". $s1->getGrade("STAT 101") . "\n";
echo "DCIT 202 Grade: ". $s1->getGrade("DCIT 202") . "\n";

try {
    $s1->setName("");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $s1->scores;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $s1->studentId = "24788498";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}