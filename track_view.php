<?php
session_start();
require_once('connect.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Пользователь не авторизован']);
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Неверный ID товара']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {

    $check_stmt = $conn->prepare("SELECT id FROM viewed_products WHERE user_id = ? AND product_id = ?");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows == 0) {

        $insert_stmt = $conn->prepare("INSERT INTO viewed_products (user_id, product_id) VALUES (?, ?)");
        $insert_stmt->bind_param("ii", $user_id, $product_id);
        $insert_stmt->execute();
    } else {

        $update_stmt = $conn->prepare("UPDATE viewed_products SET viewed_at = CURRENT_TIMESTAMP WHERE user_id = ? AND product_id = ?");
        $update_stmt->bind_param("ii", $user_id, $product_id);
        $update_stmt->execute();
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>