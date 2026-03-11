<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediHeal Pharmacy</title>
    <!-- Modern font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css?v=<?= time() ?>">
</head>

<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <header class="top-header">
                <div style="display: flex; align-items: center; height: 100%;">
                    <div class="header-left" style="border-right: 2px solid var(--border-color); padding-right: 1.5rem; height: 100%; display: flex; align-items: center;">
                        <button id="sidebarToggle" class="btn-icon"><i class="fas fa-bars"></i></button>
                    </div>
                    <h2 style="margin-left: 1.5rem; border: 2px solid var(--primary-color); padding: 0.4rem 1rem; border-radius: 50px; background: white; margin-top: 0; margin-bottom: 0; font-size: 1.1rem; color: var(--text-main);">Welcome,
                        <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Guest'; ?>
                    </h2>
                </div>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Search and Location -->
                    <form action="<?= BASE_URL ?>/store/browse.php" method="GET" class="search-bar" style="display: flex;">

                        <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0 0.5rem;">
                            <i class="fas fa-search" style="color: var(--text-muted);"></i>
                        </button>
                        <input type="text" name="search" placeholder="Search for medicines, health products..."
                            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    </form>
                <?php endif; ?>

                <div class="header-right">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="location-selector" style="margin-right: 1rem; border: 2px solid var(--primary-color); padding: 0.5rem 1rem; border-radius: 50px; background: white;">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary-color);"></i>
                            <div>
                                <span
                                    style="display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">Select
                                    location</span>
                                <span style="color: var(--text-main);">Local Pharmacy <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="user-dropdown" style="position: relative; display: inline-block;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; border: 2px solid var(--primary-color); padding: 0.25rem 0.5rem 0.25rem 0.25rem; border-radius: 50px; background: white;"
                            onclick="document.getElementById('userMenu').classList.toggle('show-menu')">
                            <?php if (isset($_SESSION['user_name'])): ?>
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=0b7a42&color=fff&rounded=true"
                                    style="width: 32px; height: 32px; border-radius: 50%;">
                            <?php endif; ?>
                            <span class="role-badge" style="color: var(--text-main); font-weight: 500;">
                                <?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : ''; ?>
                            </span>
                            <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-muted); margin-left: 0.25rem;"></i>
                        </div>
                        <div id="userMenu"
                            style="display: none; position: absolute; right: 0; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 10px; width: 160px; z-index: 1000; overflow: hidden;">
                            <a href="<?= BASE_URL ?>/auth/profile.php"
                                style="display: block; padding: 0.75rem 1rem; color: var(--text-main); text-decoration: none; border-bottom: 1px solid #f1f5f9;"><i
                                    class="fas fa-user" style="margin-right: 8px; color: var(--primary-color);"></i>
                                View Profile</a>
                            <a href="<?= BASE_URL ?>/auth/logout.php"
                                style="display: block; padding: 0.75rem 1rem; color: var(--danger); text-decoration: none;"><i
                                    class="fas fa-sign-out-alt" style="margin-right: 8px;"></i> Logout</a>
                        </div>
                    </div>

                    <style>
                        .show-menu {
                            display: block !important;
                        }

                        #userMenu a:hover {
                            background-color: #f8fafc;
                        }
                    </style>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= BASE_URL ?>/store/cart.php" class="btn-icon"
                            style="position: relative; margin: 0 0.5rem; border: 2px solid var(--primary-color); background: white; color: var(--primary-color);">
                            <i class="fas fa-shopping-basket"></i>
                            <span
                                style="position: absolute; top: -5px; right: -5px; background: var(--warning); color: #fff; font-size: 0.65rem; padding: 2px 5px; border-radius: 50%; font-weight: bold;">0</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-sm btn-primary">Login</a>
                    <?php endif; ?>
                </div>
            </header>
            <div class="content-wrapper">