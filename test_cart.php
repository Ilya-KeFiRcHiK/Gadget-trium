<?php
session_start();
echo "Session ID: " . session_id() . "<br>";
echo "Session cart: ";
print_r($_SESSION['cart'] ?? 'empty');
echo "<br><br>";

$_POST = [
    'action' => 'add',
    'product_id' => -201,
    'product_name' => 'Тестовый товар со скидкой',
    'price' => 1000,
    'image' => 'test.jpg',
    'qty' => 1
];

require_once('cart.php');
?>