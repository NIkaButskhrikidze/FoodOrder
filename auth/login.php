<?php
require_once __DIR__ . '/../includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'გთხოვთ შეავსოთ ყველა ველი';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['success'] = 'მოგესალმებით, ' . $user['username'] . '!';

            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . 'admin/dashboard.php');
            } elseif ($user['role'] === 'courier') {
                header('Location: ' . BASE_URL . 'courier/dashboard.php');
            } else {
                header('Location: ' . BASE_URL . 'user/restaurants.php');
            }
            exit;
        } else {
            $_SESSION['error'] = 'არასწორი ელ-ფოსტა ან პაროლი';
        }
    }
}
?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-sign-in-alt auth-icon"></i>
            <h2>შესვლა</h2>
            <p>შეიყვანეთ თქვენი მონაცემები</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> ელ-ფოსტა</label>
                <input type="email" name="email" required placeholder="შეიყვანეთ ელ-ფოსტა">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> პაროლი</label>
                <input type="password" name="password" required placeholder="შეიყვანეთ პაროლი">
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-arrow-right"></i> შესვლა
            </button>
        </form>

        <div class="auth-footer">
            <p>არ გაქვთ ანგარიში? <a href="register.php">რეგისტრაცია</a></p>
        </div>

        <div class="auth-demo">
            <p><strong>დემო მონაცემები:</strong></p>
            <p>📧 admin@foodsystem.com / admin123 (ადმინ)</p>
            <p>📧 courier1@foodsystem.com / courier123 (კურიერი)</p>
            <p>📧 დაარეგისტრირეთ მომხმარებელი</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
