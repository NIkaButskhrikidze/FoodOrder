<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'order_status' && isset($_GET['order_id'])) {
    $stmt = $db->prepare("SELECT status, updated_at FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([(int)$_GET['order_id'], $_SESSION['user_id']]);
    $order = $stmt->fetch();
    if ($order) {
        echo json_encode($order);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Order not found']);
    }
    exit;
}

if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    if ($_SESSION['user_role'] === 'courier') {
        $valid = ['preparing', 'on_the_way', 'delivered'];
        if (in_array($new_status, $valid)) {
            $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND courier_id = ?");
            $stmt->execute([$new_status, $order_id, $_SESSION['user_id']]);
            echo json_encode(['success' => true, 'status' => $new_status]);
            exit;
        }
    }

    if ($_SESSION['user_role'] === 'admin') {
        $valid = ['pending', 'confirmed', 'preparing', 'on_the_way', 'delivered', 'cancelled'];
        if (in_array($new_status, $valid)) {
            $stmt = $db->prepare("UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            echo json_encode(['success' => true, 'status' => $new_status]);
            exit;
        }
    }

    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
