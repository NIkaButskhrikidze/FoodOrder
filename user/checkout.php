<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('user');

$stmt = $db->prepare("
    SELECT c.id as cart_id, c.quantity, m.id as item_id, m.name, m.price,
           r.id as restaurant_id, r.name as restaurant_name
    FROM cart c
    JOIN menu_items m ON c.menu_item_id = m.id
    JOIN restaurants r ON m.restaurant_id = r.id
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    header('Location: ' . BASE_URL . 'user/cart.php');
    exit;
}

$total = 0;
$restaurant_id = $cart_items[0]['restaurant_id'];
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_address = trim($_POST['address'] ?? ($_SESSION['user_address'] ?? ''));
    $payment_method = $_POST['payment_method'] ?? 'card';

    if (empty($delivery_address)) {
        $_SESSION['error'] = 'გთხოვთ შეიყვანოთ მისამართი';
    } else {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO orders (user_id, restaurant_id, total, status, payment_method, delivery_address) VALUES (?, ?, ?, 'pending', ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $restaurant_id, $total, $payment_method, $delivery_address]);
            $order_id = $db->lastInsertId();

            foreach ($cart_items as $item) {
                $stmt = $db->prepare("INSERT INTO order_items (order_id, menu_item_id, name, quantity, price) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['item_id'], $item['name'], $item['quantity'], $item['price']]);
            }

            $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $db->commit();

            $_SESSION['success'] = 'შეკვეთა წარმატებით გაფორმდა!';
            header('Location: ' . BASE_URL . 'user/orders.php');
            exit;
        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'დაფიქსირდა შეცდომა: ' . $e->getMessage();
        }
    }
}

$user_stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();
?>

<div class="page-header">
    <h1><i class="fas fa-credit-card"></i> შეკვეთის გაფორმება</h1>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="checkout-container">
    <form method="POST" class="checkout-form">
        <div class="checkout-section">
            <h3><i class="fas fa-truck"></i> მიტანის მისამართი</h3>
            <div class="form-group">
                <textarea name="address" required placeholder="შეიყვანეთ მისამართი (ქუჩა, შენობა, ბინა)"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="checkout-section">
            <h3><i class="fas fa-credit-card"></i> გადახდის მეთოდი</h3>
            <div class="payment-options">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="card" checked>
                    <div class="payment-option-content">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <strong>ბარათი</strong>
                            <span>გადახდა ონლაინ</span>
                        </div>
                    </div>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cash">
                    <div class="payment-option-content">
                        <i class="fas fa-money-bill-wave"></i>
                        <div>
                            <strong>ნაღდი ანგარიშსწორება</strong>
                            <span>გადახდა მიღებისას</span>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <div class="checkout-section">
            <h3><i class="fas fa-receipt"></i> შეკვეთა</h3>
            <div class="checkout-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="checkout-item">
                        <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                        <span>₾<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="checkout-total">
                <span>სულ გადასახდელი</span>
                <span class="total-amount">₾<?= number_format($total, 2) ?></span>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            <i class="fas fa-check-circle"></i> შეკვეთის დადასტურება
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
