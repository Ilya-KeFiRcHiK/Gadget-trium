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
<html lang="en">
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

<nav class=" top-nav container">

       <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
       </ul>
</nav>

<h2 class="index-h2">Контакты</h2>

<section id="address-map">
    <div class="map-container">
        <script id="address" class="map" type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Ada444df6a63e56e8427f115d85c3c42fd681fa56634f1e79d054e72ebf3aa537&amp;width=1905&amp;height=720&amp;lang=ru_RU&amp;"></script>
    </div>
</section>

<div class="contacts-container">
    <div class="cards-contacts">
        <div class="contact-card">
            <i class="bi bi-geo-alt-fill"></i>
            <h3>Адрес</h3>
            <p>236000, Россия, Калининград</p>
            <p>ул. Шиллера, 25А, офис 7</p>
        </div>
        
        <div class="contact-card">
            <i class="bi bi-telephone-fill"></i>
            <h3>Телефон</h3>
            <a class="contacts-telefon" href="tel:+79632937333">+7 (963) 293-73-33</a>
            <p>Доступен ежедневно</p>
        </div>
        
        <div class="contact-card">
            <i class="bi bi-alarm-fill"></i>
            <h3>Режим работы</h3>
            <p>С 9:00 до 19:00</p>
            <p>Без выходных</p>
        </div>
        
        <div class="contact-card">
            <i class="bi bi-building-fill"></i>
            <h3>Юридическая информация</h3>
            <p>ООО "ГаджетТриум"</p>
            <p>ИНН: 1234567890</p>
            <p>ОГРН: 1234567890123</p>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>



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

    html {
        scroll-behavior: auto !important;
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

.contacts-telefon {
    color: black;
    text-decoration: none;
}


</style>

<script>

</script>
    
     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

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


  </script>
  <script src="JS/script.js"></script>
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
</script>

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

<script>
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var name  = document.getElementById('contact-name').value.trim();
    var phone = document.getElementById('contact-phone').value.trim();
    var err   = document.getElementById('contactError');
    if (!name || !phone) {
        err.textContent = 'Заполните имя и телефон';
        err.style.color = '#dc3545';
        return;
    }
    err.textContent = '';
    var btn = document.getElementById('contactSubmitBtn');
    btn.disabled = true; btn.textContent = 'Отправка...';
    fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                btn.textContent = '✓ Отправлено';
                btn.style.background = '#dc3545';
                document.getElementById('contactForm').reset();
                setTimeout(function() {
                    document.getElementById('contactModal').close();
                    btn.disabled = false;
                    btn.textContent = 'Отправить';
                    btn.style.background = '';
                }, 1800);
            } else {
                btn.disabled = false;
                btn.textContent = 'Отправить';
                err.textContent = res.message || 'Ошибка отправки';
                err.style.color = '#dc3545';
            }
        })
        .catch(function() {
            btn.disabled = false;
            btn.textContent = 'Отправить';
            err.textContent = 'Ошибка соединения';
            err.style.color = '#dc3545';
        });
});


    window.switchToLogin = function() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); };
    window.switchToRegister = function() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); };

<script src="assets/auth.js"></script>
<script src="assets/search-live.js"></script> 

</script>
</body>
</html>