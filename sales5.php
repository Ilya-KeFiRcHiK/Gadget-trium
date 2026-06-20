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
    <title>Новая бонусная программа — ГаджетТриум</title>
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
        </div>
    </nav>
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
</header>

<div class="traind-section">
    <div class="traind">
        <div class="traind-hero">
            <div class="traind-hero-content">
                <div class="traind-text-card">
                    <h2 class="traind-title">Новая бонусная программа</h2>
                </div>
            </div>
            <div class="traind-image-container">
                <img class="traind-image" src="assets/images/8997262.jpg" alt="Новая бонусная программа" loading="lazy">
                <div class="traind-image-overlay" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</div>

<section class="container" style="margin-top:48px;margin-bottom:60px;">
    <div class="text-center mb-5">
        <span style="display:inline-block; cursor: default;background:rgba(220,53,69,.1);color:#dc3545;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;padding:5px 16px;border-radius:20px;margin-bottom:14px;">Программа лояльности</span>
        <h2 style="font-size:32px;font-weight:800;text-transform:none;margin-bottom:12px;">Копи бонусы — трать на покупки</h2>
        <p style="color:#888;font-size:16px;max-width:560px;margin:0 auto;">За каждую покупку начисляем бонусные рубли. Оплачивай ими до 30% стоимости следующего заказа.</p>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-6">
            <div style="background:white;border-radius:20px;padding:28px 20px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;">
                <div style="width:56px;cursor: default;height:56px;background:linear-gradient(135deg,#dc3545,#c82333);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:24px;">&#128722;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Совершите покупку</div>
                <div style="font-size:1.2rem;color:#888;line-height:1.5;">Купите любой товар в нашем магазине</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div style="background:white;cursor: default; border-radius:20px;padding:28px 20px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;">
                <div style="width:56px;cursor: default;height:56px;background:linear-gradient(135deg,#dc3545,#c82333);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:24px;">&#11088;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Получите бонусы</div>
                <div style="font-size:1.2rem;color:#888;line-height:1.5;">5% от суммы заказа зачисляется на бонусный счёт</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div style="background:white;border-radius:20px;padding:28px 20px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;">
                <div style="width:56px;cursor: default;height:56px;background:linear-gradient(135deg,#dc3545,#c82333);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:24px;">&#128176;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Копите баланс</div>
                <div style="font-size:1.2rem;color:#888;line-height:1.5;">Бонусы не сгорают и накапливаются без ограничений</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div style="background:white;border-radius:20px;padding:28px 20px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;">
                <div style="width:56px;cursor: default;height:56px;background:linear-gradient(135deg,#dc3545,#c82333);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:24px;">&#127873;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Оплачивайте бонусами</div>
                <div style="font-size:1.2rem;color:#888;line-height:1.5;">До 30% стоимости любого заказа можно оплатить бонусами</div>
            </div>
        </div>
    </div>
    <h3 style="font-size:22px;font-weight:700;text-align:center;margin-bottom:24px;text-transform:none;">Уровни программы</h3>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.06);border-top:4px solid #adb5bd;">
                <div style="font-size:13px;font-weight:700;color:#adb5bd;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">Старт</div>
                <div style="font-size:28px;font-weight:800;margin-bottom:4px;">5%</div>
                <div style="font-size:14px;color:#888;margin-bottom:16px;">кэшбэк бонусами</div>
                <div style="font-size:1.2rem;color:#555;border-top:1px solid #f1f3f5;padding-top:14px;">Для всех новых покупателей.<br>Сумма покупок: от 0 &#8381;</div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.06);border-top:4px solid #dc3545;">
                <div style="font-size:13px;font-weight:700;color:#dc3545;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">Серебро</div>
                <div style="font-size:28px;font-weight:800;margin-bottom:4px;">7%</div>
                <div style="font-size:14px;color:#888;margin-bottom:16px;">кэшбэк бонусами</div>
                <div style="font-size:1.2rem;color:#555;border-top:1px solid #f1f3f5;padding-top:14px;">Приоритетная поддержка.<br>Сумма покупок: от 30 000 &#8381;</div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:20px;padding:28px;box-shadow:0 8px 24px rgba(0,0,0,.15);border-top:4px solid #ffd700;">
                <div style="font-size:13px;font-weight:700;color:#ffd700;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;">Золото</div>
                <div style="font-size:28px;font-weight:800;margin-bottom:4px;color:white;">10%</div>
                <div style="font-size:14px;color:rgba(255,255,255,.7);margin-bottom:16px;">кэшбэк бонусами</div>
                <div style="font-size:1.2rem;color:rgba(255,255,255,.7);border-top:1px solid rgba(255,255,255,.15);padding-top:14px;">Эксклюзивные предложения.<br>Сумма покупок: от 100 000 &#8381;</div>
            </div>
        </div>
    </div>
    <div style="background:linear-gradient(135deg,#dc3545,#c82333); cursor: default;border-radius:20px;padding:36px;text-align:center;color:white;">
        <div style="font-size:36px;margin-bottom:12px;">&#127881;</div>
        <h3 style="font-size:22px;font-weight:800;margin-bottom:10px;text-transform:none;">300 бонусов за первый заказ</h3>
        <p style="opacity:.85;font-size:15px;margin-bottom:24px;max-width:480px;margin-left:auto;margin-right:auto;">Зарегистрируйтесь и сделайте первый заказ — получите 300 приветственных бонусов на счёт сразу после оформления.</p>
        <a href="catalog.php" style="display:inline-block;background:white;color:#dc3545;font-weight:700;font-size:15px;padding:13px 36px;border-radius:14px;text-decoration:none;">Перейти в каталог</a>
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

document.querySelector('.navbar-toggler')?.addEventListener('click', function(e) {
    e.stopPropagation();
    const target = document.querySelector(this.getAttribute('data-bs-target'));
    if (target && target.classList) {
        target.classList.toggle('show');
    }
});

document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function(e) {
    e.stopPropagation();
    this.closest('.catalog-dropdown').classList.toggle('open');
});

document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});


document.querySelectorAll('.navbar-nav .nav-link, .catalog-dropdown__link').forEach(link => {
    link.addEventListener('click', () => {
        const collapse = document.querySelector('#navbarSupportedContent');
        if (collapse && collapse.classList.contains('show')) {
            collapse.classList.remove('show');
        }
    });
});

(function() {
    const target = new Date();
    target.setDate(target.getDate() + 7);
    target.setHours(23, 59, 59, 999);
    function update() {
        const diff = target - new Date();
        if (diff <= 0) { 
            const el = document.getElementById('countdown');
            if (el) el.textContent = 'Акция завершена!'; 
            return; 
        }
        const d = Math.floor(diff / 86400000), h = Math.floor((diff % 86400000) / 3600000),
              m = Math.floor((diff % 3600000) / 60000), s = Math.floor((diff % 60000) / 1000);
        const el = document.getElementById('countdown');
        if (el) el.textContent = d + 'д ' + h + 'ч ' + m + 'м ' + s + 'с';
    }
    update(); 
    setInterval(update, 1000);
})();

document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('scrollUp');
    if (!btn) return;
    window.addEventListener('scroll', () => { 
        if (window.scrollY > 400) btn.classList.add('show'); 
        else btn.classList.remove('show'); 
    });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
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
            .then(r => r.json()).then(res => {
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
            }).catch(() => {
                btn.disabled = false; 
                btn.textContent = 'Отправить заявку';
            });
    });
}

<?php if (!isset($_SESSION['user_id'])): ?>
function switchToRegister() { 
    document.getElementById('loginModal').close(); 
    document.getElementById('registerModal').showModal(); 
}
function switchToLogin() { 
    document.getElementById('registerModal').close(); 
    document.getElementById('loginModal').showModal(); 
}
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
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>