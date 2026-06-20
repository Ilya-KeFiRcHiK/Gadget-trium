<?php
session_start();
require_once('connect.php');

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
    
    if (!$product_id) { echo json_encode(['success'=>false]); exit; }

    $stmt = $db->prepare("SELECT product_id, product_name, price, images FROM products WHERE product_id=?");
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if (!$p) { echo json_encode(['success'=>false,'message'=>'Товар не найден']); exit; }

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = [
            'product_id'   => $p['product_id'],
            'product_name' => $p['product_name'],
            'price'        => (float)$p['price'],
            'image'        => $p['images'],
            'qty'          => $qty,
            'is_sale'      => false,
        ];
    }
    echo json_encode(['success'=>true, 'count'=>array_sum(array_column($_SESSION['cart'],'qty'))]);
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

if ($action === 'promo') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success'=>false, 'message'=>'Для применения промокода необходимо войти в аккаунт']);
        exit;
    }
    
    $code = trim($_POST['code'] ?? '');
    $stmt = $db->prepare("SELECT * FROM promo_codes WHERE code=? AND is_active=1 AND used_count < max_uses");
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $promo = $stmt->get_result()->fetch_assoc();
    if ($promo) {
        $_SESSION['promo'] = ['code'=>$promo['code'], 'discount'=>$promo['discount_pct']];
        echo json_encode(['success'=>true, 'discount'=>$promo['discount_pct'], 'code'=>$promo['code']]);
    } else {
        $_SESSION['promo'] = null;
        echo json_encode(['success'=>false, 'message'=>'Промокод не найден или недействителен']);
    }
    exit;
}

if ($action === 'checkout') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success'=>false,'message'=>'Необходимо войти в аккаунт']);
        exit;
    }
    if (empty($_SESSION['cart'])) {
        echo json_encode(['success'=>false,'message'=>'Корзина пуста']);
        exit;
    }

    $name    = trim($_POST['name']    ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if (!$name || !$phone || !$address) {
        echo json_encode(['success'=>false,'message'=>'Заполните все обязательные поля доставки']);
        exit;
    }

    $discount  = $_SESSION['promo']['discount'] ?? 0;
    $promo_code= $_SESSION['promo']['code']     ?? null;
    $total     = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
    $total_with_discount = $total * (1 - $discount / 100);

    $db->begin_transaction();
    try {
        $stmt = $db->prepare("INSERT INTO orders (user_id,total_price,discount_pct,promo_code,delivery_name,delivery_phone,delivery_address,delivery_comment) VALUES (?,?,?,?,?,?,?,?)");
        $user_id = $_SESSION['user_id'];
        $stmt->bind_param('idisssss', $user_id, $total_with_discount, $discount, $promo_code, $name, $phone, $address, $comment);
        $stmt->execute();
        $order_id = $db->insert_id;

        $stmt2 = $db->prepare("INSERT INTO order_items (order_id,product_id,product_name,price,quantity) VALUES (?,?,?,?,?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt2->bind_param('iisdi', $order_id, $item['product_id'], $item['product_name'], $item['price'], $item['qty']);
            $stmt2->execute();
        }

        if ($promo_code) {
            $db->query("UPDATE promo_codes SET used_count=used_count+1 WHERE code='".  $db->real_escape_string($promo_code)."'");
        }

        $db->commit();
        $_SESSION['cart']  = [];
        $_SESSION['promo'] = null;
        echo json_encode(['success'=>true, 'order_id'=>$order_id]);
    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['success'=>false,'message'=>'Ошибка оформления заказа']);
    }
    exit;
}

if ($action === 'get') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'cart'  => [],
            'promo' => null,
            'count' => 0,
            'is_authenticated' => false
        ]);
        exit;
    }
    
    echo json_encode([
        'cart'  => array_values($_SESSION['cart'] ?? []),
        'promo' => $_SESSION['promo'] ?? null,
        'count' => array_sum(array_column($_SESSION['cart'] ?? [], 'qty')),
        'is_authenticated' => true
    ]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Неизвестное действие']);

