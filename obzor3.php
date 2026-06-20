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
    <title>Гейминг и VR — ГаджетТриум</title>     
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
            <h1 class="main-title">Гейминг и VR: топ игровых устройств 2026 года</h1>
            <div class="hero-image-container">
                <img class="hero-image" src="assets/images/vr.jpg" alt="Игровые устройства и VR 2025 года">
            </div>
        </header>

        <main class="review-content">
            <p class="intro-text">В 2026 году игровая индустрия предлагает невероятные устройства для погружения в виртуальные миры. Мы представляем обзор лучших гейминг-гаджетов и VR-оборудования.</p>

            <section class="category-section">
                <h2 class="category-title">Игровые консоли нового поколения</h2>
                <p class="category-description">Мощные домашние консоли для самых требовательных игроков.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/playstation5.avif" alt="PlayStation 5 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">PlayStation 5 Pro</h3>
                            <p class="phone-description">Мощнейший апгрейд легендарной консоли, поддержка 8K/120fps, улучшенный DualSense 3, SSD 2TB.</p>
                            <ul class="feature-list">
                                <li class="feature-item">8K/120fps</li>
                                <li class="feature-item">DualSense 3</li>
                                <li class="feature-item">SSD 2TB</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/controller.png" alt="Xbox Series X">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Xbox Series X</h3>
                            <p class="phone-description">Новая флагманская консоль Microsoft, технология DirectML для ИИ, Game Pass Ultimate в комплекте.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Технология DirectML</li>
                                <li class="feature-item">Game Pass Ultimate</li>
                                <li class="feature-item">Поддержка облачного гейминга</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/nintendo.webp" alt="Nintendo Switch 2">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Nintendo Switch 2</h3>
                            <p class="phone-description">Гибридная консоль нового поколения, OLED-экран 8 дюймов, обратная совместимость, улучшенная графика.</p>
                            <ul class="feature-list">
                                <li class="feature-item">OLED-экран 8"</li>
                                <li class="feature-item">Обратная совместимость</li>
                                <li class="feature-item">Гибридный дизайн</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">VR и AR очки нового поколения</h2>
                <p class="category-description">Иммерсивные технологии для полного погружения в виртуальную реальность.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/stimes-2untitled.jpg" alt="Meta Quest 4">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Meta Quest 4</h3>
                            <p class="phone-description">Беспроводные VR-очки с улучшенными контроллерами, разрешение 8K на глаз, автономность 5 часов.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Разрешение 8K</li>
                                <li class="feature-item">Беспроводные</li>
                                <li class="feature-item">Автономность 5ч</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/e2242097.webp" alt="Apple Vision Pro 2">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Apple Vision Pro 2</h3>
                            <p class="phone-description">Премиум AR/VR очки от Apple, процессор M3, продвинутое отслеживание глаз и жестов.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Процессор M3</li>
                                <li class="feature-item">Отслеживание глаз</li>
                                <li class="feature-item">Экосистема Apple</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/ba7b4.jpg" alt="HTC Vive Ultra">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">HTC Vive Ultra</h3>
                            <p class="phone-description">Профессиональные VR-очки для киберспорта, частота обновления 144 Гц, отслеживание всего тела.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Частота 144 Гц</li>
                                <li class="feature-item">Отслеживание тела</li>
                                <li class="feature-item">Для киберспорта</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Игровые контроллеры и аксессуары</h2>
                <p class="category-description">Продвинутые устройства управления для максимального комфорта.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/Scuf.png" alt="SCUF Reflex Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">SCUF Reflex Pro</h3>
                            <p class="phone-description">Профессиональный контроллер с настраиваемыми задними лепестками, магнитные триггеры, сменные модули.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Настраиваемые лепестки</li>
                                <li class="feature-item">Магнитные триггеры</li>
                                <li class="feature-item">Профессиональный уровень</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/800x600-razer.png" alt="Razer Turret V2">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Razer Turret V2</h3>
                            <p class="phone-description">Игровая клавиатура и мышь для консолей, беспроводное соединение 2.4 ГГц, подсветка Chroma RGB.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Клавиатура + мышь</li>
                                <li class="feature-item">Подсветка Chroma</li>
                                <li class="feature-item">Для консолей</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Игровые мониторы и телевизоры</h2>
                <p class="category-description">Дисплеи с минимальной задержкой для конкурентного гейминга.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/main2.jpg" alt="Samsung Odyssey G10">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Samsung Odyssey G10</h3>
                            <p class="phone-description">Изогнутый 49-дюймовый монитор 240 Гц, разрешение 5120x1440, технология Quantum HDR.</p>
                            <ul class="feature-list">
                                <li class="feature-item">49" изогнутый</li>
                                <li class="feature-item">240 Гц</li>
                                <li class="feature-item">Quantum HDR</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/gallery-03.avif" alt="LG OLED Gaming TV">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">LG OLED Gaming TV</h3>
                            <p class="phone-description">65-дюймовый OLED телевизор для гейминга, 4K/144 Гц, NVIDIA G-SYNC, задержка 1 мс.</p>
                            <ul class="feature-list">
                                <li class="feature-item">65" OLED</li>
                                <li class="feature-item">144 Гц</li>
                                <li class="feature-item">NVIDIA G-SYNC</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/B22FF0CB6BC9.png" alt="ASUS ROG Swift PG32UQX">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">ASUS ROG Swift PG32UQX</h3>
                            <p class="phone-description">32-дюймовый 4K монитор 144 Гц, Mini-LED подсветка, DisplayHDR 1400, NVIDIA Reflex.</p>
                            <ul class="feature-list">
                                <li class="feature-item">4K Mini-LED</li>
                                <li class="feature-item">144 Гц</li>
                                <li class="feature-item">DisplayHDR 1400</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Игровые аксессуары и стриминг</h2>
                <p class="category-description">Оборудование для стримеров и улучшения игрового процесса.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/PCM0015911-000.webp" alt="Elgato Stream Deck XL">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Elgato Stream Deck XL</h3>
                            <p class="phone-description">32 программируемые LCD-кнопки для стримеров, интеграция с OBS, Twitch и YouTube.</p>
                            <ul class="feature-list">
                                <li class="feature-item">32 программируемые кнопки</li>
                                <li class="feature-item">Интеграция с OBS</li>
                                <li class="feature-item">Для стримеров</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/7544233107.jpg" alt="Blue Yeti Nano Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Blue Yeti Nano Pro</h3>
                            <p class="phone-description">USB-микрофон для стриминга, 4 режима записи, встроенный усилитель, RGB-подсветка.</p>
                            <ul class="feature-list">
                                <li class="feature-item">4 режима записи</li>
                                <li class="feature-item">RGB-подсветка</li>
                                <li class="feature-item">Для стриминга</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/bc323caa-hi.jpg" alt="Secretlab Titan Evo 2025">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Secretlab Titan Evo 2025</h3>
                            <p class="phone-description">Эргономичное игровое кресло премиум-класса, адаптивная поясничная поддержка, магнитные подушки.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Адаптивная поддержка</li>
                                <li class="feature-item">Магнитные подушки</li>
                                <li class="feature-item">Эргономичный дизайн</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>
        </main>
    </div>
</section>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

<?php include "includes/footer.php"; ?>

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