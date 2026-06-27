<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('user');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_item_id = ?");
    $stmt->execute([$user_id, $item_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
        $stmt->execute([$existing['id']]);
    } else {
        $stmt = $db->prepare("INSERT INTO cart (user_id, menu_item_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $item_id]);
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        exit;
    }

    $_SESSION['success'] = 'პროდუქტი დაემატა კალათაში!';
    $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'user/restaurants.php');
    header('Location: ' . $referer);
    exit;
}

if (isset($_POST['update_quantity'])) {
    $cart_id = (int)$_POST['cart_id'];
    $quantity = max(1, (int)$_POST['quantity']);
    $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
    header('Location: ' . BASE_URL . 'user/cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([(int)$_GET['remove'], $_SESSION['user_id']]);
    header('Location: ' . BASE_URL . 'user/cart.php');
    exit;
}

$stmt = $db->prepare("
    SELECT c.id as cart_id, c.quantity, m.id as item_id, m.name, m.price, m.image,
           r.name as restaurant_name, r.id as restaurant_id
    FROM cart c
    JOIN menu_items m ON c.menu_item_id = m.id
    JOIN restaurants r ON m.restaurant_id = r.id
    WHERE c.user_id = ?
    ORDER BY r.name, m.name
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<div class="page-header">
    <h1><i class="fas fa-shopping-cart"></i> კალათა</h1>
    <p>თქვენი არჩეული კერძები</p>
</div>

<?php if (empty($cart_items)): ?>
    <div class="empty-state">
        <i class="fas fa-empty-cart"></i>
        <h3>კალათა ცარიელია</h3>
        <p>დაამატეთ კერძები მენიუდან</p>
        <a href="restaurants.php" class="btn btn-primary"><i class="fas fa-store"></i> რესტორნები</a>
    </div>
<?php else: ?>
    <div class="cart-container">
        <div class="cart-items">
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-img">
                        <i class="fas fa-utensil-spoon"></i>
                    </div>
                    <div class="cart-item-info">
                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                        <p class="cart-restaurant"><?= htmlspecialchars($item['restaurant_name']) ?></p>
                        <p class="cart-price">₾<?= number_format($item['price'], 2) ?></p>
                    </div>
                    <form method="POST" class="cart-qty-form">
                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                        <div class="qty-control">
                            <button type="button" class="qty-btn qty-minus" data-cart-id="<?= $item['cart_id'] ?>">−</button>
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="qty-input" readonly>
                            <button type="button" class="qty-btn qty-plus" data-cart-id="<?= $item['cart_id'] ?>">+</button>
                        </div>
                        <input type="hidden" name="update_quantity" value="1">
                    </form>
                    <div class="cart-item-total">
                        ₾<?= number_format($item['price'] * $item['quantity'], 2) ?>
                    </div>
                    <a href="cart.php?remove=<?= $item['cart_id'] ?>" class="cart-remove" onclick="return confirm('წავშალოთ?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="cart-summary">
            <h3>შეკვეთის შეჯამება</h3>
            <div class="summary-row">
                <span>ნივთი</span>
                <span><?= count($cart_items) ?></span>
            </div>
            <div class="summary-row">
                <span>მიტანა</span>
                <span>₾0.00</span>
            </div>
            <div class="summary-row total">
                <span>სულ</span>
                <span>₾<?= number_format($total, 2) ?></span>
            </div>
            <a href="checkout.php" class="btn btn-primary btn-block">
                <i class="fas fa-credit-card"></i> გადახდა
            </a>
            <a href="restaurants.php" class="btn btn-outline btn-block">
                <i class="fas fa-plus"></i> დამატება
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
