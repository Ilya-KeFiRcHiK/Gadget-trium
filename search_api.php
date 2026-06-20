<?php
require_once('connect.php');
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode([]); exit; }

$like = '%' . $db->real_escape_string($q) . '%';
$stmt = $db->prepare("SELECT product_id, product_name, price, images FROM products WHERE product_name LIKE ? LIMIT 8");
$stmt->bind_param('s', $like);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows);
