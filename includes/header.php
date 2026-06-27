<?php
session_start();
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodOrder - ონლაინ საკვების შეკვეთა</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>index.php" class="nav-logo">
                <i class="fas fa-utensils"></i>
                <span>FoodOrder</span>
            </a>
            <div class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= BASE_URL ?>index.php"><i class="fas fa-home"></i> მთავარი</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="<?= BASE_URL ?>admin/dashboard.php"><i class="fas fa-cog"></i> ადმინ პანელი</a></li>
                    <?php elseif ($_SESSION['user_role'] === 'courier'): ?>
                        <li><a href="<?= BASE_URL ?>courier/dashboard.php"><i class="fas fa-motorcycle"></i> კურიერი</a></li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>user/restaurants.php"><i class="fas fa-store"></i> რესტორნები</a></li>
                        <li><a href="<?= BASE_URL ?>user/cart.php"><i class="fas fa-shopping-cart"></i> კალათა</a></li>
                        <li><a href="<?= BASE_URL ?>user/orders.php"><i class="fas fa-clipboard-list"></i> შეკვეთები</a></li>
                    <?php endif; ?>
                    <li class="nav-user">
                        <i class="fas fa-user-circle"></i>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </li>
                    <li><a href="<?= BASE_URL ?>auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> გასვლა</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>auth/login.php"><i class="fas fa-sign-in-alt"></i> შესვლა</a></li>
                    <li><a href="<?= BASE_URL ?>auth/register.php" class="btn-register"><i class="fas fa-user-plus"></i> რეგისტრაცია</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="main-content">
