<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';

$medicines = $pdo->query("SELECT id, name FROM medicines WHERE category LIKE '%Tablet%' ORDER BY name ASC")->fetchAll();
$interactionResult = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['drug1']) && isset($_POST['drug2'])) {
    $drug1 = $_POST['drug1'];
    $drug2 = $_POST['drug2'];

    if ($drug1 === $drug2) {
        $interactionResult = "<div class='alert alert-warning'>Please select two different drugs.</div>";
    } else {
        $stmt = $pdo->prepare("SELECT severity FROM drug_interactions 
                               WHERE (drug1 = ? AND drug2 = ?) 
                                  OR (drug1 = ? AND drug2 = ?)");
        $stmt->execute([$drug1, $drug2, $drug2, $drug1]);
        $row = $stmt->fetch();

        if ($row) {
            if ($row['severity'] == "Severe") {
                $interactionResult = "<div class='alert alert-danger'>⚠ Severe interaction!</div>";
            } else if ($row['severity'] == "Moderate") {
                $interactionResult = "<div class='alert alert-warning'>⚠ Moderate interaction!</div>";
            } else {
                $interactionResult = "<div class='alert alert-info'>Mild interaction</div>";
            }
        } else {
            $interactionResult = "<div class='alert alert-success'>No interaction found</div>";
        }
    }
}
?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-exclamation-triangle"></i> Drug Interaction Checker</h3>
    </div>

    <div class="card-body">
        <p style="margin-bottom: 1.5rem; color: var(--text-muted);">Select two drugs from the inventory to check for
            contraindications based on predefined rules.</p>

        <form method="POST">
            <div class="grid-cards" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label>Drug 1</label>
                    <select name="drug1" class="form-control" required>
                        <option value="">-- Select Drug 1 --</option>
                        <?php foreach ($medicines as $med): ?>
                            <option value="<?= htmlspecialchars($med['name']) ?>">
                                <?= htmlspecialchars($med['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Drug 2</label>
                    <select name="drug2" class="form-control" required>
                        <option value="">-- Select Drug 2 --</option>
                        <?php foreach ($medicines as $med): ?>
                            <option value="<?= htmlspecialchars($med['name']) ?>">
                                <?= htmlspecialchars($med['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Check Interactions</button>
        </form>

        <?php if ($interactionResult): ?>
            <div style="margin-top: 2rem;">
                <?= $interactionResult ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>