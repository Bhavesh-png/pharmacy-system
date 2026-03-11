<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';


$medCount = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM medicines WHERE stock < 20")->fetchColumn();


$medicines = $pdo->query("SELECT * FROM medicines WHERE stock > 0 ORDER BY stock DESC LIMIT 8")->fetchAll();


include __DIR__ . '/includes/header.php';
?>

<?php if (in_array($_SESSION['role'], ['customer'])): ?>
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Your Trusted<br>Online Pharmacy<br>for Every Need</h1>
            <p class="hero-subtitle">Order medicines, consult doctors online, and get doorstep delivery within 24 hours.</p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/store/browse.php" class="btn btn-yellow"
                    style="padding: 0.75rem 1.5rem; font-weight: 700;">Shop Now</a>
                <a href="<?= BASE_URL ?>/store/browse.php" class="btn btn-secondary"
                    style="padding: 0.75rem 1.5rem;">Explore More</a>
            </div>

            <div style="margin-top: 2rem; display: flex; align-items: center; gap: 0.5rem;">
                <div style="display: flex;">
                    <img src="https://i.pravatar.cc/100?img=1"
                        style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--primary-color);">
                    <img src="https://i.pravatar.cc/100?img=2"
                        style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--primary-color); margin-left: -10px;">
                    <img src="https://i.pravatar.cc/100?img=3"
                        style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--primary-color); margin-left: -10px;">
                </div>
                <div>
                    <div style="color: var(--accent-yellow); font-size: 0.8rem;"><i class="fas fa-star"></i> 4.9/5</div>
                    <div style="font-size: 0.8rem; opacity: 0.9;">Rated by 2,400+ families</div>
                </div>
            </div>
        </div>
        <div class="hero-image" style="right: 5%; top: 50%; transform: translateY(-50%); z-index: 1; display:flex; align-items:center;">
            <img src="https://th.bing.com/th/id/OIP.T1u6Gr1XJVQYQ6sjfQMlcgHaHa?w=194&h=194&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" 
                 alt="Doctor" 
                 style="width: 260px; height: 260px; object-fit: cover; border-radius: 20px; border: 8px solid rgba(255, 255, 255, 0.9); box-shadow: 0 20px 40px rgba(0,0,0,0.3); transform: rotate(3deg);">
        </div>
    </div>



    <div class="category-header">
        <h2 class="category-title">Today's best deals</h2>
        <a href="<?= BASE_URL ?>/store/browse.php" class="view-all">View all <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="grid-cards" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));">
        <?php foreach ($medicines as $med): ?>
            <div class="product-card">
                <?php $medImg = $med['image'] ?? ''; ?>
                <div class="product-img-wrap" style="cursor: pointer; position: relative;" onclick='showMedInfo(<?= htmlspecialchars(json_encode($med['name'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['purpose'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['side_effects'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['advantages'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($med['disadvantages'] ?? ''), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode(!empty($medImg) ? ((strpos($medImg, "http") === 0 || strpos($medImg, "data:image") === 0) ? $medImg : BASE_URL . "/" . $medImg) : ""), ENT_QUOTES) ?>)'>
                    <div
                        style="position: absolute; top: 5px; right: 5px; background: rgba(255,255,255,0.8); border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: var(--primary-color); box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        <i class="fas fa-info" style="font-size: 0.8rem;"></i>
                    </div>
                    <?php if (!empty($medImg)): ?>
                        <img src="<?= (strpos($medImg, 'http') === 0 || strpos($medImg, 'data:image') === 0) ? $medImg : BASE_URL . '/' . $medImg ?>"
                            style="max-width:100%; max-height:100%; object-fit:contain;">
                    <?php else: ?>
                        <i class="fas fa-prescription-bottle-alt"></i>
                    <?php endif; ?>
                </div>
                <h3 class="product-title"><?= htmlspecialchars($med['name']) ?></h3>
                <div class="product-cats"><?= htmlspecialchars($med['category'] ?? 'General Medicine') ?></div>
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
<?php else: ?>
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-chart-line"></i> Dashboard Overview</h2>
        </div>
        <div class="grid-cards">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-pills"></i></div>
                <div class="stat-content">
                    <h3><?= $medCount ?></h3>
                    <p>Total Medicines</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #fef2f2; color: var(--danger);"><i
                        class="fas fa-exclamation-circle"></i></div>
                <div class="stat-content">
                    <h3><?= $lowStock ?></h3>
                    <p>Low Stock Items</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #eff6ff; color: #1e40af;"><i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $orderCount ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #fffbeb; color: #92400e;"><i class="fas fa-users"></i></div>
                <div class="stat-content">
                    <h3><?= $userCount ?></h3>
                    <p>System Users</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-bell"></i> Recent Low Stock Alerts</h3>
            <a href="<?= BASE_URL ?>/inventory/list_drugs.php" class="btn btn-sm btn-primary">View Inventory</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Batch</th>
                        <th>Current Stock</th>
                        <th>Threshold</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $lowSt = $pdo->query("SELECT name, batch_no, stock FROM medicines WHERE stock < 20 LIMIT 5");
                    while ($row = $lowSt->fetch()):
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['batch_no']) ?></td>
                            <td><span class="product-stock stock-out"><?= htmlspecialchars($row['stock']) ?></span></td>
                            <td>20</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>



<div id="medInfoModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div
        style="background: white; width: 90%; max-width: 500px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2); animation: slideUp 0.3s ease-out;">
        <div
            style="padding: 1rem 1.5rem; background: var(--primary-color); color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 id="mi_name" style="margin: 0; font-size: 1.25rem;">Medicine Info</h3>
            <button onclick="document.getElementById('medInfoModal').style.display='none'"
                style="background: transparent; border: none; color: white; cursor: pointer; font-size: 1.25rem;"><i
                    class="fas fa-times"></i></button>
        </div>
        <div style="padding: 1.5rem; max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; margin-bottom: 1rem; display: none;" id="mi_img_container">
                <img id="mi_img" src="" style="max-height: 150px; object-fit: contain; border-radius: 8px;">
            </div>

            <h4
                style="color: var(--text-main); margin-bottom: 0.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.25rem;">
                <i class="fas fa-bullseye" style="color: var(--primary-color);"></i> Purpose / Why Use</h4>
            <p id="mi_purpose"
                style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.4;">Data not
                available.</p>

            <h4
                style="color: var(--text-main); margin-bottom: 0.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.25rem;">
                <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Side Effects & Reactions</h4>
            <p id="mi_sides"
                style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.4;">Data not
                available.</p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <h4 style="color: var(--text-main); margin-bottom: 0.5rem;"><i class="fas fa-check-circle"
                            style="color: var(--success);"></i> Advantages</h4>
                    <p id="mi_adv" style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.4;">Data not
                        available.</p>
                </div>
                <div>
                    <h4 style="color: var(--text-main); margin-bottom: 0.5rem;"><i class="fas fa-times-circle"
                            style="color: var(--danger);"></i> Disadvantages</h4>
                    <p id="mi_dis" style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.4;">Data not
                        available.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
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

<?php include __DIR__ . '/includes/footer.php'; ?>