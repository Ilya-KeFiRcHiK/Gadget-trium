<?php
// Параметры подключения к базе данных
$host = '127.0.0.1'; // или ваш хост
$user = 'root'; // ваше имя пользователя
$password = ''; // ваш пароль
$database = 'gadgets-third'; // название вашей базы данных

// Создаем подключение
$conn = new mysqli($host, $user, $password, $database);

// Проверяем подключение
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}

// Устанавливаем кодировку
$conn->set_charset("utf8mb4");

// Создаем переменную $db для совместимости (алиас)
$db = $conn;

// Если нужно использовать PDO, раскомментируйте код ниже:
/*
try {
    $db = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $user, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
*/
?>