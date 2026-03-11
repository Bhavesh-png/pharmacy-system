<?php
require '../config/db.php';

try {
    $pdo->exec("ALTER TABLE medicines ADD COLUMN category VARCHAR(50) DEFAULT 'Tablets'");
    echo "Category column added.\n";
} catch (Exception $e) {
    echo "Column might already exist.\n";
}

// Map some items
$pdo->exec("UPDATE medicines SET category = 'Supplement' WHERE name LIKE '%Vitamin%'");
$pdo->exec("UPDATE medicines SET category = 'Baby Care' WHERE name LIKE '%Baby%'");
$pdo->exec("UPDATE medicines SET category = 'Personal Care' WHERE name LIKE '%Cetirizine%'");
$pdo->exec("UPDATE medicines SET category = 'Diabetic Care' WHERE name LIKE '%Metformin%'");

echo "Categories updated.";
?>
