<?php
require_once __DIR__ . '/../includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = 'გთხოვთ შეავსოთ ყველა სავალდებულო ველი';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'პაროლები არ ემთხვევა';
    }
    if (strlen($password) < 6) {
        $errors[] = 'პაროლი უნდა შეიცავდეს მინიმუმ 6 სიმბოლოს';
    }

    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = 'ეს ელ-ფოსტა უკვე რეგისტრირებულია';
    }

    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $errors[] = 'ეს მომხმარებლის სახელი უკვე დაკავებულია';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'user')");
        $stmt->execute([$username, $email, $hash, $phone, $address]);

        $_SESSION['success'] = 'რეგისტრაცია წარმატებით დასრულდა! გთხოვთ გაიაროთ ავტორიზაცია.';
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    } else {
        $_SESSION['error'] = implode('<br>', $errors);
    }
}
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-user-plus auth-icon"></i>
            <h2>რეგისტრაცია</h2>
            <p>შექმენით ახალი ანგარიში</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> მომხმარებლის სახელი *</label>
                    <input type="text" name="username" required placeholder="მაგ: გიორგი">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> ელ-ფოსტა *</label>
                    <input type="email" name="email" required placeholder="example@mail.com">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> ტელეფონი</label>
                    <input type="text" name="phone" placeholder="599 12 34 56">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> მისამართი</label>
                    <input type="text" name="address" placeholder="თქვენი მისამართი">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> პაროლი *</label>
                    <input type="password" name="password" required placeholder="მინიმუმ 6 სიმბოლო">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> გაიმეორეთ პაროლი *</label>
                    <input type="password" name="confirm_password" required placeholder="კვლავ შეიყვანეთ პაროლი">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-check"></i> რეგისტრაცია
            </button>
        </form>

        <div class="auth-footer">
            <p>უკვე გაქვთ ანგარიში? <a href="login.php">შესვლა</a></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
