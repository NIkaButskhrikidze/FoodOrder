<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('admin');

$stmt = $db->query("SELECT COUNT(*) as cnt FROM users");
$total_users = $stmt->fetch()['cnt'];

$stmt = $db->query("SELECT COUNT(*) as cnt FROM restaurants");
$total_restaurants = $stmt->fetch()['cnt'];

$stmt = $db->query("SELECT COUNT(*) as cnt FROM orders");
$total_orders = $stmt->fetch()['cnt'];

$stmt = $db->query("SELECT COUNT(*) as cnt FROM orders WHERE status = 'pending'");
$pending_orders = $stmt->fetch()['cnt'];

$stmt = $db->query("SELECT SUM(total) as total FROM orders WHERE status != 'cancelled'");
$revenue = $stmt->fetch()['total'] ?? 0;

$stmt = $db->query("
    SELECT o.*, r.name as restaurant_name, u.username as customer_name
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC LIMIT 5
");
$recent_orders = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-cog"></i> ადმინისტრატორის პანელი</h1>
</div>

<div class="admin-stats">
    <div class="admin-stat-card">
        <i class="fas fa-users"></i>
        <div>
            <span class="stat-number"><?= $total_users ?></span>
            <span class="stat-label">მომხმარებელი</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-store"></i>
        <div>
            <span class="stat-number"><?= $total_restaurants ?></span>
            <span class="stat-label">რესტორანი</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-clipboard-list"></i>
        <div>
            <span class="stat-number"><?= $total_orders ?></span>
            <span class="stat-label">შეკვეთა</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-clock"></i>
        <div>
            <span class="stat-number"><?= $pending_orders ?></span>
            <span class="stat-label">მოლოდინში</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-wallet"></i>
        <div>
            <span class="stat-number">₾<?= number_format($revenue, 2) ?></span>
            <span class="stat-label">შემოსავალი</span>
        </div>
    </div>
</div>

<div class="admin-links">
    <a href="users.php" class="admin-link-card">
        <i class="fas fa-user-cog"></i>
        <h3>მომხმარებლები</h3>
        <p>მომხმარებლების მართვა</p>
    </a>
    <a href="restaurants.php" class="admin-link-card">
        <i class="fas fa-store-alt"></i>
        <h3>რესტორნები</h3>
        <p>რესტორნების და მენიუს მართვა</p>
    </a>
    <a href="orders.php" class="admin-link-card">
        <i class="fas fa-tasks"></i>
        <h3>შეკვეთები</h3>
        <p>ყველა შეკვეთის მონიტორინგი</p>
    </a>
</div>

<h2 class="section-title">ბოლო შეკვეთები</h2>
<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>მომხმარებელი</th>
                <th>რესტორანი</th>
                <th>თანხა</th>
                <th>სტატუსი</th>
                <th>თარიღი</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= htmlspecialchars($order['restaurant_name']) ?></td>
                    <td>₾<?= number_format($order['total'], 2) ?></td>
                    <td>
                        <?php
                        $statuses = ['pending' => 'მოლოდინში', 'confirmed' => 'დადასტურებული', 'preparing' => 'მზადდება', 'on_the_way' => 'გზაშია', 'delivered' => 'მიტანილი', 'cancelled' => 'გაუქმებული'];
                        $s = $statuses[$order['status']] ?? $order['status'];
                        echo "<span class=\"badge badge-{$order['status']}\">$s</span>";
                        ?>
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
