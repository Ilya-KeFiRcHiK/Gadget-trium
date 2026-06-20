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
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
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
    <div class="help-container">
    <div class="help-header">
        <h1>Согласие на обработку персональных данных</h1>
        <p>Я, Пользователь сайта https://ваш-сайт.рф (далее – «Сайт»), действуя свободно, своей волей и в своем интересе, а также подтверждая свою дееспособность, даю согласие Индивидуальному предпринимателю Кабирову И.Т. (ОГРНИП 316392600093918, ИНН 143516557543, адрес: 236023, г. Калининград, ул. Шиллера, д. 25А) (далее – «Оператор») на обработку своих персональных данных на следующих условиях.</p>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-file-text"></i> Категории обрабатываемых персональных данных
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Виды персональных данных</h3>
            </div>
            <ul class="help-list">
                <li><strong>Обязательные для оформления заказа:</strong> фамилия, имя, отчество (при наличии); контактный номер телефона; адрес электронной почты; адрес доставки (регион, город, улица, дом, квартира, индекс).</li>
                <li><strong>Дополнительные (с согласия Пользователя):</strong> данные о предпочтениях в категориях товаров (гаджеты, аксессуары, умная техника); история заказов и возвратов.</li>
                <li><strong>Технические данные:</strong> IP-адрес; тип браузера и версия ОС; сведения об устройстве (модель, экран); файлы cookie; данные о переходах по страницам и времени на сайте; источник перехода на Сайт (реклама, поиск, соцсети).</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-bullseye"></i> Цели обработки персональных данных
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Основные цели обработки</h3>
            </div>
            <ul class="help-list">
                <li>Оформление, подтверждение и доставка заказов (включая связь с Покупателем по вопросам наличия товаров, сроков, оплаты, трекинга отправлений).</li>
                <li>Создание и ведение личного кабинета.</li>
                <li>Направление информационных, сервисных и маркетинговых сообщений (о новинках гаджетов, акциях, персональных скидках) — только с отдельного согласия.</li>
                <li>Анализ поведения на Сайте для улучшения сервиса (используются сервисы Яндекс.Метрика, Google Analytics, Roistat — по усмотрению).</li>
                <li>Предотвращение мошеннических действий и спорных операций.</li>
                <li>Обработка обращений в службу поддержки (чаты, e-mail, мессенджеры).</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-gear"></i> Способы и срок обработки
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Процесс обработки данных</h3>
            </div>
            <p><strong>Способы:</strong> сбор, запись, систематизация, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, обезличивание, блокирование, удаление, уничтожение персональных данных; как с автоматизацией, так и без нее.</p>
            <p><strong>Срок обработки:</strong> до достижения целей обработки, но не более 5 (пяти) лет с даты последнего взаимодействия, либо до момента отзыва согласия Пользователем, если иное не предусмотрено законом (например, для сохранения платежных документов — согласно срокам хранения бухгалтерской отчетности).</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-share"></i> Передача персональных данных третьим лицам
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Случаи передачи данных</h3>
            </div>
            <p>Оператор вправе передавать персональные данные:</p>
            <ul class="help-list">
                <li><strong>Сервисам доставки</strong> (Почта России, СДЭК, Boxberry, DPD и др.) — для исполнения обязательств по доставке заказа.</li>
                <li><strong>Платежным агрегаторам</strong> (ЮKassa, Тинькофф Касса и т.п.) — для обработки платежей.</li>
                <li><strong>Провайдерам аналитики</strong> (Яндекс.Метрика, Google Analytics) — для сбора обезличенной статистики.</li>
            </ul>
            <p>Передача осуществляется на основании договоров с этими лицами, обеспечивающих конфиденциальность и безопасность данных.</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-person-check"></i> Права субъекта персональных данных (Пользователя)
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Права и возможности пользователей</h3>
            </div>
            <ul class="help-list">
                <li>Получить информацию об обработке своих персональных данных.</li>
                <li>Требовать уточнения, блокирования или уничтожения своих данных, если они неполные, устаревшие, недостоверные или получены незаконно.</li>
                <li>Отозвать настоящее согласие в любое время.</li>
                <li>Обратиться с жалобой в Роскомнадзор.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-arrow-counterclockwise"></i> Порядок отзыва согласия и прекращения обработки
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Процедура отзыва согласия</h3>
            </div>
            <p>Отзыв согласия осуществляется путем направления письменного заявления (в свободной форме) одним из способов:</p>
            <ul class="help-list">
                <li>На электронную почту: gadgetfour@mail.ru (с пометкой «Отзыв согласия на ПД»).</li>
                <li>Почтовым отправлением по адресу: 236004, г. Калининград, ул. Шиллера, д. 25А.</li>
            </ul>
            <p>После получения отзыва Оператор обязан прекратить обработку персональных данных и уничтожить их в течение 30 календарных дней, за исключением случаев, когда дальнейшая обработка требуется по закону (например, для исполнения налоговых обязательств).</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-trash"></i> Порядок уничтожения персональных данных
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Процесс уничтожения данных</h3>
            </div>
            <p>Уничтожение осуществляется лицом, ответственным за обработку ПД, путём:</p>
            <ul class="help-list">
                <li>Перезаписи (замены битов информации на «0») для данных в электронном виде.</li>
                <li>Физического уничтожения (шредирование, сжигание) для бумажных носителей.</li>
            </ul>
            <p>О факте уничтожения составляется акт.</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-cookie"></i> Согласие на cookie и аналитику (Яндекс.Метрика)
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Использование сервисов аналитики</h3>
            </div>
            <ul class="help-list">
                <li>Я уведомлен, что на Сайте используется сервис «Яндекс.Метрика», который обрабатывает файлы cookie, данные о моём устройстве и поведении.</li>
                <li>Я даю согласие на такую обработку в целях улучшения работы Сайта и подбора релевантных товаров.</li>
                <li>Я также понимаю, что могу запретить хранение cookie в настройках своего браузера, однако это может повлиять на функциональность Сайта (например, на работу корзины или личного кабинета).</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-check-square"></i> Подтверждение ознакомления с Политикой обработки персональных данных
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Согласие с политикой</h3>
            </div>
            <p>Настоящим подтверждаю, что ознакомлен(а) и согласен(на) с Политикой обработки персональных данных ИП Кабиров И.Т., размещенной по адресу: https://ваш-сайт.рф/policy.</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-pencil-square"></i> Способ выражения согласия (простая электронная подпись)
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Электронная подпись</h3>
            </div>
            <p>Действие, квалифицируемое как моя простая электронная подпись под настоящим Согласием:</p>
            <ul class="help-list">
                <li>Нажатие кнопки «Оформить заказ» / «Продолжить» при регистрации заказа.</li>
                <li>Проставление отметки (галочки) напротив фразы: «Я принимаю условия обработки персональных данных и соглашаюсь на использование сервисов аналитики (Яндекс.Метрика)».</li>
            </ul>
            <p>Нажатие указанных элементов на Сайте приравнивается к моей собственноручной подписи.</p>
        </div>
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
            <div class="auth-dialog__error" id="feedbackError"></div>
            <button type="submit" class="auth-dialog__submit" id="submit-btn">Отправить заявку</button>
            <div class="cookie-notice">
                <strong>Использование cookie:</strong> сайт "ГаджетТриум" использует файлы cookie для вашего удобства пользования сайтом, анализы использования наших товаров и услуг.
            </div>
        </form>
    </div>
</dialog>

<?php include "includes/footer.php"; ?>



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

</main>

<script src="assets/auth.js"></script>
<script src="assets/search-live.js"></script>

</body>
</html>