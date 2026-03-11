<?php
require_once __DIR__ . '/../config/db.php';

$name = 'Paracetamol 500mg';
$batch_no = 'PARA' . rand(100, 999);
$expiry_date = '2026-12-31';
$price = 5.99;
$stock = 250;
$image = 'uploads/medicines/paracetamol.png';

$stmt = $pdo->prepare("SELECT id FROM medicines WHERE name LIKE '%Paracetamol%' LIMIT 1");
$stmt->execute();
$med = $stmt->fetch();

if ($med) {
    $update = $pdo->prepare("UPDATE medicines SET image = ? WHERE id = ?");
    $update->execute([$image, $med['id']]);
    echo "Updated Paracetamol with image.";
} else {
    // get a supplier
    $sup = $pdo->query("SELECT id FROM suppliers LIMIT 1")->fetchColumn();

    $insert = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([$name, $batch_no, $expiry_date, $price, $stock, $sup, $image]);
    echo "Added Paracetamol with image.";
}
