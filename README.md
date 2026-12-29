# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Joseph Adu Mensah
- **Student ID:** 22462233
- **Repository:** https://github.com/J-Menz/dcit201-assignment2-php-22462233

## How to run
From the top folder, with PHP 8.1 or later:

```
cd q1-encapsulation
php index.php
cd ..
cd q2-inheritance
php index.php
cd ..
cd q3-polymorphism
php index.php
cd ..
cd q4-abstraction
php index.php
cd ..
```

## Question 1

### Output

```
Record: 11012345 Ama Mensah
Average with no scores: 0
Add DCIT 201 (82): accepted
Add DCIT 203 (74.5): accepted
Add MATH 223 (44): accepted
Add DCIT 205 (105): rejected
Add DCIT 207 (-1): rejected
Add DCIT 201 (60): rejected
Add dcit201 (70): rejected
Courses: 3
Score for DCIT 201: 82
Average: 66.83
Grade DCIT 201: A
Grade DCIT 203: B
Grade MATH 223: F
Grade UGRC 110: N/A
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In my README

`private` controls **where** a property can be reached: only code inside the class. `readonly` controls **how often** it can be written: it is set once and never changed. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` must change as courses are added, so it cannot be readonly. It is private so every score has to pass the checks in `addScore()`.

## Question 2

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
Caught: Discount must be from 0 to 100.
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In my README

`$name` is `protected`, so Product and all its subclasses, including SmartPhone, can use it. `$sku` is `private` to Product, so subclasses cannot use it directly and must call `getSku()`.

Error from overriding `getSku()` in FoodItem:

```
Fatal error: Cannot override final method Product::getSku() in /home/user/scripts/code.php on line 43
Stack trace:
#0 {main}
```

PHP stops with an error because `getSku()` is declared `final` in Product, which forbids any subclass from overriding it.

## Question 3

### Output

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

### In my README

`checkout()` only relies on the `PaymentMethod` interface. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the object's actual class. To add a gift voucher, I would write a `GiftVoucher` class that implements `PaymentMethod`. `checkout()`, the interface and the other payment classes would not change.

## Question 4

### Output

```
Student ID,Name,Lab Score
11012345,Ama Mensah,18
11012346,Kofi Owusu,15
11012347,Esi Boateng,19
Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 11012345 | Ama Mensah | 18 |
| 11012346 | Kofi Owusu | 15 |
| 11012347 | Esi Boateng | 19 |

Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In my README

`export()` is `final` so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version.

The interface `Exportable` states what an exporter can do, so `saveReport()` accepts any of them. The abstract class `ReportExporter` holds the shared data and steps but cannot be instantiated. The trait `Timestampable` is a reusable method that any class can include without inheriting from a parent.

## AI use statement

I used Ai to help with the code and to draft the README answers. I ran the programs in an online PHP editor, with each question combined into a single file, to produce the outputs and the Q2 error shown above.
