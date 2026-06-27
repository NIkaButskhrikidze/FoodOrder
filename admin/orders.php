<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('admin');

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['new_status'];
    $valid = ['pending', 'confirmed', 'preparing', 'on_the_way', 'delivered', 'cancelled'];
    if (in_array($new_status, $valid)) {
        $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$new_status, $order_id]);
        $_SESSION['success'] = 'შეკვეთის #' . $order_id . ' სტატუსი განახლდა!';
    }
    header('Location: ' . BASE_URL . 'admin/orders.php');
    exit;
}

$status_filter = $_GET['status'] ?? '';
$sql = "
    SELECT o.*, r.name as restaurant_name, u.username as customer_name, u2.username as courier_name
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.user_id = u.id
    LEFT JOIN users u2 ON o.courier_id = u2.id
";
$params = [];

if ($status_filter) {
    $sql .= " WHERE o.status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY o.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-tasks"></i> შეკვეთების მონიტორინგი</h1>
    <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> უკან</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="order-filters">
    <a href="orders.php" class="filter-btn <?= !$status_filter ? 'active' : '' ?>">ყველა</a>
    <a href="orders.php?status=pending" class="filter-btn <?= $status_filter === 'pending' ? 'active' : '' ?>">⏳ მოლოდინში</a>
    <a href="orders.php?status=confirmed" class="filter-btn <?= $status_filter === 'confirmed' ? 'active' : '' ?>">✅ დადასტურებული</a>
    <a href="orders.php?status=preparing" class="filter-btn <?= $status_filter === 'preparing' ? 'active' : '' ?>">👨‍🍳 მზადდება</a>
    <a href="orders.php?status=on_the_way" class="filter-btn <?= $status_filter === 'on_the_way' ? 'active' : '' ?>">🚚 გზაშია</a>
    <a href="orders.php?status=delivered" class="filter-btn <?= $status_filter === 'delivered' ? 'active' : '' ?>">📦 მიტანილი</a>
    <a href="orders.php?status=cancelled" class="filter-btn <?= $status_filter === 'cancelled' ? 'active' : '' ?>">❌ გაუქმებული</a>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-state"><i class="fas fa-inbox"></i><h3>შეკვეთები არ არის</h3></div>
<?php else: ?>
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>მომხმარებელი</th>
                    <th>რესტორანი</th>
                    <th>თანხა</th>
                    <th>გადახდა</th>
                    <th>მისამართი</th>
                    <th>კურიერი</th>
                    <th>სტატუსი</th>
                    <th>თარიღი</th>
                    <th>მოქმედება</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['restaurant_name']) ?></td>
                        <td><strong>₾<?= number_format($order['total'], 2) ?></strong></td>
                        <td><?= $order['payment_method'] === 'card' ? '💳 ბარათი' : '💵 ნაღდი' ?></td>
                        <td class="text-small"><?= htmlspecialchars($order['delivery_address']) ?></td>
                        <td><?= $order['courier_name'] ? htmlspecialchars($order['courier_name']) : '—' ?></td>
                        <td>
                            <?php
                            $statuses = ['pending' => '⏳', 'confirmed' => '✅', 'preparing' => '👨‍🍳', 'on_the_way' => '🚚', 'delivered' => '📦', 'cancelled' => '❌'];
                            echo "<span class=\"badge badge-{$order['status']}\">{$statuses[$order['status']]} {$order['status']}</span>";
                            ?>
                        </td>
                        <td class="text-small"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <form method="POST" class="admin-status-form">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="new_status" class="form-select-sm">
                                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>მოლოდინში</option>
                                    <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>დადასტურებული</option>
                                    <option value="preparing" <?= $order['status'] === 'preparing' ? 'selected' : '' ?>>მზადდება</option>
                                    <option value="on_the_way" <?= $order['status'] === 'on_the_way' ? 'selected' : '' ?>>გზაშია</option>
                                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>მიტანილი</option>
                                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>გაუქმებული</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
