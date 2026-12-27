<?php
// Name: Charles Kofi Akuffo | Student ID: 22460763| Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 1800, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-26";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . " expired? " . ($food->isExpired($today) ? "Yes" : "No") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
