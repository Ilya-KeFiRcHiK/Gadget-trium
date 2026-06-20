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
    <title>Вакансии — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
             box-sizing: border-box; 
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
        

        .vacancy-hero {
            background-color: #f8f9fa;
            padding: 80px 0 70px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .vacancy-hero::before {
            content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
        }

        .vacancy-hero .container { position: relative; z-index: 1; }
        .vacancy-hero h1 {
            font-size: 2rem;
            font-weight: 800;
            color: black;
            margin-bottom: 16px;
            text-transform: none;
            line-height: 1.1;
        }
        .vacancy-hero p {
            font-size: 18px;
            color: black;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.65;
        }

        .vacancy-wrap {
            max-width: 880px;
            margin: 0 auto;
            padding: 52px 20px 90px;
        }

        .vacancy-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding-bottom: 28px;
            margin-bottom: 28px;
            border-bottom: 2px solid #f1f3f5;
        }
        .vacancy-title {
            font-size: 22px;
            font-weight: 800;
            color: #111;
            margin: 0;
            text-transform: none;
            line-height: 1.3;
        }
        .vacancy-salary {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: #fff;
            padding: 10px 26px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 16px;
            white-space: nowrap;
            box-shadow: 0 4px 16px rgba(220,53,69,.38);
            flex-shrink: 0;
        }

        .vacancy-card > p {
            font-size: 16px;
            color: #555;
            line-height: 1.8;
            margin: 0 0 4px;
        }

        .highlight {
            background: #fff5f5;
            border-left: 4px solid #dc3545;
            padding: 20px 24px;
            border-radius: 0 16px 16px 0;
            color: #444;
            font-size: 15px;
            line-height: 1.8;
            margin: 28px 0;
            box-shadow: 0 2px 10px rgba(220,53,69,.07);
        }

        .vacancy-section-title {
            font-size: 16px;
            font-weight: 700;
            color: #111;
            margin: 36px 0 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .vacancy-section-title::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 20px;
            background: linear-gradient(180deg, #dc3545, #c82333);
            border-radius: 2px;
            flex-shrink: 0;
        }

        .vacancy-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .vacancy-card ul li {
            position: relative;
            padding-left: 24px;
            margin-bottom: 12px;
            font-size: 15px;
            color: #444;
            line-height: 1.6;
        }
        .vacancy-card ul li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 7px;
            width: 8px;
            height: 8px;
            background: #dc3545;
            border-radius: 50%;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .benefit-item {
            background: #f8f9fa;
            border: 1.5px solid #f0f0f0;
            border-radius: 14px;
            padding: 14px 18px 14px 46px;
            font-size: 14px;
            color: #333;
            font-weight: 500;
            line-height: 1.5;
            position: relative;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }
        .benefit-item:hover {
            border-color: #dc3545;
            box-shadow: 0 4px 14px rgba(220,53,69,.12);
            transform: translateY(-2px);
        }
        .benefit-item::before {
            content: '';
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            background: #dc3545;
            border-radius: 50%;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 10'%3E%3Cpath d='M1 5l3.5 3.5L11 1' stroke='white' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 12px;
        }

        .apply-btn {
            display: inline-block;
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: 2px solid #dc3545;
            color: #fff;
            padding: 16px 52px;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 40px;
            transition: transform .2s, box-shadow .2s, opacity .2s;
        }
        .apply-btn:hover {
            opacity: .93;
            color: #fff;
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
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<div class="vacancy-hero">
    <div class="container">
        <h1>Вакансии</h1>
        <p>Присоединяйтесь к команде ГаджетТриум — работайте с лучшими технологиями</p>
    </div>
</div>

<div class="vacancies-container">
    <div class="vacancy-card">
        <h2>Продавец-консультант в магазин электроники</h2>
        <p><strong>от 60 000 ₽</strong></p>
        <p>Стань частью нашей команды! Заполните форму, и мы свяжемся с вами.</p>

        <h3>Обязанности:</h3>
        <ul>
            <li>Консультирование покупателей и помощь в выборе техники</li>
            <li>Работа с отчетностью и товаром (прием, учет, маркировка)</li>
        </ul>

        <h3>Требования:</h3>
        <ul>
            <li>Обучаемость, ответственность, коммуникабельность</li>
            <li>Интерес к современным гаджетам</li>
        </ul>

        <h3>Условия:</h3>
        <ul>
            <li>График: 09:00-20:00 (обсуждается)</li>
            <li>Зарплата без задержек, карьерный рост, скидки на технику</li>
        </ul>

    </div>

    <div class="vacancy-card">
        <h2>Водитель-экспедитор</h2>
        <p><strong>от 65 000 ₽</strong></p>
        <p>Требуется ответственный водитель для доставки техники клиентам.</p>

        <h3>Обязанности:</h3>
        <ul>
            <li>Доставка товаров клиентам по городу и области</li>
            <li>Контроль загрузки/разгрузки техники</li>
            <li>Оформление сопроводительных документов</li>
            <li>Соблюдение ПДД и графика доставки</li>
        </ul>

        <h3>Требования:</h3>
        <ul>
            <li>Водительские права категории B от 3 лет</li>
            <li>Знание города и области</li>
            <li>Аккуратность и пунктуальность</li>
            <li>Опыт работы от 1 года</li>
        </ul>

        <h3>Условия:</h3>
        <ul>
            <li>График: 5/2 с 09:00 до 18:00</li>
            <li>Служебный автомобиль</li>
            <li>Оформление по ТК РФ</li>
            <li>Скидки на технику для сотрудников</li>
        </ul>
    </div>

    <div class="vacancy-card">
        <h2>Кладовщик на склад электроники</h2>
        <p><strong>от 50 000 ₽</strong></p>
        <p>Приглашаем кладовщика для работы на современном складе.</p>

        <h3>Обязанности:</h3>
        <ul>
            <li>Прием, размещение и учет товара на складе</li>
            <li>Подготовка заказов к выдаче и отгрузке</li>
            <li>Ведение складской документации в 1С</li>
            <li>Проведение инвентаризаций</li>
        </ul>

        <h3>Требования:</h3>
        <ul>
            <li>Опыт работы кладовщиком от 1 года</li>
            <li>Уверенный пользователь ПК (Excel, 1С)</li>
            <li>Внимательность и ответственность</li>
            <li>Физическая выносливость</li>
        </ul>

        <h3>Условия:</h3>
        <ul>
            <li>График: 2/2 или 5/2 (обсуждается)</li>
            <li>Официальное оформление</li>
            <li>Стабильная зарплата без задержек</li>
            <li>Скидки на технику для сотрудников</li>
        </ul>
    </div>

    <div class="vacancy-card">
        <h2>Специалист технической поддержки</h2>
        <p><strong>от 55 000 ₽</strong></p>
        <p>Приглашаем специалиста для оказания технической поддержки клиентам по продукции.</p>

        <h3>Обязанности:</h3>
        <ul>
            <li>Консультирование клиентов по техническим вопросам продукции</li>
            <li>Диагностика и решение проблем с гаджетами и электроникой</li>
            <li>Обучение клиентов использованию техники</li>
            <li>Ведение документации по обращениям клиентов</li>
        </ul>

        <h3>Требования:</h3>
        <ul>
            <li>Техническое образование или опыт работы с электроникой</li>
            <li>Знание основных операционных систем (Windows, Android, iOS)</li>
            <li>Умение понятно объяснять технические вопросы</li>
            <li>Опыт работы в технической поддержке от 1 года</li>
        </ul>

        <h3>Условия:</h3>
        <ul>
            <li>График: 5/2 с 10:00 до 19:00</li>
            <li>Официальное оформление по ТК РФ</li>
            <li>Обучение за счет компании</li>
            <li>Скидки на технику для сотрудников</li>
            <li>Возможность карьерного роста</li>
        </ul>
    </div>
</div>

<div style="text-align:center;padding:40px 20px 60px;">
    <p style="font-size:16px;color:#555;margin-bottom:20px;">Заинтересовала одна из вакансий? Оставьте заявку — мы свяжемся с вами в течение дня.</p>
    <button class="apply-btn" onclick="document.getElementById('vacancyFormContainer').showModal()" id="vacancyApplyBtn">
        Оставить заявку на вакансию
    </button>
</div>

<dialog class="auth-dialog" id="vacancyFormContainer">
    <div class="auth-dialog__inner" style="max-width:460px;">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <h2 class="auth-dialog__title">Заявка на вакансию</h2>
        <form id="vacancy-form" class="auth-dialog__form" autocomplete="off" novalidate>
            <div class="auth-dialog__field">
                <label>Ваше имя</label>
                <input type="text" name="name" id="vacancy-name" placeholder="Иван Иванов" required>
                <div class="feedback-dialog__hint" id="vacancy-name-hint"></div>
            </div>
            <div class="auth-dialog__field">
                <label>Номер телефона</label>
                <input type="tel" name="phone" id="vacancy-phone" placeholder="+7 999 000 00 00" required>
                <div class="feedback-dialog__hint" id="vacancy-phone-hint"></div>
            </div>
            <div class="auth-dialog__field">
                <label>На какую вакансию претендуете?</label>
                <input type="text" name="vacancy" id="vacancy-field" placeholder="Продавец-консультант">
            </div>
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
            <div class="auth-dialog__error" id="vacancy-error"></div>
            <button id="vacancy-submit-btn" type="submit" class="auth-dialog__submit">Отправить заявку на вакансию</button>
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
            <div class="auth-dialog__error" id="feedbackError"></div>
            <button type="submit" class="auth-dialog__submit" id="submit-btn">Отправить заявку</button>
        </form>
    </div>
</dialog>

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

<style>

li {
    cursor: default;
}

.vacancies-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.vacancy-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.vacancy-card h2 {
    margin: 0 0 10px 0;
    font-size: 22px;
    color: #333;
}

.vacancy-card h3 {
    margin: 15px 0 5px 0;
    font-size: 16px;
    color: #555;
}

.vacancy-card ul {
    margin: 5px 0 10px 0;
    padding-left: 20px;
}

.vacancy-card li {
    margin: 5px 0;
    font-size: 14px;
    color: #666;
}

.apply-btn:hover {
    background: #c82333;
}

dialog {
    border: none;
    border-radius: 12px;
    background: transparent;
}

dialog::backdrop {
    background: rgba(0,0,0,0.5);
}

        @media (max-width: 640px) {
            .vacancies-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .vacancies-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

</style>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});

fetch('cart.php?action=get').then(r => r.json()).then(d => {
    const badge = document.getElementById('cartBadge');
    if (badge && d.count > 0) { badge.textContent = d.count; badge.style.display = 'flex'; }
});

console.log('=== Тест dialog ===');
const testDialog = document.getElementById('feedbackFormContainer11');
if (testDialog) {
    console.log('Dialog найден:', testDialog);
    console.log('showModal type:', typeof testDialog.showModal);
    console.log('open:', testDialog.open);
} else {
    console.error('Dialog НЕ найден!');
}

const feedbackForm = document.getElementById('feedback-form');
if (feedbackForm) {
    console.log('Форма найдена:', feedbackForm);
    feedbackForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name  = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const errEl = document.getElementById('feedback-error');

        if (!name || !phone) {
            if (errEl) { errEl.textContent = 'Заполните имя и телефон'; errEl.style.color = '#dc3545'; }
            return;
        }
        if (errEl) errEl.textContent = '';

        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.textContent = 'Отправка...';

        fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    btn.textContent = '✓ Заявка отправлена';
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
                    if (errEl) { errEl.textContent = res.message || 'Ошибка отправки'; errEl.style.color = '#dc3545'; }
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.textContent = 'Отправить заявку';
                if (errEl) { errEl.textContent = 'Ошибка соединения'; errEl.style.color = '#dc3545'; }
            });
    });
}

const vacancyForm = document.getElementById('vacancy-form');
if (vacancyForm) {
    console.log('Форма вакансии найдена:', vacancyForm);
    vacancyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name  = document.getElementById('vacancy-name').value.trim();
        const phone = document.getElementById('vacancy-phone').value.trim();
        const errEl = document.getElementById('vacancy-error');

        if (!name || !phone) {
            if (errEl) { errEl.textContent = 'Заполните имя и телефон'; errEl.style.color = '#dc3545'; }
            return;
        }
        if (errEl) errEl.textContent = '';

        const btn = document.getElementById('vacancy-submit-btn');
        btn.disabled = true;
        btn.textContent = 'Отправка...';

        fetch('vacancy_handler.php', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    btn.textContent = '✓ Заявка отправлена';
                    btn.style.background = '#dc3545';
                    this.reset();
                    setTimeout(() => {
                        document.getElementById('vacancyFormContainer')?.close();
                        btn.disabled = false;
                        btn.textContent = 'Отправить заявку на вакансию';
                        btn.style.background = '';
                    }, 1500);
                } else {
                    btn.disabled = false;
                    btn.textContent = 'Отправить заявку на вакансию';
                    if (errEl) { errEl.textContent = res.message || 'Ошибка отправки'; errEl.style.color = '#dc3545'; }
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.textContent = 'Отправить заявку на вакансию';
                if (errEl) { errEl.textContent = 'Ошибка соединения'; errEl.style.color = '#dc3545'; }
            });
    });
}

<?php if (!isset($_SESSION['user_id'])): ?>
function switchToRegister() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); }
function switchToLogin() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); }
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const d = new FormData(this); d.append('action', 'login');
    fetch('auth_handler.php', { method: 'POST', body: d }).then(r => r.json()).then(res => {
        if (res.success) location.reload(); else document.getElementById('loginError').textContent = res.message;
    });
});
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const d = new FormData(this); d.append('action', 'register');
    fetch('auth_handler.php', { method: 'POST', body: d }).then(r => r.json()).then(res => {
        if (res.success) location.reload(); else document.getElementById('registerError').textContent = res.message;
    });
});
<?php endif; ?>
</script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>
