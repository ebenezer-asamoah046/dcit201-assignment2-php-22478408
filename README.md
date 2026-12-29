# dcit201-assignment2-php-22478408

Name: Asamoah Ebenezer Adjei

Student ID: 22478408

Public Link Repository: https://github.com/ebenezer-asamoah046/dcit201-assignment2-php-22478408


# AI assistance was used
AI was used to explain the concept that I did not get it and also to understand why certain works in the program.

# How to run each question
Question 1: Encapsulation
cd q1-encapsulation
php index.php

Question 2: Inheritance
cd q2-inheritance
php index.php

Question 3: Polymorphism
cd q3-polymorphism
php index.php

Question 4: Abstraction
cd q4-abstraction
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


Question 2:
Output:
bool(true)
bool(false)
Jasmine Rice 5kg (FD-001) - GHS 120.00 Expiry: 2026-12-20
Milo 500g (FD-002) - GHS 85.00 Expiry: 2027-06-15
Bluetooth Speaker (EL-001) - GHS 85.00 Warranty: 12 months
Samsung Galaxy S24 (EL-002) - GHS 5000.00 Warranty: 24 months Storage: 256 GB
Discounted Price: GHS 4500
Samsung Galaxy S24 (EL-002) - GHS 4500.00 Warranty: 24 months Storage: 256 GB
Is SmartPhone? bool(true)
Is ElectronicItem? bool(true)
Is Product? bool(true)
Invalid percent
Immediate Parent Class: ElectronicItem

Question 3:
Output:
Amount: GHS 200.00 | Payment name: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Payment name: Card Payment(****7373) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Payment name: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Payment name: Bank Transfer (Republic Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Error: Invalid phone number

Question 4: Abstraction
Output:
===== CSV REPORT =====
Name,Mathematics,Programming
Ebenezer,85,90
Selorm,78,88
Dora,92,95
Total Records: 3
Generated on 2026-12-28

===== MARKDOWN REPORT =====
# Student Scores

| Name | Mathematics | Programming |
| --- | --- | --- |
| Ebenezer | 85 | 90 |
| Selorm | 78 | 88 |
| Dora | 92 | 95 |
Total Records: 3
Generated on 2026-12-28

CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

===== ABSTRACT CLASS TEST =====
Error: Cannot instantiate abstract class ReportExporter



Question 1: Encapsulation

Difference between private and readonly
A private property can only be accessed directly from within the class that declares it. Subclasses cannot directly access it either.
A readonly property cannot be reassigned.

Why $studentId is public;
It allows external code to read the student's ID, but prevents reassignment after initialization.

Why $scores is private?
It prevents external code from directly modifying scores. Instead, scores must be added through addScore(), which performs validation.


Question 2: Inheritance
Why can SmartPhone access $this->name but not $this->sku?
SmartPhone can access $this->name because it is declared protected in Product, allowing subclasses to access it. However, $sku is declared private, so only Product can access it directly. Subclasses can retrieve it through the public getSku() method.

Fatal error: Cannot override final method Product::getSku() 
This happens because getSku() is declared final in Product, preventing subclasses such as FoodItem from overriding it.

Question 3: Polymorphism
checkout() gives different results because each payment class has its own fee calculation.
To add a Gift Voucher, I would create a new class implementing PaymentMethod. I would not need to change the existing checkout() function.

Question 4: Abstraction
Why is export() final while formatHeader() and formatRow() are abstract?
export() ensures all exporters follow the same process, while the abstract methods allow each exporter to format data differently.

Comparison between interface, abstract class and trait.
Interface: Defines methods a class must implement.
Abstract class: Provides shared properties and methods.
Trait: Allows methods to be reused in different classes.
