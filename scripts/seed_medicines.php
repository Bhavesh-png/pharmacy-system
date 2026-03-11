<?php
require_once __DIR__ . '/../config/db.php';

// Assuming suppliers exist, let's insert a bunch of new medicines
$medicines = [
    ['Amoxicillin 500mg', 'A100', '2025-11-20', 12.50, 200, 1],
    ['Cetirizine 10mg', 'C101', '2026-03-15', 5.00, 150, 1],
    ['Azithromycin 250mg', 'AZ202', '2025-08-10', 25.00, 50, 2],
    ['Vitamin C 1000mg', 'VC300', '2026-12-01', 15.00, 300, 2],
    ['Metformin 500mg', 'M505', '2025-09-30', 8.50, 120, 1],
    ['Omeprazole 20mg', 'O20', '2026-01-10', 18.00, 80, 2],
    ['Atorvastatin 10mg', 'AT10', '2025-05-15', 22.00, 90, 1],
    ['Amlodipine 5mg', 'AM05', '2026-04-20', 10.00, 110, 2],
    ['Losartan 50mg', 'L50', '2025-10-10', 14.00, 60, 1],
    ['Pantoprazole 40mg', 'P40', '2026-02-28', 16.50, 75, 2]
];

$stmt = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id) VALUES (?, ?, ?, ?, ?, ?)");

$added = 0;
foreach ($medicines as $m) {
    // Basic check to avoid duplicates during multiple runs
    $check = $pdo->prepare("SELECT id FROM medicines WHERE name = ?");
    $check->execute([$m[0]]);
    if (!$check->fetch()) {
        $stmt->execute($m);
        $added++;
    }
}
echo "Successfully added $added new medicines! Categories and search options can now be better tested.";
