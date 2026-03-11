<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Only admins can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/index.php");
    exit();
}

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['action'])) {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];
    
    if ($action === 'accept') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'Processing' WHERE id = ?");
        $stmt->execute([$order_id]);
        $msg = "<div class='alert alert-success'>Order #$order_id accepted and marked as Processing.</div>";
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ?");
        $stmt->execute([$order_id]);
        $msg = "<div class='alert alert-danger'>Order #$order_id has been rejected/cancelled.</div>";
    } elseif ($action === 'deliver') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'Delivered' WHERE id = ?");
        $stmt->execute([$order_id]);
        $msg = "<div class='alert alert-success'>Order #$order_id marked as Delivered.</div>";
    }
}

// Fetch all orders with billing and user details
$stmt = $pdo->query("
    SELECT o.id, o.created_at, o.address, o.status, o.total, u.name as customer_name, b.payment_method, b.payment_status 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN billing b ON o.id = b.order_id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="justify-content: space-between; display: flex; align-items: center;">
        <h2 class="card-title"><i class="fas fa-clipboard-list" style="color: var(--primary-color);"></i> Manage Orders</h2>
    </div>
    <div class="card-body">
        <?php if (isset($msg)) echo $msg; ?>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" style="text-align: center;">No orders found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td style="font-weight: 600;">#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['customer_name'] ?? 'Guest') ?></td>
                                <td style="max-width: 150px; font-size: 0.85rem; color: var(--text-muted);"><div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($order['address'] ?? 'N/A') ?>"><?= htmlspecialchars($order['address'] ?? 'N/A') ?></div></td>
                                <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <span style="font-size: 0.85rem; padding: 2px 8px; border-radius: 12px; background: #e2e8f0; color: #475569; font-weight: 600;">
                                        <?= htmlspecialchars($order['payment_method']) ?>
                                    </span>
                                    <br>
                                    <?php if ($order['payment_status'] === 'Paid'): ?>
                                        <span style="color: var(--success); font-size: 0.8rem; font-weight: 600;"><i class="fas fa-check-circle"></i> Paid</span>
                                    <?php elseif ($order['payment_status'] === 'Failed'): ?>
                                        <span style="color: var(--danger); font-size: 0.8rem; font-weight: 600;"><i class="fas fa-times-circle"></i> Failed</span>
                                    <?php else: ?>
                                        <span style="color: var(--warning); font-size: 0.8rem; font-weight: 600;"><i class="fas fa-clock"></i> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: 700;">$<?= number_format($order['total'], 2) ?></td>
                                <td>
                                    <?php if ($order['status'] === 'Pending'): ?>
                                        <span style="padding: 4px 10px; border-radius: 50px; background: #fef3c7; color: #92400e; font-size: 0.85rem; font-weight: 600;">Pending</span>
                                    <?php elseif ($order['status'] === 'Processing'): ?>
                                        <span style="padding: 4px 10px; border-radius: 50px; background: #e0f2fe; color: #0284c7; font-size: 0.85rem; font-weight: 600;">Processing</span>
                                    <?php elseif ($order['status'] === 'Delivered'): ?>
                                        <span style="padding: 4px 10px; border-radius: 50px; background: #dcfce7; color: #166534; font-size: 0.85rem; font-weight: 600;">Delivered</span>
                                    <?php else: ?>
                                        <span style="padding: 4px 10px; border-radius: 50px; background: #fee2e2; color: #b91c1c; font-size: 0.85rem; font-weight: 600;">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($order['status'] === 'Pending'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <input type="hidden" name="action" value="accept">
                                            <button type="submit" class="btn btn-sm btn-success" style="padding: 0.25rem 0.5rem;" title="Accept Order">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.25rem 0.5rem;" title="Reject Order" onclick="return confirm('Are you sure you want to reject this order?');">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    <?php elseif ($order['status'] === 'Processing'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <input type="hidden" name="action" value="deliver">
                                            <button type="submit" class="btn btn-sm btn-primary" style="padding: 0.25rem 0.5rem;">
                                                Mark Delivered
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
