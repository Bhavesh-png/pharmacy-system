<?php
require_once __DIR__ . '/../config/db.php';

$images = [
    'atorvastatin' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\atorvastatin_1772107600143.png',
        'dest' => 'uploads/medicines/atorvastatin.png',
        'name' => 'Atorvastatin 10 mg',
        'price' => 18.50
    ],
    'amlodipine' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\amlodipine_1772107618061.png',
        'dest' => 'uploads/medicines/amlodipine.png',
        'name' => 'Amlodipine 5 mg',
        'price' => 12.00
    ],
    'losartan' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\losartan_1772107638421.png',
        'dest' => 'uploads/medicines/losartan.png',
        'name' => 'Losartan 50 mg',
        'price' => 15.25
    ],
    'pantoprazole' => [
        'src' => 'C:\Users\ADMIN\.gemini\antigravity\brain\0e790178-c95b-4dc9-8851-d1d83ae8fd7f\pantoprazole_1772107663099.png',
        'dest' => 'uploads/medicines/pantoprazole.png',
        'name' => 'Pantoprazole 40 mg',
        'price' => 11.75
    ]
];

$sup = $pdo->query("SELECT id FROM suppliers LIMIT 1")->fetchColumn();

// Create uploaded directory if it doesn't exist
$uploadDir = __DIR__ . '/uploads/medicines/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

foreach ($images as $key => $data) {
    if (file_exists($data['src'])) {
        copy($data['src'], __DIR__ . '/' . $data['dest']);
    } else {
        echo "Source file missing: {$data['src']}\n";
    }

    // Check if medicine exists by taking the first word of the name
    $first_word = explode(' ', $data['name'])[0];
    $stmt = $pdo->prepare("SELECT id FROM medicines WHERE name LIKE ? LIMIT 1");
    $stmt->execute(['%' . $first_word . '%']);
    $med = $stmt->fetch();

    if ($med) {
        $update = $pdo->prepare("UPDATE medicines SET image = ? WHERE id = ?");
        $update->execute([$data['dest'], $med['id']]);
        echo "Updated {$data['name']}\n";
    } else {
        $batch_no = strtoupper(substr($key, 0, 3)) . rand(100, 999);
        $expiry_date = '2026-12-31';
        $stock = 150;

        $insert = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->execute([$data['name'], $batch_no, $expiry_date, $data['price'], $stock, $sup, $data['dest']]);
        echo "Added {$data['name']}\n";
    }
}
echo "Done.";
?>
