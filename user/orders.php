<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('user');

$status_filter = $_GET['status'] ?? '';

$sql = "
    SELECT o.*, r.name as restaurant_name
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    WHERE o.user_id = ?
";
$params = [$_SESSION['user_id']];

if ($status_filter) {
    $sql .= " AND o.status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY o.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-clipboard-list"></i> ჩემი შეკვეთები</h1>
</div>

<div class="order-filters">
    <a href="orders.php" class="filter-btn <?= !$status_filter ? 'active' : '' ?>">ყველა</a>
    <a href="orders.php?status=pending" class="filter-btn <?= $status_filter === 'pending' ? 'active' : '' ?>">მოლოდინში</a>
    <a href="orders.php?status=preparing" class="filter-btn <?= $status_filter === 'preparing' ? 'active' : '' ?>">მზადდება</a>
    <a href="orders.php?status=on_the_way" class="filter-btn <?= $status_filter === 'on_the_way' ? 'active' : '' ?>">გზაშია</a>
    <a href="orders.php?status=delivered" class="filter-btn <?= $status_filter === 'delivered' ? 'active' : '' ?>">მიტანილი</a>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <i class="fas fa-clipboard"></i>
        <h3>შეკვეთები არ არის</h3>
        <p>გააკეთეთ პირველი შეკვეთა</p>
        <a href="restaurants.php" class="btn btn-primary"><i class="fas fa-store"></i> რესტორნები</a>
    </div>
<?php else: ?>
    <div class="orders-list">
        <?php foreach ($orders as $order): ?>
            <div class="order-card status-<?= $order['status'] ?>">
                <div class="order-header">
                    <div class="order-id">
                        <i class="fas fa-receipt"></i>
                        <span>#<?= $order['id'] ?></span>
                    </div>
                    <span class="order-status-badge">
                        <?php
                        $statuses = [
                            'pending' => 'მოლოდინში',
                            'confirmed' => 'დადასტურებული',
                            'preparing' => 'მზადდება',
                            'on_the_way' => 'გზაშია',
                            'delivered' => 'მიტანილი',
                            'cancelled' => 'გაუქმებული'
                        ];
                        echo $statuses[$order['status']] ?? $order['status'];
                        ?>
                    </span>
                </div>
                <div class="order-body">
                    <div class="order-info">
                        <p><i class="fas fa-store"></i> <?= htmlspecialchars($order['restaurant_name']) ?></p>
                        <p><i class="fas fa-calendar"></i> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
                        <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($order['delivery_address']) ?></p>
                        <p><i class="fas fa-credit-card"></i> <?= $order['payment_method'] === 'card' ? 'ბარათი' : 'ნაღდი' ?></p>
                    </div>
                    <div class="order-total">
                        <span>₾<?= number_format($order['total'], 2) ?></span>
                    </div>
                </div>
                <div class="order-progress">
                    <?php
                    $steps = ['pending' => 0, 'confirmed' => 1, 'preparing' => 2, 'on_the_way' => 3, 'delivered' => 4];
                    $current = $steps[$order['status']] ?? 0;
                    $max = 4;
                    if ($order['status'] === 'cancelled') {
                        echo '<div class="progress-cancelled">შეკვეთა გაუქმდა</div>';
                    } else {
                    ?>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= ($current / $max) * 100 ?>%"></div>
                        </div>
                        <div class="progress-steps">
                            <span class="<?= $current >= 0 ? 'done' : '' ?>">✅ დადასტურებული</span>
                            <span class="<?= $current >= 1 ? 'done' : '' ?>">👨‍🍳 მზადდება</span>
                            <span class="<?= $current >= 3 ? 'done' : '' ?>">🚚 გზაშია</span>
                            <span class="<?= $current >= 4 ? 'done' : '' ?>">📦 მიტანილი</span>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
