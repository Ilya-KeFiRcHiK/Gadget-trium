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
        <h1>Политика конфиденциальности</h1>
        <p>Настоящая Политика конфиденциальности персональных данных (далее – Политика конфиденциальности) действует в отношении всей информации, которую ИП «Кабиров И.Т.», в лице Интернет-магазина «ГаджетТриум», может получить о Пользователе во время использования сайта Интернет-магазина, программ и товаров Интернет-магазина.</p>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-book"></i> Определение терминов
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Основные термины политики конфиденциальности</h3>
            </div>
            <ul class="help-list">
                <li><strong>«Администрация сайта Интернет-магазина»</strong> (далее – Администрация сайта и/или интернет-магазин) – уполномоченные сотрудники на управления сайтом, действующие от имени ИП «Кабиров И.Т.», ИНН 143516557543, которые организуют и (или) осуществляет обработку персональных данных, а также определяет цели обработки персональных данных, состав персональных данных, подлежащих обработке, действия (операции), совершаемые с персональными данными.</li>
                <li><strong>«Персональные данные»</strong> - любая информация, относящаяся к прямо или косвенно определенному, или определяемому физическому лицу (субъекту персональных данных).</li>
                <li><strong>«Обработка персональных данных»</strong> - любое действие (операция) или совокупность действий (операций), совершаемых с использованием средств автоматизации или без использования таких средств с персональными данными, включая сбор, запись, систематизацию, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, передачу (распространение, предоставление, доступ), обезличивание, блокирование, удаление, уничтожение персональных данных.</li>
                <li><strong>«Конфиденциальность персональных данных»</strong> - обязательное для соблюдения Оператором или иным получившим доступ к персональным данным лицом требование не допускать их распространения без согласия субъекта персональных данных или наличия иного законного основания.</li>
                <li><strong>«Пользователь сайта Интернет-магазина»</strong> (далее Пользователь) – лицо, имеющее доступ к сайту, посредством сети Интернет и использующее сайт Интернет-магазина.</li>
                <li><strong>«Cookies»</strong> — небольшой фрагмент данных, отправленный веб-сервером и хранимый на компьютере пользователя, который веб-клиент или веб-браузер каждый раз пересылает веб-серверу в HTTP-запросе при попытке открыть страницу соответствующего сайта.</li>
                <li><strong>«IP-адрес»</strong> — уникальный сетевой адрес узла в компьютерной сети, построенной по протоколу IP.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-info-circle"></i> Общие положения
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Основные принципы и положения</h3>
            </div>
            <ul class="help-list">
                <li>Использование Пользователем сайта Интернет-магазина означает согласие с настоящей Политикой конфиденциальности и условиями обработки персональных данных Пользователя.</li>
                <li>Согласие Пользователя сайта подтверждается активацией им чекбокса в соответствующем поле либо на странице регистрации сайта Интернет-магазина, напротив текста: «Я согласен с политикой конфиденциальности и указанными в ней условиями обработки персональных данных», либо нажатием на кнопку "ОФОРМИТЬ ЗАКАЗ" на странице оформления заказа сайта Интернет-магазина и означает, что все положения Политики конфиденциальности ему ясны и понятны.</li>
                <li>В случае несогласия с условиями Политики конфиденциальности Пользователь должен прекратить использование сайта Интернет-магазина.</li>
                <li>Настоящая Политика конфиденциальности применяется только к сайту Интернет-магазина «ГаджетТриум». Интернет-магазин не контролирует и не несет ответственность за сайты третьих лиц, на которые Пользователь может перейти по ссылкам, доступным на сайте Интернет-магазина.</li>
                <li>Администрация сайта не проверяет достоверность персональных данных, предоставляемых Пользователем сайта Интернет-магазина.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-file-text"></i> Предмет политики конфиденциальности
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Цели и объем сбора данных</h3>
            </div>
            <p>Настоящая Политика конфиденциальности устанавливает обязательства Администрации сайта Интернет-магазина по неразглашению и обеспечению режима защиты конфиденциальности персональных данных, которые Пользователь предоставляет по запросу Администрации сайта при регистрации на сайте Интернет-магазина или при оформлении заказа для приобретения Товара.</p>
            
            <h4 class="help-subtitle">Персональные данные, разрешённые к обработке:</h4>
            <ul class="help-list">
                <li>фамилию, имя, отчество Пользователя;</li>
                <li>контактный телефон Пользователя;</li>
                <li>адрес электронной почты (e-mail);</li>
                <li>адрес доставки Товара;</li>
                <li>место жительство Пользователя.</li>
            </ul>
            
            <p class="help-margin-top">Интернет-магазин защищает Данные, которые автоматически передаются в процессе просмотра рекламных блоков и при посещении страниц, на которых установлен статистический скрипт системы ("пиксель"):</p>
            <ul class="help-list">
                <li>IP адрес;</li>
                <li>информация из cookies;</li>
                <li>информация о браузере (или иной программе, которая осуществляет доступ к показу рекламы);</li>
                <li>время доступа;</li>
                <li>адрес страницы, на которой расположен рекламный блок;</li>
                <li>реферер (адрес предыдущей страницы).</li>
            </ul>
            
            <p>Отключение cookies может повлечь невозможность доступа к частям сайта Интернет-магазина, требующим авторизации.</p>
            <p>Интернет-магазин осуществляет сбор статистики об IP-адресах своих посетителей. Данная информация используется с целью выявления и решения технических проблем, для контроля законности проводимых финансовых платежей.</p>
            <p>Любая иная персональная информация неоговоренная выше (история покупок, используемые браузеры и операционные системы и т.д.) подлежит надежному хранению и нераспространению, за исключением случаев, предусмотренных в п.п. 5.2., 5.3. и 5.4. настоящей Политики конфиденциальности.</p>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-bullseye"></i> Цели сбора персональной информации пользователя
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Использование персональных данных</h3>
            </div>
            <ul class="help-list">
                <li>Идентификация Пользователя, зарегистрированного на сайте Интернет-магазина, для оформления заказа и (или) заключения Договора купли-продажи товара дистанционным способом с интернет-магазином «ГаджетТриум».</li>
                <li>Предоставления Пользователю доступа к персонализированным ресурсам сайта Интернет-магазина.</li>
                <li>Установления с Пользователем обратной связи, включая направление уведомлений, запросов, касающихся использования сайта Интернет-магазина, оказания услуг, обработка запросов и заявок от Пользователя.</li>
                <li>Определения места нахождения Пользователя для обеспечения безопасности, предотвращения мошенничества.</li>
                <li>Подтверждения достоверности и полноты персональных данных, предоставленных Пользователем.</li>
                <li>Создания учетной записи для совершения покупок, если Пользователь дал согласие на создание учетной записи.</li>
                <li>Уведомления Пользователя сайта Интернет-магазина о состоянии Заказа.</li>
                <li>Обработки и получения платежей, оспаривания платежа, Пользователем.</li>
                <li>Предоставления Пользователю эффективной клиентской и технической поддержки при возникновении проблем, связанных с использованием сайта Интернет-магазина.</li>
                <li>Предоставления Пользователю с его согласия, обновлений продукции, специальных предложений, информации о ценах, новостной рассылки и иных сведений от имени Интернет-магазина или от имени партнеров Интернет-магазина.</li>
                <li>Осуществления рекламной деятельности с согласия Пользователя.</li>
                <li>Предоставления доступа Пользователю на сайты или сервисы партнеров Интернет-магазина с целью получения продуктов, обновлений и услуг.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-gear"></i> Способы и сроки обработки персональной информации
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Процесс обработки данных</h3>
            </div>
            <p>Обработка персональных данных Пользователя осуществляется по достижению цели, любым законным способом, в том числе в информационных системах персональных данных с использованием средств автоматизации или без использования таких средств.</p>
            
            <h4 class="help-subtitle">Передача данных третьим лицам:</h4>
            <p>Пользователь соглашается с тем, что Администрация сайта Интернет - магазина вправе передавать персональные данные третьим лицам, в частности, курьерским службам, операторам электросвязи, платежной системе, а именно:</p>
            <ul class="help-list">
                <li>фамилию, имя, отчество Пользователя;</li>
                <li>контактный телефон Пользователя;</li>
                <li>адрес электронной почты (e-mail);</li>
                <li>полный адрес Пользователя;</li>
                <li>заказ и состав заказа Пользователя;</li>
                <li>комментарий (дополнительные данные) к заказу Пользователя.</li>
            </ul>
            
            <p>Данные предоставляются исключительно в целях выполнения заказа Пользователя, оформленного на сайте Интернет – магазина «ГаджетТриум», включая доставку Товара.</p>
            
            <h4 class="help-subtitle help-subtitle-margin">Процесс передачи данных при оплате:</h4>
            <p>Администрация сайта вправе передавать персональные данные платежной системе, а именно:</p>
            <ul class="help-list">
                <li>фамилию, имя, отчество Пользователя;</li>
                <li>контактный телефон Пользователя;</li>
                <li>полный адрес Пользователя.</li>
            </ul>
            
            <p>Для оплаты покупки Пользователь будет перенаправлен на платежный шлюз АО "Банк Русский Стандарт" для ввода реквизитов своей банковской карты. Соединение с платежным шлюзом и передача информации осуществляется в защищенном режиме с использованием протокола шифрования SSL.</p>
            <p>Персональные данные Пользователя могут быть переданы уполномоченным органам государственной власти Российской Федерации только по основаниям и в порядке, установленным законодательством Российской Федерации.</p>
            <p>При утрате или разглашении персональных данных Администрация сайта информирует Пользователя об утрате или разглашении персональных данных.</p>
        </div>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Защита персональных данных</h3>
            </div>
            <ul class="help-list">
                <li>Администрация сайта принимает необходимые организационные и технические меры для защиты персональной информации Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий третьих лиц.</li>
                <li>Администрация сайта совместно с Пользователем принимает все необходимые меры по предотвращению убытков или иных отрицательных последствий, вызванных утратой или разглашением персональных данных Пользователя.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-shield-lock"></i> Меры, применяемые для защиты персональных данных пользователей
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Организационные и технические меры</h3>
            </div>
            <p>Для обеспечения выполнения обязанностей, предусмотренных Федеральным законом РФ от 27.06.2006 г. № 152-ФЗ «О персональных данных» и принятыми в соответствии с ним нормативными правовыми актами, Администрацией сайта приняты следующие меры для защиты персональных данных пользователей:</p>
            <ul class="help-list">
                <li>Назначено лицо, ответственное за организацию обработки персональных данных.</li>
                <li>Изданы локальные акты по вопросам обработки и обеспечения безопасности персональных данных, а также локальные акты, устанавливающие процедуры, направленные на предотвращение и выявление нарушений законодательства Российской Федерации, устранение последствий таких нарушений.</li>
                <li>Применены правовые, организационные и технические меры по обеспечению безопасности персональных данных.</li>
                <li>Установлены правила доступа к персональным данным, обрабатываемым в информационных системах персональных данных.</li>
                <li>Осуществляется регистрация и учет всех действий, совершаемых с персональными данными в информационных системах персональных данных.</li>
                <li>Установлены правила резервного копирования и восстановления информации и персональных данных.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-person-check"></i> Права пользователя
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Права и возможности пользователей</h3>
            </div>
            <ul class="help-list">
                <li>Пользователь может в любой момент изменить (обновить, дополнить) предоставленные им персональные данные или их часть, а также параметры их конфиденциальности путем обращения к Администрации сайта.</li>
                <li>Пользователь вправе в любой момент отозвать согласие на обработку Администрацией сайта персональных данных путём направления письменного уведомления на адрес: Российская Федерация, Калининградская область, г. Калининград, ул. Шиллера, д. 25А, магазин "ГаджетТриум", с пометкой «отзыв согласия на обработку персональных данных», при том, что отзыв пользователем согласия на обработку персональных данных влечёт за собой удаление учётной записи пользователя с сайта, а также уничтожение записей, содержащих персональные данные, в системах обработки персональных данных Администрацией сайта.</li>
                <li>Пользователь имеет право на получение информации, касающейся обработки его персональных данных, от Администрации сайта для чего вправе направить письменный запрос на адрес: Российская Федерация, Калининградская область, г. Калининград, ул. Шиллера, д. 25А, магазин "ГаджетТриум", с пометкой «запрос информации о порядке обработки персональных данных».</li>
                <li>Для соблюдения прав Пользователя Администрация сайта может потребовать подтвердить личность пользователя, затребовав предоставления такого подтверждения в любой непротиворечащей закону форме.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-handshake"></i> Обязательства сторон
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Обязательства пользователя</h3>
            </div>
            <ul class="help-list">
                <li>Предоставить информацию о персональных данных, необходимую для пользования сайтом Интернет-магазина.</li>
                <li>Обновить, дополнить предоставленную информацию о персональных данных в случае изменения данной информации.</li>
            </ul>
        </div>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Обязательства администрации сайта</h3>
            </div>
            <ul class="help-list">
                <li>Использовать полученную информацию исключительно для целей, указанных в п. 4 настоящей Политики конфиденциальности.</li>
                <li>Обеспечить хранение конфиденциальной информации в тайне, не разглашать без предварительного письменного разрешения Пользователя, а также не осуществлять продажу, обмен, опубликование, либо разглашение иными возможными способами переданных персональных данных Пользователя, за исключением п.п. 5.2., 5.3. и 5.4. настоящей Политики конфиденциальности.</li>
                <li>Принимать меры предосторожности для защиты конфиденциальности персональных данных Пользователя согласно порядку, обычно используемого для защиты такого рода информации в существующем деловом обороте.</li>
                <li>Осуществить блокирование персональных данных, относящихся к соответствующему Пользователю, с момента обращения или запроса Пользователя или его законного представителя либо уполномоченного органа по защите прав субъектов персональных данных на период проверки, в случае выявления недостоверных персональных данных или неправомерных действий.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-exclamation-triangle"></i> Ответственность сторон
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Положения об ответственности</h3>
            </div>
            <ul class="help-list">
                <li>Администрация сайта, не исполнившая свои обязательства, несёт ответственность за убытки, понесённые Пользователем в связи с неправомерным использованием персональных данных, в соответствии с законодательством Российской Федерации, за исключением случаев, предусмотренных п.п. 5.2., 5.3. и 5.4. и 7.2. настоящей Политики конфиденциальности.</li>
                <li>В случае утраты или разглашения конфиденциальной информации Администрация сайта не несёт ответственность, если данная конфиденциальная информация:
                    <ul>
                        <li>Стала публичным достоянием до её утраты или разглашения.</li>
                        <li>Была получена от третьей стороны до момента её получения Администрацией сайта.</li>
                        <li>Была разглашена с согласия Пользователя.</li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-scale-balanced"></i> Разрешение споров
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Процедура урегулирования споров</h3>
            </div>
            <ul class="help-list">
                <li>До обращения в суд с иском по спорам, возникающим из отношений между Пользователем сайта Интернет-магазина и Администрацией сайта, обязательным является предъявление претензии (письменного предложения о добровольном урегулировании спора).</li>
                <li>Получатель претензии в течение 30 календарных дней со дня получения претензии, письменно уведомляет заявителя претензии о результатах рассмотрения претензии.</li>
                <li>При не достижении соглашения спор будет передан на рассмотрение суда по месту нахождения ИП «Кабиров И.Т.».</li>
                <li>К настоящей Политике конфиденциальности и отношениям между Пользователем и Администрацией сайта применяется действующее законодательство Российской Федерации.</li>
            </ul>
        </div>
    </div>
    
    <div class="help-section">
        <h2 class="help-section-title">
            <i class="bi bi-plus-circle"></i> Дополнительные условия
        </h2>
        
        <div class="help-card">
            <div class="help-card-header">
                <h3>Дополнительные положения и изменения</h3>
            </div>
            <ul class="help-list">
                <li>Администрация сайта вправе вносить изменения в настоящую Политику конфиденциальности без согласия Пользователя.</li>
                <li>Новая Политика конфиденциальности вступает в силу с момента ее размещения на сайте Интернет-магазина, если иное не предусмотрено новой редакцией Политики конфиденциальности.</li>
                <li>Все предложения или вопросы по настоящей Политике конфиденциальности следует сообщать по телефону: +7-963-239-73-33 или на электронную почту: ilakabirov78@mail.ru</li>
            </ul>
        </div>
    </div>
</div>

    <dialog class="auth-dialog" id="registerModal">
        <div class="auth-dialog__inner">
            <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
            <h2 class="auth-dialog__title">Регистрация</h2>
            <p class="auth-dialog__sub">Уже есть аккаунт? <a href="#" onclick="switchToLogin()">Войти</a></p>
            <form id="registerForm" class="auth-dialog__form" novalidate>
                <div class="auth-dialog__field"><label>Имя</label><input type="text" name="name" placeholder="Иван" required></div>
                <div class="auth-dialog__field"><label>Email</label><input type="email" name="email" placeholder="example@mail.ru" required></div>
                <div class="auth-dialog__field"><label>Телефон <span style="color:#aaa;font-weight:400">(необязательно)</span></label><input type="tel" name="phone" placeholder="+7 999 000 00 00"></div>
                <div class="auth-dialog__field"><label>Пароль</label><input type="password" name="password" placeholder="Минимум 6 символов" required></div>
                <div class="consent-checkbox">
                    <input type="checkbox" id="register-pd-consent" name="pd_consent" required>
                    <label for="register-pd-consent">
                        Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным законом от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="#">Согласии на обработку персональных данных</a>
                    </label>
                </div>
                <div class="consent-checkbox">
                    <input type="checkbox" id="register-privacy-consent" name="privacy_consent" required>
                    <label for="register-privacy-consent">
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
                <div class="auth-dialog__field"><label>Email</label><input type="email" name="email" placeholder="example@mail.ru" required=""></div>
                <div class="auth-dialog__field"><label>Пароль</label><input type="password" name="password" placeholder="••••••••" required=""></div>
                <div class="consent-checkbox">
                    <input type="checkbox" id="login-pd-consent" name="pd_consent" required>
                    <label for="login-pd-consent">
                        Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным законом от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="#">Согласии на обработку персональных данных</a>
                    </label>
                </div>
                <div class="consent-checkbox">
                    <input type="checkbox" id="login-privacy-consent" name="privacy_consent" required>
                    <label for="login-privacy-consent">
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

</main>

<script src="assets/auth.js"></script>
<script src="assets/search-live.js"></script>

</body>
</html>