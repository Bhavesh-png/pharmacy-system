<?php
require_once __DIR__ . '/../includes/auth.php';
checkRole(['admin']);
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';

$drugs = $pdo->query("SELECT m.*, s.name as supplier_name FROM medicines m LEFT JOIN suppliers s ON m.supplier_id = s.id ORDER BY m.name ASC")->fetchAll();
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-pills"></i> Medicines Inventory</h3>
        <a href="add_drug.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Add Medicine</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Batch #</th>
                    <th>Expiry</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Supplier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($drugs) > 0): ?>
                    <?php foreach($drugs as $drug): ?>
                    <tr>
                        <td><?= $drug['id'] ?></td>
                        <td><?= htmlspecialchars($drug['name']) ?></td>
                        <td><?= htmlspecialchars($drug['batch_no']) ?></td>
                        <td><?= htmlspecialchars($drug['expiry_date']) ?></td>
                        <td>
                            <span style="<?= $drug['stock'] < 20 ? 'color: var(--danger); font-weight:bold;' : '' ?>">
                                <?= $drug['stock'] ?>
                            </span>
                        </td>
                        <td>$<?= number_format($drug['price'], 2) ?></td>
                        <td><?= $drug['supplier_name'] ? htmlspecialchars($drug['supplier_name']) : 'N/A' ?></td>
                        <td>
                            <a href="edit_drug.php?id=<?= $drug['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                            <a href="delete_drug.php?id=<?= $drug['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Ensure you want to delete this item?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">No medicines found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
