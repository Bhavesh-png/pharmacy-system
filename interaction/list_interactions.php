<?php
require_once __DIR__ . '/../includes/auth.php';
checkRole(['admin']);
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM drug_interactions WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: list_interactions.php");
    exit();
}

$interactions = $pdo->query("SELECT * FROM drug_interactions")->fetchAll();
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Manage Interaction Rules</h3>
        <a href="add_interaction.php" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Add Rule</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Drug 1</th>
                    <th>Drug 2</th>
                    <th>Severity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($interactions) > 0): ?>
                    <?php foreach($interactions as $rule): ?>
                    <tr>
                        <td><?= htmlspecialchars($rule['drug1']) ?></td>
                        <td><?= htmlspecialchars($rule['drug2']) ?></td>
                        <td>
                            <span class="role-badge" style="background: <?= $rule['severity'] == 'Severe' ? 'var(--danger)' : ($rule['severity'] == 'Moderate' ? 'var(--warning)' : '#10b981') ?>; color: #fff;">
                                <?= htmlspecialchars($rule['severity']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?= $rule['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this rule?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">No interaction rules found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
