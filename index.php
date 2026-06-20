<?php
session_start();
require_once("connect.php");

$stmt_cat = $db->prepare("SELECT category_id, category_name, category_image FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt_new = $db->prepare("
    SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN Categories c ON p.category_id = c.category_id 
    WHERE p.product_id IN (
        SELECT product_id FROM (
            SELECT product_id, category_id,
                   ROW_NUMBER() OVER (PARTITION BY category_id ORDER BY product_id DESC) as rn
            FROM products
        ) ranked
        WHERE rn <= CASE 
            WHEN category_id IN (1, 2, 3) THEN 2
            ELSE 1
        END
    )
    ORDER BY RAND()
    LIMIT 8
");
$stmt_new->execute();
$new_products = $stmt_new->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt_hot = $db->prepare("SELECT product_id, product_name, price as product_price, images as product_image FROM products WHERE product_id = 9");
$stmt_hot->execute();
$hot_product = $stmt_hot->get_result()->fetch_assoc();

$stmt_brands = $db->prepare("SELECT brand_id, brand_name, brand_logo, brand_description FROM Brands ORDER BY brand_id");
$stmt_brands->execute();
$brands = $stmt_brands->get_result()->fetch_all(MYSQLI_ASSOC);
?> 
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ГаджетТриум</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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

<main>

    <div class="tovars">
        <div class="tovar-1">
            <div class="swiper swiper-sell">
                <div class="swiper-wrapper">
                    <div class="swiper-slide tovar-slide-2"><h2>Летние скидки</h2><a href="sale2.php">Перейти</a></div>
                    <div class="swiper-slide tovar-slide-6"><h2>Горячие скидки на планшеты Xiaomi</h2><a href="sales6.php">Перейти</a></div>
                    <div class="swiper-slide tovar-slide-3"><h2>Получи скидку 10% при оплате наличными</h2><a href="sales3.php">Перейти</a></div>
                    <div class="swiper-slide tovar-slide-5"><h2>Новая бонусная программа</h2><a href="sales5.php">Перейти</a></div>
                    
                </div>
            </div>
        </div>
        <div class="tovar-2">
            <p class="tovar-text-2"><span style="color: #dc3545;">Горячее</span> предложение 2026 года</p>
            <p class="timer-text">Успейте купить!:</p>
            <div class="timer" id="countdown">Загрузка...</div>
            <div class="tovar-wrap">
                <?php if ($hot_product): ?>
                    <img class="phone-image17" src="assets/images/iphone17-1.png" alt="<?= htmlspecialchars($hot_product['product_name']) ?>">
                    <div class="tovar-price">
                        <h3><?= htmlspecialchars($hot_product['product_name']) ?></h3>
                        <p><?= number_format($hot_product['product_price'], 0, '', ' ') ?> p.</p>
                        <button class="add-to-cart" data-product-id="<?= $hot_product['product_id'] ?>">В корзину</button>
                    </div>
                <?php else: ?>
                    <img class="phone-image17" src="assets/images/iphone17-1.png" alt="Iphone 17 pro">
                    <div class="tovar-price">
                        <h3>Iphone 17 pro</h3>
                        <p>154 999 p.</p>
                        <button class="add-to-cart" onclick="window.location.href='cart_page.php'">В корзину</button>
                    </div>
                <?php endif; ?>
                <div class="img-home parallax" style="background-image: url('img/e3f3dc517ec08cf38a70b364f6e29d3abf9f2ff4.jpg');"></div>
                <div class="sale-container">
                    <div class="sale-tanhouse">
                        <div class="sale-content"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="vibor-h1">Каталог</h2>

    <div class="stats-1">
        <div class="stat-1"><a href="catalog.php?category=1"><img src="assets/images/Telephone.png" alt="Смартфоны"></a><p>Смартфоны</p></div>
        <div class="stat-1"><a href="catalog.php?category=2"><img src="assets/images/clock.png" alt="Умные часы"></a><p>Умные часы</p></div>
        <div class="stat-1"><a href="catalog.php?category=3"><img src="assets/images/ears 1.png" alt="Наушники"></a><p>Наушники</p></div>
        <div class="stat-1"><a href="catalog.php?category=4"><img src="assets/images/Notebook.png" alt="Ноутбуки"></a><p>Ноутбуки</p></div>
        <div class="stat-1"><a href="catalog.php?category=5"><img src="assets/images/Table.png" alt="Планшеты"></a><p>Планшеты</p></div>
        <div class="stat-1"><a href="catalog.php?category=6"><img src="assets/images/colonka.png" alt="Портативные колонки"></a><p>Портативные колонки</p></div>
    </div>

    <section class="goals">
        <h2 class="goals__title">Наша цель - создать фантастический сервис для всех потребителей</h2>
        <div class="stats">
            <div class="stat"><span class="stat__number">5</span><p class="stat__description">Минут в среднем занимает оформление заказа. Быстро, понятно, без лишних полей.</p></div>
            <div class="stat"><span class="stat__number">30</span><p class="stat__description">Дней на бесплатный тест-драйв топовых моделей. Если не понравится - вернем деньги.</p></div>
            <div class="stat"><span class="stat__number">3</span><p class="stat__description">Года рассрочки без переплат на всю технику. Платите с комфортом.</p></div>
            <div class="stat"><span class="stat__number">300</span><p class="stat__description">Бонусов на счет за первый заказ. Дарим возможность выгодной покупки.</p></div>
            <div class="stat"><span class="stat__number">8</span><p class="stat__description">Часов - рекордная скорость доставки по Калининграду. Технологии будущего должны быть у вас сегодня!</p></div>
            <div class="stat"><span class="stat__number">24</span><p class="stat__description">Часа работает поддержка с реальными людьми, а не ботами. Поможем выбрать, настроить, решить любой вопрос.</p></div>
        </div>
    </section>

    <section class="benefits container">
        <div class="benefits__content">
            <div class="benefits__wrap">
                <h2 class="benefits__title"><span style="color: red;">Экономьте</span> свое время<br>и получайте <span style="color: red;">максимум</span><br>от ежедневных покупок</h2>
            </div>
            <img class="benefits__title_phone" src="assets/images/gadgets.jpg" alt="">
        </div>
    </section>

    <section class="container">
        <div class="row g-4 reviews-cont">
            <h2 class="index-h2">Новинки</h2>
            <?php if (!empty($new_products)): ?>
                <?php foreach ($new_products as $product): ?>
                    <div class="product-card col-md-6 col-lg-3">
                        <div class='product-card-wrap'>
                            <div class="product-image">
                                <img src="<?= htmlspecialchars($product['images'] ?? 'assets/images/Telephone.png') ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" onerror="this.src='assets/images/Telephone.png'">
                            </div>
                            <div class="product-card-goods">
                                <h2 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h2>
                                <p class="product-description"><?= htmlspecialchars($product['category_name'] ?? 'Категория') ?></p>
                                <div class="price-container"><span class="current-price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</span></div>
                                <div class="availability">Доступно</div>
                                <button class="add-to-cart" data-product-id="<?= $product['product_id'] ?>">В корзину</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center"><p>Новинки не найдены</p></div>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <div class="header-section"><h2 class="obzor-h2">Бренды</h2></div>
        <div class="row g-4">
            <?php if (empty($brands)): ?>
                <div class="col-12 text-center"><p>Бренды не найдены</p></div>
            <?php else: ?>
                <?php foreach ($brands as $brand): ?>
                    <div class="col-6 col-md-6 col-lg-3">
                        <a href="search.php?q=<?= urlencode($brand['brand_name']) ?>" class="brand-card-link">
                            <div class="brand-card-new">
                                <div class="brand-card-logo">
                                    <img src="<?= htmlspecialchars($brand['brand_logo']) ?>" alt="<?= htmlspecialchars($brand['brand_name']) ?>" class="brand-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="brand-fallback" style="display:none;"><?= mb_strtoupper(mb_substr($brand['brand_name'], 0, 1)) ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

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

    <h2 class="obzor-h2">Обзоры</h2>

    <section class="reviews">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--primary"><div class="review-content"><div class="review-image-container"><img class="rtl_0009_large" src="assets/images/obzor-telephone.jpg" alt="Смартфон" class="review-image"></div><h3 class="review-title">Топ электроники для дома и офиса 2025</h3><a href="obzor1.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--secondary"><div class="review-content"><div class="review-image-container"><img class="rtl_0009_large" src="assets/images/obzor-phones.jpg" alt="Смартфон 2025" class="review-image"></div><h3 class="review-title">Какой смартфон лучше выбрать <br> в 2026 году?</h3><a href="obzor2.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--tertiary"><div class="review-content"><div class="review-image-container"><img class="rtl_0009_large" src="assets/images/vr.jpg" alt="Портативные колонки" class="review-image"></div><h3 class="review-title">Гейминг и VR: топ игровых устройств 2026 года</h3><a href="obzor3.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--quaternary"><div class="review-content"><div class="review-image-container"><img src="assets/images/fotokamera.jpg" alt="Умные часы" class="review-image"></div><h3 class="review-title">Фото и видео техника 2026: лучшие камеры и аксессуары</h3><a href="obzor4.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--primary"><div class="review-content"><div class="review-image-container"><img src="assets/images/1749688696357 1.svg" alt="Ноутбуки" class="review-image"></div><h3 class="review-title">Лучшая электроника 2026 года: обзор премиум-устройств</h3><a href="obzor5.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="review-card review-card--primary"><div class="review-content"><div class="review-image-container"><img src="assets/images/obzor-ears.jpg" alt="TWS наушники" class="review-image"></div><h3 class="review-title">Как выбрать лучшие наушники?</h3><a href="obzor6.php" class="review-button">Смотреть обзор <span class="arrow">→</span></a></div></div></div>
            </div>
        </div>
    </section>
</main>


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
                    Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным закон от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="soglasie.php">Согласии на обработку персональных данных</a>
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

<?php include "includes/footer.php"; ?>

<style>
    .auth-dialog { 
        border: none; 
        border-radius: 24px; 
        padding: 0; 
        width: 420px; 
        max-width: 95vw; 
        box-shadow: 0 24px 60px rgba(0,0,0,.18); 
        overflow: hidden; 
        position: fixed; 
        top: 50%; 
        left: 50%; 
        transform: translate(-50%, -50%);
        margin: 0; 
    }

    .auth-dialog::backdrop { 
        background: rgba(0,0,0,.5); 
        backdrop-filter: blur(4px); 
    }

    .auth-dialog__inner { 
        padding: 40px 36px 36px; 
        background: #fff; 
        position: relative; 
        text-align: center; 
    }

    .auth-dialog__close { 
        position: absolute; 
        top: 16px; 
        right: 16px; 
        background: #f1f3f5; 
        border: none; 
        border-radius: 50%; 
        width: 32px; 
        height: 32px; 
        font-size: 14px; 
        cursor: pointer; 
        color: #555; 
        line-height: 32px; 
        transition: background .2s,color .2s; 
    }

    .auth-dialog__close:hover { 
        background: #dc3545; 
        color: white; 
    }

    .auth-dialog__logo { 
        font-size: 40px; 
        margin-bottom: 12px; 
    }

    .auth-dialog__title { 
        font-size: 22px; 
        font-weight: 700; 
        color: #1a1a1a; 
        margin-bottom: 20px; 
        text-transform: none; 
    }

    .auth-dialog__form { 
        display: flex; 
        flex-direction: column; 
        gap: 14px; 
    }

    .auth-dialog__field { 
        text-align: left; 
    }

    .auth-dialog__field label { 
        display: block; 
        font-size: 13px; 
        font-weight: 600; 
        color: #444; 
        margin-bottom: 5px; 
    }

    .auth-dialog__field input { 
        width: 100%; 
        padding: 11px 14px; 
        border: 2px solid #e9ecef; 
        border-radius: 12px; 
        font-size: 15px; 
        outline: none; 
        transition: border-color .2s; 
        box-sizing: border-box; 
    }

    .auth-dialog__field input:focus { 
        border-color: #dc3545; 
        box-shadow: 0 0 0 4px rgba(220,53,69,.1); 
    }

    .auth-dialog__error { 
        font-size: 13px;
        color: #dc3545; 
        min-height: 18px; 
        text-align: left; 
    }

    .auth-dialog__submit { 
        width: 100%; 
        padding: 13px; 
        background: linear-gradient(135deg,#dc3545,#c82333); 
        color: white; 
        border: none; 
        border-radius: 12px; 
        font-size: 16px; 
        font-weight: 700; 
        cursor: pointer; 
    }

    .review-content { 
        display: flex; 
        flex-direction: column; 
        height: 100%; 
        transition: border-color .25s, transform .25s, box-shadow .25s; 
    }

    .feedback-form-container11 { 
        border-radius: 15px; 
        border: none; 
        background-color: white; 
        position: absolute; 
        left: 50%; 
        top: 50%; 
        transform: translate(-50%, -50%); 
        max-width: 400px; 
        width: 100%; 
    }

    .tovar-wrap { 
        display: flex; 
        justify-content: space-around; 
        width: 100%; 
    }

    .brand-card-link { 
        text-decoration: none; 
        color: inherit; 
        display: block; 
    }

    .brand-card-new { 
        background: white; 
        border-radius: 16px; 
        padding: 24px 16px 20px; 
        text-align: center; 
        border: 2px solid #f1f3f5; 
        transition: border-color .25s, transform .25s, box-shadow .25s; 
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12); 
        cursor: pointer; 
    }

    .brand-card-new:hover { 
        transform: translateY(-4px); 
        box-shadow: 0 10px 28px rgba(220,53,69,.12); 
    }

    .brand-card-logo { 
        height: 72px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        margin-bottom: 14px; 
    }

    .brand-img { 
        max-height: 60px; 
        max-width: 120px; 
        object-fit: contain; 
        filter: grayscale(30%); 
        transition: filter .25s; 
    }

    .brand-card-new:hover .brand-img { 
        filter: grayscale(0%); 
    }

    .brand-fallback { 
        width: 64px; 
        height: 64px; 
        border-radius: 50%; 
        background: linear-gradient(135deg, #dc3545, #c82333); 
        color: white; 
        font-size: 28px; 
        font-weight: 800; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
    }

    .brand-card-name { 
        font-size: 15px; 
        font-weight: 700; 
        color: #1a1a1a; 
    }


    .search-form { 
        width: auto; 
        flex-grow: 1; 
        max-width: 400px; 
        margin: 0 15px; 
    }

    .cart-link { 
        margin-left: 4px; 
        position: relative; 
        text-decoration: none; 
        display: flex; 
        align-items: center; 
    }

    @media (max-width: 640px) { 

    .search-form { 
        margin: 10px 0; 
        max-width: 100%; 
    }

    .navbar-collapse { 
        padding: 15px 0; 
    } 

    .nav-autorization { 
        margin: 10px 0; 
    }

    .cart-link { 
    margin: 10px 0; 
    display: inline-flex; 
    } 
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

    var swiper = new Swiper(".swiper-sell", { 
    loop: true,
    slidesPerView: 1,
    spaceBetween: 30,
    freeMode: false,
    autoplay: {
        delay: 5000 
    } 
});


    const targetDate = new Date("June 30, 2026 23:59:59").getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetDate - now;
        if (distance < 0) { document.getElementById("countdown").innerText = "00:00:00:00"; document.getElementById("countdown").style.color = "#ff0000"; return; }
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        document.getElementById("countdown").innerText = `${days.toString().padStart(2, '0')}:${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);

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

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', async function() {
                const productId = this.getAttribute('data-product-id');
                if (!productId) { window.location.href = 'cart_page.php'; return; }
                const originalText = this.textContent;
                this.textContent = 'Добавляем';
                this.disabled = true;
                try {
                    const response = await fetch('cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ action: 'add', product_id: productId, qty: 1 })
                    });
                    const result = await response.json();
                    if (result.success) {
                        const cartBadge = document.getElementById('cartBadge');
                        if (cartBadge) { cartBadge.textContent = result.count; cartBadge.style.display = 'flex'; }
                        this.textContent = 'Добавлено!';
                        setTimeout(() => { this.textContent = originalText; this.disabled = false; }, 1500);
                    } else {
                        this.textContent = 'Ошибка';
                        setTimeout(() => { this.textContent = originalText; this.disabled = false; }, 1500);
                    }
                } catch (error) {
                    this.textContent = 'Ошибка';
                    setTimeout(() => { this.textContent = originalText; this.disabled = false; }, 1500);
                }
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const feedbackForm = document.getElementById('feedback-form');
        if (feedbackForm) {
            feedbackForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const name = document.getElementById('name').value.trim();
                const phone = document.getElementById('phone').value.trim();
                if (!name || !phone) { alert('Пожалуйста, заполните имя и телефон'); return; }
                const btn = document.getElementById('submit-btn');
                btn.disabled = true;
                btn.textContent = 'Отправка...';
                fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        btn.textContent = '✓ Отправлено';
                        btn.style.background = '#';
                        this.reset();
                        setTimeout(() => { document.getElementById('feedbackFormContainer11')?.close(); btn.disabled = false; btn.textContent = 'Отправить заявку'; btn.style.background = ''; }, 1500);
                    } else {
                        alert(res.message || 'Ошибка отправки');
                        btn.disabled = false;
                        btn.textContent = 'Отправить заявку';
                    }
                })
                .catch(err => { alert('Ошибка соединения'); btn.disabled = false; btn.textContent = 'Отправить заявку'; });
            });
        }
    });

    window.switchToLogin = function() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); };
    window.switchToRegister = function() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); };
</script>

<script src="assets/auth.js"></script>
<script src="assets/search-live.js"></script>

</body>
</html>