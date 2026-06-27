<?php
session_start();

// 1. ვამოწმებთ სად მდებარეობს config ფაილი და ისე შემოგვაქვს
if (file_exists(__DIR__ . '/../config/app.php')) {
    // თუ config საქაღალდე არის მთავარ პროექტში (auth-ის გარეთ)
    require_once __DIR__ . '/../config/app.php';
} elseif (file_exists(__DIR__ . '/config/app.php')) {
    // თუ config საქაღალდე არის პირდაპირ auth-ის შიგნით
    require_once __DIR__ . '/config/app.php';
}

// 2. ვშლით სესიას (მომხმარებელი გამოდის სისტემიდან)
session_destroy();

// 3. გადამისამართება მთავარ გვერდზე
if (defined('BASE_URL')) {
    header('Location: ' . BASE_URL . 'index.php');
} else {
    // თუ BASE_URL არ არის განსაზღვრული, ვიყენებთ სტანდარტულ გზას
    header('Location: /food-ordering-system/index.php');
}
exit;