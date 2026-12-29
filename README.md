# DCIT 201 Assignment 1: Object-Oriented Programming Principles in Java

**Name:** Ricky Bruce Amissah  
**Student ID:** 22493150  
**Repository:** https://github.com/Rickybruce/dcit201-assignment2-php-22493150

## Question 1: Encapsulation (`StudentRecord`)

### How to Run
```bash
cd q1-encapsulation
php index.php
```

### Program Output
```text
Add DCIT 201 (87): Added
Add DCIT 211 (85): Added
Add DCIT 203 (89): Added
Add MATH 223 (98): Added
Add CBAS 201 (201): Rejected
Add DCIT 201 (79): Rejected
Add 124 programing (87): Rejected
Course count: 4
The average score for Ricky Bruce Amissah: 89.75
DCIT 201 grade: A
MATH 223 grade: A
STAT 111 grade (missing): N/A
Empty name error: Name cannot be empty.
Private scores error: Cannot access private property StudentRecord::$scores
Readonly ID error: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation

* The `private` modifier controls who can access a property, limiting it strictly to code inside the same class, while `readonly` controls whether a property can be changed by allowing it to be initialized once and preventing any later modification even inside the class itself.
* `$studentId` is declared `public readonly` because outside code needs to read the student's ID directly, but the ID should never be changed after the `StudentRecord` is created.
* `$scores` is declared `private` so that it stays hidden from direct external access and modification, ensuring every new score goes through `addScore()` for validation (course code format, range `0–100`, and no duplicates) and is only read through methods like `getScore()`, `getCourseCount()`, and `getAverage()`.

## Question 2: Inheritance (`Campus Shop Products`)

### How to Run
```bash
cd ../q2-inheritance
php index.php
```

### Program Output
```text
Milk (FD-001) - GHS 6.50 Expiry Date: 2026-11-21
Noodles (FD-002) - GHS 12.00 Expiry Date: 2028-12-31
Blender (EI-001) - GHS 200.00 Warranty: 12 months
Samsung S26 ultra (SP-001) - GHS 30000.00 Warranty: 24 months Storage Size: 1000GB
Expired
Fresh
Samsung S26 ultra (SP-001) - GHS 25500.00 Warranty: 24 months Storage Size: 1000GB
Is SmartPhone an instance of SmartPhone? Yes
Is SmartPhone an instance of ElectronicItem? Yes
Is SmartPhone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
### Explanation

* The `private` modifier restricts a property so that it can only be accessed inside the class where it is declared, while `readonly` allows a property to be initialized once and prevents it from being modified afterward (it can only be viewed). Combining `readonly` with `public` allows other classes and files to read the property without being able to change it.
* `$studentId` is declared `public readonly` because other classes and files need to read the student's ID directly, but it must never be modified after the record is created.
* `$scores` is declared `private` because outside classes should not be able to access or modify it directly; all changes and reads must go through the class's methods so validation rules are always enforced.

## Question 3: Polymorphism (`Checkout Payment Methods`)

### How to Run
```bash
cd ../q3-polymorphism
php index.php
```

### Program Output
```text
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 9012 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid MoMo error: Phone number is not 10 digits starting with 0.
```

### Explanation

* The `checkout()` function accepts a `PaymentMethod` interface type, so it relies on the contract guaranteeing that every object passed in implements `getName()` and `getFee()`. At runtime, PHP uses polymorphism (dynamic dispatch) to execute the version of those methods belonging to the specific object passed in, producing different names and fees without changing `checkout()` or checking the object's class.
* To support a new payment type such as a gift voucher, you would only need to add a new class (for example, `GiftVoucher`) that implements `PaymentMethod` and defines its own `getName()` and `getFee()` methods, then pass an instance of it into your test array.
* You would not need to change `PaymentMethod`, `checkout()`, or any of the existing payment method classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`).

## Question 4: Abstraction (`Report Exporters`)

### How to Run
```bash
cd ../q4-abstraction
php index.php
```

### Program Output
```text
### Program Output
```text
--- CSV Export ---
Student ID,Name,Score,Grade
22493150,Ricky Bruce Amissah,89,A
22493151,Ama Mensah,76,B+
22493152,Kofi Antwi,64,C
Total records: 3 | Generated on 2026-12-29

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Score | Grade |
| --- | --- | --- | --- |
| 22493150 | Ricky Bruce Amissah | 89 | A |
| 22493151 | Ama Mensah | 76 | B+ |
| 22493152 | Kofi Antwi | 64 | C |

*Total records: 3 | Generated on 2026-12-29*

Saved CSV report to: output/lab_scores.csv
Saved Markdown report to: output/lab_scores.md

Abstract class error: Cannot instantiate abstract class ReportExporter
```


Explanation

* `export()` is marked `final` in `ReportExporter` to enforce a single, consistent export workflow (building the header from the first row's keys, formatting each row, and appending the footer) so subclasses cannot alter or skip those steps. `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) formats columns and rows differently, forcing every concrete subclass to provide its own implementation.
* The `Exportable` interface defines the public contract (`export()` and `getFileExtension()`) that functions like `saveReport()` depend on, regardless of class hierarchy.
* The `ReportExporter` abstract class provides shared state (`$title` and `$date`), the shared `final export()` template method, and `formatFooter()`, while leaving format-specific steps to subclasses.
* The `Timestampable` trait provides reusable timestamping logic (`stamp()`) that can be mixed into `ReportExporter` (or other unrelated classes) without using up inheritance.
## AI Tool Usage Statement

I used an AI assistant (Gemini) to explain OOP concepts (such as `readonly`, `final`, backed enums, interfaces, traits, and abstract classes), interpret PHP error messages, review code I wrote for bugs and assignment compliance, and help polish the wording and Markdown formatting of this `README.md`.