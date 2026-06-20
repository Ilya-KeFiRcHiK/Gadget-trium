<?php 
session_start(); 
require_once('connect.php');

$stmt_cat = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['trade_in'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $device = trim($_POST['device'] ?? '');
    $memory = trim($_POST['memory'] ?? '');
    $screen = trim($_POST['screen'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $repairs = trim($_POST['repairs'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (empty($name) || empty($phone) || empty($device)) {
        $error = 'Заполните обязательные поля: имя, телефон и устройство';
    } else {

        $stmt = $db->prepare("INSERT INTO trade_in_requests (name, phone, device, memory, screen_condition, body_condition, repairs, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param('ssssssss', $name, $phone, $device, $memory, $screen, $body, $repairs, $notes);
        
        if ($stmt->execute()) {
            $success = 'Заявка успешно отправлена! Наш менеджер свяжется с вами в ближайшее время.';
        } else {
            $error = 'Ошибка при сохранении заявки. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
     <link rel="stylesheet" href="style.css">
    <style>
        .auth-dialog{
            border:none;
            border-radius:24px;
            padding:0;
            width:480px;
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
            padding:36px 36px 32px;
            background:#fff;
            position:relative;
            text-align:center;
        }

        .auth-dialog__close{
            position:absolute;
            top:14px;
            right:14px;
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
            font-size:36px;
            margin-bottom:10px;
        }

        .auth-dialog__title{
            font-size:20px;
            font-weight:700;
            color:#1a1a1a;
            margin-bottom:6px;
            text-transform:none;
        }

        .auth-dialog__form{
            display:flex;
            flex-direction:column;
            gap:10px;
            text-align:left;
        }

        .auth-dialog__field{
            display:flex;
            flex-direction:column;
            gap:4px;
        }

        .auth-dialog__field label{
            font-size:12px;
            font-weight:600;
            color:#555;
        }

        .auth-dialog__field input,.auth-dialog__field .input{
            width:100%;
            padding:10px 14px;
            border:2px solid #e9ecef;
            border-radius:10px;
            font-size:14px;
            outline:none;
            transition:border-color .2s;
            box-sizing:border-box;
            font-family:inherit;
        }

        .auth-dialog__field input:focus,.auth-dialog__field .input:focus{
            border-color:#dc3545;
            box-shadow:0 0 0 3px rgba(220,53,69,.1);
        }

        .auth-dialog__submit{
            width:100%;
            padding:13px;
            background:linear-gradient(135deg,#dc3545,#c82333);
            color:white;
            border:none;
            border-radius:12px;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            margin-top:6px;
            transition:opacity .2s;
        }

        .auth-dialog__submit:hover{
            opacity:.9;
        }

        .auth-dialog__sub{
            font-size:13px;
            color:#888;
            margin-bottom:16px;
        }

        .auth-dialog__sub a{
            color:#dc3545;
            text-decoration:none;
            font-weight:600;
        }

        .auth-dialog__error{
            font-size:13px;
            color:#dc3545;
            min-height:16px;
        }

        .nav-auth-btn{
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

        .nav-auth-btn:hover{
            background:#dc3545;
            color:white;
        }

        .nav-auth-btn--primary{
            background:#dc3545;
            color:white;
        }

        .nav-user-btn{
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

        .nav-user-btn:hover{
            border-color:#dc3545;
            color:#333;
        }

        .nav-user-avatar{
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

        .nav-user-name{
            font-weight:600;
            font-size:14px;
        }

    </style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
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
</header>
<nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
    
</nav>

<main>
    <div class="traind-section">
        <div class="traind">
            <div class="traind-hero">
                <div class="traind-hero-content">
                    <div class="traind-text-card">
                        <h2 class="traind-title">Летние скидки</h2>
                        <p class="traind-subtitle">Жаркие скидки до 40% на летние гаджеты и&nbsp;аксессуары</p>
                        
                        <ul class="traind-benefits">
                            <li class="traind-benefit">
                                <svg class="traind-icon" width="20" height="20" aria-hidden="true">
                                    <use xlink:href="#icon-check"></use>
                                </svg>
                                Скидка 25% на портативные колонки
                            </li>
                            <li class="traind-benefit">
                                <svg class="traind-icon" width="20" height="20" aria-hidden="true">
                                    <use xlink:href="#icon-check"></use>
                                </svg>
                                Скидка 30% на беспроводные наушники
                            </li>
                            <li class="traind-benefit">
                                <svg class="traind-icon" width="20" height="20" aria-hidden="true">
                                    <use xlink:href="#icon-check"></use>
                                </svg>
                                Скидка 20% на смартфоны и планшеты
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="traind-image-container">
                    <img class="traind-image" src="assets/images/summer.jpg" alt="Летние скидки на гаджеты и аксессуары" loading="lazy">
                </div>
            </div>
        </div>

        <div class="traind-info">
            <div class="traind-info-content">
                <div class="traind-description">
                    <h3 class="traind-info-title">Лето с новыми гаджетами</h3>
                    <p class="traind-info-text">
                        Встречайте лето с новыми технологиями! Портативные колонки для пикников, водонепроницаемые 
                        наушники для спорта, мощные смартфоны для ярких фото — всё это со скидками до 40%.
                    </p>
                    <p class="traind-info-text">
                        Летняя акция действует с 1 июня по 31 августа. Идеальное время обновить свои гаджеты 
                        для активного летнего отдыха и путешествий!
                    </p>
                </div>

                <div class="traind-process">
                    <h3 class="traind-process-title">Летние хиты со скидками</h3>
                    
                    <div class="traind-steps">
                        <div class="traind-step">
                            <div class="traind-step-number">🔊</div>
                            <div class="traind-step-content">
                                <h4 class="traind-step-title">Портативные колонки</h4>
                                <p class="traind-step-desc">JBL, Sony, Xiaomi со скидкой 25%</p>
                            </div>
                        </div>
                        
                        <div class="traind-step">
                            <div class="traind-step-number">🎧</div>
                            <div class="traind-step-content">
                                <h4 class="traind-step-title">Беспроводные наушники</h4>
                                <p class="traind-step-desc">AirPods, Samsung, Honor со скидкой 30%</p>
                            </div>
                        </div>
                        
                        <div class="traind-step">
                            <div class="traind-step-number">📱</div>
                            <div class="traind-step-content">
                                <h4 class="traind-step-title">Смартфоны для фото</h4>
                                <p class="traind-step-desc">iPhone, Samsung, Xiaomi со скидкой 20%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="traind-advantages">
                    <h3 class="traind-advantages-title">Почему летом выгоднее покупать?</h3>
                    <ul class="traind-advantages-list">
                        <li class="traind-advantage">Летние скидки до 40% — лучшие цены сезона</li>
                        <li class="traind-advantage">Бесплатная доставка на дачу и в отпуск</li>
                        <li class="traind-advantage">Водонепроницаемые модели для активного отдыха</li>
                        <li class="traind-advantage">Повышенная автономность для длительных поездок</li>
                    </ul>
                </div>

                <div class="traind-cta">
                    <a href="catalog.php" class="sales-button" style="text-decoration: none; display: inline-block;">Перейти к покупкам</a>
                    <p class="traind-cta-note">Распродажа действует до <strong>31 августа</strong> или до окончания товаров на складе</p>
                </div>
            </div>
        </div>
    </div>

    <svg style="display: none;">
        <symbol id="icon-check" viewBox="0 0 20 20">
            <path d="M7.5 12.5L4.5 9.5L3 11L7.5 15.5L17 6L15.5 4.5L7.5 12.5Z" fill="currentColor"/>
        </symbol>
    </svg>
</main>

<div class="notification" id="successNotification">
    <i class="bi bi-check-circle-fill"></i>
    <div>
        <strong>Заявка отправлена!</strong>
        <div>Наш менеджер свяжется с вами в ближайшее время</div>
    </div>
</div>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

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

        const feedbackToggleBtn = document.getElementById('feedbackToggleBtn');
        const callBtn = document.getElementById('callBtn');
        const feedbackModal = document.getElementById('feedbackModal');
        const closeModal = document.getElementById('closeModal');
        const feedbackForm = document.getElementById('feedbackForm');
        const successNotification = document.getElementById('successNotification');
        
        feedbackToggleBtn.addEventListener('click', () => {
            feedbackModal.style.display = 'flex';
        });
        
        callBtn.addEventListener('click', () => {

            const modalTitle = feedbackModal.querySelector('h2');
            const modalText = feedbackModal.querySelector('p');
            const messageField = document.getElementById('message');
            
            modalTitle.textContent = 'Заказать звонок';
            modalText.textContent = 'Укажите ваши контактные данные и удобное время для звонка';
            messageField.placeholder = 'Укажите удобное время для звонка (например: с 14:00 до 18:00)';
            
            feedbackModal.style.display = 'flex';
        });
        
        closeModal.addEventListener('click', () => {
            feedbackModal.style.display = 'none';
        });
        
        window.addEventListener('click', (e) => {
            if (e.target === feedbackModal) {
                feedbackModal.style.display = 'none';
            }
        });
        
        feedbackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            feedbackModal.style.display = 'none';

            successNotification.style.display = 'flex';
            
            setTimeout(() => {
                successNotification.style.display = 'none';
            }, 5000);

            feedbackForm.reset();
            
            const modalTitle = feedbackModal.querySelector('h2');
            const modalText = feedbackModal.querySelector('p');
            const messageField = document.getElementById('message');
            
            modalTitle.textContent = 'Оставить заявку';
            modalText.textContent = 'Заполните форму ниже и наш менеджер свяжется с вами в ближайшее время';
            messageField.placeholder = 'Укажите интересующую вас технику или вопрос';
        });
        
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9, 11);
            }
            
            e.target.value = value;
        });
        
        const statItems = document.querySelectorAll('.stat-item');
        
        function animateStats() {
            statItems.forEach(item => {
                const rect = item.getBoundingClientRect();
                const isVisible = (rect.top >= 0 && rect.bottom <= window.innerHeight);
                
                if (isVisible) {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }
            });
        }
        
        statItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });
        
        window.addEventListener('scroll', animateStats);

        animateStats();
</script>

  </div>
    </div>
  </div>
</nav>
</header>
<script src="script.js"></script>
<script src="assets/auth.js"></script>

<script>

const feedbackForm = document.getElementById('feedback-form');
if (feedbackForm) {
    feedbackForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = this.querySelector('input[name="name"]').value.trim();
        const phone = this.querySelector('input[name="phone"]').value.trim();
        if (!name || !phone) return;
        
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Отправка...';
        
        fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    btn.textContent = '✓ Отправлено';
                    btn.style.background = '#dc3445';
                    this.reset();
                    setTimeout(() => { 
                        document.getElementById('feedbackFormContainer11')?.close(); 
                        btn.disabled = false; 
                        btn.textContent = 'Отправить'; 
                        btn.style.background = ''; 
                    }, 1500);
                } else {
                    alert(res.message || 'Ошибка отправки');
                    btn.disabled = false;
                    btn.textContent = 'Отправить';
                }
            })
            .catch(() => {
                alert('Ошибка соединения');
                btn.disabled = false;
                btn.textContent = 'Отправить';
            });
    });
}
</script>

</body>
</html>