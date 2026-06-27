<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('user');

$stmt = $db->query("SELECT * FROM restaurants ORDER BY name");
$restaurants = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-store"></i> რესტორნები</h1>
    <p>აირჩიეთ რესტორანი და დაათვალიერეთ მენიუ</p>
</div>

<?php if (empty($restaurants)): ?>
    <div class="empty-state">
        <i class="fas fa-store-slash"></i>
        <p>რესტორნები არ არის</p>
    </div>
<?php else: ?>
    <div class="restaurants-grid">
        <?php foreach ($restaurants as $restaurant): ?>
            <a href="menu.php?id=<?= $restaurant['id'] ?>" class="restaurant-card">
                <div class="restaurant-img">
                    <?php if (!empty($restaurant['image'])): ?>
                        <img src="<?= htmlspecialchars($restaurant['image']) ?>"
                             alt="<?= htmlspecialchars($restaurant['name']) ?>"
                             style="width:100%;height:100%;object-fit:cover;"
                             onerror="this.parentElement.innerHTML='<i class=\'fas fa-utensils\'></i>'">
                    <?php else: ?>
                        <i class="fas fa-utensils"></i>
                    <?php endif; ?>
                </div>
                <div class="restaurant-info">
                    <h3><?= htmlspecialchars($restaurant['name']) ?></h3>
                    <p class="restaurant-desc"><?= htmlspecialchars($restaurant['description']) ?></p>
                    <div class="restaurant-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($restaurant['address']) ?></span>
                        <span><i class="fas fa-phone"></i> <?= htmlspecialchars($restaurant['phone']) ?></span>
                    </div>
                    <span class="view-menu-btn">მენიუს ნახვა <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
