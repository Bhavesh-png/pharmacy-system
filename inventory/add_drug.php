<?php
require_once __DIR__ . '/../includes/auth.php';
checkRole(['admin']);
require_once __DIR__ . '/../config/db.php';

$suppliers = $pdo->query("SELECT id, name FROM suppliers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $batch_no = $_POST['batch_no'];
    $expiry_date = $_POST['expiry_date'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];
    $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/medicines/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
            $imagePath = 'uploads/medicines/' . $filename;
        }
    }

    $category = $_POST['category'] ?? 'Tablets';
    $purpose = $_POST['purpose'] ?? '';
    $side_effects = $_POST['side_effects'] ?? '';
    $advantages = $_POST['advantages'] ?? '';
    $disadvantages = $_POST['disadvantages'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO medicines (name, batch_no, expiry_date, price, stock, supplier_id, image, category, purpose, side_effects, advantages, disadvantages) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $batch_no, $expiry_date, $price, $stock, $supplier_id, $imagePath, $category, $purpose, $side_effects, $advantages, $disadvantages]);

    header("Location: list_drugs.php");
    exit();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Add New Medicine</h3>
        <a href="list_drugs.php" class="btn btn-sm btn-danger">Cancel</a>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Product Image (Optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
            <label>Medicine Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Batch Number</label>
            <input type="text" name="batch_no" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="Tablets">Tablets</option>
                <option value="Personal Care">Personal Care</option>
                <option value="Supplement">Supplement</option>
                <option value="Diabetic Care">Diabetic Care</option>
                <option value="Devices">Devices</option>
                <option value="Baby Care">Baby Care</option>
            </select>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Purpose</label>
            <textarea name="purpose" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>Side Effects</label>
            <textarea name="side_effects" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>Advantages</label>
            <textarea name="advantages" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>Disadvantages</label>
            <textarea name="disadvantages" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control">
                <option value="">-- Select Supplier --</option>
                <?php foreach ($suppliers as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Medicine</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>