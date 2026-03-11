<?php
require_once __DIR__ . '/../config/db.php';

$uploadDir = __DIR__ . '/uploads/medicines/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Ensure the image column exists
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM medicines LIKE 'image'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE medicines ADD COLUMN image VARCHAR(255) DEFAULT NULL;");
    }
} catch (Exception $e) {
}


// Basic placeholder images
$images = [
    'https://dummyimage.com/300x300/f8fafc/0b7a42&text=Amoxicillin' => 'amoxicillin.png',
    'https://dummyimage.com/300x300/f8fafc/0b7a42&text=Vitamin+C' => 'vitaminc.png',
    'https://dummyimage.com/300x300/f8fafc/0b7a42&text=Medicine' => 'default_med.png'
];

foreach ($images as $url => $filename) {
    if (!file_exists($uploadDir . $filename)) {
        $imgData = @file_get_contents($url);
        if ($imgData) {
            file_put_contents($uploadDir . $filename, $imgData);
        }
    }
}

// Update Database
$pdo->exec("UPDATE medicines SET image = 'uploads/medicines/amoxicillin.png' WHERE name LIKE '%Amoxic%'");
$pdo->exec("UPDATE medicines SET image = 'uploads/medicines/vitaminc.png' WHERE name LIKE '%Vitamin%'");
$pdo->exec("UPDATE medicines SET image = 'uploads/medicines/default_med.png' WHERE image IS NULL");

echo "Medicine images uploaded and seeded successfully!";
