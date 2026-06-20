<?php
session_start();
require_once('connect.php');

if (isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    if ($product_id > 0) {

        $check_stmt = $conn->prepare("SELECT id FROM viewed_products WHERE user_id = ? AND product_id = ?");
        $check_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows == 0) {

            $insert_stmt = $conn->prepare("INSERT INTO viewed_products (user_id, product_id) VALUES (?, ?)");
            $insert_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
            $insert_stmt->execute();
        } else {

            $update_stmt = $conn->prepare("UPDATE viewed_products SET viewed_at = CURRENT_TIMESTAMP WHERE user_id = ? AND product_id = ?");
            $update_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
            $update_stmt->execute();
        }
    }
}

$stmt_cat = $conn->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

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
SELECT review_id, product_id, user_id, review, reviewer_name, rating 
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

$review_submitted = false;
$review_error = '';
$has_reviewed = false;
$user_can_review = false;

$user_id = $_SESSION['user_id'] ?? 0;
$user_name = $_SESSION['user_name'] ?? '';


if ($pId > 0 && $user_id > 0) {
    $check_review_sql = "SELECT review_id FROM product_review WHERE product_id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_review_sql);
    $check_stmt->bind_param("ii", $pId, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $has_reviewed = true;
    } else {
        $user_can_review = true;
    }
    $check_stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {

    if ($user_id == 0) {
        $review_error = 'Для оставления отзыва необходимо войти в аккаунт';
    } 

    elseif ($has_reviewed) {
        $review_error = 'Вы уже оставляли отзыв на этот товар';
    } else {
        $reviewer_name = trim($_POST['reviewer_name'] ?? '');
        $rating = (int)($_POST['rating'] ?? 0);
        $review_text = trim($_POST['review_text'] ?? '');
        
        if ($user_id > 0 && empty($reviewer_name)) {
            $reviewer_name = $user_name;
        }
        
        if (empty($reviewer_name)) {
            $review_error = 'Пожалуйста, введите ваше имя';
        } elseif (empty($review_text)) {
            $review_error = 'Пожалуйста, введите текст отзыва';
        } elseif ($rating < 1 || $rating > 5) {
            $review_error = 'Пожалуйста, выберите оценку';
        } else {

            if ($user_id > 0) {
                $insert_sql = "INSERT INTO product_review (product_id, user_id, reviewer_name, rating, review) VALUES (?, ?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                $insert_stmt->bind_param("iisis", $pId, $user_id, $reviewer_name, $rating, $review_text);
            } else {
                $insert_sql = "INSERT INTO product_review (product_id, reviewer_name, rating, review) VALUES (?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                $insert_stmt->bind_param("isis", $pId, $reviewer_name, $rating, $review_text);
            }
            
            if ($insert_stmt->execute()) {
                $review_submitted = true;
                $has_reviewed = true;
                $user_can_review = false;

                $sr->execute();
                $rw = $sr->get_result();
                $review = $rw->fetch_all(MYSQLI_ASSOC);
            } else {
                $review_error = 'Ошибка при сохранении отзыва: ' . $conn->error;
            }
            $insert_stmt->close();
        }
    }
}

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>

        .product-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px;
        }
        
        .product-detail-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .product-detail-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 20px;
        }
        
        .product-image-section {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-image-section img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: contain;
        }
        
        .product-info-section {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .product-category {
            color: #dc3545;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .product-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        
        .product-price {
            font-size: 28px;
            font-weight: 800;
            color: #dc3545;
            margin: 5px 0;
        }
        
        .product-description {
            color: #666;
            line-height: 1.6;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .product-actions {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            flex-direction: column;
        }
        
        .btn-buy {
            flex: 1;
            background: #dc3545;
            color: white;
            border: none;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-buy:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }
        
        .specs-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: #dc3545;
        }
        
        .specs-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .spec-item {
            background: #f8f9fa;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .spec-item:hover {
            transform: translateX(5px);
            background: #e9ecef;
        }
        
        .spec-name {
            font-weight: 700;
            color: #333;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .spec-value {
            color: #666;
            font-size: 14px;
        }
        
        .spec-value-full {
            color: #333;
            font-size: 14px;
            width: 100%;
            text-align: left;
        }
        
        .reviews-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .reviews-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .reviews-stats {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8f9fa;
            padding: 8px 16px;
            border-radius: 12px;
            flex-wrap: wrap;
        }
        
        .average-rating {
            font-size: 24px;
            font-weight: 700;
            color: #dc3545;
        }
        
        .average-stars {
            font-size: 16px;
        }
        
        .total-reviews {
            color: #666;
            font-size: 12px;
        }
        
        .btn-review {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-review:hover {
            background: #c82333;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(220,53,69,0.3);
        }
        
        .review-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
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
            flex-direction: column;
            gap: 12px;
            margin-bottom: 15px;
        }
        
        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .reviewer-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }
        
        .reviewer-name {
            font-size: 16px;
            font-weight: 700;
            color: #333;
        }
        
        .review-rating {
            display: flex;
            gap: 3px;
        }
        
        .star {
            font-size: 16px;
        }
        
        .star.filled {
            color: #ffc107;
        }
        
        .star.empty {
            color: #ddd;
        }
        
        .review-date {
            color: #999;
            font-size: 11px;
        }
        
        .review-text {
            color: #555;
            line-height: 1.6;
            font-size: 14px;
            margin: 12px 0 0 0;
            padding-left: 52px;
        }
        
        .no-reviews {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 16px;
            color: #999;
        }
        
        .no-reviews-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }
        
        .breadcrumb-custom {
            max-width: 1400px;
            margin: 20px auto 0;
            padding: 0 15px;
        }
        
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
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .feedback-form label,
        .review-form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }
        
        .feedback-form input,
        .review-form input,
        .review-form select,
        .review-form textarea {
            padding: 10px;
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
        
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .rating-input input {
            display: none;
        }
        
        .rating-input label {
            font-size: 24px;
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
            margin-left: 0;
            font-size: 14px;
            color: #666;
            font-weight: normal;
            width: 100%;
        }
        
        .footer__logo {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer__logo img {
            height: 35px;
        }
        
        .footer__list {
            list-style: none;
            padding: 0;
        }
        
        .footer__link:hover {
            color: #dc3545;
        }
        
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
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .product-description-full {
            color: #444;
            line-height: 1.7;
            font-size: 14px;
        }

        @media (min-width: 641px) {
            .product-container {
                padding: 20px;
            }
            
            .product-detail-content {
                gap: 30px;
                padding: 30px;
            }
            
            .product-image-section img {
                max-height: 350px;
            }
            
            .product-title {
                font-size: 28px;
            }
            
            .product-price {
                font-size: 32px;
            }
            
            .product-actions {
                flex-direction: row;
            }
            
            .specs-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
            
            .spec-item {
                flex-direction: row;
                gap: 15px;
                align-items: baseline;
            }
            
            .spec-name {
                font-size: 14px;
                min-width: 120px;
            }
            
            .spec-value {
                text-align: right;
                flex: 1;
            }
            
            .spec-value-full {
                text-align: center;
            }
            
            .reviews-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
            
            .btn-review {
                width: auto;
            }
            
            .review-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
            
            .review-text {
                font-size: 15px;
                padding-left: 57px;
            }
            
            .rating-text {
                width: auto;
                margin-top: 0;
            }
        }

        @media (min-width: 769px) and (max-width: 1199px) {
            .product-container {
                padding: 25px;
            }
            
            .product-detail-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
                padding: 35px;
            }
            
            .product-image-section img {
                max-height: 400px;
            }
            
            .product-title {
                font-size: 30px;
            }
            
            .product-price {
                font-size: 34px;
            }
            
            .specs-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
            
            .specs-section {
                padding: 35px;
            }
            
            .reviews-section {
                padding: 35px;
            }
            
            .review-text {
                font-size: 15px;
            }
        }

        @media (min-width: 1200px) {
            .product-container {
                padding: 30px;
            }
            
            .product-detail-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                padding: 40px;
            }
            
            .product-image-section img {
                max-height: 400px;
            }
            
            .product-image-section {
                padding: 30px;
            }
            
            .product-title {
                font-size: 32px;
            }
            
            .product-price {
                font-size: 36px;
            }
            
            .product-description {
                font-size: 16px;
            }
            
            .product-actions {
                flex-direction: row;
            }
            
            .specs-section {
                padding: 40px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .specs-grid {
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 16px;
            }
            
            .spec-name {
                font-size: 14px;
                min-width: 120px;
            }
            
            .spec-value {
                font-size: 15px;
            }
            
            .reviews-section {
                padding: 40px;
            }
            
            .review-card {
                padding: 25px;
            }
            
            .reviewer-name {
                font-size: 18px;
            }
            
            .review-text {
                font-size: 15px;
            }
            
            .btn-review {
                width: auto;
            }
            
            .rating-text {
                width: auto;
            }
            
            .description-section {
                padding: 30px;
            }
            
            .product-description-full {
                font-size: 16px;
            }
        }

        @media (max-width: 991.98px) {          
            .navbar-expand-lg .navbar-collapse.show {
                flex-direction: column;
            }
            .navbar-expand-lg .navbar-toggler {
                display: block !important;
            }
        }
        
        @media (min-width: 992px) {
            .navbar-expand-lg .navbar-collapse {
                display: flex !important;
                flex-basis: auto !important;
            }
            .navbar-expand-lg .navbar-toggler {
                display: none !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 991.98px) {
            .navbar-expand-lg .navbar-toggler {
                display: block !important;
                position: relative;
                z-index: 1000;
            }
        }
    </style>
</head>
<body>

<header>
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
                    <div class="catalog-dropdown__menu">
                        <div class="catalog-dropdown__categories">
                            <ul class="catalog-dropdown__list">
                                <?php foreach ($categories as $cat): ?>
                                    <li><a href="catalog.php?category=<?= $cat['category_id'] ?>" class="catalog-dropdown__link"><?= htmlspecialchars($cat['category_name']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <form class="d-flex" role="search" action="search.php" method="GET">
                        <input class="form-control me-2" type="search" name="q" placeholder="Поиск" aria-label="Поиск">
                        <button class="button-search" type="submit"><img src="assets/images/search.svg" alt=""></button>
                    </form>
                </div>
                <div class="container-autorization">
                  <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="nav-user-btn">
                        <span class="nav-user-avatar"><?= mb_strtoupper(mb_substr($_SESSION['user_name'], 0, 1)) ?></span>
                        <span class="nav-user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </a>
                <?php else: ?>
                    <div class="nav-autorization">
                     <button class="nav-auth-btn" onclick="document.getElementById('loginModal').showModal()">Войти</button>
                    <button class="nav-auth-btn nav-auth-btn--primary" onclick="document.getElementById('registerModal').showModal()">Регистрация</button>   
                <?php endif; ?>
                <a href="cart_page.php" style="color: #dc3545; margin-left:4px; position:relative;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-cart-check-fill" viewBox="0 0 16 16">
                        <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-1.646-7.646-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708.708"/>
                    </svg>
                    <span id="cartBadge" style="display:none;position:absolute;top:-6px;right:-6px;background:#dc3545;color:white;border-radius:50%;width:18px;height:18px;font-size:11px;font-weight:700;display:none;align-items:center;justify-content:center;"></span>
                </a>  
                </div>
                </div>
            </div>
        </div>
    </nav>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

<nav class="top-nav container">
    <ul class="top-nav-ul-catalog">
        <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
    </ul>
</nav>

<div class="product-container">
    <?php if ($product): ?>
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
                        <button class="btn-buy" id="btnAddToCart"
                            data-id="<?= (int)$product['product_id'] ?>"
                            data-name="<?= htmlspecialchars(addslashes($product['product_name']), ENT_QUOTES) ?>"
                            data-price="<?= (float)$product['price'] ?>">
                            В корзину
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($product['description'])): ?>
        <div class="description-section">
            <div class="product-description-full"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
        </div>
        <?php endif; ?>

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

        <div class="reviews-section">
            <div class="reviews-header">
                <div>
                    <h2 class="section-title" style="margin-bottom: 0;">Отзывы покупателей</h2>
                    <?php 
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
                <?php if ($user_id == 0): ?>
                <button class="btn-review" onclick="document.getElementById('loginModal').showModal()" style="background-color: #28a745;">
                    Войти для отзыва
                </button>
                <?php elseif (!$has_reviewed): ?>
                <button class="btn-review" onclick="document.getElementById('reviewFormContainer').showModal()">Оставить отзыв</button>
                <?php else: ?>
                <div class="btn-review" style="background-color: #6c757d; cursor: not-allowed; opacity: 0.7;">
                    Вы уже оставили отзыв
                </div>
                <?php endif; ?>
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
                    <div class="no-reviews-icon"></div>
                    <p>Пока нет отзывов. Будьте первым, кто оценит этот товар!</p>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning" style="margin: 50px auto; max-width: 600px; text-align: center;">
            <h3>Товар не найден</h3>
            <p>Возможно, товар был удален или указан неверный ID.</p>
            <a href="index.php" class="btn btn-danger">Вернуться в каталог</a>
        </div>
    <?php endif; ?>
</div>

<dialog class="auth-dialog" id="reviewFormContainer">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">✕</button>
        <h2 class="auth-dialog__title">Оставить отзыв о товаре</h2>
        
        <?php if ($review_submitted): ?>
            <div class="success-message" style="padding: 20px; background: #d4edda; color: #155724; margin: 15px 0; border-radius: 8px;">
                ✅ Спасибо за ваш отзыв!
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('reviewFormContainer').close();
                }, 2000);
            </script>
        <?php endif; ?>
        
        <?php if ($review_error): ?>
            <div style="padding: 20px; background: #f8d7da; color: #721c24; margin: 15px 0; border-radius: 8px;">
                ❌ <?= htmlspecialchars($review_error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($user_id == 0): ?>
            <div style="padding: 20px; background: #d1ecf1; color: #0c5460; margin: 15px 0; border-radius: 8px; text-align: center;">
                🔒 Для оставления отзыва необходимо <a href="#" onclick="switchToLogin()" style="color: #0c5460; text-decoration: underline; font-weight: bold;">войти в аккаунт</a>
            </div>
        <?php elseif ($has_reviewed): ?>
            <div style="padding: 20px; background: #fff3cd; color: #856404; margin: 15px 0; border-radius: 8px; text-align: center;">
                ⚠️ Вы уже оставляли отзыв на этот товар
            </div>
        <?php endif; ?>
        
        <form action="" method="POST" class="auth-dialog__form" id="review-form" <?= ($user_id == 0 || $has_reviewed) ? 'onsubmit="event.preventDefault(); alert(\'' . ($user_id == 0 ? 'Для оставления отзыва необходимо войти в аккаунт' : 'Вы уже оставляли отзыв на этот товар') . '\'); return false;"' : '' ?>>
            <div class="auth-dialog__field">
                <label>Ваше имя</label>
                <?php if ($user_id > 0): ?>
                <input type="text" name="reviewer_name" <?= $has_reviewed ? 'disabled' : 'required' ?>
                       placeholder="Введите ваше имя"
                       pattern="[A-Za-zА-Яа-яЁё\s]{1,50}"
                       title="Только буквы, от 1 до 50 символов"
                       value="<?= htmlspecialchars(($_POST['reviewer_name'] ?? $user_name) ?: '') ?>"
                       <?= ($user_id == 0 || $has_reviewed) ? 'style="opacity: 0.7; background-color: #f8f9fa;"' : '' ?>>
                <?php else: ?>
                <input type="text" name="reviewer_name" disabled
                       placeholder="Войдите, чтобы оставить отзыв"
                       style="opacity: 0.7; background-color: #f8f9fa; cursor: not-allowed;">
                <?php endif; ?>
            </div>
            
            <div class="auth-dialog__field">
                <label>Оценка</label>
                <div class="rating-input">
                    <?php if ($user_id > 0 && !$has_reviewed): ?>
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
                    <?php else: ?>
                    <div style="display: flex; gap: 5px; opacity: 0.5;">
                        <span style="cursor: not-allowed;">★</span>
                        <span style="cursor: not-allowed;">★</span>
                        <span style="cursor: not-allowed;">★</span>
                        <span style="cursor: not-allowed;">★</span>
                        <span style="cursor: not-allowed;">★</span>
                    </div>
                    <?php endif; ?>
                    <span class="rating-text" id="ratingText" style="display: block; font-size: 13px; color: #666;">
                        <?php 
                        $rating_names = ['', 'Ужасно', 'Плохо', 'Нормально', 'Хорошо', 'Отлично'];
                        $current_rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
                        if ($user_id == 0) {
                            echo 'Войдите, чтобы оценить';
                        } elseif ($has_reviewed) {
                            echo 'Вы уже оценили этот товар';
                        } else {
                            echo $current_rating > 0 ? $rating_names[$current_rating] : 'Выберите оценку';
                        }
                        ?>
                    </span>
                </div>
                <?php if ($user_id > 0 && !$has_reviewed): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ratingInputs = document.querySelectorAll('input[name="rating"]');
                        const ratingText = document.getElementById('ratingText');
                        const ratingNames = ['', 'Ужасно', 'Плохо', 'Нормально', 'Хорошо', 'Отлично'];
                        
                        ratingInputs.forEach(input => {
                            input.addEventListener('change', function() {
                                ratingText.textContent = ratingNames[this.value];
                            });
                        });
                    });
                </script>
                <?php endif; ?>
            </div>
            
            <div class="auth-dialog__field">
                <label>Текст отзыва</label>
                <?php if ($user_id > 0 && !$has_reviewed): ?>
                <textarea name="review_text" required placeholder="Поделитесь своим мнением о товаре..." rows="5" style="width: 100%; padding: 11px 14px; border: 2px solid #e9ecef; border-radius: 12px; font-size: 15px; resize: vertical; min-height: 100px; outline: none; transition: border-color 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor='#dc3545'; this.style.boxShadow='0 0 0 4px rgba(220,53,69,.1)'" onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none'"><?= htmlspecialchars($_POST['review_text'] ?? '') ?></textarea>
                <?php else: ?>
                <textarea disabled placeholder="<?= $user_id == 0 ? 'Войдите, чтобы оставить отзыв' : 'Вы уже оставили отзыв на этот товар' ?>" rows="5" style="width: 100%; padding: 11px 14px; border: 2px solid #e9ecef; border-radius: 12px; font-size: 15px; resize: vertical; min-height: 100px; outline: none; box-sizing: border-box; opacity: 0.7; background-color: #f8f9fa; cursor: not-allowed;"></textarea>
                <?php endif; ?>
            </div>
            
            <?php if ($user_id > 0 && !$has_reviewed): ?>
            <button type="submit" name="submit_review" class="auth-dialog__submit" id="submit-review-btn">Отправить отзыв</button>
            <?php elseif ($user_id == 0): ?>
            <button type="button" class="auth-dialog__submit" id="submit-review-btn" style="background-color: #28a745; cursor: not-allowed; opacity: 0.7;" disabled onclick="document.getElementById('loginModal').showModal()">Войти для отправки отзыва</button>
            <?php else: ?>
            <button type="button" class="auth-dialog__submit" id="submit-review-btn" style="background-color: #6c757d; cursor: not-allowed; opacity: 0.7;" disabled>Вы уже оставили отзыв</button>
            <?php endif; ?>
            
            <div class="cookie-notice" style="margin-top: 15px; font-size: 12px; color: #666; background-color: #f8f9fa; padding: 10px; border-radius: 8px; border-left: 4px solid #dc3545;">
                <strong>Только для авторизованных пользователей:</strong> Отзывы могут оставлять только зарегистрированные пользователи. Каждый пользователь может оставить только один отзыв на каждый товар.
            </div>
        </form>
    </div>
</dialog>

<dialog class="auth-dialog" id="feedbackFormContainer11">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">✕</button>
        <h2 class="auth-dialog__title">Оставьте свои данные и наш менеджер свяжется с вами</h2>
        <form id="feedback-form" class="auth-dialog__form" novalidate>
            <div class="auth-dialog__field"><label>Имя</label><input type="text" class="name" name="name" id="name" placeholder="Только буквы, от 1 до 12 символов" pattern="[A-Za-zА-Яа-яЁё\s]{1,12}" title="Только буквы (рус/англ), от 1 до 12 символов" required></div>
            <div class="auth-dialog__field"><label>Телефон</label><input type="tel" class="telefon-name" name="phone" id="phone" placeholder="+7 (___) ___-__-__" pattern="\+7\s?[\(]{0,1}\d{3}[\)]{0,1}\s?\d{3}[-]{0,1}\d{2}[-]{0,1}\d{2}" title="Формат: +7 (XXX) XXX-XX-XX" required></div>
            <div class="consent-checkbox">
                <input type="checkbox" id="login-pd-consent-help" name="pd_consent" required>
                <label for="login-pd-consent-help">
                    Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным закон от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="#">Согласии на обработку персональных данных</a>
                </label>
            </div>
            <div class="consent-checkbox">
                <input type="checkbox" id="login-privacy-consent-help" name="privacy_consent" required>
                <label for="login-privacy-consent-help">
                    Соглашаюсь с условиями <a href="confidentiality.php">Политики конфиденциальности</a>
                </label>
            </div>
            <button type="submit" class="auth-dialog__submit" id="submit-btn">Отправить заявку</button>
        </form>
    </div>
</dialog>


    <dialog class="auth-dialog" id="registerModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <h2 class="auth-dialog__title">Регистрация</h2>
        <p class="auth-dialog__sub">Уже есть аккаунт? <a href="#" onclick="switchToLogin()">Войти</a></p>
        <form id="registerForm" class="auth-dialog__form" novalidate>
            <div class="auth-dialog__field">
                <label>Имя</label>
                <input type="text" name="name" placeholder="Иван" required>
            </div>
            <div class="auth-dialog__field">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@mail.ru" required>
            </div>
            <div class="auth-dialog__field">
                <label>Телефон <span class="help-optional-text">(необязательно)</span></label>
                <input type="tel" name="phone" placeholder="+7 999 000 00 00">
            </div>
            <div class="auth-dialog__field">
                <label>Пароль</label>
                <input type="password" name="password" placeholder="Минимум 6 символов" required>
            </div>
            <div class="consent-checkbox">
                <input type="checkbox" id="register-pd-consent-help" name="pd_consent" required>
                <label for="register-pd-consent-help">
                    Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным законом от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="soglasie.php">Согласии на обработку персональных данных</a>
                </label>
            </div>
            <div class="consent-checkbox">
                <input type="checkbox" id="register-privacy-consent-help" name="privacy_consent" required>
                <label for="register-privacy-consent-help">
                    Соглашаюсь с условиями <a href="confidentiality.php">Политики конфиденциальности</a>
                </label>
            </div>
            <div class="auth-dialog__error" id="registerError"></div>
            <button type="submit" class="auth-dialog__submit" id="registerBtn">Зарегистрироваться</button>
            <div class="cookie-notice">
                <strong>Использование cookie:</strong> сайт "ГаджетТриум" использует файлы cookie для вашего удобства пользования сайтом, анализы использования наших товаров и услуг.
            </div>
        </form>
    </div>
</dialog>

<dialog class="auth-dialog" id="loginModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">✕</button>
        <h2 class="auth-dialog__title">Вход в аккаунт</h2>
        <p class="auth-dialog__sub">Нет аккаунта? <a href="#" onclick="switchToRegister()">Зарегистрироваться</a></p>
        <form id="loginForm" class="auth-dialog__form" novalidate="">
            <div class="auth-dialog__field">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@mail.ru" required="">
            </div>
            <div class="auth-dialog__field">
                <label>Пароль</label>
                <input type="password" name="password" placeholder="••••••••" required="">
            </div>
            <div class="consent-checkbox">
                <input type="checkbox" id="login-pd-consent-help" name="pd_consent" required>
                <label for="login-pd-consent-help">
                    Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным закон от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="soglasie.php">Согласии на обработку персональных данных</a>
                </label>
            </div>
            <div class="consent-checkbox">
                <input type="checkbox" id="login-privacy-consent-help" name="privacy_consent" required>
                <label for="login-privacy-consent-help">
                    Соглашаюсь с условиями <a href="confidentiality.php">Политики конфиденциальности</a>
                </label>
            </div>
            <div class="auth-dialog__error" id="loginError"></div>
            <button type="submit" class="auth-dialog__submit" id="loginBtn">Войти</button>
            <div class="cookie-notice">
                <strong>Использование cookie:</strong> сайт "ГаджетТриум" использует файлы cookie для вашего удобства пользования сайтом, анализы использования наших товаров и услуг.
            </div>
        </form>
    </div>
</dialog>

<?php include "includes/footer.php"; ?>

<script>

    document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
        const dropdown = this.closest('.catalog-dropdown');
        dropdown.classList.toggle('open');
        this.setAttribute('aria-expanded', dropdown.classList.contains('open'));
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.catalog-dropdown')) {
            document.querySelectorAll('.catalog-dropdown.open').forEach(dropdown => {
                dropdown.classList.remove('open');
                dropdown.querySelector('.catalog-dropdown__toggle')?.setAttribute('aria-expanded', 'false');
            });
        }
    });


    const feedbackForm = document.getElementById('feedback-form');
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const nameHint = document.getElementById('name-hint');
    const phoneHint = document.getElementById('phone-hint');

    nameInput?.addEventListener('input', function() {
        if (this.validity.valid) {
            nameHint.textContent = '✓ Корректное имя';
            nameHint.style.color = '#dc3545';
        } else {
            nameHint.textContent = 'Только буквы (рус/англ), от 1 до 12 символов';
            nameHint.style.color = '#e74c3c';
        }
    });

    phoneInput?.addEventListener('input', function() {
        if (this.validity.valid) {
            phoneHint.textContent = '✓ Корректный номер';
            phoneHint.style.color = '#dc3545';
        } else {
            phoneHint.textContent = 'Формат: +7 (XXX) XXX-XX-XX';
            phoneHint.style.color = '#e74c3c';
        }
    });

    feedbackForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        if (!name || !phone) return;
        
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.textContent = 'Отправка...';
        
        fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    btn.textContent = '✓ Отправлено';
                    btn.style.background = '#dc3545';
                    this.reset();
                    setTimeout(() => { 
                        document.getElementById('feedbackFormContainer11')?.close(); 
                        btn.disabled = false; 
                        btn.textContent = 'Отправить заявку'; 
                        btn.style.background = ''; 
                    }, 1500);
                } else {
                    alert(res.message || 'Ошибка отправки');
                    btn.disabled = false;
                    btn.textContent = 'Отправить заявку';
                }
            })
            .catch(() => {
                alert('Ошибка соединения');
                btn.disabled = false;
                btn.textContent = 'Отправить заявку';
            });
    });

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

<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
<script>

(function() {
    var btn = document.getElementById('btnAddToCart');
    if (!btn) return;

    var badge = document.getElementById('cartBadge');


    fetch('cart.php?action=get')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (badge && d.count > 0) {
                badge.textContent = d.count;
                badge.style.display = 'flex';
            }
        }).catch(function(){});

    btn.addEventListener('click', function() {
        var id    = this.dataset.id;
        var name  = this.dataset.name;
        var price = this.dataset.price;

        btn.disabled = true;
        btn.textContent = '';

        var body = new URLSearchParams({ action: 'add', product_id: id, qty: 1 });

        fetch('cart.php', { method: 'POST', body: body })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    btn.textContent = 'Добавлено!';
                    btn.style.background = '#dc3545';

                    if (badge) {
                        badge.textContent = res.count;
                        badge.style.display = 'flex';
                    }

                    // var toast = document.createElement('div');
                    // toast.textContent = '✓ ' + name + ' добавлен в корзину';
                    // toast.style.cssText = [
                    //     'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);',
                    //     'background:#1a1a1a;color:white;padding:12px 24px;',
                    //     'border-radius:12px;font-size:14px;font-weight:600;',
                    //     'z-index:9999;box-shadow:0 4px 20px rgba(0,0,0,.3);',
                    //     'white-space:nowrap;'
                    // ].join('');
                    // document.body.appendChild(toast);
                    // setTimeout(function() { toast.remove(); }, 2500);

                    setTimeout(function() {
                        btn.disabled = false;
                        btn.textContent = 'Добавить в корзину';
                        btn.style.background = '';
                    }, 2000);
                } else {
                    btn.disabled = false;
                    btn.textContent = 'Добавить в корзину';
                    alert(res.message || 'Ошибка добавления в корзину');
                }
            })
            .catch(function() {
                btn.disabled = false;
                btn.textContent = 'Добавить в корзину';
                alert('Ошибка соединения');
            });
    });
})();

    window.switchToLogin = function() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); };
    window.switchToRegister = function() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); };

</script>
</body>
</html>

<?php
$conn->close();

function getNumEnding($number, $titles) {
    $cases = array(2, 0, 1, 1, 1, 2);
    return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
}
?>