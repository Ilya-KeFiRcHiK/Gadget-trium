<?php
require_once('connect.php');

$pId = isset($_GET['id'])?(int)$_GET['id']:0;

$sql = "SELECT 
    p.product_id,
    p.product_name,
    c.category_name,
    p.price,
    p.description,
    p.images
FROM products p
LEFT JOIN Categories c ON p.category_id = c.category_id
WHERE p.product_id = ?";

$s = $conn->prepare($sql);
$s->bind_param("i", $pId);
$s->execute();
$result = $s->get_result();
$product = $result->fetch_assoc();

$sql_review = "
SELECT review_id, product_id, review, reviewer_name, rating 
FROM product_review 
WHERE product_id = ?
ORDER BY review_id DESC";

$sr = $conn->prepare($sql_review);
$sr->bind_param("i", $pId);
$sr->execute();
$rw = $sr->get_result();
$review = $rw->fetch_all(MYSQLI_ASSOC);

$sql_char = "
SELECT c.*, p.product_name
FROM characteristic c
LEFT JOIN products p ON p.product_id = c.product_id
WHERE c.product_id = ?";

$c = $conn->prepare($sql_char);
$c->bind_param("i", $pId);
$c->execute();
$sch = $c->get_result();
$characteristic = $sch->fetch_all(MYSQLI_ASSOC);

// Обработка отправки отзыва
$review_submitted = false;
$review_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $reviewer_name = trim($_POST['reviewer_name'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');
    
    if (empty($reviewer_name)) {
        $review_error = 'Пожалуйста, введите ваше имя';
    } elseif (empty($review_text)) {
        $review_error = 'Пожалуйста, введите текст отзыва';
    } elseif ($rating < 1 || $rating > 5) {
        $review_error = 'Пожалуйста, выберите оценку';
    } else {
        $insert_sql = "INSERT INTO product_review (product_id, reviewer_name, rating, review) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isis", $pId, $reviewer_name, $rating, $review_text);
        
        if ($insert_stmt->execute()) {
            $review_submitted = true;
            // Обновляем список отзывов
            $sr->execute();
            $rw = $sr->get_result();
            $review = $rw->fetch_all(MYSQLI_ASSOC);
        } else {
            $review_error = 'Ошибка при сохранении отзыва: ' . $conn->error;
        }
        $insert_stmt->close();
    }
}

// Функция для отображения звезд рейтинга
function renderStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $stars .= '<span class="star filled">★</span>';
        } else {
            $stars .= '<span class="star empty">☆</span>';
        }
    }
    return $stars;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ГаджетТриум - <?= htmlspecialchars($product['product_name'] ?? 'Товар') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        
        .product-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        
        /* Карточка товара */
        .product-detail-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        
        .product-detail-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
        }
        
        .product-image-section {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-image-section img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
        }
        
        .product-info-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .product-category {
            color: #dc3545;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .product-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        
        .product-price {
            font-size: 36px;
            font-weight: 800;
            color: #dc3545;
            margin: 10px 0;
        }
        
        .product-description {
            color: #666;
            line-height: 1.6;
            font-size: 16px;
            margin: 10px 0;
        }
        
        .product-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn-buy {
            flex: 1;
            background: #dc3545;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-buy:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }
        
        /* Характеристики */
        .specs-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #dc3545;
        }
        
        .specs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 16px;
        }
        
        .spec-item {
            background: #f8f9fa;
            padding: 16px 20px;
            border-radius: 12px;
            border-left: 3px solid #dc3545;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 15px;
        }
        
        .spec-item:hover {
            transform: translateX(5px);
            background: #e9ecef;
        }
        
        .spec-name {
            font-weight: 700;
            color: #333;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 120px;
        }
        
        .spec-value {
            color: #666;
            font-size: 15px;
            text-align: right;
            flex: 1;
        }
        
        .spec-value-full {
            color: #333;
            font-size: 15px;
            width: 100%;
            text-align: center;
        }
        
        /* Отзывы - улучшенный дизайн */
        .reviews-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .reviews-stats {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f8f9fa;
            padding: 10px 20px;
            border-radius: 12px;
        }
        
        .average-rating {
            font-size: 28px;
            font-weight: 700;
            color: #dc3545;
        }
        
        .average-stars {
            font-size: 20px;
        }
        
        .total-reviews {
            color: #666;
            font-size: 14px;
        }
        
        .btn-review {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-review:hover {
            background: #c82333;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(220,53,69,0.3);
        }
        
        .review-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .review-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .reviewer-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }
        
        .reviewer-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        .review-rating {
            display: flex;
            gap: 4px;
        }
        
        .star {
            font-size: 18px;
        }
        
        .star.filled {
            color: #ffc107;
        }
        
        .star.empty {
            color: #ddd;
        }
        
        .review-date {
            color: #999;
            font-size: 12px;
        }
        
        .review-text {
            color: #555;
            line-height: 1.6;
            font-size: 15px;
            margin: 15px 0 0 0;
            padding-left: 57px;
        }
        
        .no-reviews {
            text-align: center;
            padding: 60px 40px;
            background: #f8f9fa;
            border-radius: 16px;
            color: #999;
        }
        
        .no-reviews-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        /* Хлебные крошки */
        .breadcrumb-custom {
            max-width: 1400px;
            margin: 20px auto 0;
            padding: 0 30px;
        }
        
        /* Адаптивность */
        @media (max-width: 640px) {
            .product-detail-content {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }
            
            .product-title {
                font-size: 24px;
            }
            
            .product-price {
                font-size: 28px;
            }
            
            .specs-section,
            .reviews-section {
                padding: 20px;
            }
            
            .specs-grid {
                grid-template-columns: 1fr;
            }
            
            .spec-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .spec-name {
                min-width: auto;
            }
            
            .spec-value {
                text-align: left;
            }
            
            .reviews-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .review-text {
                padding-left: 0;
            }
            
            .reviewer-info {
                flex: 1;
            }
        }
        
        /* Стили для форм */
        .feedback-form-container11,
        .review-form-container {
            border: none;
            border-radius: 16px;
            padding: 0;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 500px;
            width: 90%;
            background: white;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .form-button {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            z-index: 10;
        }
        
        .form-img {
            width: 24px;
            height: 24px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        .form-img:hover {
            opacity: 1;
        }
        
        .feedback-form-header,
        .review-form-header {
            padding: 20px;
            background: #dc3545;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border-radius: 16px 16px 0 0;
        }
        
        .feedback-form,
        .review-form {
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .feedback-form label,
        .review-form label {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .feedback-form input,
        .review-form input,
        .review-form select,
        .review-form textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .feedback-form input:focus,
        .review-form input:focus,
        .review-form select:focus,
        .review-form textarea:focus {
            outline: none;
            border-color: #dc3545;
        }
        
        .review-form textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .review-form select {
            cursor: pointer;
        }
        
        .hint {
            font-size: 12px;
            margin-top: 5px;
        }
        
        #submit-btn,
        #submit-review-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        #submit-btn:hover,
        #submit-review-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        
        /* Рейтинг в форме */
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 8px;
        }
        
        .rating-input input {
            display: none;
        }
        
        .rating-input label {
            font-size: 28px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0;
            margin: 0;
        }
        
        .rating-input label:hover,
        .rating-input label:hover ~ label,
        .rating-input input:checked ~ label {
            color: #ffc107;
        }
        
        .rating-text {
            margin-left: 15px;
            font-size: 14px;
            color: #666;
            font-weight: normal;
        }
        
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .scroll-to-top.show {
            display: flex;
        }
        
        .scroll-to-top:hover {
            background: #c82333;
            transform: translateY(-3px);
        }
        
        .footer__container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .footer__logo {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer__logo img {
            height: 40px;
        }
        
        .footer__links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer__title {
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .footer__list {
            list-style: none;
            padding: 0;
        }
        
        .footer__link {
            color: #999;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer__link:hover {
            color: #dc3545;
        }
        
        .footer__copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #555;
            color: #999;
            font-size: 14px;
        }
        
        /* Анимация для успешного сообщения */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-message {
            animation: slideDown 0.5s ease;
        }

        .description-section {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.product-description-full {
    color: #444;
    line-height: 1.8;
    font-size: 16px;
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <div class="navbar-logo-container">
            <img src="assets/images/behoof_logo.png" alt="">
            <h1>ГаджетТриум</h1>
            <p>Лучшие цены в интернет-магазинах</p>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="catalog-dropdown">
                <button class="catalog-dropdown__toggle" type="button">
                    Каталог товаров
                    <svg class="catalog-dropdown__icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </button>
                <div class="catalog-dropdown__menu" id="catalog-dropdown-menu">
                    <div class="catalog-dropdown__categories">
                        <ul class="catalog-dropdown__list"></ul>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Поиск" aria-label="Поиск">
                    <button class="button-search"><img src="assets/images/search.svg" alt=""></button>
                </form>
            </div>
            <svg onclick="document.getElementById('formModal').showModal()" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
            </svg>
            <svg onclick="document.getElementById('formModal-2').showModal()" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16">
                <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5"/>
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart-check-fill" viewBox="0 0 16 16">
                <a href="cart.html"><path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-1.646-7.646-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708.708"/></a>
            </svg>
        </div>
    </div>
</nav>

<nav class="top-nav container">
    <ul class="top-nav-ul-catalog">
        <li class="top-nav-li"><a class="top-nav-link" href="#">Xiaomi</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="#">Samsung</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="#">Apple</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="#">Honor</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="#">Huawei</a></li>
    </ul>
</nav>

<div class="breadcrumb-custom">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Каталог</a></li>
            <li class="breadcrumb-item"><a href="#"><?= htmlspecialchars($product['category_name'] ?? 'Смартфоны') ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['product_name'] ?? 'Товар') ?></li>
        </ol>
    </nav>
</div>

<div class="product-container">
    <?php if ($product): ?>
        <!-- Карточка товара -->
        <div class="product-detail-card">
            <div class="product-detail-content">
                <div class="product-image-section">
                    <img src="<?= htmlspecialchars($product['images'] ?? 'assets/images/placeholder.png') ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
                </div>
                <div class="product-info-section">
                    <div class="product-category"><?= htmlspecialchars($product['category_name'] ?? 'Товар') ?></div>
                    <h1 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h1>
                    <div class="product-price"><?= number_format($product['price'], 0, ',', ' ') ?> ₽</div>
                    <div class="product-actions">
                        <button class="btn-buy">Добавить в корзину</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Описание товара -->
        <?php if (!empty($product['description'])): ?>
        <div class="description-section">
            <div class="product-description-full"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
        </div>
        <?php endif; ?>

        <!-- Характеристики -->
        <?php if (!empty($characteristic)): ?>
        <div class="specs-section">
            <h2 class="section-title">Характеристики</h2>
            <div class="specs-grid">
                <?php 
                foreach($characteristic as $ce) {
                    if (!empty($ce['characteristic'])) {
                        $specs_array = array_map('trim', explode(',', $ce['characteristic']));
                        foreach($specs_array as $spec) {
                            if (!empty($spec)) {
                                if (strpos($spec, ':') !== false) {
                                    list($spec_name, $spec_value) = array_map('trim', explode(':', $spec, 2));
                                    echo '<div class="spec-item">';
                                    echo '<div class="spec-name">' . htmlspecialchars($spec_name) . '</div>';
                                    echo '<div class="spec-value">' . htmlspecialchars($spec_value) . '</div>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="spec-item">';
                                    echo '<div class="spec-value-full">' . htmlspecialchars($spec) . '</div>';
                                    echo '</div>';
                                }
                            }
                        }
                    }
                }
                ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Отзывы -->
        <div class="reviews-section">
            <div class="reviews-header">
                <div>
                    <h2 class="section-title" style="margin-bottom: 0;">Отзывы покупателей</h2>
                    <?php 
                    // Вычисляем средний рейтинг
                    $total_rating = 0;
                    $rating_count = count($review);
                    foreach ($review as $re) {
                        $total_rating += $re['rating'];
                    }
                    $average_rating = $rating_count > 0 ? round($total_rating / $rating_count, 1) : 0;
                    ?>
                    <?php if ($rating_count > 0): ?>
                    <div class="reviews-stats">
                        <div class="average-rating"><?= $average_rating ?></div>
                        <div class="average-stars"><?= renderStars(round($average_rating)) ?></div>
                        <div class="total-reviews"><?= $rating_count ?> <?= getNumEnding($rating_count, ['отзыв', 'отзыва', 'отзывов']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                <button class="btn-review" onclick="document.getElementById('reviewFormContainer').showModal()">✍️ Оставить отзыв</button>
            </div>
            
            <?php if (!empty($review)): ?>
                <?php foreach($review as $re): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    <?= strtoupper(mb_substr($re['reviewer_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="reviewer-name"><?= htmlspecialchars($re['reviewer_name']) ?></div>
                                    <div class="review-rating">
                                        <?= renderStars($re['rating']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="review-text"><?= nl2br(htmlspecialchars($re['review'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-reviews">
                    <div class="no-reviews-icon">📝</div>
                    <p>Пока нет отзывов. Будьте первым, кто оценит этот товар!</p>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning" style="margin: 50px auto; max-width: 600px; text-align: center;">
            <h3>Товар не найден</h3>
            <p>Возможно, товар был удален или указан неверный ID.</p>
            <a href="index.html" class="btn btn-danger">Вернуться в каталог</a>
        </div>
    <?php endif; ?>
</div>

<!-- Форма обратной связи -->
<dialog class="feedback-form-container11" id="feedbackFormContainer11">
    <button class="form-button" onclick="this.closest('.feedback-form-container11').close()">
        <img class="form-img" src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <div class="feedback-form-header">Оставьте свои данные и наш менеджер свяжется с вами</div>
    <form action="" method="POST" id="feedback-form" class="feedback-form" autocomplete="off" novalidate>
        <label>
            Имя:
            <input type="text" class="name" name="name" id="name" 
                   placeholder="Только буквы, от 1 до 12 символов" 
                   pattern="[A-Za-zА-Яа-яЁё\s]{1,12}" 
                   title="Только буквы (рус/англ), от 1 до 12 символов" required>
            <div class="hint" id="name-hint"></div>
        </label>
        <label>
            Телефон:
            <input type="tel" class="telefon-name" name="phone" id="phone" 
                   placeholder="+7 (___) ___-__-__" 
                   pattern="\+7\s?[\(]{0,1}\d{3}[\)]{0,1}\s?\d{3}[-]{0,1}\d{2}[-]{0,1}\d{2}" 
                   title="Формат: +7 (XXX) XXX-XX-XX" required>
            <div class="hint" id="phone-hint"></div>
        </label>
        <button id="submit-btn" type="submit">Отправить</button>
    </form>
</dialog>

<!-- ФОРМА ДЛЯ ОТЗЫВА С РЕЙТИНГОМ -->
<dialog class="review-form-container" id="reviewFormContainer">
    <button class="form-button" onclick="this.closest('.review-form-container').close()">
        <img class="form-img" src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <div class="review-form-header">📝 Оставить отзыв о товаре</div>
    
    <?php if ($review_submitted): ?>
        <div class="success-message" style="padding: 20px; background: #d4edda; color: #155724; margin: 15px; border-radius: 8px;">
            ✅ Спасибо за ваш отзыв!
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('reviewFormContainer').close();
            }, 2000);
        </script>
    <?php endif; ?>
    
    <?php if ($review_error): ?>
        <div style="padding: 20px; background: #f8d7da; color: #721c24; margin: 15px; border-radius: 8px;">
            ❌ <?= htmlspecialchars($review_error) ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="POST" class="review-form" id="review-form">
        <label>
            Ваше имя:
            <input type="text" name="reviewer_name" required 
                   placeholder="Введите ваше имя"
                   pattern="[A-Za-zА-Яа-яЁё\s]{1,50}"
                   title="Только буквы, от 1 до 50 символов"
                   value="<?= htmlspecialchars($_POST['reviewer_name'] ?? '') ?>">
        </label>
        
        <label>
            Оценка:
            <div class="rating-input">
                <input type="radio" name="rating" value="5" id="star5" <?= (isset($_POST['rating']) && $_POST['rating'] == 5) ? 'checked' : '' ?> required>
                <label for="star5">★</label>
                <input type="radio" name="rating" value="4" id="star4" <?= (isset($_POST['rating']) && $_POST['rating'] == 4) ? 'checked' : '' ?>>
                <label for="star4">★</label>
                <input type="radio" name="rating" value="3" id="star3" <?= (isset($_POST['rating']) && $_POST['rating'] == 3) ? 'checked' : '' ?>>
                <label for="star3">★</label>
                <input type="radio" name="rating" value="2" id="star2" <?= (isset($_POST['rating']) && $_POST['rating'] == 2) ? 'checked' : '' ?>>
                <label for="star2">★</label>
                <input type="radio" name="rating" value="1" id="star1" <?= (isset($_POST['rating']) && $_POST['rating'] == 1) ? 'checked' : '' ?>>
                <label for="star1">★</label>
                <span class="rating-text" id="ratingText">
                    <?php 
                    $rating_names = ['', 'Ужасно', 'Плохо', 'Нормально', 'Хорошо', 'Отлично'];
                    $current_rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
                    echo $current_rating > 0 ? $rating_names[$current_rating] : 'Выберите оценку';
                    ?>
                </span>
            </div>
        </label>
        
        <label>
            Текст отзыва:
            <textarea name="review_text" required placeholder="Поделитесь своим мнением о товаре..." rows="5"><?= htmlspecialchars($_POST['review_text'] ?? '') ?></textarea>
        </label>
        
        <button type="submit" name="submit_review" id="submit-review-btn">📤 Отправить отзыв</button>
    </form>
</dialog>

<footer class="footer">
   <button class="scroll-to-top" id="scrollUp" aria-label="Прокрутить наверх">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/>
    </svg>
    <div class="scroll-progress"></div>
</button>
  <div class="footer__container">
    <div class="footer__logo">
      <img src="assets/images/behoof_logo.png"> ГаджетТриум
    </div>
    
    <nav class="footer__links">
      <div class="footer__column">
        <h3 class="footer__title">Пользователю</h3>
        <ul class="footer__list">
          <li><a href="#" class="footer__link">Магазины</a></li>
          <li><a href="#" class="footer__link">Кредит и рассрочка</a></li>
          <li><a href="#" class="footer__link">Акции</a></li>
          <li><a href="#" class="footer__link">Условия оплаты и доставки</a></li>
          <li><a href="#" class="footer__link">Гарантия и возрат</a></li>
          <li><a href="#" class="footer__link">Правовая информация</a></li>
        </ul>
      </div>
      
      <div class="footer__column">
        <h3 class="footer__title">Популярные категории</h3>
        <ul class="footer__list">
          <li><a href="#" class="footer__link">Умные часы</a></li>
          <li><a href="#" class="footer__link">Смартфоны</a></li>
          <li><a href="#" class="footer__link">Ноутбуки</a></li>
          <li><a href="#" class="footer__link">Аксессуары</a></li>
        </ul>
      </div>
      
      <div class="footer__column">
        <h3 class="footer__title">Команда ГаджетТриум</h3>
        <ul class="footer__list">
          <li><a href="#" class="footer__link">О компании</a></li>
          <li><a href="#" class="footer__link">Вакансии</a></li>
        </ul>
      </div>

      <div class="footer__column">
        <h3 class="footer__title">Контакты</h3>
        <ul class="footer__list">
          <li><a href="#" class="footer__link">+79632937333</a></li>
          <li><a href="#" class="footer__link">ilakabirov78@mail.ru</a></li>
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telegram" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.287 5.906c-.778.324-2.334.994-4.666 2.01-.378.15-.577.298-.595.442-.03.243.275.339.69.47l.175.055c.408.133.958.288 1.243.294.26.006.549-.1.868-.32 2.179-1.471 3.304-2.214 3.374-2.23.05-.012.12-.026.166.016.047.041.042.12.037.141-.03.129-1.227 1.241-1.846 1.817-.193.18-.33.307-.358.336a8.154 8.154 0 0 1-.188.186c-.38.366-.664.64.015 1.088.327.216.589.393.85.571.284.194.568.387.936.629.093.06.183.125.27.187.331.236.63.448.997.414.214-.02.435-.22.547-.82.265-1.417.786-4.486.906-5.751a1.426 1.426 0 0 0-.013-.315.337.337 0 0 0-.114-.217.526.526 0 0 0-.31-.093c-.3.005-.763.166-2.984 1.09z"/>
</svg>
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
  <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
</svg>
        </ul>
      </div>
    </nav>

    <div class="footer__copyright">
      <p class="footer-p">Copyright © 2026 GadgetTrium, Inc. Все права защищены</p>
    </div>
  </div>
</footer>

<dialog class="form-container" id="formModal">
    <button class="form-button" onclick="this.closest('.form-container').close()">
        <img class="form-img" src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <form class="form">
        <span class="title">Форма регистрации</span>
        <input type="text" class="input" placeholder="Введите ваше имя">
        <input type="email" class="input" placeholder="Введите вашу почту">
        <input type="text" class="input" placeholder="Введите ваш номер телефона">
        <input type="password" class="input" placeholder="Введите ваш пароль">
        <span class="sub">Вы уже зарегистрированы? <a href="sign-in.html">Войти</a></span>
        <button>Зарегистрироваться</button>
    </form>
</dialog>

<dialog class="form-container-2" id="formModal-2">
    <button class="form-button" onclick="this.closest('.form-container-2').close()">
        <img class="form-img" src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <form class="form">
        <span class="title">Форма входа</span>
        <input type="email" class="input" placeholder="Введите вашу почту">
        <input type="password" class="input" placeholder="Введите ваш пароль">
        <span class="sub">Нет аккаунта? <a href="registration.html">Зарегистрироваться</a></span>
        <button>Войти</button>
    </form>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Dropdown toggle
    document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
        document.querySelector('.catalog-dropdown')?.classList.toggle('open');
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.catalog-dropdown')) {
            document.querySelector('.catalog-dropdown')?.classList.remove('open');
        }
    });

    // Scroll to top
    const scrollButton = document.getElementById('scrollUp');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 400) {
            scrollButton?.classList.add('show');
        } else {
            scrollButton?.classList.remove('show');
        }
    });

    scrollButton?.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Feedback form
    const feedbackForm = document.getElementById('feedback-form');
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const nameHint = document.getElementById('name-hint');
    const phoneHint = document.getElementById('phone-hint');

    nameInput?.addEventListener('input', function() {
        if (this.validity.valid) {
            nameHint.textContent = '✓ Корректное имя';
            nameHint.style.color = '#2ecc71';
        } else {
            nameHint.textContent = 'Только буквы (рус/англ), от 1 до 12 символов';
            nameHint.style.color = '#e74c3c';
        }
    });

    phoneInput?.addEventListener('input', function() {
        if (this.validity.valid) {
            phoneHint.textContent = '✓ Корректный номер';
            phoneHint.style.color = '#2ecc71';
        } else {
            phoneHint.textContent = 'Формат: +7 (XXX) XXX-XX-XX';
            phoneHint.style.color = '#e74c3c';
        }
    });

    feedbackForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        if (nameInput?.validity.valid && phoneInput?.validity.valid) {
            alert('Форма успешно отправлена!');
            this.reset();
            document.getElementById('feedbackFormContainer11')?.close();
        }
    });

    // Обновление текста рейтинга в форме отзыва
    const ratingLabels = document.querySelectorAll('.rating-input label');
    const ratingText = document.getElementById('ratingText');
    const ratingNames = ['', 'Ужасно', 'Плохо', 'Нормально', 'Хорошо', 'Отлично'];
    
    ratingLabels.forEach(label => {
        label.addEventListener('click', function() {
            const ratingValue = this.previousElementSibling?.value || this.nextElementSibling?.value;
            if (ratingValue) {
                ratingText.textContent = ratingNames[parseInt(ratingValue)] || 'Выберите оценку';
            }
        });
    });
</script>

</body>
</html>

<?php
$conn->close();

// Функция для склонения слов
function getNumEnding($number, $titles) {
    $cases = array(2, 0, 1, 1, 1, 2);
    return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}
?>