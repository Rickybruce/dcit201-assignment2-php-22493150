<?php
declare(strict_types = 1);
// Name: Ricky Bruce Amissah        | Student ID: 22493150      | Question 2: Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$product1 = new FoodItem("Milk",6.50,"FD-001","2026-11-21");
$product2 = new FoodItem("Noodles",12.00,"FD-002","2028-12-31");

$product3 = new ElectronicItem("Blender",200,"EI-001",12);

$product4 = new SmartPhone("Samsung S26 ultra", 30000,"SP-001",24,1000);

echo $product1->getSummary()."\n";
echo $product2->getSummary()."\n";
echo $product3->getSummary()."\n";
echo $product4->getSummary()."\n";

echo $product1->isExpired('2026-12-28') ? "Expired\n" : "Fresh\n";
echo $product2->isExpired('2026-12-28') ? "Expired\n" : "Fresh\n";

$product4->applyDiscount(15);

echo $product4->getSummary() . "\n";


echo "Is SmartPhone an instance of SmartPhone? " . ($product4 instanceof SmartPhone ? "Yes" : "No") . "\n";
echo "Is SmartPhone an instance of ElectronicItem? " . ($product4 instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Is SmartPhone an instance of Product? " . ($product4 instanceof Product ? "Yes" : "No") . "\n";

$parent = get_parent_class($product4);
$grandParent = get_parent_class($parent);

echo "Direct parent of SmartPhone: " . $parent . "\n";
echo "Parent of " . $parent . ": " . $grandParent . "\n";