<?php
session_start();
require_once('connect.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$device = trim($_POST['device'] ?? '');
$memory = trim($_POST['memory'] ?? '');
$screen = trim($_POST['screen'] ?? '');
$body = trim($_POST['body'] ?? '');
$repairs = trim($_POST['repairs'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if (empty($name) || empty($phone) || empty($device)) {
    echo json_encode(['success' => false, 'message' => 'Заполните обязательные поля: имя, телефон и устройство']);
    exit;
}

function calculateDevicePrice($device, $memory, $screen, $body, $repairs) {
    global $db;
    
    $basePrice = 0;
    
    $stmt = $db->prepare("SELECT base_price, memory_multiplier, condition_multiplier FROM device_prices WHERE device_model LIKE ? OR device_brand LIKE ?");
    $searchTerm = "%$device%";
    $stmt->bind_param('ss', $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $basePrice = $row['base_price'];
        $memoryMultiplier = $row['memory_multiplier'];
        $conditionMultiplier = $row['condition_multiplier'];
    } else {
        $basePrice = 15000; 
        $memoryMultiplier = 1.0;
        $conditionMultiplier = 1.0;
    }
    
    $memoryFactor = 1.0;
    if (preg_match('/(\d+)\s*(GB|ГБ|гб)/i', $memory, $matches)) {
        $memorySize = intval($matches[1]);
        if ($memorySize >= 512) $memoryFactor = 1.3;
        elseif ($memorySize >= 256) $memoryFactor = 1.2;
        elseif ($memorySize >= 128) $memoryFactor = 1.1;
        elseif ($memorySize >= 64) $memoryFactor = 1.0;
        else $memoryFactor = 0.9;
    }
    
    $screenFactor = 1.0;
    if (stripos($screen, 'трещин') !== false || stripos($screen, 'crack') !== false) {
        $screenFactor = 0.5;
    } elseif (stripos($screen, 'царапин') !== false || stripos($screen, 'scratches') !== false) {
        $screenFactor = 0.7;
    } elseif (stripos($screen, 'отличн') !== false || stripos($screen, 'excellent') !== false) {
        $screenFactor = 1.0;
    } else {
        $screenFactor = 0.8;
    }
    
    $bodyFactor = 1.0;
    if (stripos($body, 'отличн') !== false || stripos($body, 'excellent') !== false) {
        $bodyFactor = 1.0;
    } elseif (stripos($body, 'потёртост') !== false || stripos($body, 'scuffs') !== false) {
        $bodyFactor = 0.8;
    } elseif (stripos($body, 'вмятин') !== false || stripos($body, 'dents') !== false) {
        $bodyFactor = 0.6;
    } else {
        $bodyFactor = 0.9;
    }
    
    $repairFactor = 1.0;
    if (stripos($repairs, 'нет') !== false || stripos($repairs, 'no') !== false || empty($repairs)) {
        $repairFactor = 1.0;
    } elseif (stripos($repairs, 'замен') !== false || stripos($repairs, 'replace') !== false) {
        $repairFactor = 0.7;
    } elseif (stripos($repairs, 'ремонт') !== false || stripos($repairs, 'repair') !== false) {
        $repairFactor = 0.6;
    } else {
        $repairFactor = 0.8;
    }
    
    $estimatedPrice = $basePrice * $memoryMultiplier * $conditionMultiplier * $memoryFactor * $screenFactor * $bodyFactor * $repairFactor;
    
    $estimatedPrice = round($estimatedPrice, -2); 
    
    return max(1000, $estimatedPrice); 
}

$estimatedPrice = calculateDevicePrice($device, $memory, $screen, $body, $repairs);

try {

    $tableCheck = $db->query("SHOW TABLES LIKE 'device_calculations'");
    if ($tableCheck->num_rows == 0) {
        $createTableSQL = "
        CREATE TABLE `device_calculations` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `phone` VARCHAR(20) NOT NULL,
            `device_type` VARCHAR(100) NOT NULL,
            `device_model` VARCHAR(200) NOT NULL,
            `memory_size` VARCHAR(50) DEFAULT NULL,
            `screen_condition` VARCHAR(100) DEFAULT NULL,
            `body_condition` VARCHAR(100) DEFAULT NULL,
            `repairs` VARCHAR(100) DEFAULT NULL,
            `notes` TEXT DEFAULT NULL,
            `estimated_price` DECIMAL(10, 2) DEFAULT NULL,
            `calculation_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `status` ENUM('new', 'contacted', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        $db->query($createTableSQL);
    }
    
    $stmt = $db->prepare("INSERT INTO device_calculations (name, phone, device_type, device_model, memory_size, screen_condition, body_condition, repairs, notes, estimated_price) VALUES (?, ?, 'смартфон', ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssssssd', $name, $phone, $device, $memory, $screen, $body, $repairs, $notes, $estimatedPrice);
    
    if ($stmt->execute()) {
        $calculationId = $stmt->insert_id;
        
        $formattedPrice = number_format($estimatedPrice, 0, ',', ' ') . ' ₽';
        
        echo json_encode([
            'success' => true,
            'message' => 'Расчет стоимости выполнен успешно!',
            'price' => $formattedPrice,
            'raw_price' => $estimatedPrice,
            'calculation_id' => $calculationId,
            'details' => [
                'device' => $device,
                'memory' => $memory,
                'screen' => $screen,
                'body' => $body,
                'repairs' => $repairs
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true, 
            'message' => 'Расчет стоимости выполнен!',
            'price' => number_format($estimatedPrice, 0, ',', ' ') . ' ₽',
            'raw_price' => $estimatedPrice,
            'calculation_id' => null,
            'details' => [
                'device' => $device,
                'memory' => $memory,
                'screen' => $screen,
                'body' => $body,
                'repairs' => $repairs
            ]
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => true,
        'message' => 'Расчет стоимости выполнен!',
        'price' => number_format($estimatedPrice, 0, ',', ' ') . ' ₽',
        'raw_price' => $estimatedPrice,
        'calculation_id' => null,
        'error' => $e->getMessage()
    ]);
}
?>