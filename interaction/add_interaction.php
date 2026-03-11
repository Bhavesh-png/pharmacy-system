<?php
require_once __DIR__ . '/../includes/auth.php';
checkRole(['admin']);
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $drug1 = $_POST['drug1'];
    $drug2 = $_POST['drug2'];
    $severity = $_POST['severity'];

    $stmt = $pdo->prepare("INSERT INTO drug_interactions (drug1, drug2, severity) VALUES (?, ?, ?)");
    $stmt->execute([$drug1, $drug2, $severity]);

    header("Location: list_interactions.php");
    exit();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title">Add Interaction Rule</h3>
        <a href="list_interactions.php" class="btn btn-sm btn-danger">Cancel</a>
    </div>
    <form method="POST">
        <div class="form-group">
            <label>Drug 1 Name</label>
            <input type="text" name="drug1" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Drug 2 Name</label>
            <input type="text" name="drug2" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Severity</label>
            <select name="severity" class="form-control" required>
                <option value="Mild">Mild</option>
                <option value="Moderate">Moderate</option>
                <option value="Severe">Severe</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Rule</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>