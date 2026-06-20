<?php

$host = '127.0.0.1'; 
$user = 'root';
$password = ''; 
$database = 'gadgets-third'; 

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}


$conn->set_charset("utf8mb4");

$db = $conn;

?>