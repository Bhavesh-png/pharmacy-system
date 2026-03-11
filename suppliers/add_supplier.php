<?php
require_once __DIR__ . '/../includes/auth.php';
checkRole(['admin']);
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact, address) VALUES (?, ?, ?)");
    $stmt->execute([$name, $contact, $address]);

    header("Location: list_supplier.php");
    exit();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Add New Supplier</h3>
        <a href="list_supplier.php" class="btn btn-sm btn-danger">Cancel</a>
    </div>
    <form method="POST">
        <div class="form-group">
            <label>Supplier Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact" class="form-control" maxlength="20">
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Supplier</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>