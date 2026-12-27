# DCIT 201 Assignment 2

Name: Charles Kofi Akuffo 
Student ID: 22460763
Repository: https://github.com/Charles5611/dcit201-assignment2-php-22460763

## Question 1

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Student: Ama Mensah (12345678)
Average with no scores: 0
DCIT 201, 85: added
MATH 101, 72.5: added
UGRC 150, 64: added
STAT 111, 105: rejected
DCIT 201 again: rejected
dcit201: rejected
Courses: 3
DCIT 201 score: 85
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 101: B
Grade for UGRC 150: C
Grade for PHYS 100: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

In your README:

A `private` property can only be accessed inside its class, but the class can change it. A `readonly` property can be set only once and never changed afterwards. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because scores must go through `addScore()`, which checks them. It cannot be readonly because new scores are added over time.

## Question 2

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
FD-001 expired? No
FD-002 expired? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1620.00, 24-month warranty, 128GB storage
Caught: Discount must be from 0 to 100
SmartPhone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

In your README:

`$name` is protected, so subclasses such as SmartPhone can use it. `$sku` is private, so only Product itself can use it. Subclasses call `getSku()` instead.

Error from overriding getSku() in FoodItem:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 25
```

getSku() is declared final in Product, so no subclass may override it.

## Question 3

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Invalid mobile money number: 12345
```

In your README:

checkout() accepts any PaymentMethod and calls getName() and getFee(). PHP runs the version belonging to the object's own class, so the results differ.

To add a gift voucher, write a GiftVoucher class that implements PaymentMethod and create an object of it. checkout() and the existing classes do not change.

## Question 4

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
ID,Name,Score
11111111,Ama Mensah,85
22222222,Kofi Boateng,72
33333333,Efua Owusu,64
3 records. Generated on 2026-12-26
Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama Mensah | 85 |
| 22222222 | Kofi Boateng | 72 |
| 33333333 | Efua Owusu | 64 |

3 records. Generated on 2026-12-26
Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

In your README:

export() is final so every report follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format must write them in its own way.

The interface (Exportable) states what an exporter can do. The abstract class (ReportExporter) holds the shared data and steps. The trait (Timestampable) is a reusable method that any class could use, whatever its parent.

## Use of AI
I use AI for to guide me through the questions for me to write the code easily.
