 <?= require_once("connect.php") ?> 
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
          <link rel="stylesheet" href="style.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCart">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCart">
                <div class="catalog-dropdown">
                    <button class="catalog-dropdown__toggle" type="button">Каталог товаров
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
                        <input class="form-control me-2" type="search" name="q" placeholder="Поиск">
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
                <a href="cart_page.php" style="color:#dc3545;margin-left:8px;position:relative;">
                    <i class="bi bi-cart-check-fill" style="font-size:22px;"></i>
                    <span id="cartBadge" class="cart-badge"></span>
                </a>
            </div>
        </div>
    </nav>

<nav class=" top-nav container">

       <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
       </ul>
</nav>
  
  <div class="catalog-dropdown__menu" id="catalog-dropdown-menu">
    <div class="catalog-dropdown__categories">
      <section class="catalog-dropdown__category">
        <ul class="catalog-dropdown__list">
          <li><a href="telephones.html" class="catalog-dropdown__link">Смартфоны</a></li>
          <li><a href="clocks.html" class="catalog-dropdown__link">Умные часы</a></li>
          <li><a href="headphones.html" class="catalog-dropdown__link">Наушники</a></li>
          <li><a href="notebooks.html" class="catalog-dropdown__link">Ноутбуки</a></li>
          <li><a href="tablets.html" class="catalog-dropdown__link">Планшеты</a></li>
          <li><a href="columns.html" class="catalog-dropdown__link">Портативные колонки</a></li>

        </ul>
      </section>
    </div>
  </div>
  </div>
    </div>
  </div>
</nav>
</header>
<main>
     <button onclick="document.getElementById('feedbackFormContainer11').showModal()" 
        class="feedback-toggle-btn" 
        id="feedbackToggleBtn"
        aria-label="Открыть форму обратной связи">
</button>

    <!-- <div class="overlay" id="overlay"></div> -->

    <div class="feedback-form-container" id="feedbackFormContainer">
        <button class="close-btn" id="closeBtn">×</button>
        
        <div class="feedback-form-header" id="feedbackFormHeader">
            Оставьте свои данные и мы перезвоним в ближайшее время
        </div>
        
        <form action="" method="" id="feedback-form" class="feedback-form" autocomplete="off" novalidate>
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
    </div>

    

<section>
  <div class="tovars">
    <div class="tovar-1">
      <div class="swiper swiper-sell">
        <div class="swiper-wrapper">
          <div class="swiper-slide tovar-slide-1"><h2>Успей купить смартфон выгодно</h2><a href="sales1.html">Перейти</a></div>
          <div class="swiper-slide tovar-slide-2"><h2>Выгодный трейд-ин</h2><a href="sale2.html">Перейти</a></div>
          <div class="swiper-slide tovar-slide-3"><h2>Получи скидку 10% при оплате наличными</h2><a href="sales3.html">Перейти</a></div>
          <div class="swiper-slide tovar-slide-4"><h2>Скидка 30% на часы при покупке дуэта!</h2><a href="sales4.html">Перейти</a></div>
          <div class="swiper-slide tovar-slide-5"><h2>Новая бонусная программа</h2><a href="sales5.html">Перейти</a></div>
          <div class="swiper-slide tovar-slide-6"><h2>Горячие скидки на планшеты Xiaomi</h2><a href="sales6.html">Перейти</a></div>
        </div>
      </div>
    </div>
    <div class="tovar-2">
      <p class="tovar-text-2"><span style="color: #dc3545;">Горячее</span> предложение 2026 года</p>
      <p class="timer-text">Успейте купить!:</p>
            <div class="timer" id="countdown">
                    Загрузка...
            </div>
      <div class="tovar-wrap">
      <img class="phone-image17" src="assets/images/34759-60717_promax_orange@2x.jpg" alt="">
      <div class="tovar-price">
        <h3>Iphone 17 pro</h3>
        <p>77 990 p.</p>
      <a href="cart.html"><button class="button-red-2">В корзину</button></a>
      <div class="img-home parallax" style="background-image: url('img/e3f3dc517ec08cf38a70b364f6e29d3abf9f2ff4.jpg');"></div>
        <div class="sale-container">
    <div class="sale-tanhouse">
        <div class="sale-content">
            
        </div>
    </div>
</div>
      </div>
      </div>
    </div>
  </div>

  <h1 class="vibor-h1">КАТАЛОГ</h1>
  
 <div class="stats-1">
        <div class="stat-1">
            <a href="catalog.php"><img src="assets/images/Telephone.png" alt="Смартфоны"></a>
            <p>Смартфоны</p>
        </div>
        
        <div class="stat-1">
          <a href="clocks.html"><img src="assets/images/clock.png" alt="Умные часы"></a>
            <p>Умные часы</p>
        </div>
        
        <div class="stat-1">
            <a href="headphones.html"><img src="assets/images/ears 1.png" alt="Наушники"></a>
            <p>Наушники</p>
        </div>
        
        <div class="stat-1">
            <a href="notebooks.html"><img src="assets/images/Notebook.png" alt="Ноутбуки"></a>
            <p>Ноутбуки</p>
        </div>

        <div class="stat-1">
            <a href="tablets.html"><img src="assets/images/Table.png" alt="Планшеты"></a>
            <p>Планшеты</p>
        </div>

        <div class="stat-1">
            <a href="columns.html"><img src="assets/images/colonka.png" alt="Портативные колонки"></a>
            <p>Портативные колонки</p>
        </div>
    </div>
    </div>
</section>

   
 <section class="goals">

  <h2 class="goals__title">Наша цель - создать фантастический сервис для всех потребителей</h2>

  <div class="stats">
        <div class="stat">
            <span class="stat__number">5</span>
            <p class="stat__description">Минут в среднем занимает оформление заказа. Быстро, понятно, без лишних полей.</p>
        </div>
        
        <div class="stat">
            <span class="stat__number">30</span>
            <p class="stat__description">Дней на бесплатный тест-драйв топовых моделей. Если не понравится - вернем деньги.</p>
        </div>
        
        <div class="stat">
            <span class="stat__number">3</span>
            <p class="stat__description">Года рассрочки без переплат на всю технику. Платите с комфортом.</p>
        </div>
        
        <div class="stat">
            <span class="stat__number">300+</span>
            <p class="stat__description">Бонусов на счет за первый заказ. Дарим возможность выгодной покупки.</p>
        </div>
        
        <div class="stat">
            <span class="stat__number">8</span>
            <p class="stat__description">Часов - рекордная скорость доставки по Калининграду. Технологии будущего должны быть у вас сегодня!</p>
        </div>
    </div>
</section>

<section class="benefits container">
  <div class="benefits__content">
    <div class="benefits__wrap">
      <h2 class="benefits__title"><span style="color: red;">Экономьте</span> свое время<br>и получайте <span style="color: red;">максимум</span><br>от ежедневных покупок</h2>
      <img src="assets/images/Frame 2358.png" alt="Преимущества сервиса" class="benefits__image" width="300">
    </div>
    <img class="benefits__title_phone" src="assets/images/gadgets.jpg" alt="">
  </div>
</section>

<section class="container">
  <div class="row g-4">
    <h2 class="index-h2">Новинки</h2>
    <!-- Первый ряд (4 карточки) -->
    <div class="product-card col-md-6 col-lg-3">
      <div class='product-card-wrap'>
        <div class="product-image">
            <img src="assets/images/samsung 1.png" alt="Samsung Galaxy S25">
        </div>
        <div class="product-card-goods">
            <h2 class="product-title">Samsung Galaxy S25 </h2>
        <p class="product-description">4/128 ГБ, серый</p>
        <div class="price-container">
            <span class="current-price">55 000 ₽</span>
        </div>
        <div class="availability">Доступно</div>
        <button class="add-to-cart">В корзину</button>
        </div>
      </div>
      
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/galaxywatch 1.svg" alt="Galaxy Watch Ultra">
            </div>
            <div class="product-card-goods">
                <h2 class="product-title">Galaxy Watch Ultra 47 мм LTE-синий-титан</h2>
            <p class="product-description">Смарт-часы с LTE</p>
            <div class="price-container">
                <span class="current-price">39 990 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button>
            </div>
      </div>
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/ears 1.png" alt="Наушники JBL">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Беспроводные наушники JBL Tune 770NC Black</h2>
            <p class="product-description">Шумоподавление</p>
            <div class="price-container">
                <span class="current-price">6 000 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
       </div>
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/Notebook.png" alt="Ноутбук Huawei">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Ноутбук HUAWEI MateBook D 16 i5-13420H/8/512GB WIN SG 53014CNC5</h2>
            <p class="product-description">16-дюймовый экран</p>
            <div class="price-container">
                <span class="current-price">54 999 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
      </div>
    </div>

    <!-- Второй ряд (4 карточки) -->
    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/tablet.avif" alt="Планшет Huawei">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Планшет HUAWEI MatePad SE 11 (2024) 8/128GB LTE Gray 53014AYK</h2>
            <p class="product-description">11-дюймовый экран</p>
            <div class="price-container">
                <span class="current-price">17 399 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
      </div>
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/kolonka.avif" alt="Колонка Яндекс">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Умная колонка Яндекс Станция Мини с Алисой, с часами, 10Вт, синий сапфир</h2>
            <p class="product-description">С голосовым помощником</p>
            <div class="price-container">
                <span class="current-price">8 499 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
      </div>
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/samsung 1.svg" alt="Samsung Galaxy S25">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Samsung Galaxy S25 </h2>
            <p class="product-description">4/128 ГБ, серый</p>
            <div class="price-container">
                <span class="current-price">39 499 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
       </div>
    </div>

    <div class="product-card col-md-6 col-lg-3">
        <div class='product-card-wrap'>
            <div class="product-image">
                <img src="assets/images/30079355bb.avif" alt="Samsung Galaxy S25">
            </div>
            <div class="product-card-goods">
            <h2 class="product-title">Samsung Galaxy S25 </h2>
            <p class="product-description">4/128 ГБ, серый</p>
            <div class="price-container">
                <span class="current-price">96 999 ₽</span>
            </div>
            <div class="availability">Доступно</div>
            <button class="add-to-cart">В корзину</button> 
            </div>
       </div>
    </div>
    
  </div>
</section>

<div class="container">
        <div class="header-section">
            <h2 class="obzor-h2">Бренды</h2>
        </div>
        
        <div class="row g-4">
            <!-- Xiaomi -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ae/Xiaomi_logo_%282021-%29.svg/2560px-Xiaomi_logo_%282021-%29.svg.png" alt="Xiaomi" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- Samsung -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="assets/images/Samsung_old_logo_before_year_2015.svg.png" alt="Samsung" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- Apple -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/Apple_logo_black.svg/488px-Apple_logo_black.svg.png" alt="Apple" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- Asus -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2e/ASUS_Logo.svg/2560px-ASUS_Logo.svg.png" alt="Asus" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- HP -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/HP_logo_2012.svg/2560px-HP_logo_2012.svg.png" alt="HP" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- Lenovo -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="assets/images/Lenovo_(2015).svg.png" alt="Lenovo" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- JBL -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="assets/images/JBL_logo.svg.png" alt="JBL" class="brand-logo">
                    </div>
                </div>
            </div>
            
            <!-- Huawei -->
            <div class="col-md-6 col-lg-3">
                <div class="card brand-card">
                    <div class="card-img-container">
                        <img src="assets/images/Huawei_Standard_logo.svg.png" alt="Huawei" class="brand-logo">
                    </div>
                </div>
            </div>
        </div>
    </div>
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
        <div class="auth-dialog__logo">👤</div>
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
        <div class="auth-dialog__logo">🔑</div>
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
<h2 class="obzor-h2">Обзоры</h2>

 <section class="reviews">
        <div class="container">
            
            <div class="row g-4">
                <!-- Карточка 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--primary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img class="rtl_0009_large" src="assets/images/obzor-telephone.jpg" alt="Смартфон" class="review-image">
                                <img src="" alt="">
                            </div>
                            <h3 class="review-title">Топ электроники для дома и офиса 2025</h3>
                            <a href="obzor1.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--secondary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img class="rtl_0009_large" src="assets/images/obzor-phones.jpg" alt="Смартфон 2025" class="review-image">
                            </div>
                            <h3 class="review-title">Какой смартфон лучше выбрать <br> в 2025 году?</h3>
                            <a href="obzor2.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--tertiary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img class="rtl_0009_large" src="assets/images/obzor-kolonka.jpg" alt="Портативные колонки" class="review-image">
                            </div>
                            <h3 class="review-title">Гейминг и VR: топ игровых устройств 2025 года</h3>
                           <a href="obzor3.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--quaternary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img src="assets/images/image 1 (17).svg" alt="Умные часы" class="review-image">
                            </div>
                            <h3 class="review-title">Фото и видео техника 2025: лучшие камеры и аксессуары</h3>
                            <a href="obzor4.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--primary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img src="assets/images/1749688696357 1.svg" alt="Ноутбуки" class="review-image">
                            </div>
                            <h3 class="review-title">Лучшая электроника 2025 года: обзор премиум-устройств</h3>
                            <a href="obzor5.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>
                
                <!-- Карточка 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="review-card review-card--primary">
                        <div class="review-content">
                            <div class="review-image-container">
                                <img src="assets/images/obzor-ears.jpg" alt="TWS наушники" class="review-image">
                                <img src="" alt="">
                            </div>
                            <h3 class="review-title">Как выбрать лучшие наушники?</h3>
                            <a href="obzor6.html" class="review-button">Смотреть обзор <span class="arrow">→</span></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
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
.review-title {margin-bottom: auto}
.review-content {display: flex; flex-direction: column; height: 100%;}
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
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Initialize Swiper -->
   <script>
    var swiper = new Swiper(".swiper-sell", {
      loop: true,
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
