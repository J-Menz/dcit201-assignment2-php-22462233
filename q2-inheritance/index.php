<?php
declare(strict_types=1);
// Name: Joseph Adu Mensah | Student ID: 22462233 | Question 2

require 'products.php';

$today = '2026-12-28';
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $p) {
    echo $p->getSummary() . "\n";
}
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";

try { $phone->applyDiscount(150); }
catch (InvalidArgumentException $e) { echo "Caught: {$e->getMessage()}\n"; }

echo 'SmartPhone instanceof Product: ' . var_export($phone instanceof Product, true) . "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: " . get_parent_class($parent) . "\n";
