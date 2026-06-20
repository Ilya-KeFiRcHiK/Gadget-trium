<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success'=>false, 'message'=>'Для добавления товаров в корзину необходимо войти в аккаунт']);
        exit;
    }
    
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = max(1, (int)($_POST['qty'] ?? 1));
    
    if ($product_id < 0) {
        $product_name = $_POST['product_name'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $image = $_POST['image'] ?? '';
        
        if (!$product_name || $price <= 0) { 
            echo json_encode(['success'=>false, 'message'=>'Неверные данные товара']); 
            exit; 
        }
        
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id'   => $product_id,
                'product_name' => $product_name,
                'price'        => $price,
                'image'        => $image,
                'qty'          => $qty,
                'is_sale'      => true, 
            ];
        }
        echo json_encode(['success'=>true, 'count'=>array_sum(array_column($_SESSION['cart'],'qty'))]);
        exit;
    }
    
    echo json_encode(['success'=>false, 'message'=>'Товар не найден']);
    exit;
}

if ($action === 'update') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success'=>false, 'message'=>'Для изменения корзины необходимо войти в аккаунт']);
        exit;
    }
    
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = (int)($_POST['qty'] ?? 1);
    if ($qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id]['qty'] = $qty;
    }
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'remove') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success'=>false, 'message'=>'Для удаления товаров из корзины необходимо войти в аккаунт']);
        exit;
    }
    
    $product_id = (int)($_POST['product_id'] ?? 0);
    unset($_SESSION['cart'][$product_id]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'get') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'cart'  => [],
            'count' => 0,
            'is_authenticated' => false
        ]);
        exit;
    }
    
    echo json_encode([
        'cart'  => array_values($_SESSION['cart'] ?? []),
        'count' => array_sum(array_column($_SESSION['cart'] ?? [], 'qty')),
        'is_authenticated' => true
    ]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Неизвестное действие']);
?>