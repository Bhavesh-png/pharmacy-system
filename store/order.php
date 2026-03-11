<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['cart_data'])) {
    header("Location: browse.php");
    exit();
}

$cartData = json_decode($_POST['cart_data'], true);
$user_id = $_SESSION['user_id'];


if (isset($_POST['place_order'])) {
    $prescription = null;
    if (isset($_FILES['prescription']) && $_FILES['prescription']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/prescriptions/';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0777, true);

        $filename = time() . '_' . basename($_FILES['prescription']['name']);
        $destPath = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['prescription']['tmp_name'], $destPath)) {
            $prescription = 'uploads/prescriptions/' . $filename;
        }
    }

    $payment_method = $_POST['payment_method'];

    $subtotal = 0;
    foreach ($cartData as $item) {
        $subtotal += $item['price'] * $item['qty'];
    }
    $tax = $subtotal * 0.10;
    $grand_total = $subtotal + $tax;

    try {
        $pdo->beginTransaction();

        $address = $_POST['address'] ?? '';
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, address, prescription, total, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $address, $prescription, $subtotal, 'Pending']);
        $orderId = $pdo->lastInsertId();

        foreach ($cartData as $item) {
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmtItem->execute([$orderId, $item['id'], $item['qty'], $item['price']]);

            $stmtStock = $pdo->prepare("UPDATE medicines SET stock = stock - ? WHERE id = ?");
            $stmtStock->execute([$item['qty'], $item['id']]);
        }

        $stmtBill = $pdo->prepare("INSERT INTO billing (order_id, tax, grand_total, payment_method, payment_status) VALUES (?, ?, ?, ?, ?)");
        $stmtBill->execute([$orderId, $tax, $grand_total, $payment_method, 'Pending']);

        $pdo->commit();

        if ($payment_method === 'Online') {
            header("Location: " . BASE_URL . "/store/payment_simulator.php?order_id=" . $orderId);
        } else {
            header("Location: " . BASE_URL . "/billing/invoice.php?id=" . $orderId);
        }
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Order Failed: " . $e->getMessage());
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Checkout</h3>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="cart_data" value="<?= htmlspecialchars($_POST['cart_data']) ?>">
        <input type="hidden" name="place_order" value="1">

        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="Online">Online / Credit Card / UPI</option>
                <option value="Cash">Cash on Delivery</option>
            </select>
        </div>

        <div class="form-group">
            <label>Shipping Address</label>
            <textarea name="address" class="form-control" rows="3" required placeholder="Enter complete delivery address..."></textarea>
        </div>

        <div class="form-group">
            <label>Upload Prescription (Optional, required for Rx drugs)</label>
            <input type="file" name="prescription" class="form-control" accept="image/*,.pdf">
        </div>

        <button type="submit" class="btn btn-success" style="width: 100%;"
            onclick="localStorage.removeItem('pharma_cart');">Place Order</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>