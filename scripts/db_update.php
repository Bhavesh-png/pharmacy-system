<?php
require_once __DIR__ . '/../config/db.php';

try {
    // Check if column exists, if not, add it
    $stmt = $pdo->query("SHOW COLUMNS FROM medicines LIKE 'image'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE medicines ADD COLUMN image VARCHAR(255) DEFAULT NULL;");
        echo "Image column added successfully.";
    } else {
        echo "Image column already exists.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
