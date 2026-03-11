<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit();
}

function checkRole($allowedRoles)
{
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles)) {
        die("Access Denied: You do not have permission to view this page.");
    }
}
?>