# DCIT 201 Assignment 1: Object-Oriented Programming Principles in Java

**Name:** Ricky Bruce Amissah  
**Student ID:** 22493150  
**Repository:** https://github.com/Rickybruce/dcit201-assignment1-php-22493150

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