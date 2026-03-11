<?php
require_once __DIR__ . '/../config/db.php';

$name = 'Ibuprofen 200mg';
$batch_no = 'IBU' . rand(100, 999);
$expiry_date = '2026-05-15';
$price = 8.50;
$stock = 150;
$image = 'uploads/medicines/ibuprofen.png';

$stmt = $pdo->prepare("SELECT id FROM medicines WHERE name LIKE '%Ibuprofen%' LIMIT 1");
$stmt->execute();
$med = $stmt->fetch();

if ($med) {
    $update = $pdo->prepare("UPDATE medicines SET image = ? WHERE id = ?");
    $update->execute([$image, $med['id']]);
    echo "Updated Ibuprofen with image.";
} else {
    // get a supplier
    $sup = $pdo->query("SELECT id FROM suppliers LIMIT 1")->fetchColumn();

    $insert = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([$name, $batch_no, $expiry_date, $price, $stock, $sup, $image]);
    echo "Added Ibuprofen with image.";
}
