<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.00, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 150.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-26';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . " expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: ' . number_format($phone->getPrice(), 2) . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Discount rejected: ' . $e->getMessage() . PHP_EOL;
}

echo 'Phone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . PHP_EOL;
