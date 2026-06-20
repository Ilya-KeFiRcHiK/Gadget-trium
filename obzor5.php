<?php 
session_start(); 
require_once("connect.php");

$stmt_cat = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);
?> 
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

<nav class=" top-nav container">

       <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
       </ul>
</nav>

<section class="reviews">
    <div class="container">
        <header class="article-header">
            <h1 class="main-title">Лучшая электроника 2026 года: обзор премиум-устройств</h1>
            <div class="hero-image-container">
                <img class="hero-image" src="assets/images/komanda.jpg" alt="Популярные гаджеты 2025 года">
            </div>
        </header>

        <main class="review-content">
            <p class="intro-text">В 2026 году технологии достигли нового уровня. Мы представляем обзор лучших устройств в категориях "умный дом", "персональные гаджеты" и "развлечения".</p>

            <section class="category-section">
                <h2 class="category-title">Умные часы и фитнес-трекеры</h2>
                <p class="category-description">Современные носимые устройства стали полноценными помощниками для здоровья и продуктивности.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/30087312bb.avif" alt="Apple Watch Ultra 3">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Apple Watch Ultra 3</h3>
                            <p class="phone-description">Мощные функции для спорта и приключений, улучшенные датчики здоровья, автономность до 5 дней.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Экран 3000 нит</li>
                                <li class="feature-item">Трекер ЭКГ</li>
                                <li class="feature-item">Глубиномер 100м</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/17262.970.jpg" alt="Samsung Galaxy Watch 7 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Samsung Galaxy Watch 7 Pro</h3>
                            <p class="phone-description">Круглый AMOLED-экран, точные фитнес-трекинги, интеграция с Android-смартфонами.</p>
                            <ul class="feature-list">
                                <li class="feature-item">AMOLED-дисплей</li>
                                <li class="feature-item">Анализ состава тела</li>
                                <li class="feature-item">NFC-платежи</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/Garmin-Fenix-8-Pro-5.jpg" alt="Garmin Fenix 8 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Garmin Fenix 8 Pro</h3>
                            <p class="phone-description">Экстремальная автономность (до 90 дней), навигационные функции премиум-класса.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Автономность 90 дней</li>
                                <li class="feature-item">Топография</li>
                                <li class="feature-item">Спортивные режимы</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Игровые ноутбуки и компьютеры</h2>
                <p class="category-description">Мощные машины для геймеров и профессионалов в 2025 году.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/ROG Strix SCAR 18.png" alt="ASUS ROG Strix Scar 18">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">ASUS ROG Strix Scar 18</h3>
                            <p class="phone-description">RTX 5080, процессор Intel Core i9, экран 18" 240 Гц для максимальной производительности.</p>
                            <ul class="feature-list">
                                <li class="feature-item">RTX 5080</li>
                                <li class="feature-item">240 Гц дисплей</li>
                                <li class="feature-item">Механическая клавиатура</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/orig.webp" alt="Alienware m18 R3">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Alienware m18 R3</h3>
                            <p class="phone-description">Легендарный бренд, кастомная подсветка AlienFX, продвинутая система охлаждения.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Кастомный дизайн</li>
                                <li class="feature-item">Криогенное охлаждение</li>
                                <li class="feature-item">DDR6 память</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/30067822b.avif" alt="MSI Raider GE78 HX">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">MSI Raider GE78 HX</h3>
                            <p class="phone-description">Стильный минималистичный дизайн, топовая начинка для игр и работы.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Минималистичный дизайн</li>
                                <li class="feature-item">Процессор AMD Ryzen 9</li>
                                <li class="feature-item">PCIe 5.0 SSD</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Беспроводные наушники</h2>
                <p class="category-description">Лучшие модели для музыки, звонков и полного погружения.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/30087076bb.avif" alt="Apple AirPods Pro 3">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Apple AirPods Pro 3</h3>
                            <p class="phone-description">Активное шумоподавление нового поколения, пространственное аудио, 8 часов работы.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Новое шумоподавление</li>
                                <li class="feature-item">Пространственное аудио</li>
                                <li class="feature-item">Автономность 8ч</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/pcczxn9.jpg" alt="Sony WF-1000XM6">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sony WF-1000XM6</h3>
                            <p class="phone-description">Эталонное качество звука, технология LDAC, улучшенное шумоподавление.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Качество звука Hi-Res</li>
                                <li class="feature-item">LDAC кодек</li>
                                <li class="feature-item">Адаптивное шумоподавление</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Портативные колонки</h2>
                <p class="category-description">Мощный звук для вечеринок на открытом воздухе и домашнего использования.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/400406801b9.avif" alt="JBL PartyBox Ultimate">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">JBL PartyBox Ultimate</h3>
                            <p class="phone-description">Мощность 1000Вт, световое шоу, водонепроницаемый корпус для вечеринок.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Мощность 1000Вт</li>
                                <li class="feature-item">Световое шоу</li>
                                <li class="feature-item">Водонепроницаемость</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/move2.png" alt="Sonos Move 2">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Sonos Move 2</h3>
                            <p class="phone-description">Премиум-звук, интеграция с умным домом, автономность 24 часа.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Премиум-звук</li>
                                <li class="feature-item">Автономность 24ч</li>
                                <li class="feature-item">Интеграция с умным домом</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </section>

            <section class="category-section">
                <h2 class="category-title">Умные планшеты</h2>
                <p class="category-description">Многофункциональные устройства для работы и развлечений.</p>

                <div class="phone-grid">
                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/ipad-pro-11.webp" alt="iPad Pro M4">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">iPad Pro M4</h3>
                            <p class="phone-description">Новый процессор Apple M4, дисплей MicroLED, поддержка Apple Pencil 3.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Процессор M4</li>
                                <li class="feature-item">Дисплей MicroLED</li>
                                <li class="feature-item">Apple Pencil 3</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/TabS10Ultra.png" alt="Samsung Galaxy Tab S10 Ultra">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Samsung Galaxy Tab S10 Ultra</h3>
                            <p class="phone-description">Большой 14.6" AMOLED-экран, клавиатура в комплекте, режим DeX.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Экран 14.6" AMOLED</li>
                                <li class="feature-item">Режим DeX</li>
                                <li class="feature-item">S Pen в комплекте</li>
                            </ul>
                        </div>
                    </article>

                    <article class="phone-card">
                        <div class="phone-image-container">
                            <img src="assets/images/400419188b.avif" alt="Xiaomi Pad 7 Pro">
                        </div>
                        <div class="phone-content">
                            <h3 class="phone-name">Xiaomi Pad 7 Pro</h3>
                            <p class="phone-description">Соотношение цена/качество, быстрая зарядка 120Вт, 8 динамиков.</p>
                            <ul class="feature-list">
                                <li class="feature-item">Цена/качество</li>
                                <li class="feature-item">Зарядка 120Вт</li>
                                <li class="feature-item">8 динамиков</li>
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


</container>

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

<style>

    .feature-item {
            cursor: default;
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

<script>
    document.querySelector('.catalog-dropdown__toggle').addEventListener('click', function() {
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
      dropdown.querySelector('.catalog-dropdown__toggle').setAttribute('aria-expanded', 'false');
    });
  }
});

document.addEventListener('DOMContentLoaded', function() {
    const scrollButton = document.getElementById('scrollUp');
    const scrollProgress = scrollButton.querySelector('.scroll-progress');
    
    window.addEventListener('scroll', function() {
        const scrollY = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercentage = (scrollY / (documentHeight - windowHeight)) * 100;
        
        if (scrollY > 400) {
            scrollButton.classList.add('show');
            scrollButton.classList.add('show-progress');
            
            const circumference = 2 * Math.PI * 30; 
            const offset = circumference - (scrollPercentage / 100) * circumference;
            scrollProgress.style.strokeDasharray = circumference;
            scrollProgress.style.strokeDashoffset = offset;
        } else {
            scrollButton.classList.remove('show');
            scrollButton.classList.remove('show-progress');
        }
    });
    
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const scrollButton = document.getElementById('scrollUp');
    const scrollProgress = scrollButton.querySelector('.scroll-progress');
    
    window.addEventListener('scroll', function() {
        const scrollY = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercentage = (scrollY / (documentHeight - windowHeight)) * 100;
        
        if (scrollY > 400) {
            scrollButton.classList.add('show');
            scrollButton.classList.add('show-progress');
            
            const circumference = 2 * Math.PI * 30; 
            const offset = circumference - (scrollPercentage / 100) * circumference;
            scrollProgress.style.strokeDasharray = circumference;
            scrollProgress.style.strokeDashoffset = offset;
        } else {
            scrollButton.classList.remove('show');
            scrollButton.classList.remove('show-progress');
        }
    });
    
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const scrollButton = document.getElementById('scrollUp');
    const scrollProgress = scrollButton.querySelector('.scroll-progress');
    
    window.addEventListener('scroll', function() {
        const scrollY = window.pageYOffset;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;
        const scrollPercentage = (scrollY / (documentHeight - windowHeight)) * 100;
        
        if (scrollY > 400) {
            scrollButton.classList.add('show');
            scrollButton.classList.add('show-progress');
            
            const circumference = 2 * Math.PI * 30; 
            const offset = circumference - (scrollPercentage / 100) * circumference;
            scrollProgress.style.strokeDasharray = circumference;
            scrollProgress.style.strokeDashoffset = offset;
        } else {
            scrollButton.classList.remove('show');
            scrollButton.classList.remove('show-progress');
        }
    });
    
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>

<script>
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
                    btn.disabled = false;
                    btn.textContent = 'Отправить заявку';
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.textContent = 'Отправить заявку';
            });
    });
}

</script>

</body>
</html>

<style>

  .image-container {
    width: 1020px;
  }


</style>