<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';

if (!isset($_GET['id'])) {
    die("Invoice ID not provided.");
}

$orderId = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email, 
           b.tax, b.grand_total, b.payment_method, b.payment_status 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN billing b ON o.id = b.order_id 
    WHERE o.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    die("Invoice not found.");
}

if ($_SESSION['role'] === 'customer' && $order['user_id'] != $_SESSION['user_id']) {
    die("Access Denied.");
}

$stmtItems = $pdo->prepare("SELECT oi.*, m.name as medicine_name FROM order_items oi JOIN medicines m ON oi.medicine_id = m.id WHERE oi.order_id = ?");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();

?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div
        style="display: flex; justify-content: space-between; border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2>PharmaCare Inc.</h2>
            <p style="color: var(--text-muted);">123 Medical Avenue, Health City<br>Email: contact@pharmacare.com</p>
        </div>
        <div style="text-align: right;">
            <h2 style="color: var(--primary-color);">INVOICE</h2>
            <p><strong>#INV-<?= str_pad($orderId, 6, "0", STR_PAD_LEFT) ?></strong></p>
            <p>Date: <?= date('d M Y', strtotime($order['created_at'])) ?></p>
        </div>
    </div>

    <div style="margin-bottom: 2rem;">
        <h4 style="margin-bottom: 0.5rem;">Bill To:</h4>
        <p><strong><?= htmlspecialchars($order['customer_name']) ?></strong><br>
            Email: <?= htmlspecialchars($order['customer_email']) ?></p>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr style="background-color: var(--secondary-color);">
                    <th>Item Description</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                    <tr>
                        <td><?= htmlspecialchars($i['medicine_name']) ?></td>
                        <td><?= $i['quantity'] ?></td>
                        <td>$<?= number_format($i['price'], 2) ?></td>
                        <td style="text-align: right;">$<?= number_format($i['quantity'] * $i['price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: 600;">Subtotal:</td>
                    <td style="text-align: right;">$<?= number_format($order['total'], 2) ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: 600;">Tax:</td>
                    <td style="text-align: right;">$<?= number_format($order['tax'], 2) ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: 700; font-size: 1.2rem;">Grand Total:</td>
                    <td style="text-align: right; font-weight: 700; font-size: 1.2rem; color: var(--success);">
                        $<?= number_format($order['grand_total'], 2) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <span class="role-badge"
                style="<?= $order['status'] == 'Pending' ? 'background: var(--warning); color: #fff;' : 'background: var(--success); color: #fff;' ?>">
                Status: <?= $order['status'] ?>
            </span>
            <span class="role-badge ml-2" style="background: var(--primary-color); color: #fff; margin-left: 0.5rem;">
                Payment: <?= $order['payment_method'] ?> (<?= $order['payment_status'] ?>)
            </span>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/store/track_order.php?id=<?= $orderId ?>" class="btn btn-yellow" style="margin-right: 0.5rem; font-weight: 600;"><i class="fas fa-search-location"></i> Track Order</a>
            <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print Invoice</button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>