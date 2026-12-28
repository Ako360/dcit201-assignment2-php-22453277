<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-01-10');
$cable = new ElectronicItem('USB-C Hub', 180.00, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9a', 4800.00, 'SP-101', 24, 256);

echo $rice->getFoodSummary() . ' | Expired: ' . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo $milk->getFoodSummary() . ' | Expired: ' . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n";
echo $cable->getSummaryWithWarranty() . "\n";
echo $phone->getPhoneSummary() . "\n";

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getPhoneSummary() . "\n";

var_dump($phone instanceof Product);
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
