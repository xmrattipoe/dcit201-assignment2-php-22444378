# DCIT 201 Programming I: Assignment 2

**Name:** Attipoe Edmond Kojo  
**Student ID:** 22444378  
**Repository:** https://github.com/xmrattipoe/dcit201-assignment2-php-22444378

PHP 8.1 or newer is needed (tested with PHP 8.3). Each question runs from its own folder.

## AI tool statement

NO AI tool was used
## Question 1: Encapsulation

```
cd q1-encapsulation
php index.php
```

Output:

```
Record for Ama Mensah (22444378)
Average with no scores: 0
Add DCIT 201, 85: true
Add MATH 101, 77.5: true
Add UGBS 104, 62: true
Add STAT 111, 101: false
Add STAT 111, -1: false
Add DCIT 201 again: false
Add dcit201: false
Courses: 3
Score for DCIT 201: 85
Average: 74.83
Grade for DCIT 201: A
Grade for MATH 101: B+
Grade for UGBS 104: C
Grade for STAT 111: N/A
Empty name rejected: Name cannot be empty
Bad ID rejected: Student ID must be exactly 8 digits
Cannot access $scores: Cannot access private property StudentRecord::$scores
Cannot change $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it cannot change.

`$studentId` is public so other code can read it, and readonly so nobody can change it after the record is created. `$scores` must change as courses are added, so it cannot be readonly. It is private so that every score goes through `addScore()`, which checks the course code, the range and duplicates.

## Question 2: Inheritance

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00 | Expires: 2026-11-30
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired on 2026-12-26? No
FD-002 expired on 2026-12-26? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
New price: 1,800.00
Discount rejected: Discount must be from 0 to 100
Phone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so subclasses can use it, including `SmartPhone`, which is two levels below `Product`. `$sku` is `private`, so only code written inside `Product` can use it. A subclass gets the value through `getSku()`.

### Overriding getSku() in FoodItem

I added a `getSku()` method to `FoodItem`, ran the program, and then removed it. Error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 17
```

`getSku()` is declared `final` in `Product`, so no subclass may override it. PHP stops with a fatal error when it loads the class.

## Question 3: Polymorphism

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid number rejected: Phone number must be 10 digits starting with 0
```

### How checkout() gives different results

`checkout()` only knows that it receives a `PaymentMethod`, which guarantees `getName()` and `getFee()`. When it calls them, PHP runs the methods of the object's actual class, so each class supplies its own name and fee.

To support a gift voucher, I would add a new class, such as `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, load its file, and create an object of it where needed. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

```
cd q4-abstraction
php index.php
```

Output:

```
--- .csv ---
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Ansah,64
Records: 3
Generated on 2026-12-26
Saved to output/lab-scores.csv
--- .md ---
# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Ansah | 64 |

Records: 3
Generated on 2026-12-26
Saved to output/lab-scores.md
Cannot create ReportExporter: Cannot instantiate abstract class ReportExporter
```

The saved files are in `q4-abstraction/output/`.

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` fixes the order of the report: header, rows, then footer. Making it `final` stops a subclass from changing that order. `formatHeader()` and `formatRow()` differ between CSV and Markdown, so they are `abstract` and each subclass must write them.

### Interface, abstract class and trait

- **Interface (`Exportable`)**: a contract saying what an exporter can do, with no code. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: holds what exporters share (title, date, `export()`, the footer) and cannot be created by itself.
- **Trait (`Timestampable`)**: a reusable piece of code, `stamp()`, that any class can include without inheriting from another class.
