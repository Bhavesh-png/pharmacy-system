<?php
require '../config/db.php';

$cols = $pdo->query("SHOW COLUMNS FROM medicines")->fetchAll(PDO::FETCH_COLUMN);

$to_add = [];
if (!in_array('image', $cols)) $to_add[] = "ADD COLUMN image VARCHAR(255) DEFAULT NULL";
if (!in_array('purpose', $cols)) $to_add[] = "ADD COLUMN purpose TEXT DEFAULT NULL";
if (!in_array('side_effects', $cols)) $to_add[] = "ADD COLUMN side_effects TEXT DEFAULT NULL";
if (!in_array('advantages', $cols)) $to_add[] = "ADD COLUMN advantages TEXT DEFAULT NULL";
if (!in_array('disadvantages', $cols)) $to_add[] = "ADD COLUMN disadvantages TEXT DEFAULT NULL";

if (!empty($to_add)) {
    $sql = "ALTER TABLE medicines " . implode(", ", $to_add);
    $pdo->exec($sql);
    echo "Added missing columns.\n";
} else {
    echo "All columns already exist.\n";
}

$stmt = $pdo->query('SHOW COLUMNS FROM medicines');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
