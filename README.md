# dcit201-assignment2-php-22453277

- **Full Name:** [Akomaning Bismark]
- **Student ID:** [Ako360]
- **Repository Link:** `https://github.com/Ako360/dcit201-assignment2-php-22453277.git`

## How to Run Each Question

From the root of this repository, run:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Outputs

### Question 1: Encapsulation

```text
Student: Ama Mensah (12345678)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 2
Average: 78.25
DCIT 201 Grade: A
MATH 223 Grade: B
STAT 221 Grade: N/A
Empty name rejected: Student name cannot be empty.
$scores access blocked: Cannot access private property StudentRecord::$scores
$studentId mutation blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2: Inheritance

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30 | Expired: No
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-10 | Expired: Yes
USB-C Hub (EL-010) - GHS 180.00 | Warranty: 12 months
Pixel 9a (SP-101) - GHS 4800.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Pixel 9a (SP-101) - GHS 4320.00 | Warranty: 24 months | Storage: 256GB
bool(true)
Parent of SmartPhone: ElectronicItem
```

### Question 3: Polymorphism

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4444 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Invalid mobile money rejected: Phone number must be 10 digits starting with 0.
```

### Question 4: Abstraction

```text
--- CSV ---
student,score
Ama,88
Kwame,76
Esi,94
Records: 3 | Generated on 2026-12-28

--- Markdown ---
# Lab 1 Scores

| student | score |
| --- | --- |
| Ama | 88 |
| Kwame | 76 |
| Esi | 94 |
Records: 3 | Generated on 2026-12-28

Saved CSV: output/lab1-scores.csv
Saved MD: output/lab1-scores.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

## Answers to "In your README"

### Question 1: Encapsulation
`private` restricts visibility to the declaring class; `readonly` prevents reassignment after initialization. `$studentId` is `public readonly` so external code can read the immutable ID without mutating it, while `$scores` is `private` to prevent direct tampering or bypassing validation.

### Question 2: Inheritance
`SmartPhone` inherits `$name` (`protected`) from `Product`, but cannot access `$sku` (`private`) directly. Attempting to override `final public function getSku()` in `FoodItem` raises a fatal error: `Fatal error: Cannot override final method Product::getSku()`.

### Question 3: Polymorphism
`checkout()` calls `$method->getFee($amount)` and `$method->getName()` via dynamic dispatch, so behavior varies by object without type checks. Adding a `GiftVoucher` class implementing `PaymentMethod` requires no changes to `checkout()`.

### Question 4: Abstraction
`export()` is `final` to lock the template workflow (header -> rows -> footer), while `formatHeader()` and `formatRow()` are `abstract` so subclasses define format-specific output. The interface sets the export contract, the abstract class provides shared skeleton logic, and the trait reuses timestamp formatting across hierarchies.

## AI Usage Statement
Used an AI assistant to draft boilerplate PHP structure and verify OOP edge cases; all code was reviewed and tested manually.