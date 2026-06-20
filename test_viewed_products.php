<?php
session_start();
require_once('connect.php');

$_SESSION['user_id'] = 1; 
$_SESSION['user_name'] = 'Тестовый пользователь';

echo "<h1>Тест системы просмотренных товаров</h1>";

$result = $conn->query("SHOW TABLES LIKE 'viewed_products'");
if ($result->num_rows > 0) {
    echo "<p style='color:green;'>✅ Таблица viewed_products существует</p>";
    
    $structure = $conn->query("DESCRIBE viewed_products");
    echo "<h3>Структура таблицы:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Поле</th><th>Тип</th><th>Null</th><th>Ключ</th><th>По умолчанию</th><th>Дополнительно</th></tr>";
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
    
    $count = $conn->query("SELECT COUNT(*) as cnt FROM viewed_products")->fetch_assoc()['cnt'];
    echo "<p>Всего записей в таблице: <strong>$count</strong></p>";
    
    $user_id = $_SESSION['user_id'];
    $user_viewed = $conn->query("
        SELECT COUNT(*) as cnt 
        FROM viewed_products 
        WHERE user_id = $user_id
    ")->fetch_assoc()['cnt'];
    
    echo "<p>Записей для пользователя ID $user_id: <strong>$user_viewed</strong></p>";
    
    if ($user_viewed > 0) {
        $products = $conn->query("
            SELECT p.product_name, vp.viewed_at 
            FROM viewed_products vp
            JOIN products p ON vp.product_id = p.product_id
            WHERE vp.user_id = $user_id
            ORDER BY vp.viewed_at DESC
            LIMIT 10
        ");
        
        echo "<h3>Последние 10 просмотренных товаров:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Товар</th><th>Дата просмотра</th></tr>";
        while ($row = $products->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
            echo "<td>" . $row['viewed_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} else {
    echo "<p style='color:red;'>❌ Таблица viewed_products не существует</p>";
    echo "<p>Необходимо выполнить SQL запрос из файла new_tables.sql</p>";
}

if (isset($_GET['test_add'])) {
    $product_id = (int)$_GET['test_add'];
    
    $check_stmt = $conn->prepare("SELECT id FROM viewed_products WHERE user_id = ? AND product_id = ?");
    $check_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows == 0) {

        $insert_stmt = $conn->prepare("INSERT INTO viewed_products (user_id, product_id) VALUES (?, ?)");
        $insert_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
        if ($insert_stmt->execute()) {
            echo "<p style='color:green;'>✅ Товар ID $product_id добавлен в просмотренные</p>";
        } else {
            echo "<p style='color:red;'>❌ Ошибка при добавлении товара</p>";
        }
    } else {

        $update_stmt = $conn->prepare("UPDATE viewed_products SET viewed_at = CURRENT_TIMESTAMP WHERE user_id = ? AND product_id = ?");
        $update_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
        if ($update_stmt->execute()) {
            echo "<p style='color:green;'>✅ Время просмотра товара ID $product_id обновлено</p>";
        } else {
            echo "<p style='color:red;'>❌ Ошибка при обновлении времени просмотра</p>";
        }
    }
}

if (isset($_GET['test_clear'])) {
    $delete_stmt = $conn->prepare("DELETE FROM viewed_products WHERE user_id = ?");
    $delete_stmt->bind_param("i", $_SESSION['user_id']);
    if ($delete_stmt->execute()) {
        echo "<p style='color:green;'>✅ История просмотренных товаров очищена</p>";
    } else {
        echo "<p style='color:red;'>❌ Ошибка при очистке истории</p>";
    }
}

echo "<hr>";
echo "<h3>Тестовые действия:</h3>";
echo "<p><a href='test_viewed_products.php?test_add=1'>Добавить товар ID 1 в просмотренные</a></p>";
echo "<p><a href='test_viewed_products.php?test_add=2'>Добавить товар ID 2 в просмотренные</a></p>";
echo "<p><a href='test_viewed_products.php?test_add=3'>Добавить товар ID 3 в просмотренные</a></p>";
echo "<p><a href='test_viewed_products.php?test_clear=1'>Очистить историю просмотренных товаров</a></p>";
echo "<p><a href='test_viewed_products.php'>Обновить страницу</a></p>";

echo "<hr>";
echo "<h3>Ссылки для проверки:</h3>";
echo "<p><a href='profile.php'>Перейти в профиль (должен быть раздел 'Недавно просмотренные товары')</a></p>";
echo "<p><a href='catalog.php'>Перейти в каталог (клики по товарам должны отслеживаться)</a></p>";
echo "<p><a href='product.php?id=1'>Перейти к товару ID 1 (должен добавиться в просмотренные)</a></p>";
?>