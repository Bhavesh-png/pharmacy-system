<?php
// Auto-Installer Script
// This script runs automatically if the database does not exist.

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pharmacy_system';
$schemaFile = __DIR__ . '/database/schema.sql';
$success = false;
$error = '';

// Dynamic base URL
$docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
$docRoot = str_replace('\\', '/', $docRoot);
$currentDir = str_replace('\\', '/', __DIR__);
$baseUrlPath = str_replace($docRoot, '', $currentDir);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    if (!file_exists($schemaFile)) {
        $error = "Schema file not found! Missing <code>database/schema.sql</code>.";
    } else {
        try {
            // Connect to MySQL server first (without database)
            $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Create the database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");

            // Read and execute the SQL file
            $sql = file_get_contents($schemaFile);
            
            // Execute the giant SQL payload
            $pdo->exec($sql);
            
            $success = true;
            
            // Redirect after 3 seconds
            header("refresh:3;url=index.php");
            
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaCare Auto-Installer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .install-card {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .install-card h2 {
            margin: 0 0 1rem 0;
            color: #0f172a;
            font-size: 1.8rem;
        }
        .install-card p {
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .btn-install {
            background: #0b7a42;
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        .btn-install:hover {
            background: #044b27;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
        }
        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #f87171;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #4ade80;
        }
        .pulse-icon {
            font-size: 3rem;
            color: #0b7a42;
            margin-bottom: 1.5rem;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(11, 122, 66, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(11, 122, 66, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(11, 122, 66, 0); }
        }
    </style>
</head>
<body>

<div class="install-card">
    <i class="fas fa-server pulse-icon"></i>
    <h2>PharmaCare Setup</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Installation Successful!<br>
            Database tables and default data imported.<br>
            Redirecting you to the homepage...
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <p>Welcome! It looks like the system database (<code><?= $dbname ?></code>) is missing or not installed on this PC.</p>
        <p style="font-size: 0.9rem; margin-top: -1rem;">Click the button below to automatically create the database and import all structure and demo data instantly.</p>

        <form method="POST">
            <button type="submit" name="install" class="btn-install">
                <i class="fas fa-cogs"></i> Install Database Now
            </button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
