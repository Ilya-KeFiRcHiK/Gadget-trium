<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

echo "=== DEBUG INFO ===\n";
echo "Session ID: " . session_id() . "\n";
echo "POST data: ";
print_r($_POST);
echo "\nGET data: ";
print_r($_GET);
echo "\nSession cart: ";
print_r($_SESSION['cart'] ?? 'empty');
echo "\n==================\n\n";

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = max(1, (int)($_POST['qty'] ?? 1));
    
    echo "Product ID: $product_id\n";
    echo "Quantity: $qty\n";
    
    if ($product_id < 0) {
        $product_name = $_POST['product_name'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $image = $_POST['image'] ?? '';
        
        echo "Sale product detected!\n";
        echo "Product name: $product_name\n";
        echo "Price: $price\n";
        echo "Image: $image\n";
        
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
        
        $count = array_sum(array_column($_SESSION['cart'], 'qty'));
        echo "Cart count: $count\n";
        echo json_encode(['success'=>true, 'count'=>$count]);
        exit;
    }
    
    echo "Regular product (not sale)\n";
    echo json_encode(['success'=>false, 'message'=>'Только товары со скидкой поддерживаются в этом тесте']);
    exit;
}

echo json_encode(['success'=>false, 'message'=>'Неизвестное действие: ' . $action]);
?>