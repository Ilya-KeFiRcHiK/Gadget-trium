<?php
session_start();
require_once('connect.php');

$stmt_cat = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: #f5f7fb; 
        }
        .nav-auth-btn { 
            padding:7px 16px;
            border-radius:10px;
            border:2px solid #dc3545;
            background:transparent;
            color:#dc3545;
            font-weight:600;
            font-size:14px;
            cursor:pointer;
            transition:all .2s;
            margin-left:6px; 
        }

        .nav-auth-btn:hover { 
            background:#dc3545;
            color:white; 
        }

        .nav-auth-btn--primary { 
            background:#dc3545;
            color:white; 
        }

        .nav-user-btn { 
            display:flex;
            align-items:center;
            gap:8px;
            text-decoration:none;
            color:#333;
            padding:6px 14px;
            border-radius:10px;
            border:2px solid #e9ecef;
            margin-left:6px; 
        }

        .nav-user-btn:hover { 
            border-color:#dc3545;
            color:#333; 
        }

        .nav-user-avatar { 
            width:30px;
            height:30px;
            background:#dc3545;
            color:white;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            font-size:14px; 
        }

        .nav-user-name { 
            font-weight:600;
            font-size:14px; 
        }

        .cart-page { 
            padding: 40px 0 80px;
        }

        .cart-title { 
            font-size: 
            28px; font-weight: 700; 
            margin-bottom: 32px; 
            text-transform: none; 
            color:black; 
        }

        .cart-card {
            background: white; border-radius: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden;
        }

        .cart-item {
            display: flex; align-items: center; gap: 16px;
            padding: 20px 24px; border-bottom: 1px solid #f1f3f5;
        }

        .cart-item:last-child { 
            border-bottom: none; 
        }

        .cart-item__img {
            width: 80px;
            height: 80px; 
            object-fit: contain;
            border-radius: 12px; 
            background: #f8f9fa; 
            padding: 6px; 
            flex-shrink: 0;
        }

        .cart-item__name {
            font-weight: 600; 
            font-size: 15px; 
            margin-bottom: 4px; 
        }
        
        .cart-item__price { 
            color: #dc3545; 
            font-weight: 700; 
            font-size: 16px; 
        }

        .cart-item__qty {
            display: flex; 
            align-items: center; 
            gap: 8px; 
            margin-top: 8px;
        }

        .qty-btn {
            width: 30px; 
            height: 30px; 
            border-radius: 8px;
            border: 2px solid #e9ecef; 
            background: white;
            font-size: 16px; 
            cursor: pointer; 
            display: flex;
            align-items: center; 
            justify-content: center;
            transition: border-color .2s;
        }

        .qty-btn:hover { 
            border-color: #dc3545; 
            color: #dc3545; 
        }

        .qty-val { 
            font-weight: 600; 
            min-width: 24px; 
            text-align: center; 
        }

        .cart-item__remove {
            margin-left: auto; background: none; border: none;
            color: #ccc; font-size: 20px; cursor: pointer;
            transition: color .2s; flex-shrink: 0;
        }
        .cart-item__remove:hover {
             color: #dc3545; 
        }

        .cart-empty {
            text-align: center; 
            padding: 60px 20px; 
            color: #888;
        }

        .cart-empty i {
             font-size: 64px; 
             color: #e9ecef; 
             margin-bottom: 16px; 
             display: block; 
        }

        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 28px; 
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            position: sticky; top: 20px;
        }

        .summary-card h3 { 
            font-size: 18px; 
            font-weight: 700; 
            margin-bottom: 20px; 
            text-transform: none; 
        }

        .summary-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 12px; 
            font-size: 15px; 
        }

        .summary-row--total {
             font-weight: 700; 
             font-size: 18px; color: #dc3545; 
             border-top: 2px solid #f1f3f5; 
             padding-top: 12px; margin-top: 4px; 
        }

        .summary-discount { 
            color: #28a745; 
            font-weight: 600; 
        }

        .promo-wrap { 
            display: flex;
            gap: 8px; 
            margin-bottom: 20px; 
        }

        .promo-input {
            flex: 1;
            padding: 10px 14px; 
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 14px; 
            outline: none;
            transition: border-color .2s;
        }

        .promo-input:focus { 
            border-color: #dc3545; 
        }

        .promo-btn {
            padding: 10px 16px; 
            background: #f1f3f5; 
            border: none;
            border-radius: 12px; 
            font-weight: 600; 
            cursor: pointer;
            transition: background .2s; 
            white-space: nowrap;
        }

        .promo-btn:hover {
            background: #e2e8f0; 
        }

        .promo-msg {
            font-size: 13px;
            margin-bottom: 12px; 
            min-height: 18px; 
        }

        .checkout-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            border: none; 
            border-radius: 14px;
            font-size: 16px; 
            font-weight: 700; 
            cursor: pointer;
            transition: opacity .2s, transform .1s;
        }

        .checkout-btn:hover { 
            opacity: .9; 
            transform: translateY(-1px); 
        }

        .checkout-btn:disabled { 
            opacity: .5; 
            cursor: not-allowed; 
            transform: none; 
        }

        .delivery-form {
            display: none; 
            margin-top: 20px; 
        }

        .delivery-form.show {
            display: block;
        }
        
        .delivery-label {
            font-size: 13px; 
            font-weight: 600; 
            color: #555; 
            margin-bottom: 5px; 
            display: block; 
        }

        .delivery-input {
            width: 100%; 
            padding: 10px 14px; 
            border: 2px solid #e9ecef;
            border-radius: 12px; 
            font-size: 14px; 
            outline: none;
            transition: border-color .2s; margin-bottom: 12px;
            font-family: inherit;
        }

        .delivery-input:focus {
            border-color: #dc3545; 
            box-shadow: 0 0 0 3px rgba(220,53,69,.1); 
        }

        .delivery-input::placeholder {
            color: #bbb; 
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 28px;
        }
        
        .payment-option {
            position: relative;
            padding: 20px 20px 20px 60px;
            border: 2px solid #e9ecef;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: pointer;
            display: block;
            background: white;
            overflow: hidden;
        }
        
        .payment-option::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            border: 2px solid #e9ecef;
            border-radius: 50%;
            background: white;
            transition: all 0.3s;
        }
        
        .payment-option::after {
            content: '';
            position: absolute;
            left: 26px;
            top: 50%;
            transform: translateY(-50%) scale(0);
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #dc3545;
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .payment-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .payment-option:hover {
            border-color: #dc3545;
            background-color: rgba(220, 53, 69, 0.03);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }
        
        .payment-option:has(input[type="radio"]:checked) {
            border-color: #dc3545;
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.05), rgba(220, 53, 69, 0.02));
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.15);
            transform: translateY(-2px);
        }
        
        .payment-option:has(input[type="radio"]:checked)::before {
            border-color: #dc3545;
            background: white;
        }
        
        .payment-option:has(input[type="radio"]:checked)::after {
            transform: translateY(-50%) scale(1);
        }
        
        .payment-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            transition: all 0.3s;
        }
        
        .payment-content {
            padding-right: 60px;
        }
        
        .payment-title {
            font-weight: 700;
            font-size: 16px;
            color: #333;
            margin-bottom: 4px;
            transition: color 0.3s;
        }
        
        .payment-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 6px;
            transition: color 0.3s;
        }
        
        .payment-description {
            font-size: 13px;
            color: #888;
            line-height: 1.5;
            transition: color 0.3s;
        }
        
        .payment-option:has(input[type="radio"]:checked) .payment-title {
            color: #dc3545;
        }
        
        .payment-option:has(input[type="radio"]:checked) .payment-subtitle {
            color: #555;
        }
        
        .payment-option:has(input[type="radio"]:checked) .payment-description {
            color: #666;
        }
        
        .payment-card .payment-icon {
            background: linear-gradient(135deg, #dc3545, #c82333);
        }
        
        .payment-cash .payment-icon {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .payment-sbp .payment-icon {
            background: linear-gradient(135deg, #007bff, #17a2b8);
        }
        
        .payment-option:has(input[type="radio"]:checked).payment-card {
            border-color: #dc3545;
        }
        
        .payment-option:has(input[type="radio"]:checked).payment-cash {
            border-color: #28a745;
        }
        
        .payment-option:has(input[type="radio"]:checked).payment-sbp {
            border-color: #007bff;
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
    </nav>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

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

    <nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="catalog.php">Каталог</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<div class="cart-page">
    <div class="container">
        <h1 class="cart-title">Корзина</h1>
        <div class="row g-4 row-g-4-2">
            <div class="col-lg-12">
                <div class="cart-card" id="cartItems">
                    <div class="cart-empty">
                        <i class="bi bi-cart-x"></i>
                        <p>Корзина пуста</p>
                        <a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="summary-card">
                    <h3>Итого</h3>
                    <div class="summary-row"><span>Товары</span><span id="sumItems">0 ₽</span></div>
                    <div class="summary-row summary-discount" id="sumDiscountRow" style="display:none">
                        <span>Скидка (<span id="discountPct">0</span>%)</span>
                        <span id="sumDiscount">-0 ₽</span>
                    </div>
                    <div class="summary-row summary-row--total"><span>К оплате</span><span id="sumTotal">0 ₽</span></div>

                    <div class="promo-wrap">
                        <input class="promo-input" type="text" id="promoInput" placeholder="Промокод">
                        <button class="promo-btn" onclick="applyPromo()">Применить</button>
                    </div>
                    <div class="promo-msg" id="promoMsg"></div>

                    <button class="checkout-btn" id="checkoutBtn" onclick="startCheckout()">Оформить заказ</button>


                    <div class="delivery-form" id="deliveryForm">
                        <hr style="margin:20px 0;">
                        <p style="font-weight:700;margin-bottom:16px;">Детали доставки</p>
                        <label class="delivery-label">Имя получателя *</label>
                        <input class="delivery-input" type="text" id="dName" placeholder="Иван Иванов">
                        <label class="delivery-label">Телефон *</label>
                        <input class="delivery-input" type="tel" id="dPhone" placeholder="+7 999 000 00 00">
                        <label class="delivery-label">Адрес доставки *</label>
                        <input class="delivery-input" type="text" id="dAddress" placeholder="г. Москва, ул. Примерная, д. 1, кв. 1">
                        <label class="delivery-label">Комментарий к заказу</label>
                        <textarea class="delivery-input" id="dComment" rows="2" placeholder="Позвонить за час до доставки..."></textarea>
                        
                        <div style="display:flex;align-items:center;gap:12px;margin:24px 0 20px;padding-bottom:12px;border-bottom:2px solid #f1f3f5;">
                            <div>
                                <div style="font-weight:800;font-size:18px;color:#333;margin-bottom:2px;">Способ оплаты</div>
                                <div style="font-size:14px;color:#666;">Выберите удобный для вас способ оплаты заказа</div>
                            </div>
                        </div>
                        <div class="payment-methods">
                            <label class="payment-option payment-card">
                                <input type="radio" id="payment-card" name="payment" value="card" checked>
                                <div class="payment-content">
                                    <div class="payment-title">Банковской картой онлайн</div>
                                    <div class="payment-subtitle">Visa • Mastercard • МИР</div>
                                    <div class="payment-description">Безопасная оплата через защищенный платежный шлюз. Мгновенное подтверждение.</div>
                                </div>
                            </label>
                            
                            <label class="payment-option payment-cash">
                                <input type="radio" id="payment-cash" name="payment" value="cash">
                                <div class="payment-content">
                                    <div class="payment-title">Наличными при получении</div>
                                    <div class="payment-subtitle">Курьеру или в пункте выдачи</div>
                                    <div class="payment-description">Оплата наличными при получении заказа. Доступно для всех регионов.</div>
                                </div>
                            </label>
                            
                            <label class="payment-option payment-sbp">
                                <input type="radio" id="payment-sbp" name="payment" value="sbp">
                                <div class="payment-content">
                                    <div class="payment-title">СБП (Система быстрых платежей)</div>
                                    <div class="payment-subtitle">По QR-коду или номеру телефона</div>
                                    <div class="payment-description">Мгновенная оплата через мобильный банк. Поддержка всех российских банков.</div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="promo-msg" id="checkoutError"></div>
                        <button class="checkout-btn" onclick="submitOrder()">Подтвердить заказ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<?php if (!isset($_SESSION['user_id'])): ?>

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

<style>
.auth-dialog{
    border:none;
    border-radius:24px;
    padding:0;
    width:420px;
    max-width:95vw;
    box-shadow:0 24px 60px rgba(0,0,0,.18);
    overflow:hidden;
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    margin:0;
}

.auth-dialog::backdrop{
    background:rgba(0,0,0,.5);
    backdrop-filter:blur(4px);
}

.auth-dialog__inner{
    padding:40px 36px 36px;
    background:#fff;
    position:relative;
    text-align:center;
}

.auth-dialog__close{
    position:absolute;
    top:16px;
    right:16px;
    background:#f1f3f5;
    border:none;
    border-radius:50%;
    width:32px;
    height:32px;
    font-size:14px;
    cursor:pointer;
    color:#555;
    line-height:32px;
    transition:background .2s,color .2s;
}

.auth-dialog__close:hover{
    background:#dc3545;
    color:white;
}

.auth-dialog__logo{
    font-size:40px;
    margin-bottom:12px;
}

.auth-dialog__title{
    font-size:22px;
    font-weight:700;
    color:#1a1a1a;
    margin-bottom:20px;
    text-transform:none;
}

.auth-dialog__form{
    display:flex;
    flex-direction:column;
    gap:14px;
}

.auth-dialog__field{
    text-align:left;
}

.auth-dialog__field label{
    display:block;
    font-size:13px;
    font-weight:600;
    color:#444;
    margin-bottom:5px;
}

.auth-dialog__field input{
    width:100%;
    padding:11px 14px;
    border:2px solid #e9ecef;
    border-radius:12px;
    font-size:15px;
    outline:none;
    transition:border-color .2s;
    box-sizing:border-box;
}

.auth-dialog__field input:focus{
    border-color:#dc3545;
    box-shadow:0 0 0 4px rgba(220,53,69,.1);
}

.auth-dialog__error{
    font-size:13px;
    color:#dc3545;
    min-height:18px;
    text-align:left;
}

.auth-dialog__submit{
    width:100%;
    padding:13px;
    background:linear-gradient(135deg,#dc3545,#c82333);
    color:white;
    border:none;
    border-radius:12px;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}
</style>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const fmt = n => Number(n).toLocaleString('ru-RU') + ' ₽';
let cartData = [], promoDiscount = 0;

async function loadCart() {
    const res = await fetch('cart_simple.php?action=get');
    const data = await res.json();
    cartData = data.cart;
    promoDiscount = 0; 
    renderCart();
}

function renderCart() {
    const el = document.getElementById('cartItems');
    if (!cartData.length) {
        el.innerHTML = `<div class="cart-empty"><i class="bi bi-cart-x"></i><p>Корзина пуста</p><a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a></div>`;
        updateSummary();
        return;
    }
    el.innerHTML = cartData.map(item => `
        <div class="cart-item" id="item-${item.product_id}">
            <img class="cart-item__img" src="${item.image}" onerror="this.src='assets/images/placeholder.png'" alt="">
            <div style="flex:1">
                <div class="cart-item__name">${item.product_name}</div>
                <div class="cart-item__price">${fmt(item.price)}</div>
                <div class="cart-item__qty">
                    <button class="qty-btn" onclick="changeQty(${item.product_id}, ${item.qty - 1})">−</button>
                    <span class="qty-val">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${item.product_id}, ${item.qty + 1})">+</button>
                    <span style="color:#888;font-size:13px;margin-left:8px;">= ${fmt(item.price * item.qty)}</span>
                </div>
            </div>
            <button class="cart-item__remove" onclick="removeItem(${item.product_id})"><i class="bi bi-x-lg"></i></button>
        </div>
    `).join('');
    updateSummary();
}

function updateSummary() {
    const subtotal = cartData.reduce((s, i) => s + i.price * i.qty, 0);
    const discount = subtotal * promoDiscount / 100;
    const total    = subtotal - discount;
    document.getElementById('sumItems').textContent  = fmt(subtotal);
    document.getElementById('sumTotal').textContent  = fmt(total);
    const discRow = document.getElementById('sumDiscountRow');
    if (promoDiscount > 0) {
        discRow.style.display = 'flex';
        document.getElementById('discountPct').textContent  = promoDiscount;
        document.getElementById('sumDiscount').textContent  = '-' + fmt(discount);
    } else {
        discRow.style.display = 'none';
    }
    document.getElementById('checkoutBtn').disabled = cartData.length === 0;
}

async function changeQty(id, qty) {

    const item = cartData.find(i => i.product_id == id);
    if (item) { 
        if (qty <= 0) {
            cartData = cartData.filter(i => i.product_id != id);

            await fetch('cart_simple.php', { method:'POST', body: new URLSearchParams({action:'remove', product_id:id}) });
        } else {
            item.qty = qty;

            await fetch('cart_simple.php', { method:'POST', body: new URLSearchParams({action:'update', product_id:id, qty}) });
        }
    }
    renderCart();
}

async function removeItem(id) {
    cartData = cartData.filter(i => i.product_id != id);
    await fetch('cart_simple.php', { method:'POST', body: new URLSearchParams({action:'remove', product_id:id}) });
    renderCart();
}

async function applyPromo() {
    const code = document.getElementById('promoInput').value.trim();
    if (!code) return;
    const res  = await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'promo', code}) });
    const data = await res.json();
    const msg  = document.getElementById('promoMsg');
    if (data.success) {
        promoDiscount = data.discount;
        showPromoSuccess(data.discount, data.code);
        updateSummary();
    } else {
        promoDiscount = 0;
        msg.textContent = data.message;
        msg.style.color = '#dc3545';
        updateSummary();
    }
}

function showPromoSuccess(pct, code) {
    const msg = document.getElementById('promoMsg');
    msg.textContent = `✓ Промокод «${code}» — скидка ${pct}%`;
    msg.style.color = '#dc3545';
}

function startCheckout() {
    <?php if (!isset($_SESSION['user_id'])): ?>
        document.getElementById('loginModal')?.showModal();
        return;
    <?php endif; ?>
    document.getElementById('deliveryForm').classList.add('show');
    document.getElementById('checkoutBtn').style.display = 'none';
    document.getElementById('deliveryForm').scrollIntoView({behavior:'smooth'});
}

async function submitOrder() {
    const name    = document.getElementById('dName').value.trim();
    const phone   = document.getElementById('dPhone').value.trim();
    const address = document.getElementById('dAddress').value.trim();
    const comment = document.getElementById('dComment').value.trim();
    const payment = document.querySelector('input[name="payment"]:checked')?.value || 'card';
    const errEl   = document.getElementById('checkoutError');

    if (!name || !phone || !address) {
        errEl.textContent = 'Заполните обязательные поля (*)';
        errEl.style.color = '#dc3545';
        return;
    }
    errEl.textContent = '';

    const res  = await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'checkout', name, phone, address, comment, payment}) });
    const data = await res.json();
    if (data.success) {
        window.location.href = `order_success.php?id=${data.order_id}`;
    } else {
        errEl.textContent = data.message;
        errEl.style.color = '#dc3545';
    }
}

document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});

<?php if (!isset($_SESSION['user_id'])): ?>
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const data = new FormData(this);
    data.append('action','login');
    fetch('auth_handler.php',{method:'POST',body:data}).then(r=>r.json()).then(res=>{
        if(res.success) location.reload(); else document.getElementById('loginError').textContent=res.message;
    });
});
<?php endif; ?>

loadCart();

document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('.payment-option');
    
    paymentOptions.forEach((option, index) => {
        option.style.opacity = '0';
        option.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            option.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            option.style.opacity = '1';
            option.style.transform = 'translateY(0)';
        }, 100 + index * 100);
    });
    
    paymentOptions.forEach(option => {
        const radio = option.querySelector('input[type="radio"]');
        if (radio) {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    option.style.animation = 'pulse 0.3s ease';
                    setTimeout(() => {
                        option.style.animation = '';
                    }, 300);
                }
            });
        }
    });
});

const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    /* Адаптивность для мобильных устройств */
    @media (max-width: 768px) {
        .payment-option {
            padding: 16px 16px 16px 52px;
        }
        
        .payment-icon {
            width: 40px;
            height: 40px;
            font-size: 20px;
            right: 16px;
        }
        
        .payment-content {
            padding-right: 50px;
        }
        
        .payment-title {
            font-size: 15px;
        }
        
        .payment-subtitle {
            font-size: 13px;
        }
        
        .payment-description {
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .payment-option {
            padding: 14px 14px 14px 48px;
        }
        
        .payment-icon {
            width: 36px;
            height: 36px;
            font-size: 18px;
            right: 14px;
        }
        
        .payment-content {
            padding-right: 46px;
        }
    }
`;

    const feedbackForm = document.getElementById('feedback-form');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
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
    }

document.head.appendChild(style);
</script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>
