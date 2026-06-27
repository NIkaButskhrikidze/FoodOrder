<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

echo "<h1> FoodOrder System</h1>";
echo "<p>Database connected successfully!</p>";
echo "<p>Make sure you imported <strong>database.sql</strong> into phpMyAdmin first.</p>";
echo "<p>If you see tables below, everything is working:</p>";

try {
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>" . htmlspecialchars($table) . "</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='" . BASE_URL . "auth/login.php'>Go to Login</a></p>";
echo "<p><a href='" . BASE_URL . "index.php'>Go to Home</a></p>";
