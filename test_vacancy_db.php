<?php
require_once('connect.php');
header('Content-Type: text/html; charset=utf-8');

echo "<h1>Тест БД для vacancy_requests</h1>";

echo "<h2>1. Проверка подключения к БД</h2>";
if ($db->connect_error) {
    echo "<p style='color:red'>❌ Ошибка подключения: " . $db->connect_error . "</p>";
} else {
    echo "<p style='color:green'>✅ Подключение к БД успешно</p>";
    echo "<p>База данных: gadgets-third</p>";
}

echo "<h2>2. Проверка таблицы vacancy_requests</h2>";
$result = $db->query("SHOW TABLES LIKE 'vacancy_requests'");
if ($result && $result->num_rows > 0) {
    echo "<p style='color:green'>✅ Таблица vacancy_requests существует</p>";
    
    $structure = $db->query("DESCRIBE vacancy_requests");
    if ($structure) {
        echo "<h3>Структура таблицы:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $structure->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color:orange'>⚠ Таблица vacancy_requests не существует</p>";
    
    echo "<h3>Попытка создать таблицу:</h3>";
    $sql = "CREATE TABLE IF NOT EXISTS `vacancy_requests` (
        `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name`       VARCHAR(100) NOT NULL,
        `phone`      VARCHAR(30)  NOT NULL,
        `vacancy`    VARCHAR(150) DEFAULT NULL,
        `message`    TEXT         DEFAULT NULL,
        `status`     ENUM('new','viewed','invited','rejected') NOT NULL DEFAULT 'new',
        `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($db->query($sql)) {
        echo "<p style='color:green'>✅ Таблица успешно создана</p>";
    } else {
        echo "<p style='color:red'>❌ Ошибка создания таблицы: " . $db->error . "</p>";
    }
}

echo "<h2>3. Данные в таблице</h2>";
$result = $db->query("SELECT COUNT(*) as count FROM vacancy_requests");
if ($result) {
    $row = $result->fetch_assoc();
    $count = $row['count'];
    echo "<p>Записей в таблице: $count</p>";
    
    if ($count > 0) {
        $data = $db->query("SELECT * FROM vacancy_requests ORDER BY created_at DESC LIMIT 5");
        echo "<h3>Последние 5 записей:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Вакансия</th><th>Статус</th><th>Дата</th></tr>";
        while ($row = $data->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
            echo "<td>" . htmlspecialchars($row['vacancy'] ?? '') . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color:red'>❌ Ошибка запроса данных: " . $db->error . "</p>";
}

echo "<h2>4. Тест вставки данных</h2>";
echo "<form method='POST' action=''>";
echo "<input type='hidden' name='test_insert' value='1'>";
echo "<button type='submit'>Протестировать вставку данных</button>";
echo "</form>";

if (isset($_POST['test_insert'])) {
    $test_name = "Тестовый пользователь " . date('H:i:s');
    $test_phone = "+7999000" . rand(1000, 9999);
    $test_vacancy = "Тестовая вакансия";
    
    $stmt = $db->prepare("INSERT INTO vacancy_requests (name, phone, vacancy) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param('sss', $test_name, $test_phone, $test_vacancy);
        if ($stmt->execute()) {
            echo "<p style='color:green'>✅ Тестовая запись успешно добавлена (ID: " . $stmt->insert_id . ")</p>";
        } else {
            echo "<p style='color:red'>❌ Ошибка вставки: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red'>❌ Ошибка подготовки запроса: " . $db->error . "</p>";
    }
}

echo "<h2>5. Проверка прав пользователя</h2>";
$result = $db->query("SELECT CURRENT_USER() as user, DATABASE() as db");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Пользователь: " . $row['user'] . "</p>";
    echo "<p>База данных: " . $row['db'] . "</p>";
}

echo "<hr>";
echo "<h2>Инструкция по исправлению</h2>";
echo "<p>Если есть проблемы:</p>";
echo "<ol>";
echo "<li>Убедитесь, что база данных 'gadgets-third' существует</li>";
echo "<li>Убедитесь, что пользователь 'root' имеет права на создание таблиц</li>";
echo "<li>Проверьте, нет ли ошибок в SQL синтаксисе</li>";
echo "<li>Проверьте кодировку (должна быть utf8mb4)</li>";
echo "</ol>";

$db->close();
?>