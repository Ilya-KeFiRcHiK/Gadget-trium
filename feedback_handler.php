<?php
header('Content-Type: application/json; charset=utf-8');

require_once("connect.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit;
}

$name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
$phone   = isset($_POST['phone'])   ? trim($_POST['phone'])   : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя и телефон']);
    exit;
}

$check = $db->query("SHOW TABLES LIKE 'feedback_requests'");
if ($check->num_rows == 0) {
    $db->query("CREATE TABLE `feedback_requests` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(50) NOT NULL,
        `phone` VARCHAR(20) NOT NULL,
        `message` TEXT DEFAULT NULL,
        `status` ENUM('new','in_progress','done') NOT NULL DEFAULT 'new',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} else {

    $check_column = $db->query("SHOW COLUMNS FROM feedback_requests LIKE 'message'");
    if ($check_column->num_rows == 0) {
        $db->query("ALTER TABLE feedback_requests ADD COLUMN message TEXT DEFAULT NULL AFTER phone");
    }
}

$stmt = $db->prepare("INSERT INTO feedback_requests (name, phone, message) VALUES (?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка: ' . $db->error]);
    exit;
}

$stmt->bind_param('sss', $name, $phone, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Заявка принята!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка: ' . $stmt->error]);
}