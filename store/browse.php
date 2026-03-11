<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';


$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$query = "SELECT * FROM medicines WHERE stock > 0";
$params = [];

if ($search !== '') {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($category !== '') {
    $query .= " AND category = ?";
    $params[] = $category;
}

$query .= " ORDER BY name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$medicines = $stmt->fetchAll();
?>
<div class="category-header" style="margin-top: 0;">
    <h2 class="category-title"><?= $search ? "Search Results for '$search'" : ($category ? htmlspecialchars($category) : "Browse Medicines") ?></h2>
    <?php if ($search || $category): ?>
        <a href="browse.php" class="btn btn-sm btn-secondary"
            style="color: var(--text-main); border-color: var(--border-color);">Clear Filters</a>
    <?php endif; ?>
    <a href="cart.php" class="btn btn-sm btn-yellow" style="margin-left: auto;"><i class="fas fa-shopping-cart"></i> Go
        to Cart</a>
</div>

<?php if (count($medicines) === 0): ?>
    <div class="alert alert-warning" style="margin-top: 2rem;">
        <i class="fas fa-exclamation-circle"></i> No medicines found matching your criteria.
    </div>
<?php else: ?>
    <div class="grid-cards" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));">
        <?php foreach ($medicines as $med): ?>
            <div class="product-card">
                <?php $medImg = $med['image'] ?? ''; ?>
                <div class="product-img-wrap" style="cursor: pointer; position: relative;" onclick='showMedInfo(<?= htmlspecialchars(json_encode($med['name'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['purpose'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['side_effects'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['advantages'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['disadvantages'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode(!empty($medImg) ? ((strpos($medImg, "http") === 0 || strpos($medImg, "data:image") === 0) ? $medImg : BASE_URL . "/" . $medImg) : ""), ENT_QUOTES) ?>)'>
                    <div style="position: absolute; top: 5px; right: 5px; background: rgba(255,255,255,0.8); border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: var(--primary-color); box-shadow: 0 2px 4px rgba(0,0,0,0.1);"><i class="fas fa-info" style="font-size: 0.8rem;"></i></div>
                    <?php if(!empty($medImg)): ?>
                        <img src="<?= (strpos($medImg, 'http') === 0 || strpos($medImg, 'data:image') === 0) ? $medImg : BASE_URL . '/' . $medImg ?>" style="max-width:100%; max-height:100%; object-fit:contain;">
                    <?php else: ?>
                        <i class="fas fa-prescription-bottle-alt"></i>
                    <?php endif; ?>
                </div>
                <h3 class="product-title"><?= htmlspecialchars($med['name']) ?></h3>
                <div class="product-cats"><?= htmlspecialchars($med['category'] ?? 'Tablets / General') ?></div>
                <div class="product-price-row">
                    <div class="product-price">$<?= number_format($med['price'], 2) ?></div>
                    <div class="product-stock <?= $med['stock'] > 20 ? 'stock-in' : 'stock-low' ?>">
                        <?= $med['stock'] > 20 ? 'In Stock' : 'Low Stock' ?>
                    </div>
                </div>
                <button class="btn btn-primary"
                    onclick="addToCart(<?= $med['id'] ?>, '<?= addslashes(htmlspecialchars($med['name'])) ?>', <?= $med['price'] ?>)">
                    <i class="fas fa-cart-plus"></i> Add
                </button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div id="medInfoModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; width: 90%; max-width: 500px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2); animation: slideUp 0.3s ease-out;">
        <div style="padding: 1rem 1.5rem; background: var(--primary-color); color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="mi_name" style="margin: 0; font-size: 1.25rem;">Medicine Info</h3>
            <button onclick="document.getElementById('medInfoModal').style.display='none'" style="background: transparent; border: none; color: white; cursor: pointer; font-size: 1.25rem;"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding: 1.5rem; max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; margin-bottom: 1rem; display: none;" id="mi_img_container">
                <img id="mi_img" src="" style="max-height: 150px; object-fit: contain; border-radius: 8px;">
            </div>
            
            <h4 style="color: var(--text-main); margin-bottom: 0.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.25rem;"><i class="fas fa-bullseye" style="color: var(--primary-color);"></i> Purpose / Why Use</h4>
            <p id="mi_purpose" style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.4;">Data not available.</p>
            
            <h4 style="color: var(--text-main); margin-bottom: 0.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.25rem;"><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Side Effects & Reactions</h4>
            <p id="mi_sides" style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.4;">Data not available.</p>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <h4 style="color: var(--text-main); margin-bottom: 0.5rem;"><i class="fas fa-check-circle" style="color: var(--success);"></i> Advantages</h4>
                    <p id="mi_adv" style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.4;">Data not available.</p>
                </div>
                <div>
                    <h4 style="color: var(--text-main); margin-bottom: 0.5rem;"><i class="fas fa-times-circle" style="color: var(--danger);"></i> Disadvantages</h4>
                    <p id="mi_dis" style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.4;">Data not available.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<script>
function showMedInfo(name, purpose, sides, adv, dis, img) {
    document.getElementById('mi_name').innerText = name;
    document.getElementById('mi_purpose').innerText = purpose || 'Information not provided by manufacturer.';
    document.getElementById('mi_sides').innerText = sides || 'No common side effects registered.';
    document.getElementById('mi_adv').innerText = adv || 'N/A';
    document.getElementById('mi_dis').innerText = dis || 'N/A';
    
    if (img) {
        document.getElementById('mi_img').src = img;
        document.getElementById('mi_img_container').style.display = 'block';
    } else {
        document.getElementById('mi_img_container').style.display = 'none';
    }
    
    document.getElementById('medInfoModal').style.display = 'flex';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>