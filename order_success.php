<?php
session_start();
require_once('connect.php');

$order_id = (int)($_GET['id'] ?? 0);
$order = null;
if ($order_id) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ оформлен — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            background:#f5f7fb; 
            display:flex; 
            flex-direction:column; 
            min-height:100vh; 
        }

        .success-wrap { 
            flex:1; 
            display:flex; 
            align-items:center; 
            justify-content:center; 
            padding:60px 20px; 
        }

        .success-card { 
            background:white; 
            border-radius:24px; 
            padding:48px 40px; 
            text-align:center; 
            max-width:480px; 
            width:100%; 
            box-shadow:0 4px 24px rgba(0,0,0,.08); 
        }

        .success-icon { 
            font-size:72px; 
            margin-bottom:20px; 
        }

        .success-card h1 { 
            font-size:26px; 
            font-weight:700; 
            margin-bottom:12px; 
            text-transform:none; 
        }

        .success-card p { 
            color:#666; 
            margin-bottom:8px; 
        }

        .order-num { 
            font-size:18px; 
            font-weight:700; 
            color:#dc3545; 
            margin:16px 0; 
        }

        .btn-home { 
            display:inline-block; 
            margin-top:24px; 
            padding:12px 32px; 
            background:linear-gradient(135deg,#dc3545,#c82333); 
            color:white; 
            border-radius:14px; 
            text-decoration:none; 
            font-weight:700; 
            transition:opacity .2s; 
        }

        .btn-home:hover { 
            opacity:.9; 
            color:white; 
        }

        .btn-orders { 
            display:inline-block; 
            margin-top:12px; 
            padding:12px 32px; 
            background:#f1f3f5; 
            olor:#333; 
            border-radius:14px; 
            text-decoration:none; 
            font-weight:600; 
        }

        .btn-orders:hover { 
            background:#e2e8f0; 
            color:#333; 
        }

    </style>
</head>
<body>
<div class="success-wrap">
    <div class="success-card">
        <h1>Заказ оформлен!</h1>
        <?php if ($order): ?>
            <div class="order-num">Заказ №<?= $order['id'] ?></div>
            <p>Сумма: <strong><?= number_format($order['total_price'], 0, ',', ' ') ?> ₽</strong></p>
            <p>Доставка: <?= htmlspecialchars($order['delivery_address']) ?></p>
        <?php endif; ?>
        <p style="margin-top:16px;">Менеджер свяжется с вами для подтверждения.</p>
        <div>
            <a href="index.php" class="btn-home">На главную</a><br>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php" class="btn-orders">Мои заказы</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
