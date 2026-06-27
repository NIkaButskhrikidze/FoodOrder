<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('courier');

if (isset($_POST['take_order'])) {
    $order_id = (int)$_POST['order_id'];
    $stmt = $db->prepare("UPDATE orders SET courier_id = ?, status = 'preparing', updated_at = CURRENT_TIMESTAMP WHERE id = ? AND (courier_id IS NULL OR courier_id = ?)");
    $stmt->execute([$_SESSION['user_id'], $order_id, $_SESSION['user_id']]);
    $_SESSION['success'] = 'შეკვეთა #' . $order_id . ' მიღებულია!';
    header('Location: ' . BASE_URL . 'courier/dashboard.php');
    exit;
}

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['new_status'] ?? '';
    $valid_statuses = ['preparing', 'on_the_way', 'delivered'];
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND courier_id = ?");
        $stmt->execute([$new_status, $order_id, $_SESSION['user_id']]);
        $_SESSION['success'] = 'შეკვეთის #' . $order_id . ' სტატუსი განახლდა!';
    }
    header('Location: ' . BASE_URL . 'courier/dashboard.php');
    exit;
}

$stmt = $db->prepare("
    SELECT o.*, r.name as restaurant_name, u.username as customer_name, u.phone as customer_phone
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.user_id = u.id
    WHERE o.status IN ('pending', 'confirmed', 'preparing', 'on_the_way')
    ORDER BY o.created_at DESC
");
$stmt->execute();
$available_orders = $stmt->fetchAll();

$stmt = $db->prepare("
    SELECT o.*, r.name as restaurant_name, u.username as customer_name, u.phone as customer_phone
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.user_id = u.id
    WHERE o.courier_id = ? AND o.status IN ('delivered', 'cancelled')
    ORDER BY o.created_at DESC
    LIMIT 10
");
$stmt->execute([$_SESSION['user_id']]);
$completed_orders = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-motorcycle"></i> კურიერის პანელი</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<h2 class="section-title">აქტიური შეკვეთები</h2>

<?php if (empty($available_orders)): ?>
    <div class="empty-state">
        <i class="fas fa-check-circle"></i>
        <h3>ყველა შეკვეთა დამუშავებულია</h3>
        <p>ამჟამად ახალი შეკვეთები არ არის</p>
    </div>
<?php else: ?>
    <div class="courier-orders-grid">
        <?php foreach ($available_orders as $order): ?>
            <div class="courier-order-card status-<?= $order['status'] ?>">
                <div class="courier-order-header">
                    <span class="order-id-badge">#<?= $order['id'] ?></span>
                    <span class="order-status-badge">
                        <?php
                        $statuses = [
                            'pending' => 'მოლოდინში',
                            'confirmed' => 'დადასტურებული',
                            'preparing' => 'მზადდება',
                            'on_the_way' => 'გზაშია',
                            'delivered' => 'მიტანილი'
                        ];
                        echo $statuses[$order['status']] ?? $order['status'];
                        ?>
                    </span>
                </div>
                <div class="courier-order-body">
                    <p><i class="fas fa-store"></i> <?= htmlspecialchars($order['restaurant_name']) ?></p>
                    <p><i class="fas fa-user"></i> <?= htmlspecialchars($order['customer_name']) ?></p>
                    <p><i class="fas fa-phone"></i> <?= htmlspecialchars($order['customer_phone']) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($order['delivery_address']) ?></p>
                    <p><i class="fas fa-clock"></i> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
                    <p class="order-amount">₾<?= number_format($order['total'], 2) ?></p>
                </div>
                <div class="courier-order-actions">
                    <?php if (!$order['courier_id']): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" name="take_order" class="btn btn-primary btn-block">
                                <i class="fas fa-hand-paper"></i> ავიღო შეკვეთა
                            </button>
                        </form>
                    <?php elseif ($order['courier_id'] == $_SESSION['user_id']): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="new_status" class="form-select">
                                <?php if ($order['status'] === 'preparing'): ?>
                                    <option value="on_the_way">გზაშია</option>
                                <?php endif; ?>
                                <?php if ($order['status'] === 'on_the_way'): ?>
                                    <option value="delivered">მიტანილი</option>
                                <?php endif; ?>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-success btn-block">
                                <i class="fas fa-sync"></i> სტატუსის შეცვლა
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="taken-by"><i class="fas fa-user-check"></i> სხვა კურიერმა აიღო</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($completed_orders)): ?>
    <h2 class="section-title" style="margin-top:40px">მიტანილი შეკვეთები</h2>
    <div class="orders-mini-list">
        <?php foreach ($completed_orders as $order): ?>
            <div class="order-mini-card">
                <span>#<?= $order['id'] ?> - <?= htmlspecialchars($order['restaurant_name']) ?></span>
                <span>₾<?= number_format($order['total'], 2) ?></span>
                <span class="order-status-badge status-<?= $order['status'] ?>">
                    <?= $order['status'] === 'delivered' ? '✅ მიტანილი' : '❌ გაუქმებული' ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
