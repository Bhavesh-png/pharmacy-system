<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if (!isset($_GET['order_id'])) {
    header("Location: " . BASE_URL . "/store/browse.php");
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Get billing amount and address
$stmt = $pdo->prepare("SELECT b.grand_total, b.payment_method, o.user_id, o.address FROM billing b JOIN orders o ON b.order_id = o.id WHERE b.order_id = ?");
$stmt->execute([$order_id]);
$billing = $stmt->fetch();

if (!$billing || $billing['user_id'] != $user_id) {
    die("Invalid order.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['simulate_success'])) {
        $stmt = $pdo->prepare("UPDATE billing SET payment_status = 'Paid' WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Add success message parameter
        header("Location: " . BASE_URL . "/billing/invoice.php?id=" . $order_id . "&payment=success");
        exit();
    } elseif (isset($_POST['simulate_failure'])) {
        $stmt = $pdo->prepare("UPDATE billing SET payment_status = 'Failed' WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Add failure message parameter
        header("Location: " . BASE_URL . "/billing/invoice.php?id=" . $order_id . "&payment=failed");
        exit();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
    .payment-tabs {
        display: flex;
        border-bottom: 2px solid var(--border-color);
        margin-bottom: 1.5rem;
    }
    .payment-tab {
        flex: 1;
        padding: 1rem;
        cursor: pointer;
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }
    .payment-tab.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
    }
    .payment-content {
        display: none;
    }
    .payment-content.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="card" style="max-width: 600px; margin: 2rem auto; text-align: center;">
    <div class="card-header" style="justify-content: center; background: #f8fafc; border-bottom: 2px solid var(--border-color);">
        <h3 class="card-title" style="margin: 0;"><i class="fas fa-lock" style="color: #64748b;"></i> Secure Payment Simulator</h3>
    </div>
    
    <div class="card-body" style="padding: 2rem;">
        
        <!-- Order Info Section -->
        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <div>
                    <h4 style="color: var(--text-muted); margin-bottom: 0.25rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Payment Method</h4>
                    <span style="font-weight: 700; color: var(--text-main); font-size: 1.1rem;"><?= htmlspecialchars($billing['payment_method']) ?></span>
                </div>
                <div style="text-align: right;">
                    <h4 style="color: var(--text-muted); margin-bottom: 0.25rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Amount to Pay</h4>
                    <h2 style="font-size: 1.75rem; color: var(--primary-color); margin: 0;">$<?= number_format($billing['grand_total'], 2) ?></h2>
                </div>
            </div>
            
            <div>
                <h4 style="color: var(--text-muted); margin-bottom: 0.5rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-map-marker-alt" style="color: var(--primary-color);"></i> Shipping Address</h4>
                <p style="margin: 0; color: var(--text-main); font-weight: 500; line-height: 1.5;">
                    <?= nl2br(htmlspecialchars($billing['address'] ?? 'No address provided')) ?>
                </p>
            </div>
        </div>

        <div class="payment-tabs">
            <div class="payment-tab active" onclick="switchTab('qr', this)"><i class="fas fa-qrcode"></i> Scan QR / UPI</div>
            <div class="payment-tab" onclick="switchTab('card', this)"><i class="fas fa-credit-card"></i> Credit / Debit Card</div>
        </div>

        <!-- QR Code UI -->
        <div id="tab-qr" class="payment-content active">
            <div style="margin-bottom: 1.5rem; padding: 1.5rem; background: #fff; border: 2px dashed var(--border-color); border-radius: 12px; display: inline-block;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=DummyPaymentURI:<?= $order_id ?>&color=0b7a42" alt="QR Code" style="border-radius: 8px;">
            </div>
            <p style="color: var(--text-muted); font-weight: 600; margin-bottom: 1.5rem;">Scan with any UPI app to pay</p>
        </div>

        <!-- Card UI -->
        <div id="tab-card" class="payment-content" style="text-align: left;">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--text-muted); font-weight: 600; margin-bottom: 0.5rem;">Card Number</label>
                <div style="position: relative;">
                    <i class="far fa-credit-card" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" value="**** **** **** 4242" class="form-control" style="padding-left: 2.5rem; background: #f8fafc;" readonly>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <div style="flex: 1;">
                    <label style="display: block; color: var(--text-muted); font-weight: 600; margin-bottom: 0.5rem;">Expiry</label>
                    <input type="text" value="12/26" class="form-control" style="background: #f8fafc; text-align: center;" readonly>
                </div>
                <div style="flex: 1;">
                    <label style="display: block; color: var(--text-muted); font-weight: 600; margin-bottom: 0.5rem;">CVV</label>
                    <input type="password" value="***" class="form-control" style="background: #f8fafc; text-align: center;" readonly>
                </div>
            </div>
        </div>

        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.5rem; padding: 0.75rem; background: #fef9c3; border-radius: 8px; border: 1px solid #fde047; color: #854d0e;">
            <i class="fas fa-info-circle"></i> This is a mock payment gateway. Please select the simulated outcome below.
        </p>

        <form method="POST" style="display: flex; gap: 1rem; justify-content: center;">
            <button type="submit" name="simulate_success" class="btn btn-success" style="flex: 1; font-size: 1rem; padding: 1rem; border-radius: 12px; font-weight: 700;">
                <i class="fas fa-check-circle"></i> Simulate Success
            </button>
            <button type="submit" name="simulate_failure" class="btn btn-danger" style="flex: 1; font-size: 1rem; padding: 1rem; border-radius: 12px; font-weight: 700;">
                <i class="fas fa-times-circle"></i> Simulate Failure
            </button>
        </form>
    </div>
</div>

<script>
function switchTab(tabId, element) {
    document.querySelectorAll('.payment-tab').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.payment-content').forEach(el => el.classList.remove('active'));
    
    element.classList.add('active');
    document.getElementById('tab-' + tabId).classList.add('active');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
