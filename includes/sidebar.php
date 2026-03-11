<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-clinic-medical"></i>
        <span>PharmaCare</span>
    </div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= BASE_URL ?>/index.php" class="nav-link"><i class="fas fa-home"></i> <span>Dashboard</span></a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/about.php" class="nav-link"><i class="fas fa-info-circle"></i> <span>About Us</span></a>
        </li>

        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin'])): ?>
            <li class="nav-header">Inventory Mgt</li>
            <li>
                <a href="<?= BASE_URL ?>/inventory/list_drugs.php" class="nav-link"><i class="fas fa-pills"></i>
                    <span>Medicines</span></a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/suppliers/list_supplier.php" class="nav-link"><i class="fas fa-truck"></i>
                    <span>Suppliers</span></a>
            </li>
        <?php endif; ?>

        <li class="nav-header">Clinical Services</li>
        <li>
            <a href="<?= BASE_URL ?>/hospitals.php" class="nav-link"><i class="fas fa-hospital"></i> <span>Nearby Hospitals</span></a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/interaction/checker.php" class="nav-link"><i
                    class="fas fa-exclamation-triangle"></i> <span>Interaction Checker</span></a>
        </li>

        <li class="nav-header">Store & POS</li>
        <li>
            <a href="<?= BASE_URL ?>/store/browse.php" class="nav-link"><i class="fas fa-store"></i> <span>Online
                    Store</span></a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/store/cart.php" class="nav-link"><i class="fas fa-shopping-cart"></i>
                <span>Cart</span></a>
        </li>
        <li>
            <a href="<?= BASE_URL ?>/store/track_order.php" class="nav-link"><i class="fas fa-map-marked-alt"></i>
                <span>Track Order</span></a>
        </li>

        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin'])): ?>
            <?php
                $stmtPending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'");
                $pendingCount = $stmtPending->fetchColumn();
            ?>
            <li class="nav-header">Sales & Orders</li>
            <li>
                <a href="<?= BASE_URL ?>/store/manage_orders.php" class="nav-link">
                    <i class="fas fa-clipboard-check"></i> 
                    <span style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        Manage Orders
                        <?php if($pendingCount > 0): ?>
                            <span style="background: var(--danger); color: white; border-radius: 50px; padding: 2px 8px; font-size: 0.75rem; font-weight: bold; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);"><?= $pendingCount ?> New</span>
                        <?php endif; ?>
                    </span>
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/billing/invoice.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i>
                    <span>Billing POS</span></a>
            </li>
        <?php endif; ?>
    </ul>
</aside>