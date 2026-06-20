<?php
require_once('connect.php');
header('Content-Type: application/json; charset=utf-8');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit;
}

error_log("Vacancy form submitted: " . print_r($_POST, true));

$name    = trim($_POST['name']    ?? '');
$phone   = trim($_POST['phone']   ?? '');
$vacancy = trim($_POST['vacancy'] ?? '');
$message = trim($_POST['message'] ?? ''); 

if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя и телефон']);
    exit;
}

$table_check = $db->query("SHOW TABLES LIKE 'vacancy_requests'");
if (!$table_check) {

    echo json_encode(['success' => false, 'message' => 'Ошибка проверки таблицы: ' . $db->error]);
    exit;
}

if ($table_check->num_rows == 0) {

    $create_sql = "CREATE TABLE `vacancy_requests` (
        `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name`       VARCHAR(100) NOT NULL,
        `phone`      VARCHAR(30)  NOT NULL,
        `vacancy`    VARCHAR(150) DEFAULT NULL,
        `message`    TEXT         DEFAULT NULL,
        `status`     ENUM('new','viewed','invited','rejected') NOT NULL DEFAULT 'new',
        `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if (!$db->query($create_sql)) {
        echo json_encode(['success' => false, 'message' => 'Ошибка создания таблицы: ' . $db->error]);
        exit;
    }
    error_log("Таблица vacancy_requests создана");
}


$desc_result = $db->query("DESCRIBE vacancy_requests");
$columns = [];
while ($row = $desc_result->fetch_assoc()) {
    $columns[] = $row['Field'];
}


if (!in_array('message', $columns)) {
    $db->query("ALTER TABLE vacancy_requests ADD COLUMN message TEXT DEFAULT NULL AFTER vacancy");
    error_log("Добавлено поле message в таблицу vacancy_requests");
}


$stmt = $db->prepare("INSERT INTO vacancy_requests (name, phone, vacancy, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Ошибка подготовки запроса: ' . $db->error]);
    exit;
}

$stmt->bind_param('ssss', $name, $phone, $vacancy, $message);

if ($stmt->execute()) {
    $insert_id = $stmt->insert_id;
    error_log("Заявка на вакансию сохранена. ID: $insert_id, Имя: $name, Телефон: $phone, Вакансия: $vacancy");
    echo json_encode(['success' => true, 'message' => 'Заявка принята! Мы свяжемся с вами в течение дня.', 'id' => $insert_id]);
} else {
    error_log("Ошибка сохранения заявки: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении: ' . $stmt->error]);
}

$stmt->close();
?>