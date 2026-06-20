<?php
require_once('connect.php');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit;
}

$db->query("CREATE TABLE IF NOT EXISTS `vacancy_requests` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100) NOT NULL,
    `phone`      VARCHAR(30)  NOT NULL,
    `vacancy`    VARCHAR(150) DEFAULT NULL,
    `message`    TEXT         DEFAULT NULL,
    `status`     ENUM('new','viewed','invited','rejected') NOT NULL DEFAULT 'new',
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$name    = trim($_POST['name']    ?? '');
$phone   = trim($_POST['phone']   ?? '');
$vacancy = trim($_POST['vacancy'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя и телефон']);
    exit;
}

$stmt = $db->prepare("INSERT INTO vacancy_requests (name, phone, vacancy, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $db->error]);
    exit;
}

$stmt->bind_param('ssss', $name, $phone, $vacancy, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Заявка принята! Мы свяжемся с вами в течение дня.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении: ' . $stmt->error]);
}

$stmt->close();
