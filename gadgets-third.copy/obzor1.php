<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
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
                                <?php foreach ($categories as $category): ?>
                                    <li>
                                        <a href="category.php?id=<?= $category['category_id'] ?>" class="catalog-dropdown__link">
                                            <?= htmlspecialchars($category['category_name']) ?>
                                        </a>
                                    </li>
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
    </nav>

<nav class=" top-nav container">

       <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="sales.html">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.html">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.html">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.html">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.html">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.html">Помощь</a></li>
       </ul>
</nav>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a class="breadcrumb-item" href="index.html">Главная</a></li>
    <li class="breadcrumb-item active" aria-current="page">Обзор 1</li>
  </ol>
</nav>
  
  <div class="catalog-dropdown__menu" id="catalog-dropdown-menu">
    <div class="catalog-dropdown__categories">
      <section class="catalog-dropdown__category">
        <ul class="catalog-dropdown__list">
          <li><a href="#" class="catalog-dropdown__link">Смартфоны</a></li>
          <li><a href="#" class="catalog-dropdown__link">Умные часы</a></li>
          <li><a href="#" class="catalog-dropdown__link">Наушники</a></li>
          <li><a href="#" class="catalog-dropdown__link">Ноутбуки</a></li>
          <li><a href="#" class="catalog-dropdown__link">Планшеты</a></li>
          <li><a href="#" class="catalog-dropdown__link">Портативные колонки</a></li>
          <li><a href="#" class="catalog-dropdown__link">Аксессуары</a></li>

        </ul>
      </section>
    </div>
  </div>
  </div>
    </div>
  </div>
</nav>
</header>
</html>
<container>
    <dialog class="feedback-form-container11" id="feedbackFormContainer11">
    <button class="form-button" onclick="this.closest('.feedback-form-container11').close()">
        <img class="form-img"  src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <div class="feedback-form-header" id="feedbackFormHeader">
        Оставьте свои данные и наш менеджер свяжется с вами
    </div>
    
    <form action="" method="POST" id="feedback-form" class="feedback-form" autocomplete="off" novalidate>
        <label>
            Имя:
            <input type="text" class="name" name="name" id="name" 
                   placeholder="Только буквы, от 1 до 12 символов" 
                   pattern="[A-Za-zА-Яа-яЁё\s]{1,12}" 
                   title="Только буквы (рус/англ), от 1 до 12 символов"
                   required>
            <div class="hint" id="name-hint"></div>
        </label>

        <label>
            Телефон:
            <input type="tel" class="telefon-name" name="phone" id="phone" 
                   placeholder="+7 (___) ___-__-__" 
                   pattern="\+7\s?[\(]{0,1}\d{3}[\)]{0,1}\s?\d{3}[-]{0,1}\d{2}[-]{0,1}\d{2}" 
                   title="Формат: +7 (XXX) XXX-XX-XX"
                   required>
            <div class="hint" id="phone-hint"></div>
        </label>
    
        <button id="submit-btn" type="submit">Отправить</button>
    </form>
</dialog>
<section class="reviews">
    <div class="container">
        <header class="article-header">
            <h1 class="main-title">Топ электроники для дома и офиса 2026</h1>
            <div class="hero-image-container">
                <img class="hero-image" src="assets/images/electronic.jpg" alt="Умная техника для дома 2025 года">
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

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/image 1 (3).png" alt="Xiaomi Smart Speaker Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Xiaomi Smart Speaker Pro</h3>
                            <p class="phone-description">Доступная умная колонка с поддержкой русского языка, управление Xiaomi устройствами.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Поддержка русского</li>
                                <li class="feature-item">Экосистема Xiaomi</li>
                                <li class="feature-item">Ценовая доступность</li>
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

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/Airflyer.jpg" alt="Philips Airfryer XXL">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Philips Airfryer XXL</h3>
                            <p class="phone-description">Приготовление с горячим воздухом без масла, 7 предустановленных программ, дистанционное управление.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Готовит без масла</li>
                                <li class="feature-item">7 программ</li>
                                <li class="feature-item">Умное управление</li>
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
</container>

<dialog class="form-container" id="formModal">
    <button class="form-button" onclick="this.closest('.form-container').close()">
        <img class="form-img"  src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    
    <form class="form">
      <span class="title">Форма регистрации</span>
        <input type="text" class="input" placeholder="Введите ваше имя">
        <input type="email" class="input" placeholder="Введите вашу почту">
        <input type="text" class="input" placeholder="Введите ваш номер телефона">
                <div class="Gender">
          <h5 class="pol">Выберите ваш пол</h5>
          <div class="home-wrap">
          <input type="radio" name="gender1" class="gender1" id="gender1">
          <label for="gender1">Мужской</label>  
          </div>
          <div class="home-wrap">
          <input type="radio" name="gender2" class="gender2" id="gender2">
          <label for="gender2">Женский</label>  
          </div>
        </div>
        <input type="password" class="input" placeholder="Введите ваш пароль"> 

      <span class="sub">Вы уже зарегистрированы? <a href="sign-in.html">Войти</a></span>
        <button>Зарегистрироваться</button>
    </form>
</dialog>

<dialog class="form-container-2" id="formModal-2">
    <button class="form-button" onclick="this.closest('.form-container-2').close()">
        <img class="form-img"  src="assets/images/Krestiksvgpng.ru_.png" alt="">
    </button>
    <form class="form">
      <span class="title">Форма входа</span>
        <input type="email" class="input" placeholder="Введите вашу почту">
        </div>
        <input type="password" class="input" placeholder="Введите ваш пароль"> 

      <span class="sub">Вы уже есть аккаунт? <a href="registration.html">Войти</a></span>
        <button>войти</button>
    </form>
</dialog>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" 
        class="feedback-toggle-btn" 
        id="feedbackToggleBtn"
        aria-label="Открыть форму обратной связи">
</button>

    <!-- <div class="overlay" id="overlay"></div> -->

    <dialog class="feedback-dialog" id="feedbackFormContainer11">
    <div class="feedback-dialog__inner">
        <button class="feedback-dialog__close" onclick="this.closest('.feedback-dialog').close()" aria-label="Закрыть">✕</button>
        <div class="feedback-dialog__icon">💬</div>
        <h2 class="feedback-dialog__title">Обратная связь</h2>
        <p class="feedback-dialog__subtitle">Оставьте данные — менеджер свяжется с вами в течение 15 минут</p>
        <form action="" method="POST" id="feedback-form" class="feedback-dialog__form" autocomplete="off" novalidate="">
            <div class="feedback-dialog__field">
                <label class="feedback-dialog__label" for="name">Ваше имя</label>
                <input class="feedback-dialog__input" type="text" name="name" id="name" placeholder="Иван" pattern="[A-Za-zА-Яа-яЁё\s]{1,12}" required="">
                <div class="feedback-dialog__hint" id="name-hint"></div>
            </div>
            <div class="feedback-dialog__field">
                <label class="feedback-dialog__label" for="phone">Номер телефона</label>
                <input class="feedback-dialog__input" type="tel" name="phone" id="phone" placeholder="+7 (___) ___-__-__" required="">
                <div class="feedback-dialog__hint" id="phone-hint"></div>
            </div>
            <button id="submit-btn" class="feedback-dialog__submit" type="submit">Отправить заявку</button>
        </form>
    </div>
</dialog>

<dialog class="auth-dialog" id="registerModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <div class="auth-dialog__logo"></div>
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
                <label>Телефон <span style="color:#aaa;font-weight:400">(необязательно)</span></label>
                <input type="tel" name="phone" placeholder="+7 999 000 00 00">
            </div>
            <div class="auth-dialog__field">
                <label>Пароль</label>
                <input type="password" name="password" placeholder="Минимум 6 символов" required>
            </div>
            <div class="auth-dialog__error" id="registerError"></div>
            <button type="submit" class="auth-dialog__submit" id="registerBtn">Зарегистрироваться</button>
        </form>
    </div>
</dialog>

<dialog class="auth-dialog" id="loginModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">✕</button>
        <div class="auth-dialog__logo"></div>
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
            <div class="auth-dialog__error" id="loginError"></div>
            <button type="submit" class="auth-dialog__submit" id="loginBtn">Войти</button>
        </form>
    </div>
</dialog>

<style>
    .auth-dialog{border:none;border-radius:24px;padding:0;width:420px;max-width:95vw;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);margin:0;}
.auth-dialog::backdrop{background:rgba(0,0,0,.5);backdrop-filter:blur(4px);}
.auth-dialog__inner{padding:40px 36px 36px;background:#fff;position:relative;text-align:center;}
.auth-dialog__close{position:absolute;top:16px;right:16px;background:#f1f3f5;border:none;border-radius:50%;width:32px;height:32px;font-size:14px;cursor:pointer;color:#555;line-height:32px;transition:background .2s,color .2s;}
.auth-dialog__close:hover{background:#dc3545;color:white;}
.auth-dialog__logo{font-size:40px;margin-bottom:12px;}
.auth-dialog__title{font-size:22px;font-weight:700;color:#1a1a1a;margin-bottom:20px;text-transform:none;}
.auth-dialog__form{display:flex;flex-direction:column;gap:14px;}
.auth-dialog__field{text-align:left;}
.auth-dialog__field label{display:block;font-size:13px;font-weight:600;color:#444;margin-bottom:5px;}
.auth-dialog__field input{width:100%;padding:11px 14px;border:2px solid #e9ecef;border-radius:12px;font-size:15px;outline:none;transition:border-color .2s;box-sizing:border-box;}
.auth-dialog__field input:focus{border-color:#dc3545;box-shadow:0 0 0 4px rgba(220,53,69,.1);}
.auth-dialog__error{font-size:13px;color:#dc3545;min-height:18px;text-align:left;}
.auth-dialog__submit{width:100%;padding:13px;background:linear-gradient(135deg,#dc3545,#c82333);color:white;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;}
/* .product-card {width: 23%;} */
</style>

<script>
    document.querySelector('.catalog-dropdown__toggle').addEventListener('click', function() {
  const dropdown = this.closest('.catalog-dropdown');
  dropdown.classList.toggle('open');
  
  // Обновляем aria-атрибуты
  const isExpanded = dropdown.classList.contains('open');
  this.setAttribute('aria-expanded', isExpanded);
});

// Закрытие при клике вне dropdown
document.addEventListener('click', function(e) {
  if (!e.target.closest('.catalog-dropdown')) {
    const openDropdowns = document.querySelectorAll('.catalog-dropdown.open');
    openDropdowns.forEach(dropdown => {
      dropdown.classList.remove('open');
      dropdown.querySelector('.catalog-dropdown__toggle').setAttribute('aria-expanded', 'false');
    });
  }
});

        const feedbackToggleBtn = document.getElementById('feedbackToggleBtn');
        const feedbackFormContainer = document.getElementById('feedbackFormContainer');
        const overlay = document.getElementById('overlay');
        const closeBtn = document.getElementById('closeBtn');
        const feedbackForm = document.getElementById('feedback-form');
        const nameInput = document.getElementById('name');
        const phoneInput = document.getElementById('phone');
        const nameHint = document.getElementById('name-hint');
        const phoneHint = document.getElementById('phone-hint');

        // Открытие формы
        feedbackToggleBtn.addEventListener('click', () => {
            feedbackFormContainer.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Закрытие формы
        function closeForm() {
            feedbackFormContainer.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        closeBtn.addEventListener('click', closeForm);
        overlay.addEventListener('click', closeForm);

        // Валидация в реальном времени
        nameInput.addEventListener('input', function() {
            if (this.validity.valid) {
                nameHint.textContent = '✓ Корректное имя';
                nameHint.style.color = '#2ecc71';
            } else {
                nameHint.textContent = 'Только буквы (рус/англ), от 1 до 12 символов';
                nameHint.style.color = '#e74c3c';
            }
        });

        phoneInput.addEventListener('input', function() {
            if (this.validity.valid) {
                phoneHint.textContent = '✓ Корректный номер';
                phoneHint.style.color = '#2ecc71';
            } else {
                phoneHint.textContent = 'Формат: +7 (XXX) XXX-XX-XX';
                phoneHint.style.color = '#e74c3c';
            }
        });

        // Обработка отправки формы
        feedbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (nameInput.validity.valid && phoneInput.validity.valid) {
                // Имитация отправки
                const submitBtn = document.getElementById('submit-btn');
                submitBtn.textContent = 'Отправка...';
                submitBtn.disabled = true;
                
                setTimeout(() => {
                    alert('Форма успешно отправлена! Мы свяжемся с вами в ближайшее время.');
                    feedbackForm.reset();
                    nameHint.textContent = '';
                    phoneHint.textContent = '';
                    submitBtn.textContent = 'Отправить';
                    submitBtn.disabled = false;
                    closeForm();
                }, 1500);
            }
        });

        // Маска для телефона
        phoneInput.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            e.target.value = '+7' + (x[2] ? ' (' + x[2] : '') + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
        });

        // Закрытие по ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeForm();
            }
        });

// Функционал кнопки
document.addEventListener('DOMContentLoaded', function() {
    const scrollButton = document.getElementById('scrollUp');
    const scrollProgress = scrollButton.querySelector('.scroll-progress');
    
    // Показывать/скрывать кнопку при прокрутке
    window.addEventListener('scroll', function() {
        const scrollY = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercentage = (scrollY / (documentHeight - windowHeight)) * 100;
        
        if (scrollY > 400) {
            scrollButton.classList.add('show');
            scrollButton.classList.add('show-progress');
            
            // Обновление индикатора прогресса
            const circumference = 2 * Math.PI * 30; // радиус кнопки
            const offset = circumference - (scrollPercentage / 100) * circumference;
            scrollProgress.style.strokeDasharray = circumference;
            scrollProgress.style.strokeDashoffset = offset;
        } else {
            scrollButton.classList.remove('show');
            scrollButton.classList.remove('show-progress');
        }
    });
    
    // Плавная прокрутка наверх
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        
        // Микро-анимация при клике
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});

 // Получаем элементы
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const modalOverlay = document.getElementById('modalOverlay');
        
        // Открытие модального окна
        openModalBtn.addEventListener('click', function() {
            modalOverlay.style.display = 'flex';
        });
        
        // Закрытие модального окна при клике на крестик
        closeModalBtn.addEventListener('click', function() {
            modalOverlay.style.display = 'none';
        });
        
        // Закрытие модального окна при клике вне формы
        modalOverlay.addEventListener('click', function(event) {
            if (event.target === modalOverlay) {
                modalOverlay.style.display = 'none';
            }
        });
        
        // Закрытие модального окна при нажатии клавиши Esc
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                modalOverlay.style.display = 'none';
            }
        });

</script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Initialize Swiper -->
   <script>
    var swiper = new Swiper(".swiper-sell", {
      slidesPerView: 1,
      spaceBetween: 30,
      freeMode: false,
      autoplay: {
        delay: 5000,
      },
    });

    // Функционал кнопки
document.addEventListener('DOMContentLoaded', function() {
    const scrollButton = document.getElementById('scrollUp');
    const scrollProgress = scrollButton.querySelector('.scroll-progress');
    
    // Показывать/скрывать кнопку при прокрутке
    window.addEventListener('scroll', function() {
        const scrollY = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercentage = (scrollY / (documentHeight - windowHeight)) * 100;
        
        if (scrollY > 400) {
            scrollButton.classList.add('show');
            scrollButton.classList.add('show-progress');
            
            // Обновление индикатора прогресса
            const circumference = 2 * Math.PI * 30; // радиус кнопки
            const offset = circumference - (scrollPercentage / 100) * circumference;
            scrollProgress.style.strokeDasharray = circumference;
            scrollProgress.style.strokeDashoffset = offset;
        } else {
            scrollButton.classList.remove('show');
            scrollButton.classList.remove('show-progress');
        }
    });
    
    // Плавная прокрутка наверх
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        
        // Микро-анимация при клике
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});
  </script>
  <script src="JS/script.js"></script>
</body>
</html>

<style>

  .image-container {
    width: 1020px;
  }


</style>