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
    <title>Скидка 10% при оплате наличными — ГаджетТриум</title>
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
          <h2 class="traind-title">Рассрочка 0% на 12 месяцев — без переплат</h2>
        </div>
      </div>
      <div class="traind-image-container">
        <img class="traind-image" src="assets/images/SL-022323-56120-08 1.png" alt="Скидка 10% при оплате наличными" loading="lazy">
        <div class="traind-image-overlay" aria-hidden="true"></div>
      </div>
    </div>
  </div>    
</div>

<section class="container" style="margin-top:48px;margin-bottom:60px;">

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;border-left:4px solid #dc3545;">
                <div style="font-size:32px;margin-bottom:14px;">&#9889;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Одобрение за 5 минут</div>
                <div style="font-size:1.2rem;color:#666;line-height:1.6;">Заполните короткую форму прямо на сайте. Никаких справок и поручителей.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;border-left:4px solid #dc3545;">
                <div style="font-size:32px;margin-bottom:14px;">&#128176;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Ноль переплат</div>
                <div style="font-size:1.2rem;color:#666;line-height:1.6;">Платите ровно столько, сколько стоит товар. Никаких скрытых комиссий.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.06);height:100%;border-left:4px solid #dc3545;">
                <div style="font-size:32px;margin-bottom:14px;">&#128203;</div>
                <div style="font-weight:700;font-size:1.2rem;margin-bottom:8px;">Гибкий срок</div>
                <div style="font-size:1.2rem;color:#666;line-height:1.6;">Выберите срок от 3 до 12 месяцев. Досрочное погашение без штрафов.</div>
            </div>
        </div>
    </div>

    <h3 style="font-size:22px;font-weight:700;text-align:center;margin-bottom:24px;text-transform:none;">Частые вопросы</h3>
    <div style="background:white;cursor: default;border-radius:20px;padding:8px;box-shadow:0 4px 16px rgba(0,0,0,.06);margin-bottom:32px;">
        <div style="padding:20px 24px;border-bottom:1px solid #f1f3f5;">
            <div style="font-weight:700;font-size: 1.2rem;margin-bottom:6px;">Кто может оформить рассрочку?</div>
            <div style="font-size:1.2rem;color:#666;line-height:1.6;">Любой гражданин РФ от 18 лет с паспортом. Справки о доходах не требуются.</div>
        </div>
        <div style="padding:20px 24px;border-bottom:1px solid #f1f3f5;">
            <div style="font-weight:700;font-size: 1.2rem;margin-bottom:6px;">Как быстро одобряют?</div>
            <div style="font-size:1.2rem;color:#666;line-height:1.6;">Решение принимается в течение 5 минут после заполнения заявки на сайте.</div>
        </div>
        <div style="padding:20px 24px;border-bottom:1px solid #f1f3f5;">
            <div style="font-weight:700;font-size: 1.2rem;margin-bottom:6px;">Есть ли первоначальный взнос?</div>
            <div style="font-size:1.2rem;color:#666;line-height:1.6;">Нет. Вы получаете товар сразу, а платежи начинаются со следующего месяца.</div>
        </div>
        <div style="padding:20px 24px;">
            <div style="font-weight:700;font-size: 1.2rem;margin-bottom:6px;">Можно ли погасить досрочно?</div>
            <div style="font-size:1.2rem;color:#666;line-height:1.6;">Да, в любой момент без штрафов и комиссий.</div>
        </div>
    </div>

    <div style="background:linear-gradient(135deg,#dc3545,#c82333);border-radius:20px;padding:40px;text-align:center;color:white;">
        <h3 style="font-size:24px;font-weight:800;margin-bottom:12px;text-transform:none;">Оформите рассрочку прямо сейчас</h3>
        <p style="opacity:.85;font-size:15px;margin-bottom:28px;max-width:500px;margin-left:auto;margin-right:auto;">Выберите товар в каталоге и оформите заказ — менеджер свяжется с вами для оформления рассрочки.</p>
        <a href="catalog.php" style="display:inline-block;background:white;color:#dc3545;font-weight:700;font-size:16px;padding:14px 40px;border-radius:14px;text-decoration:none;margin-right:12px;box-shadow:0 4px 16px rgba(0,0,0,.15);">Перейти в каталог</a>
        <button onclick="document.getElementById('questionModal').showModal()" style="background:transparent;color:white;border:2px solid rgba(255,255,255,.6);font-weight:600;font-size:15px;padding:14px 28px;border-radius:14px;cursor:pointer;">Задать вопрос</button>
    </div>

</section>

<dialog class="auth-dialog" id="questionModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <h2 class="auth-dialog__title">Задать вопрос</h2>
        <p class="auth-dialog__sub">Ответим в течение 15 минут</p>
        <form class="auth-dialog__form" id="questionForm" novalidate>
            <div class="auth-dialog__field">
                <label>Ваше имя</label>
                <input type="text" name="name" id="q-name" placeholder="Иван Иванов" required>
            </div>
            <div class="auth-dialog__field">
                <label>Номер телефона</label>
                <input type="tel" name="phone" id="q-phone" placeholder="+7 999 000 00 00" required>
            </div>
            <div class="auth-dialog__field">
                <label>Ваш вопрос</label>
                <input type="text" name="message" placeholder="Интересующий товар или вопрос">
            </div>
            <div class="auth-dialog__error" id="questionError"></div>
            <button type="submit" class="auth-dialog__submit" id="q-submit">Отправить</button>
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

<?php include "includes/footer.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});

document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('scrollUp');
    if (!btn) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) btn.classList.add('show'); else btn.classList.remove('show');
    });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
});

fetch('cart.php?action=get').then(r => r.json()).then(d => {
    const b = document.getElementById('cartBadge');
    if (b && d.count > 0) { b.textContent = d.count; b.style.display = 'flex'; }
});

document.getElementById('questionForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('q-name').value.trim();
    const phone = document.getElementById('q-phone').value.trim();
    if (!name || !phone) return;
    const btn = document.getElementById('q-submit');
    btn.disabled = true; btn.textContent = 'Отправка...';
    fetch('feedback_handler.php', { method: 'POST', body: new FormData(this) })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                btn.textContent = '✓ Отправлено'; btn.style.background = '#dc3545';
                this.reset();
                setTimeout(() => { document.getElementById('questionModal')?.close(); btn.disabled = false; btn.textContent = 'Отправить'; btn.style.background = ''; }, 1600);
            } else { btn.disabled = false; btn.textContent = 'Отправить'; }
        });
});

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

document.addEventListener('DOMContentLoaded', function() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('#navbarSupportedContent');
    
    if (toggler && collapse) {
        toggler.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        const navLinks = document.querySelectorAll('#navbarSupportedContent a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (collapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(collapse);
                    if (bsCollapse) {
                        bsCollapse.hide();
                    } else {
                        collapse.classList.remove('show');
                    }
                }
            });
        });
    }
});
<?php endif; ?>
</script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>
