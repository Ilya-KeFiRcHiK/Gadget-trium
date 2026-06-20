<?php
session_start();
require_once('connect.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Пользователь не авторизован']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {

    $delete_stmt = $conn->prepare("DELETE FROM viewed_products WHERE user_id = ?");
    $delete_stmt->bind_param("i", $user_id);
    $delete_stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'История просмотренных товаров очищена']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>