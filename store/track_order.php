<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$error = null;
$order = null;
$items = [];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $orderId = trim($_GET['id']);
    
    // Fetch the order and ensure it belongs to the logged-in user or is an admin
    $stmt = $pdo->prepare("
        SELECT o.*, u.name as customer_name, b.grand_total, b.payment_method, b.payment_status 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        LEFT JOIN billing b ON o.id = b.order_id 
        WHERE o.id = ?
    ");
    $stmt->execute([$orderId]);
    $order_data = $stmt->fetch();

    if ($order_data) {
        if ($_SESSION['role'] !== 'admin' && $order_data['user_id'] != $_SESSION['user_id']) {
            $error = "You do not have permission to track this order.";
        } else {
            $order = $order_data;
            
            // Fetch items
            $stmtItems = $pdo->prepare("SELECT oi.*, m.name as medicine_name FROM order_items oi JOIN medicines m ON oi.medicine_id = m.id WHERE oi.order_id = ?");
            $stmtItems->execute([$orderId]);
            $items = $stmtItems->fetchAll();
        }
    } else {
        $error = "Order not found. Please check your tracking ID.";
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
/* Tracking Progress Bar Styles */
.tracking-container {
    max-width: 800px;
    margin: 2rem auto;
    background: var(--white);
    padding: 2.5rem;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
}

.tracking-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    margin: 3rem 0;
}

.tracking-bar::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 10%;
    right: 10%;
    height: 4px;
    background: #e2e8f0;
    transform: translateY(-50%);
    z-index: 1;
}

/* Dynamic width for the progressive colored bar */
.tracking-progress {
    position: absolute;
    top: 50%;
    left: 10%;
    height: 4px;
    background: var(--primary-color);
    transform: translateY(-50%);
    z-index: 2;
    transition: width 0.5s ease-in-out;
}

.tracking-step {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    flex: 1;
}

.tracking-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    border: 4px solid var(--white);
    transition: all 0.3s;
}

.tracking-text {
    font-weight: 600;
    color: var(--text-muted);
    font-size: 0.9rem;
    text-align: center;
}

.tracking-date {
    font-size: 0.75rem;
    color: var(--text-muted);
}

/* Active State */
.tracking-step.active .tracking-icon {
    background: var(--primary-color);
    color: var(--white);
    box-shadow: 0 0 0 4px #dcfce7;
}

.tracking-step.active .tracking-text {
    color: var(--primary-color);
}

/* Cancelled State */
.tracking-step.cancelled .tracking-icon {
    background: var(--danger);
    color: var(--white);
    box-shadow: 0 0 0 4px #fee2e2;
}
.tracking-step.cancelled .tracking-text {
    color: var(--danger);
}
.tracking-bar.is-cancelled::before {
    background: #fee2e2;
}
</style>

<div class="card" style="max-width: 800px; margin: 0 auto 2rem auto; padding: 1.5rem; text-align: center; background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);">
    <h2 style="color: var(--primary-color); margin-bottom: 1rem;"><i class="fas fa-search-location"></i> Track Your Order</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Enter your Order ID to see real-time delivery status.</p>
    
    <form method="GET" style="display: flex; max-width: 400px; margin: 0 auto; gap: 0.5rem;">
        <input type="text" name="id" class="form-control" placeholder="Enter Order ID (e.g. 102)" value="<?= isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>" required style="flex: 1; border: 2px solid var(--primary-color); border-radius: 50px; padding-left: 1.5rem;">
        <button type="submit" class="btn btn-primary" style="border-radius: 50px; padding: 0.5rem 1.5rem;"><i class="fas fa-truck"></i> Track</button>
    </form>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger" style="max-width: 800px; margin: 0 auto;"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
<?php elseif ($order): ?>

    <?php 
    // Determine the progress and status logic
    $status = $order['status'];
    $progressWidth = '0%';
    $isCancelled = false;
    
    if ($status === 'Pending') {
        $progressWidth = '0%';
    } elseif ($status === 'Processing') {
        $progressWidth = '50%';
    } elseif ($status === 'Delivered') {
        $progressWidth = '100%';
    } elseif ($status === 'Cancelled') {
        $isCancelled = true;
    }
    ?>

    <div class="tracking-container">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
            <div>
                <h3 style="margin: 0; color: var(--text-main);">Order #<?= $order['id'] ?></h3>
                <p style="color: var(--text-muted); margin: 0; font-size: 0.9rem;">Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
            </div>
            <div style="text-align: right;">
                <h3 style="margin: 0; color: var(--primary-color);">$<?= number_format($order['grand_total'], 2) ?></h3>
                <p style="margin: 0; font-size: 0.85rem; font-weight: 600; color: <?= $order['payment_status'] === 'Paid' ? 'var(--success)' : 'var(--warning)' ?>;">
                    <i class="fas <?= $order['payment_status'] === 'Paid' ? 'fa-check-circle' : 'fa-clock' ?>"></i> 
                    <?= $order['payment_method'] ?> (<?= $order['payment_status'] ?>)
                </p>
            </div>
        </div>

        <?php if ($isCancelled): ?>
            <div class="alert alert-danger" style="text-align: center; margin-bottom: 2rem;">
                <i class="fas fa-times-circle" style="font-size: 2rem; margin-bottom: 0.5rem; display: block;"></i>
                <strong>Order Cancelled</strong><br>
                This order has been rejected or cancelled. Please contact support if you need further assistance.
            </div>
            
            <div class="tracking-bar is-cancelled">
                <div class="tracking-step cancelled">
                    <div class="tracking-icon"><i class="fas fa-box"></i></div>
                    <div class="tracking-text">Order Placed</div>
                </div>
                <div class="tracking-step cancelled">
                    <div class="tracking-icon"><i class="fas fa-times"></i></div>
                    <div class="tracking-text">Cancelled</div>
                </div>
            </div>
        <?php else: ?>
            <div class="tracking-bar">
                <div class="tracking-progress" style="width: <?= $progressWidth ?>;"></div>
                
                <div class="tracking-step <?= in_array($status, ['Pending', 'Processing', 'Delivered']) ? 'active' : '' ?>">
                    <div class="tracking-icon"><i class="fas fa-box"></i></div>
                    <div class="tracking-text">Order Placed</div>
                    <div class="tracking-date"><?= date('d M', strtotime($order['created_at'])) ?></div>
                </div>
                
                <div class="tracking-step <?= in_array($status, ['Processing', 'Delivered']) ? 'active' : '' ?>">
                    <div class="tracking-icon"><i class="fas fa-people-carry"></i></div>
                    <div class="tracking-text">Processing</div>
                </div>
                
                <div class="tracking-step <?= $status === 'Delivered' ? 'active' : '' ?>">
                    <div class="tracking-icon"><i class="fas fa-home"></i></div>
                    <div class="tracking-text">Delivered</div>
                </div>
            </div>
            
            <?php if ($status === 'Delivered'): ?>
                <div style="text-align: center; color: var(--success); font-weight: 600; margin-top: -1rem; margin-bottom: 2.5rem;">
                    <i class="fas fa-check-circle"></i> Your package has been successfully delivered!
                </div>
            <?php elseif ($status === 'Processing'): ?>
                <div style="text-align: center; color: var(--primary-color); font-weight: 600; margin-top: -1rem; margin-bottom: 2.5rem;">
                    <i class="fas fa-truck-moving"></i> Your order is being packed and prepared for shipping.
                </div>
            <?php else: ?>
                <div style="text-align: center; color: var(--warning); font-weight: 600; margin-top: -1rem; margin-bottom: 2.5rem;">
                    <i class="fas fa-hourglass-half"></i> Waiting for pharmacy confirmation.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; border: 1px solid var(--border-color);">
            <h4 style="margin-top: 0; color: var(--text-main); margin-bottom: 1rem;"><i class="fas fa-shopping-bag" style="color: var(--primary-color);"></i> Items Ordered</h4>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; background: var(--white); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div>
                            <span style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($item['medicine_name']) ?></span>
                            <span style="color: var(--text-muted); font-size: 0.85rem; margin-left: 0.5rem;">x<?= $item['quantity'] ?></span>
                        </div>
                        <div style="font-weight: 600; color: var(--text-main);">
                            $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 1.5rem;">
                 <a href="<?= BASE_URL ?>/billing/invoice.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-yellow" style="font-weight: 600;"><i class="fas fa-file-invoice"></i> View Full Invoice</a>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
