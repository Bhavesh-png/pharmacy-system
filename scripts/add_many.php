<?php
require_once __DIR__ . '/../config/db.php';

$images = [
    'cetirizine' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\cetirizine_1772107344624.png',
        'dest' => 'uploads/medicines/cetirizine.png',
        'name' => 'Cetirizine 10 mg',
        'price' => 5.20
    ],
    'omeprazole' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\omeprazole_1772107369280.png',
        'dest' => 'uploads/medicines/omeprazole.png',
        'name' => 'Omeprazole 20 mg',
        'price' => 8.99
    ],
    'azithromycin' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\azithromycin_1772107421437.png',
        'dest' => 'uploads/medicines/azithromycin.png',
        'name' => 'Azithromycin 250 mg',
        'price' => 15.50
    ],
    'vitaminc' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\vitaminc_1772107442984.png',
        'dest' => 'uploads/medicines/vitaminc.png',
        'name' => 'Vitamin C 1000 mg',
        'price' => 10.00
    ],
    'metformin' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\metformin_1772107469153.png',
        'dest' => 'uploads/medicines/metformin.png',
        'name' => 'Metformin 500 mg',
        'price' => 7.50
    ]
];

$sup = $pdo->query("SELECT id FROM suppliers LIMIT 1")->fetchColumn();

foreach ($images as $key => $data) {
    if (file_exists($data['src'])) {
        copy($data['src'], __DIR__ . '/' . $data['dest']);
    } else {
        echo "Source file missing: {$data['src']}\n";
    }

    $stmt = $pdo->prepare("SELECT id FROM medicines WHERE name LIKE ? LIMIT 1");
    $stmt->execute(['%' . substr($data['name'], 0, 8) . '%']);
    $med = $stmt->fetch();

    if ($med) {
        $update = $pdo->prepare("UPDATE medicines SET image = ? WHERE id = ?");
        $update->execute([$data['dest'], $med['id']]);
        echo "Updated {$data['name']}\n";
    } else {
        $batch_no = strtoupper(substr($key, 0, 3)) . rand(100, 999);
        $expiry_date = '2026-12-31';
        $stock = 200;

        $insert = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->execute([$data['name'], $batch_no, $expiry_date, $data['price'], $stock, $sup, $data['dest']]);
        echo "Added {$data['name']}\n";
    }
}
echo "Done.";
?>
