<?php
require_once __DIR__ . '/../config/db.php';

$name = 'Amoxicillin 500mg Capsules';
$batch_no = 'AMX' . rand(100, 999);
$expiry_date = '2026-08-20';
$price = 12.00;
$stock = 300;
$image = 'uploads/medicines/amoxicillin.png';

$stmt = $pdo->prepare("SELECT id FROM medicines WHERE name LIKE '%Amoxicillin%' LIMIT 1");
$stmt->execute();
$med = $stmt->fetch();

if ($med) {
    $update = $pdo->prepare("UPDATE medicines SET image = ? WHERE id = ?");
    $update->execute([$image, $med['id']]);
    echo "Updated Amoxicillin with image.";
} else {
    // get a supplier
    $sup = $pdo->query("SELECT id FROM suppliers LIMIT 1")->fetchColumn();

    $insert = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([$name, $batch_no, $expiry_date, $price, $stock, $sup, $image]);
    echo "Added Amoxicillin with image.";
}
