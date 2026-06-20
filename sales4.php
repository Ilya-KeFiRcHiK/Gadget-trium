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
    <title>Скидка 30% на часы при покупке дуэта — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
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
            margin-bottom:6px;
            text-transform:none;
        }

        .auth-dialog__sub{
            font-size:14px;
            color:#888;
            margin-bottom:20px;
        }

        .auth-dialog__sub a{
            color:#dc3545;
            text-decoration:none;
            font-weight:600;
        }

        .auth-dialog__form{
            display:flex;
            flex-direction:column;
            gap:12px;
            text-align:left;
        }

        .auth-dialog__field{
            display:flex;
            flex-direction:column;
            gap:4px;
        }

        .auth-dialog__field label{
            font-size:13px;
            font-weight:600;
            color:#555;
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
            min-height:16px;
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
            margin-top:4px;
        }

        .auth-dialog__submit:hover{
            opacity:.9;
        }

        .discount-badge {
            position: absolute;
            top: 8px;
            background: #dc3545;
            color: white;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 8px;
            z-index: 2;
        }

        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 13px;
            margin-right: 8px;
        }

        .current-price {
            color: #dc3545;
            font-weight: 700;
            font-size: 16px;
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
    <nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<div class="traind-section">
    <div class="traind">
        <div class="traind-hero">
            <div class="traind-hero-content">
                <div class="traind-text-card">
                    <h2 class="traind-title">Скидка 30% на часы при покупке дуэта</h2>
                </div>
            </div>
            <div class="traind-image-container">
                <img class="traind-image"
                     src="assets/images/cifrovoe-ustroistvo-s-ekranom-smartwatch.jpg"
                     alt="Скидка 30% на часы при покупке дуэта"
                     loading="lazy">
                <div class="traind-image-overlay" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</div>

<style>
.duo-pair { 
    background:white;
    border-radius:20px;
    padding:28px;
    margin-bottom:20px;
    box-shadow:0 4px 16px rgba(0,0,0,.06);
    position:relative; 
}

.duo-label { 
    position:absolute;
    top:-12px;
    left:24px;
    background:linear-gradient(135deg,#dc3545,#c82333);
    color:white;
    font-size:12px;
    font-weight:700;
    padding:4px 14px;
    border-radius:20px;
    letter-spacing:.5px; 
}

.duo-card { 
    background:#f8f9fa;
    border-radius:16px;
    overflow:hidden;
    border:2px solid #f1f3f5;
    transition:border-color .2s; 
}

.duo-card--sale { 
    border-color:rgba(220,53,69,.25);
    background:#fff8f8; 
}

.duo-card .product-image { 
    height:160px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;
    padding:12px;
    position:relative; 
}

.duo-card .product-image img { 
    max-height:100%;
    max-width:100%;
    object-fit:contain; 
}

.duo-card .product-card-goods { 
    padding:14px; 
}

.duo-card .product-title { 
    font-size:13px;
    font-weight:600;
    margin-bottom:6px;
    height:auto; 
}

.duo-card .add-to-cart { 
    width:100%;
    padding:8px;
    font-size:13px;
    margin-top:8px;
    background:#dc3545;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition:background .2s;
}

.duo-card .add-to-cart:hover {
    background:#c82333;
}

.duo-tag { 
    position:absolute;
    top:8px;
    left:8px;
    background:#1a1a2e;
    color:white;
    font-size:10px;
    font-weight:700;
    padding:3px 8px;
    border-radius:6px; 
}

.duo-plus { 
    font-size:36px;
    font-weight:800;
    color:#dc3545;
    line-height:1; 
}

</style>

<section class="container" style="margin-top:40px;margin-bottom:60px;">
    
    <div class="duo-pair">
        <div class="duo-label">Пара 1</div>
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="duo-card">
                    <div class="product-image">
                        <img src="assets/images/iphone17pro.webp" alt="Apple iPhone 17 Pro" onerror="this.src='assets/images/Telephone.png'">
                        <div class="duo-tag">Смартфон</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Apple iPhone 17 Pro</h2>
                        <div class="current-price">154 999 ₽</div>
                        <button class="add-to-cart" data-product-id="9" data-product-name="Apple iPhone 17 Pro" data-product-price="154999">В корзину</button>
                    </div>
                </div>
            </div>
            <div class="col-md-2 text-center">
                <div class="duo-plus">+</div>
                <div style="font-size:12px;color:#dc3545;font-weight:700;margin-top:4px;">= скидка 30%</div>
            </div>
            <div class="col-md-5">
                <div class="duo-card duo-card--sale">
                    <div class="product-image">
                        <img src="assets/images/Apple-Watch-Series-11.webp" alt="Apple Watch Series 11" onerror="this.src='assets/images/clock.png'">
                        <div class="discount-badge">-30%</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Apple Watch Series 11 42 mm</h2>
                        <div class="price-container">
                            <span class="old-price">42 099 ₽</span>
                            <span class="current-price">29 469 ₽</span>
                        </div>
                        <button class="add-to-cart" data-product-id="26" data-product-name="Apple Watch Series 11 42 mm" data-product-price="29469">В корзину</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="duo-pair">
        <div class="duo-label">Пара 2</div>
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="duo-card">
                    <div class="product-image">
                        <img src="assets/images/samsungS25ultra.webp" alt="Samsung Galaxy S25 Ultra" onerror="this.src='assets/images/Telephone.png'">
                        <div class="duo-tag">Смартфон</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Samsung Galaxy S25 Ultra</h2>
                        <div class="current-price">112 210 ₽</div>
                        <button class="add-to-cart" data-product-id="7" data-product-name="Samsung Galaxy S25 Ultra" data-product-price="112210">В корзину</button>
                    </div>
                </div>
            </div>
            <div class="col-md-2 text-center">
                <div class="duo-plus">+</div>
                <div style="font-size:12px;color:#dc3545;font-weight:700;margin-top:4px;">= скидка 30%</div>
            </div>
            <div class="col-md-5">
                <div class="duo-card duo-card--sale">
                    <div class="product-image">
                        <img src="assets/images/Apple-Watch-Ultra-3.webp" alt="Apple Watch Ultra 3" onerror="this.src='assets/images/clock.png'">
                        <div class="discount-badge">-30%</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Apple Watch Ultra 3 49 mm</h2>
                        <div class="price-container">
                            <span class="old-price">86 299 ₽</span>
                            <span class="current-price">60 409 ₽</span>
                        </div>
                        <button class="add-to-cart" data-product-id="28" data-product-name="Apple Watch Ultra 3 49 mm" data-product-price="60409">В корзину</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="duo-pair">
        <div class="duo-label">Пара 3</div>
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="duo-card">
                    <div class="product-image">
                        <img src="assets/images/iphone17.webp" alt="Xiaomi POCO X7 Pro" onerror="this.src='assets/images/Telephone.png'">
                        <div class="duo-tag">Смартфон</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Xiaomi POCO X7 Pro</h2>
                        <div class="current-price">49 800 ₽</div>
                        <button class="add-to-cart" data-product-id="1" data-product-name="Xiaomi POCO X7 Pro" data-product-price="49800">В корзину</button>
                    </div>
                </div>
            </div>
            <div class="col-md-2 text-center">
                <div class="duo-plus">+</div>
                <div style="font-size:12px;color:#dc3545;font-weight:700;margin-top:4px;">= скидка 30%</div>
            </div>
            <div class="col-md-5">
                <div class="duo-card duo-card--sale">
                    <div class="product-image">
                        <img src="assets/images/Apple-Watch-SE-3.webp" alt="Apple Watch SE 3" onerror="this.src='assets/images/clock.png'">
                        <div class="discount-badge">-30%</div>
                    </div>
                    <div class="product-card-goods">
                        <h2 class="product-title">Apple Watch SE 3 40 mm</h2>
                        <div class="price-container">
                            <span class="old-price">27 299 ₽</span>
                            <span class="current-price">19 109 ₽</span>
                        </div>
                        <button class="add-to-cart" data-product-id="25" data-product-name="Apple Watch SE 3 40 mm" data-product-price="19109">В корзину</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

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
<?php endif; ?>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});


async function addToCart(productId, productName, productPrice) {
    try {
        const response = await fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'add',
                product_id: productId,
                qty: 1,
                price: productPrice 
            })
        });
        
        const result = await response.json();
        
        if (result.success) {

            const cartBadge = document.getElementById('cartBadge');
            if (cartBadge) {
                cartBadge.textContent = result.count;
                cartBadge.style.display = 'flex';
            }
            

            const notification = document.createElement('div');
            notification.textContent = '✓ ' + productName + ' добавлен в корзину';
            notification.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#1a1a1a;color:white;padding:12px 24px;border-radius:12px;font-size:14px;font-weight:600;z-index:9999;';
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 2500);
        } else {
            alert('Ошибка при добавлении в корзину');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Ошибка при добавлении в корзину');
    }
}


document.addEventListener('DOMContentLoaded', function() {

    const cartButtons = document.querySelectorAll('.add-to-cart');
    cartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const productPrice = this.getAttribute('data-product-price');
            
            if (productId && productName && productPrice) {
                addToCart(productId, productName, productPrice);
            } else {
                console.error('Missing data attributes');
            }
        });
    });
    
    fetch('cart.php?action=get')
        .then(r => r.json())
        .then(data => {
            const cartBadge = document.getElementById('cartBadge');
            if (cartBadge && data.count > 0) {
                cartBadge.textContent = data.count;
                cartBadge.style.display = 'flex';
            }
        })
        .catch(err => console.error('Error fetching cart count:', err));
});


(function() {
    const target = new Date();
    target.setDate(target.getDate() + 7);
    target.setHours(23, 59, 59, 999);
    function update() {
        const diff = target - new Date();
        if (diff <= 0) { 
            const timerEl = document.getElementById('countdown');
            if (timerEl) timerEl.textContent = 'Акция завершена!'; 
            return; 
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        const timerEl = document.getElementById('countdown');
        if (timerEl) timerEl.textContent = d + 'д ' + h + 'ч ' + m + 'м ' + s + 'с';
    }
    update(); 
    setInterval(update, 1000);
})();

const feedbackForm = document.getElementById('feedback-form');
if (feedbackForm) {
    feedbackForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        if (!name || !phone) {
            alert('Пожалуйста, заполните имя и телефон');
            return;
        }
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
            .catch(err => {
                alert('Ошибка соединения');
                btn.disabled = false; 
                btn.textContent = 'Отправить заявку';
            });
    });
}

<?php if (!isset($_SESSION['user_id'])): ?>
function switchToRegister() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); }
function switchToLogin() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); }
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const d = new FormData(this); 
    d.append('action', 'login');
    fetch('auth_handler.php', { method: 'POST', body: d })
        .then(r => r.json())
        .then(res => {
            if (res.success) location.reload(); 
            else document.getElementById('loginError').textContent = res.message;
        });
});
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const d = new FormData(this); 
    d.append('action', 'register');
    fetch('auth_handler.php', { method: 'POST', body: d })
        .then(r => r.json())
        .then(res => {
            if (res.success) location.reload(); 
            else document.getElementById('registerError').textContent = res.message;
        });
});
<?php endif; ?>
</script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>