<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('admin');

// ─── helper: სურათის ატვირთვა ───────────────────────────────────────────────
function uploadImage(string $fileKey, string $subfolder): ?string {
    if (empty($_FILES[$fileKey]['name'])) return null;
    $file = $_FILES[$fileKey];
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    $mime    = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed)) return null;

    $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('img_', true) . '.' . strtolower($ext);
    $dir  = ROOT_DIR . '/uploads/' . $subfolder . '/';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) return null;
    return BASE_URL . 'uploads/' . $subfolder . '/' . $name;
}

// ─── add restaurant ──────────────────────────────────────────────────────────
if (isset($_POST['add_restaurant'])) {
    $name  = trim($_POST['name']);
    $desc  = trim($_POST['description']);
    $addr  = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    if ($name) {
        $imgUrl = uploadImage('restaurant_image', 'restaurants');
        $stmt = $db->prepare("INSERT INTO restaurants (name, description, address, phone, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $addr, $phone, $imgUrl]);
        $_SESSION['success'] = 'რესტორანი დაემატა!';
    }
    header('Location: ' . BASE_URL . 'admin/restaurants.php'); exit;
}

// ─── delete restaurant ───────────────────────────────────────────────────────
if (isset($_POST['delete_restaurant'])) {
    $stmt = $db->prepare("DELETE FROM restaurants WHERE id = ?");
    $stmt->execute([(int)$_POST['restaurant_id']]);
    $_SESSION['success'] = 'რესტორანი წაიშალა';
    header('Location: ' . BASE_URL . 'admin/restaurants.php'); exit;
}

// ─── add menu item ───────────────────────────────────────────────────────────
if (isset($_POST['add_menu_item'])) {
    $rid      = (int)$_POST['restaurant_id'];
    $name     = trim($_POST['name']);
    $price    = (float)$_POST['price'];
    $desc     = trim($_POST['description']);
    $category = trim($_POST['category']);
    if ($name && $price > 0) {
        $imgUrl = uploadImage('menu_item_image', 'menu_items');
        $stmt = $db->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, category, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$rid, $name, $desc, $price, $category, $imgUrl]);
        $_SESSION['success'] = 'კერძი დაემატა!';
    }
    header('Location: ' . BASE_URL . 'admin/restaurants.php'); exit;
}

// ─── delete menu item ────────────────────────────────────────────────────────
if (isset($_POST['delete_menu_item'])) {
    $stmt = $db->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([(int)$_POST['item_id']]);
    $_SESSION['success'] = 'კერძი წაიშალა';
    header('Location: ' . BASE_URL . 'admin/restaurants.php'); exit;
}

$stmt       = $db->query("SELECT * FROM restaurants ORDER BY name");
$restaurants = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-store-alt"></i> რესტორნების მართვა</h1>
    <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> უკან</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<!-- ── ახალი რესტორანი ────────────────────────────────────────────────────── -->
<div class="admin-card mb-20">
    <div class="card-header"><i class="fas fa-plus-circle"></i> ახალი რესტორანი</div>
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-row">
            <div class="form-group">
                <input type="text" name="name" placeholder="რესტორნის სახელი" required>
            </div>
            <div class="form-group">
                <input type="text" name="phone" placeholder="ტელეფონი">
            </div>
        </div>
        <div class="form-group">
            <input type="text" name="address" placeholder="მისამართი">
        </div>
        <div class="form-group">
            <textarea name="description" placeholder="აღწერა"></textarea>
        </div>
        <div class="form-group">
            <label style="font-size:13px;color:var(--text-muted);margin-bottom:4px;display:block;">
                <i class="fas fa-camera"></i> რესტორნის ფოტო
            </label>
            <input type="file" name="restaurant_image" accept="image/*" style="font-size:13px;">
        </div>
        <button type="submit" name="add_restaurant" class="btn btn-primary"><i class="fas fa-save"></i> დამატება</button>
    </form>
</div>

<!-- ── რესტორნების სია ────────────────────────────────────────────────────── -->
<?php foreach ($restaurants as $restaurant):
    $stmt = $db->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY category, name");
    $stmt->execute([$restaurant['id']]);
    $items = $stmt->fetchAll();
?>
    <div class="admin-card mb-20">
        <div class="card-header restaurant-card-header">
            <div style="display:flex;align-items:center;gap:12px;">
                <?php if ($restaurant['image']): ?>
                    <img src="<?= htmlspecialchars($restaurant['image']) ?>"
                         style="width:48px;height:48px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                         onerror="this.style.display='none'">
                <?php endif; ?>
                <div>
                    <strong><?= htmlspecialchars($restaurant['name']) ?></strong>
                    <span class="text-muted"><?= htmlspecialchars($restaurant['address']) ?></span>
                </div>
            </div>
            <form method="POST" onsubmit="return confirm('წავშალოთ რესტორანი?')">
                <input type="hidden" name="restaurant_id" value="<?= $restaurant['id'] ?>">
                <button type="submit" name="delete_restaurant" class="btn-danger-sm"><i class="fas fa-trash"></i></button>
            </form>
        </div>

        <div class="card-body">
            <?php if (empty($items)): ?>
                <p class="text-muted">მენიუ ცარიელია</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr><th>ფოტო</th><th>კერძი</th><th>კატეგორია</th><th>აღწერა</th><th>ფასი</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?php if ($item['image']): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>"
                                             style="width:44px;height:44px;object-fit:cover;border-radius:6px;"
                                             onerror="this.style.display='none'">
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:20px;"><i class="fas fa-image"></i></span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                                <td><?= htmlspecialchars($item['category']) ?></td>
                                <td><?= htmlspecialchars($item['description']) ?></td>
                                <td>₾<?= number_format($item['price'], 2) ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('წავშალოთ?')">
                                        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="delete_menu_item" class="btn-danger-sm"><i class="fas fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <!-- კერძის დამატება -->
            <details class="add-menu-item-form">
                <summary><i class="fas fa-plus-circle"></i> კერძის დამატება</summary>
                <form method="POST" enctype="multipart/form-data" class="admin-form mt-10">
                    <input type="hidden" name="restaurant_id" value="<?= $restaurant['id'] ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="კერძის სახელი" required>
                        </div>
                        <div class="form-group">
                            <input type="number" step="0.01" name="price" placeholder="ფასი" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="category" placeholder="კატეგორია">
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="text" name="description" placeholder="აღწერა">
                    </div>
                    <div class="form-group">
                        <label style="font-size:13px;color:var(--text-muted);margin-bottom:4px;display:block;">
                            <i class="fas fa-camera"></i> კერძის ფოტო
                        </label>
                        <input type="file" name="menu_item_image" accept="image/*" style="font-size:13px;">
                    </div>
                    <button type="submit" name="add_menu_item" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> დამატება</button>
                </form>
            </details>
        </div>
    </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
