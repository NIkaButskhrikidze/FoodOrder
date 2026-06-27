<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth_check.php';
requireRole('admin');

if (isset($_POST['delete_user'])) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([(int)$_POST['user_id']]);
    $_SESSION['success'] = 'მომხმარებელი წაიშალა';
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit;
}

if (isset($_POST['toggle_role'])) {
    $user_id = (int)$_POST['user_id'];
    $new_role = $_POST['new_role'];
    if (in_array($new_role, ['user', 'courier'])) {
        $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ? AND role != 'admin'");
        $stmt->execute([$new_role, $user_id]);
        $_SESSION['success'] = 'როლი განახლდა';
    }
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit;
}

$stmt = $db->query("SELECT * FROM users ORDER BY role, username");
$users = $stmt->fetchAll();
?>

<div class="page-header">
    <h1><i class="fas fa-users-cog"></i> მომხმარებლების მართვა</h1>
    <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> უკან</a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>მომხმარებელი</th>
                <th>ელ-ფოსტა</th>
                <th>ტელეფონი</th>
                <th>როლი</th>
                <th>თარიღი</th>
                <th>მოქმედება</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['phone'] ?? '—') ?></td>
                    <td>
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="badge badge-admin">ადმინ</span>
                        <?php elseif ($user['role'] === 'courier'): ?>
                            <span class="badge badge-courier">კურიერი</span>
                        <?php else: ?>
                            <span class="badge badge-user">მომხმარებელი</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                    <td class="actions-cell">
                        <?php if ($user['role'] !== 'admin'): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="new_role" onchange="this.form.submit()">
                                    <option value="">შეცვალე როლი</option>
                                    <option value="user">მომხმარებელი</option>
                                    <option value="courier">კურიერი</option>
                                </select>
                                <input type="hidden" name="toggle_role" value="1">
                            </form>
                            <form method="POST" style="display:inline" onsubmit="return confirm('დარწმუნებული ხართ?')">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" name="delete_user" class="btn-danger-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
