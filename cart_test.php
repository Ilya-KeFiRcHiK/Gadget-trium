<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

$cartFile = 'cart_data.json';

function loadCart() {
    global $cartFile;
    if (file_exists($cartFile)) {
        $data = file_get_contents($cartFile);
        return json_decode($data, true) ?: [];
    }
    return [];
}

function saveCart($cart) {
    global $cartFile;
    file_put_contents($cartFile, json_encode($cart));
}

if ($action === 'add') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = max(1, (int)($_POST['qty'] ?? 1));
    $product_name = $_POST['product_name'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $image = $_POST['image'] ?? '';
    
    if (!$product_name || $price <= 0) { 
        echo json_encode(['success'=>false, 'message'=>'Неверные данные товара']); 
        exit; 
    }
    
    $cart = loadCart();
    
    if (isset($cart[$product_id])) {
        $cart[$product_id]['qty'] += $qty;
    } else {
        $cart[$product_id] = [
            'product_id'   => $product_id,
            'product_name' => $product_name,
            'price'        => $price,
            'image'        => $image,
            'qty'          => $qty,
            'is_sale'      => $product_id < 0,
        ];
    }
    
    saveCart($cart);
    
    $count = array_sum(array_column($cart, 'qty'));
    echo json_encode(['success'=>true, 'count'=>$count]);
    exit;
}

if ($action === 'update') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = (int)($_POST['qty'] ?? 1);
    
    $cart = loadCart();
    if ($qty <= 0) {
        unset($cart[$product_id]);
    } else {
        $cart[$product_id]['qty'] = $qty;
    }
    
    saveCart($cart);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'remove') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    
    $cart = loadCart();
    unset($cart[$product_id]);
    
    saveCart($cart);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'get') {
    $cart = loadCart();
    echo json_encode([
        'cart'  => array_values($cart),
        'count' => array_sum(array_column($cart, 'qty')),
    ]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Неизвестное действие: ' . $action]);
?>