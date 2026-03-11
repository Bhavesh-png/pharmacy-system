<?php
// Dynamic Base URL for Portability
if (!defined('BASE_URL')) {
    $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
    $docRoot = str_replace('\\', '/', $docRoot);
    $currentDir = str_replace('\\', '/', __DIR__);
    $baseAppDir = dirname($currentDir);
    $baseUrlPath = str_replace($docRoot, '', $baseAppDir);
    define('BASE_URL', $baseUrlPath);
}

$host = 'localhost';
$dbname = 'pharmacy_system';
$user = 'root';
$pass = '';


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If the database doesn't exist (1049) or connection fails, redirect to auto-installer
    if (strpos($_SERVER['SCRIPT_NAME'], 'install.php') === false) {
        header("Location: " . BASE_URL . "/install.php");
        exit();
    } else {
        die("Database Connection failed: " . $e->getMessage());
    }
}

try {
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    if (!$conn) {
        throw new Exception(mysqli_connect_error());
    }
} catch (Exception $e) {
    if (strpos($_SERVER['SCRIPT_NAME'], 'install.php') === false) {
        header("Location: " . BASE_URL . "/install.php");
        exit();
    }
}
?>