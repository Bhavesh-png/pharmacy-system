<?php
    require '../config/db.php';
    $stmt = $pdo->query('SELECT id, name, image FROM medicines');
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
