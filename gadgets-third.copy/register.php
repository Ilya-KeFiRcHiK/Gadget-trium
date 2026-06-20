<?php
require_once('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $surname = $_POST['surname'];
    $phone = $_POST['phone'];
    $login = $_POST['login'];
    $password = $_POST['password'];
    
    // Добавляем пользователя
    $stmt = $conn->prepare("INSERT INTO users (surname, phone, login, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$surname, $phone, $login, $password]);
    
    echo "Регистрация успешна!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="surname" required>
        <input type="text" name="phone" required>
        <input type="text" name="login" required>
        <input type="text" name="password" required>
       <button type="submit">Зарегистрироваться</button> 
    </form>
</body>
</html>