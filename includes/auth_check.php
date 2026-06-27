<?php
require_once __DIR__ . '/../config/app.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'გთხოვთ გაიაროთ ავტორიზაცია';
    header('Location: ' . BASE_URL . 'auth/login.php');
    exit;
}

function requireRole($role) {
    if ($_SESSION['user_role'] !== $role) {
        $_SESSION['error'] = 'თქვენ არ გაქვთ ამ გვერდზე წვდომა';
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}
?>
