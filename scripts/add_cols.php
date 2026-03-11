<?php
require_once __DIR__ . '/../config/db.php';

try {
    $pdo->exec("ALTER TABLE medicines 
        ADD COLUMN purpose TEXT DEFAULT NULL,
        ADD COLUMN side_effects TEXT DEFAULT NULL,
        ADD COLUMN advantages TEXT DEFAULT NULL,
        ADD COLUMN disadvantages TEXT DEFAULT NULL");

    echo "Columns added successfully!\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "Columns already exist.\n";
    } else {
        echo "Error adding columns: " . $e->getMessage() . "\n";
    }
}

// Seed info for a few common medicines so the modal has data to show
$medData = [
    'Paracetamol' => [
        'purpose' => 'Used to treat mild to moderate pain and reduce fever.',
        'side_effects' => 'Nausea, allergic skin reactions (rare), liver damage (if overdosed).',
        'advantages' => 'Gentle on the stomach, highly effective for fever reduction, widely available.',
        'disadvantages' => 'Not an anti-inflammatory, dangerous if taken over the recommended dose.'
    ],
    'Ibuprofen' => [
        'purpose' => 'Used to reduce inflammation, alleviate pain, and lower fever.',
        'side_effects' => 'Stomach ache, heartburn, indigestion, rare risk of ulcers.',
        'advantages' => 'Excellent anti-inflammatory properties, effective for muscle and joint pain.',
        'disadvantages' => 'Can cause gastrointestinal bleeding with long-term use. Not for empty stomachs.'
    ],
    'Amoxicillin' => [
        'purpose' => 'Antibiotic used to treat various bacterial infections like ear, nose, and throat infections.',
        'side_effects' => 'Diarrhea, nausea, skin rashes, thrush.',
        'advantages' => 'Broad-spectrum antibiotic, generally well-tolerated, very effective for common infections.',
        'disadvantages' => 'Ineffective against viral infections. Can cause allergic reactions in penicillin-sensitive patients.'
    ]
];

foreach ($medData as $name => $info) {
    $stmt = $pdo->prepare("UPDATE medicines SET purpose=?, side_effects=?, advantages=?, disadvantages=? WHERE name LIKE ?");
    $stmt->execute([
        $info['purpose'],
        $info['side_effects'],
        $info['advantages'],
        $info['disadvantages'],
        "%$name%"
    ]);
}
echo "Dummy text payload seeded.";
?>
