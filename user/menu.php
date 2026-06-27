<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('user');

$restaurant_id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM restaurants WHERE id = ?");
$stmt->execute([$restaurant_id]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    header('Location: ' . BASE_URL . 'user/restaurants.php');
    exit;
}

$category = $_GET['category'] ?? '';
if ($category) {
    $stmt = $db->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? AND category = ? ORDER BY name");
    $stmt->execute([$restaurant_id, $category]);
} else {
    $stmt = $db->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY category, name");
    $stmt->execute([$restaurant_id]);
}
$menu_items = $stmt->fetchAll();

$stmt = $db->prepare("SELECT DISTINCT category FROM menu_items WHERE restaurant_id = ? ORDER BY category");
$stmt->execute([$restaurant_id]);
$categories = $stmt->fetchAll();
?>

<div class="page-header">
    <a href="restaurants.php" class="btn-back"><i class="fas fa-arrow-left"></i> უკან</a>
    <div style="display:flex;align-items:center;gap:14px;flex:1;">
        <?php if (!empty($restaurant['image'])): ?>
            <img src="<?= htmlspecialchars($restaurant['image']) ?>"
                 alt="<?= htmlspecialchars($restaurant['name']) ?>"
                 style="width:54px;height:54px;object-fit:cover;border-radius:10px;flex-shrink:0;"
                 onerror="this.style.display='none'">
        <?php endif; ?>
        <div>
            <h1><i class="fas fa-utensils"></i> <?= htmlspecialchars($restaurant['name']) ?></h1>
            <p><?= htmlspecialchars($restaurant['description']) ?></p>
        </div>
    </div>
</div>

<?php if (!empty($categories)): ?>
    <div class="category-tabs">
        <a href="menu.php?id=<?= $restaurant_id ?>" class="category-tab <?= empty($category) ? 'active' : '' ?>">
            <i class="fas fa-list"></i> ყველა
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="menu.php?id=<?= $restaurant_id ?>&category=<?= urlencode($cat['category']) ?>"
               class="category-tab <?= $category === $cat['category'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['category']) ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (empty($menu_items)): ?>
    <div class="empty-state">
        <i class="fas fa-empty-plate"></i>
        <p>ამ კატეგორიაში კერძები არ არის</p>
    </div>
<?php else: ?>
    <div class="menu-grid">
        <?php foreach ($menu_items as $item): ?>
            <div class="menu-card" data-id="<?= $item['id'] ?>">
                <div class="menu-img">
                    <?php if (!empty($item['image'])): ?>
                        <img src="<?= htmlspecialchars($item['image']) ?>"
                             alt="<?= htmlspecialchars($item['name']) ?>"
                             style="width:100%;height:100%;object-fit:cover;"
                             onerror="this.parentElement.innerHTML='<i class=\'fas fa-utensil-spoon\'></i>'">
                    <?php else: ?>
                        <i class="fas fa-utensil-spoon"></i>
                    <?php endif; ?>
                </div>
                <div class="menu-body">
                    <span class="menu-category"><?= htmlspecialchars($item['category']) ?></span>
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <?php if ($item['description']): ?>
                        <p class="menu-desc"><?= htmlspecialchars($item['description']) ?></p>
                    <?php endif; ?>
                    <div class="menu-footer">
                        <span class="menu-price">₾<?= number_format($item['price'], 2) ?></span>
                        <form class="add-to-cart-form" method="POST">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn-add-cart">
                                <i class="fas fa-cart-plus"></i> დამატება
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div id="cartToast" class="toast"></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
