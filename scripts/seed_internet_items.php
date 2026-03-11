<?php
require __DIR__ . '/../config/db.php';

$items = [
    // Devices
    ['name' => 'Omron Blood Pressure Monitor', 'category' => 'Devices', 'image' => 'https://m.media-amazon.com/images/I/61Uxe5L9Q8L._AC_SX679_.jpg', 'purpose' => 'Measures blood pressure at home.', 'price' => 45.99, 'stock' => 10],
    ['name' => 'Accu-Chek Active Blood Glucose Meter', 'category' => 'Devices', 'image' => 'https://m.media-amazon.com/images/I/61Vd12g9xAL._AC_SX679_.jpg', 'purpose' => 'Used for testing blood sugar levels.', 'price' => 25.50, 'stock' => 20],
    ['name' => 'Dr Trust Digital Thermometer', 'category' => 'Devices', 'image' => 'https://m.media-amazon.com/images/I/51wXh-wA3xL._AC_SX679_.jpg', 'purpose' => 'Accurately measures body temperature.', 'price' => 8.99, 'stock' => 50],
    ['name' => 'Pulse Oximeter Fingertip', 'category' => 'Devices', 'image' => 'https://m.media-amazon.com/images/I/61jC8Vq2J-L._AC_SX679_.jpg', 'purpose' => 'Measures blood oxygen saturation levels.', 'price' => 15.20, 'stock' => 35],

    // Baby Care
    ['name' => 'Himalaya Baby Massage Oil', 'category' => 'Baby Care', 'image' => 'https://m.media-amazon.com/images/I/51U6n-aI+8L._SX679_.jpg', 'purpose' => 'Nourishes and softens baby skin.', 'price' => 6.50, 'stock' => 100],
    ['name' => 'Pampers Active Baby Diapers', 'category' => 'Baby Care', 'image' => 'https://m.media-amazon.com/images/I/71R2QZkF1TL._SX679_.jpg', 'purpose' => 'Keeps baby dry and comfortable.', 'price' => 12.99, 'stock' => 150],
    ['name' => 'Johnson\'s Baby Powder', 'category' => 'Baby Care', 'image' => 'https://m.media-amazon.com/images/I/51gP0BwV9kL._SX679_.jpg', 'purpose' => 'Absorbs excess moisture to keep skin dry.', 'price' => 4.25, 'stock' => 80],
    ['name' => 'Sebamed Baby Lotion', 'category' => 'Baby Care', 'image' => 'https://m.media-amazon.com/images/I/51-mYJ4kPPL._SX679_.jpg', 'purpose' => 'Deeply moisturizes delicate baby skin.', 'price' => 14.50, 'stock' => 45]
];

$stmt = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image, purpose, side_effects, advantages, disadvantages, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($items as $item) {
    // Generate dummy dates and supplier IDs for now
    $batchNo = 'B' . rand(1000, 9999);
    $expiryDate = date('Y-m-d', strtotime('+' . rand(12, 36) . ' months'));
    $supplierId = 1; // Assuming supplier ID 1 exists
    $sideEffects = 'Standard precautions apply. Consult a doctor if any irritation occurs.';
    $advantages = 'High quality, trusted brand, effective results.';
    $disadvantages = 'Must be used exactly as directed. Keep out of reach of children.';

    $stmt->execute([
        $item['name'],
        $batchNo,
        $expiryDate,
        $item['price'],
        $item['stock'],
        $supplierId,
        $item['image'],
        $item['purpose'],
        $sideEffects,
        $advantages,
        $disadvantages,
        $item['category']
    ]);
    
    echo "Added {$item['name']}\n";
}

echo "Done seeding internet items.";
?>
