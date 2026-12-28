# dcit201-assignment2-php-22478408
Name: Asamoah Ebenezer Adjei

Student ID: 22478408

Public Link Repository: 



# How to run each question
Question 1:
php index.php


# Output of each question
Question 1:
Output:
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
float(89)
NULL
int(3)
Average: 84.33
DCIT 201 Grade: A
MATH 121 Grade: B+
STAT 101 Grade: A
DCIT 202 Grade: N/A
Error: Empty name field
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId


Question 1: Inheritance
Difference between private and readonly
A private property can only be accessed directly from within the class that declares it. Subclasses cannot directly access it either.
A readonly property cannot be reassigned.

Why $studentId is public;
It allows external code to read the student's ID, but prevents reassignment after initialization.

Why $score is private readonly?
It prevents external code from directly modifying scores. Instead, scores must be added through addScore(), which performs validation.
