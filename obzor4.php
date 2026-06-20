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
    <title>Фото и видео техника 2026 — ГаджетТриум</title>     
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

<section class="reviews">
    <div class="container">
        <header class="article-header">
            <h1 class="main-title">Фото и видео техника 2026: лучшие камеры и аксессуары</h1>
            <div class="hero-image-container">
                <img class="hero-image" src="assets/images/fotokamera.jpg" alt="Фото и видео техника 2025 года">
            </div>
        </header>

        <main class="review-content">
            <p class="intro-text">В 2026 году технологии фотографии и видеосъемки достигли нового уровня. Мы представляем обзор лучших камер, объективов и аксессуаров для профессионалов и энтузиастов.</p>

            <section class="category-section">
                <h2 class="category-title">Зеркальные и беззеркальные камеры</h2>
                <p class="category-description">Профессиональные фотоаппараты для студийной и репортажной съемки.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/a7v.jpg" alt="Sony α7V">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sony α7V</h3>
                            <p class="phone-description">Полнокадровая беззеркальная камера, 61 МП сенсор, 8K видео, улучшенная стабилизация, автофокус с ИИ.</p>
                            <ul class="feature-list">
                                <li class="feature-item">61 МП сенсор</li>
                                <li class="feature-item">8K видео</li>
                                <li class="feature-item">ИИ автофокус</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/uw8.jpg" alt="Canon EOS R5 Mark II">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Canon EOS R5 Mark II</h3>
                            <p class="phone-description">45 МП полный кадр, 8K RAW видео, Dual Pixel CMOS AF II, защита от пыли и влаги.</p>
                            <ul class="feature-list">
                                <li class="feature-item">45 МП сенсор</li>
                                <li class="feature-item">8K RAW видео</li>
                                <li class="feature-item">Пылевлагозащита</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/orig (5).webp" alt="Fujifilm X-T6">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Fujifilm X-T6</h3>
                            <p class="phone-description">APS-C сенсор 40 МП, классические режимы пленки, ретро-дизайн, 6.5 стопов стабилизации.</p>
                            <ul class="feature-list">
                                <li class="feature-item">APS-C 40 МП</li>
                                <li class="feature-item">Режимы пленки</li>
                                <li class="feature-item">Ретро-дизайн</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Объективы премиум-класса</h2>
                <p class="category-description">Высококачественная оптика для различных видов съемки.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/bbk.jpg" alt="Sony FE 24-70mm f/2.8 GM II">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sony FE 24-70mm f/2.8 GM II</h3>
                            <p class="phone-description">Универсальный зум-объектив, улучшенная оптика, быстрый автофокус, защита от влаги.</p>
                            <ul class="feature-list">
                                <li class="feature-item">24-70mm f/2.8</li>
                                <li class="feature-item">Улучшенная оптика</li>
                                <li class="feature-item">Влагозащита</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/6081.970.jpeg" alt="Canon RF 85mm f/1.2L DS">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Canon RF 85mm f/1.2L DS</h3>
                            <p class="phone-description">Портретный объектив с Defocus Smoothing, кремовое боке, ультразвуковой мотор.</p>
                            <ul class="feature-list">
                                <li class="feature-item">85mm f/1.2</li>
                                <li class="feature-item">Defocus Smoothing</li>
                                <li class="feature-item">Кремовое боке</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/15030.970.jpg" alt="Sigma 35mm f/1.2 DG DN Art">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sigma 35mm f/1.2 DG DN Art</h3>
                            <p class="phone-description">Светосильный фикс, 17 элементов в 12 группах, погодозащита, для полного кадра.</p>
                            <ul class="feature-list">
                                <li class="feature-item">35mm f/1.2</li>
                                <li class="feature-item">17 элементов</li>
                                <li class="feature-item">Погодозащита</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Экшен-камеры и дроны</h2>
                <p class="category-description">Оборудование для экстремальной и аэросъемки.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/images (1).jpg" alt="GoPro Hero 13">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">GoPro Hero 13</h3>
                            <p class="phone-description">Экшен-камера 8K 60fps, улучшенная стабилизация HyperSmooth 6.0, водонепроницаемость 20м.</p>
                            <ul class="feature-list">
                                <li class="feature-item">8K 60fps</li>
                                <li class="feature-item">HyperSmooth 6.0</li>
                                <li class="feature-item">Водонепроницаемость</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/8t.jpg" alt="DJI Mavic 4 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">DJI Mavic 4 Pro</h3>
                            <p class="phone-description">Дрон с камерой 1-дюймовый сенсор, 6K видео, 45 минут полета, система обхода препятствий 360°.</p>
                            <ul class="feature-list">
                                <li class="feature-item">1-дюймовый сенсор</li>
                                <li class="feature-item">6K видео</li>
                                <li class="feature-item">45 минут полета</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Студийное оборудование</h2>
                <p class="category-description">Профессиональное освещение и аксессуары для студии.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/d54.jpg" alt="Godox AD600 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Godox AD600 Pro</h3>
                            <p class="phone-description">Моноблок 600Вт, время перезарядки 0.9с, поддержка TTL, аккумуляторная работа.</p>
                            <ul class="feature-list">
                                <li class="feature-item">600Вт моноблок</li>
                                <li class="feature-item">Время перезарядки 0.9с</li>
                                <li class="feature-item">Поддержка TTL</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/elgato-key-light.jpg" alt="Elgato Key Light Air Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Elgato Key Light Air Pro</h3>
                            <p class="phone-description">Свет для стриминга и видеосъемки, регулировка температуры и яркости, управление через приложение.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Для стриминга</li>
                                <li class="feature-item">Регулировка температуры</li>
                                <li class="feature-item">Управление через приложение</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/manfrotto-carbon.webp" alt="Manfrotto 055 Carbon Fiber Tripod">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Manfrotto 055 Carbon Fiber Tripod</h3>
                            <p class="phone-description">Штатив из углеволокна, нагрузка до 12кг, быстрая блокировка ног, компактное складывание.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Углеволокно</li>
                                <li class="feature-item">Нагрузка 12кг</li>
                                <li class="feature-item">Быстрая блокировка</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Аудиооборудование для видео</h2>
                <p class="category-description">Качественный звук для профессиональной видеосъемки.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/mikrofon.jpg" alt="RØDE Wireless PRO">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">RØDE Wireless PRO</h3>
                            <p class="phone-description">Беспроводная система записи, два передатчика, 32-битный запись, до 8 часов работы.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Два передатчика</li>
                                <li class="feature-item">32-битная запись</li>
                                <li class="feature-item">8 часов работы</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/fbc.jpg" alt="DJI Mic 2">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">DJI Mic 2</h3>
                            <p class="phone-description">Компактная беспроводная микрофонная система, шумоподавление, 250м радиус действия.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Компактная система</li>
                                <li class="feature-item">Шумоподавление</li>
                                <li class="feature-item">Радиус 250м</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/40.jpg" alt="Sennheiser MKE 600">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sennheiser MKE 600</h3>
                            <p class="phone-description">Направленный микрофон для камеры, низкий уровень шума, питание от батареи или фантомное.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Направленный микрофон</li>
                                <li class="feature-item">Низкий уровень шума</li>
                                <li class="feature-item">Двойное питание</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>
        </main>
    </div>
</section>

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

<script>

function switchToRegister() {
    document.getElementById('loginModal').close();
    document.getElementById('registerModal').showModal();
}
function switchToLogin() {
    document.getElementById('registerModal').close();
    document.getElementById('loginModal').showModal();
}

document.addEventListener('DOMContentLoaded', function() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('#navbarSupportedContent');
    
    if (toggler && collapse) {

        toggler.removeEventListener('click', toggler.click);
        
        toggler.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const bsCollapse = bootstrap.Collapse.getInstance(collapse);
            if (bsCollapse) {
                bsCollapse.toggle();
            } else {
                new bootstrap.Collapse(collapse, { toggle: true });
            }
        });
        
        const navLinks = collapse.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                const bsCollapse = bootstrap.Collapse.getInstance(collapse);
                if (bsCollapse && collapse.classList.contains('show')) {
                    bsCollapse.hide();
                } else if (collapse.classList.contains('show')) {
                    collapse.classList.remove('show');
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>

</body>
</html>