<?php 
session_start(); 
require_once("connect.php");

$stmt_cat = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обзоры техники — ГаджетТриум</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>

        .feature-item {
            cursor: default;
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
        .image-container {
            width: 1020px;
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
    </nav>

    <nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="reviews">
        <div class="container">
            <header class="article-header">
                <h1 class="main-title">Топ электроники для дома и офиса 2026</h1>
                <div class="hero-image-container">
                    <img class="hero-image" src="assets/images/obzor-telephone.jpg" alt="Умная техника для дома 2025 года">
                </div>
            </header>

            <main class="review-content">
                <p class="intro-text">В 2026 году технологии умного дома и офисная электроника достигли нового уровня удобства. Мы представляем обзор лучших устройств для автоматизации и продуктивности.</p> 

                <section class="category-section">
                    <h2 class="category-title">Умные колонки и дисплеи</h2>
                    <p class="category-description">Голосовые помощники стали умнее и функциональнее, превратившись в центры управления умным домом.</p>

                    <div class="phone-grid">
                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/echo_show_15_1-1000x1000.jpg" alt="Amazon Echo Show 15">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Amazon Echo Show 15</h3>
                                <p class="phone-description">15-дюймовый сенсорный экран, камера 13 МП для видеозвонков, управление всеми устройствами умного дома.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Экран 15"</li>
                                    <li class="feature-item">Камера 13 МП</li>
                                    <li class="feature-item">Управление домом</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/unnamed.jpg" alt="Google Nest Hub Max 3">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Google Nest Hub Max 3</h3>
                                <p class="phone-description">10-дюймовый дисплей, встроенная камера с отслеживанием движений, интеграция с Google сервисами.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Дисплей 10"</li>
                                    <li class="feature-item">Google Assistant</li>
                                    <li class="feature-item">Распознавание жестов</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/apple_homepod_mini_white_1-400x400.webp" alt="Apple HomePod 3">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Apple HomePod 3</h3>
                                <p class="phone-description">Премиум-качество звука, поддержка Spatial Audio, управление HomeKit устройствами.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Качество звука Hi-Fi</li>
                                    <li class="feature-item">Spatial Audio</li>
                                    <li class="feature-item">Apple HomeKit</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </section>

                <section class="category-section">
                    <h2 class="category-title">Роботы-пылесосы и климатическая техника</h2>
                    <p class="category-description">Автоматизация уборки и поддержания комфортного микроклимата.</p>

                    <div class="phone-grid">
                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/iRobot.jpg" alt="iRobot Roomba s9+">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">iRobot Roomba s9+</h3>
                                <p class="phone-description">Система навигации vSLAM, самоочистка контейнера, уборка по расписанию, работа с коврами и паркетом.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Самоочистка</li>
                                    <li class="feature-item">Навигация vSLAM</li>
                                    <li class="feature-item">Мощная всасывание</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/1_767497.jpg" alt="Dyson Purifier Cool">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Dyson Purifier Cool</h3>
                                <p class="phone-description">Очистка воздуха от аллергенов, охлаждение помещения, мониторинг качества воздуха в реальном времени.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Очистка воздуха HEPA</li>
                                    <li class="feature-item">Охлаждение</li>
                                    <li class="feature-item">Мониторинг качества</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/Vacuum.avif" alt="Xiaomi Robot Vacuum X10">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Xiaomi Robot Vacuum X10</h3>
                                <p class="phone-description">Картография LIDAR, моющий модуль, управление через приложение, голосовые команды.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Навигация LIDAR</li>
                                    <li class="feature-item">Мойка полов</li>
                                    <li class="feature-item">Умное приложение</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </section>

                <section class="category-section">
                    <h2 class="category-title">Умное освещение и безопасность</h2>
                    <p class="category-description">Системы для комфортного и безопасного дома.</p>

                    <div class="phone-grid">
                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/philips_hue.jpg" alt="Philips Hue Gradient Lightstrip">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Philips Hue Gradient Lightstrip</h3>
                                <p class="phone-description">Многоцветная световая лента с градиентом, синхронизация с медиа, управление голосом.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Градиентная подсветка</li>
                                    <li class="feature-item">Синхронизация с ТВ</li>
                                    <li class="feature-item">Голосовое управление</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/ring-video-doorbell-4_1.jpg" alt="Ring Video Doorbell Pro 4">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Ring Video Doorbell Pro 4</h3>
                                <p class="phone-description">Видеодомофон с ИИ-распознаванием лиц, ночное видение, двусторонняя связь.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">ИИ-распознавание лиц</li>
                                    <li class="feature-item">Ночное видение</li>
                                    <li class="feature-item">Облачное хранение</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </section>

                <section class="category-section">
                    <h2 class="category-title">Офисная техника и оборудование</h2>
                    <p class="category-description">Продуктивность и комфорт на рабочем месте.</p>

                    <div class="phone-grid">
                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/epson-wf7840-01.jpg" alt="Epson Workforce Pro WF-7840">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Epson Workforce Pro WF-7840</h3>
                                <p class="phone-description">МФУ для офиса, автоматическая двухсторонняя печать, Wi-Fi Direct, облачная печать.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Двухсторонняя печать</li>
                                    <li class="feature-item">Облачная печать</li>
                                    <li class="feature-item">Емкие картриджи</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/eynlpqcueq4aokjm11ko67m8qppvdz849272.webp" alt="Logitech MX Keys Mini + MX Master 3S">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Logitech MX Keys Mini + MX Master 3S</h3>
                                <p class="phone-description">Беспроводные клавиатура и мышь премиум-класса, переключение между устройствами, тихие клики.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Бесшумные клики</li>
                                    <li class="feature-item">Flow технология</li>
                                    <li class="feature-item">Эргономичный дизайн</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/33d213a33a-hi.jpg" alt="Dell UltraSharp 49 Curved Monitor">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Dell UltraSharp 49 Curved Monitor</h3>
                                <p class="phone-description">Изогнутый 49-дюймовый монитор 5120x1440, 120 Гц, USB-C с питанием 90 Вт.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Экран 49" изогнутый</li>
                                    <li class="feature-item">Разрешение 5120x1440</li>
                                    <li class="feature-item">Частота 120 Гц</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </section>

                <section class="category-section">
                    <h2 class="category-title">Кухонная умная техника</h2>
                    <p class="category-description">Интеллектуальные помощники на кухне.</p>

                    <div class="phone-grid">
                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/6913500949.jpg" alt="Instant Pot Pro Plus">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Instant Pot Pro Plus</h3>
                                <p class="phone-description">Мультиварка с Wi-Fi, управление через приложение, 15 программ приготовления, датчик температуры.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Wi-Fi управление</li>
                                    <li class="feature-item">15 программ</li>
                                    <li class="feature-item">Датчик температуры</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/Product-0-I_3b518188-188d-4d4c-990b-0bdee9c89095_1024x1024.webp" alt="Breville Smart Oven Air Fryer">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Breville Smart Oven Air Fryer</h3>
                                <p class="phone-description">Умная духовка с функцией фритюрницы, 13 режимов приготовления, подключение к приложению.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">13 режимов</li>
                                    <li class="feature-item">Функция фритюрницы</li>
                                    <li class="feature-item">Точный контроль температуры</li>
                                </ul>
                            </div>
                        </article>

                        <article class="phone-card">
                            <div class="phone-image-container">
                                <img src="assets/images/Shopify-Product-Coffee-FC-3DCoffee-1_1600x.webp" alt="Smarter Coffee Machine 2.0">
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-name">Smarter Coffee Machine 2.0</h3>
                                <p class="phone-description">Кофемашина с управлением через приложение, помол зерен, настройка крепости, расписание приготовления.</p>
                                <ul class="feature-list">
                                    <li class="feature-item">Управление через приложение</li>
                                    <li class="feature-item">Свежий помол</li>
                                    <li class="feature-item">Расписание приготовления</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </section>
            </main>
        </div>
    </section>
</main>

<?php include "includes/footer.php"; ?>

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

<script>

function switchToRegister() {
    document.getElementById('loginModal').close();
    document.getElementById('registerModal').showModal();
}
function switchToLogin() {
    document.getElementById('registerModal').close();
    document.getElementById('loginModal').showModal();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="JS/script.js"></script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('#navbarSupportedContent');
    
    if (toggler && collapse) {

        toggler.addEventListener('click', function(e) {
            e.stopPropagation();

        });
        

        const navLinks = document.querySelectorAll('#navbarSupportedContent a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (collapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(collapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    } else {
                        collapse.classList.remove('show');
                    }
                }
            });
        });
    }
});

document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function(e) {
    e.stopPropagation();
    const dropdown = this.closest('.catalog-dropdown');
    dropdown.classList.toggle('open');
    const isExpanded = dropdown.classList.contains('open');
    this.setAttribute('aria-expanded', isExpanded);
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('.catalog-dropdown')) {
        const openDropdowns = document.querySelectorAll('.catalog-dropdown.open');
        openDropdowns.forEach(dropdown => {
            dropdown.classList.remove('open');
            dropdown.querySelector('.catalog-dropdown__toggle')?.setAttribute('aria-expanded', 'false');
        });
    }
});

fetch('cart.php?action=get').then(r => r.json()).then(d => {
    const b = document.getElementById('cartBadge');
    if (b && d.count > 0) { 
        b.textContent = d.count; 
        b.style.display = 'flex'; 
    }
});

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
                    document.getElementById('feedbackError').textContent = res.message || 'Ошибка отправки';
                    btn.disabled = false;
                    btn.textContent = 'Отправить заявку';
                }
            })
            .catch(() => {
                document.getElementById('feedbackError').textContent = 'Ошибка соединения';
                btn.disabled = false;
                btn.textContent = 'Отправить заявку';
            });
    });
}


<?php if (!isset($_SESSION['user_id'])): ?>
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault(); 
    const d = new FormData(this); 
    d.append('action', 'login');
    fetch('auth_handler.php', { method: 'POST', body: d }).then(r => r.json()).then(res => {
        if (res.success) location.reload(); 
        else document.getElementById('loginError').textContent = res.message;
    });
});
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    e.preventDefault(); 
    const d = new FormData(this); 
    d.append('action', 'register');
    fetch('auth_handler.php', { method: 'POST', body: d }).then(r => r.json()).then(res => {
        if (res.success) location.reload(); 
        else document.getElementById('registerError').textContent = res.message;
    });
});
<?php endif; ?>
</script>

</body>
</html>