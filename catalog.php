<?php
session_start();
require_once('connect.php');

$category_id = (int)($_GET['category'] ?? 0);
$search      = trim($_GET['q'] ?? '');
$sort        = $_GET['sort'] ?? 'default';

$stmt_cat = $db->prepare("SELECT category_id, category_name, category_image FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

$current_cat = null;
if ($category_id) {
    foreach ($categories as $c) { if ($c['category_id'] == $category_id) { $current_cat = $c; break; } }
}

$where = [];
$params = [];
$types  = '';
if ($category_id) { $where[] = 'p.category_id = ?'; $params[] = $category_id; $types .= 'i'; }
if ($search)      { $where[] = 'p.product_name LIKE ?'; $params[] = "%$search%"; $types .= 's'; }

$order_sql = match($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name'       => 'p.product_name ASC',
    default      => 'p.product_id DESC',
};

$sql = "SELECT p.*, c.category_name FROM products p LEFT JOIN Categories c ON p.category_id=c.category_id"
     . ($where ? ' WHERE '.implode(' AND ', $where) : '')
     . " ORDER BY $order_sql";

$stmt = $db->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_cat ? htmlspecialchars($current_cat['category_name']) : 'Каталог' ?> — ГаджетТриум</title>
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
                    </div>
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
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.php">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
        </ul>
    </nav>
</header>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

<div class="catalog-hero">
    <div class="container">
        <h1><?= $current_cat ? htmlspecialchars($current_cat['category_name']) : ($search ? "Поиск: «$search»" : 'Каталог товаров') ?></h1>
        <p>Найдено товаров: <?= count($products) ?></p>
    </div>
</div>

<div class="container catalog-container">

    <div class="catalog-cats">
        <a href="catalog.php" class="cat-pill <?= !$category_id ? 'active' : '' ?>">Все</a>
        <?php foreach ($categories as $cat): ?>
            <a href="catalog.php?category=<?= $cat['category_id'] ?>" class="cat-pill <?= $category_id == $cat['category_id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="sort-bar">
        <label>Сортировка:</label>
        <select class="sort-select" onchange="applySort(this.value)">
            <option value="default"    <?= $sort==='default'    ? 'selected':'' ?>>По новизне</option>
            <option value="price_asc"  <?= $sort==='price_asc'  ? 'selected':'' ?>>Цена: по возрастанию</option>
            <option value="price_desc" <?= $sort==='price_desc' ? 'selected':'' ?>>Цена: по убыванию</option>
            <option value="name"       <?= $sort==='name'       ? 'selected':'' ?>>По названию</option>
        </select>
        <span class="results-count"><?= count($products) ?> товаров</span>
    </div>

    <?php if (empty($products)): ?>
        <div class="no-results">
            <i class="bi bi-search"></i>
            <p>Товары не найдены</p>
            <a href="catalog.php" style="color:#dc3545;font-weight:600;">Показать все товары</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class=" product-card-wrap h-100">
                        <a href="product.php?id=<?= $p['product_id'] ?>" style="text-decoration:none;color:inherit;">
                            <div class="product-image">
                                <img src="<?= htmlspecialchars($p['images']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" onerror="this.src='assets/images/placeholder.png'">
                            </div>
                        </a>
                        <div class="product-card-goods">
                            <a href="product.php?id=<?= $p['product_id'] ?>" style="text-decoration:none;color:inherit;">
                                <div class="product-title"><?= htmlspecialchars($p['product_name']) ?></div>
                                <div class="product-cat"><?= htmlspecialchars($p['category_name']) ?></div>
                                <div class="current-price"><?= number_format($p['price'], 0, ',', ' ') ?> ₽</div>
                                <div class="availability">В наличии</div>
                            </a>
                            <button class="add-to-cart" id="btn-<?= $p['product_id'] ?>"
                                onclick="addToCart(<?= $p['product_id'] ?>, this)">
                                В корзину
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function applySort(val) {
    const url = new URL(window.location);
    url.searchParams.set('sort', val);
    window.location = url;
}

async function addToCart(productId, btn) {
    btn.disabled = true;
    const res  = await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'add', product_id:productId, qty:1}) });
    const data = await res.json();
    if (data.success) {
        btn.textContent = 'Добавлено!';
        btn.classList.add('added');
        updateCartBadge(data.count);
        setTimeout(() => { btn.textContent = 'В корзину'; btn.classList.remove('added'); btn.disabled = false; }, 1500);
    } else {
        btn.disabled = false;

        if (data.message && data.message.includes('войти в аккаунт')) {
            if (confirm('Для добавления товаров в корзину необходимо войти в аккаунт. Перейти на страницу входа?')) {
                window.location.href = 'index.php#auth';
            }
        } else if (data.message) {
            alert(data.message);
        }
    }
}

async function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    if (count > 0) { badge.textContent = count; badge.style.display = 'flex'; }
    else badge.style.display = 'none';
}

fetch('cart.php?action=get').then(r=>r.json()).then(d => updateCartBadge(d.count));

document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});

<?php if (!isset($_SESSION['user_id'])): ?>
function switchToRegister(){document.getElementById('loginModal').close();document.getElementById('registerModal').showModal();}
function switchToLogin(){document.getElementById('registerModal').close();document.getElementById('loginModal').showModal();}
document.getElementById('loginForm')?.addEventListener('submit',function(e){e.preventDefault();const d=new FormData(this);d.append('action','login');fetch('auth_handler.php',{method:'POST',body:d}).then(r=>r.json()).then(res=>{if(res.success)location.reload();else document.getElementById('loginError').textContent=res.message;});});
document.getElementById('registerForm')?.addEventListener('submit',function(e){e.preventDefault();const d=new FormData(this);d.append('action','register');fetch('auth_handler.php',{method:'POST',body:d}).then(r=>r.json()).then(res=>{if(res.success)location.reload();else document.getElementById('registerError').textContent=res.message;});});
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function() {
    const productLinks = document.querySelectorAll('a[href^="product.php?id="]');
    
    productLinks.forEach(link => {
        link.addEventListener('click', function(e) {

            const href = this.getAttribute('href');
            const match = href.match(/product\.php\?id=(\d+)/);
            
            if (match && match[1]) {
                const productId = match[1];
                
                if (navigator.sendBeacon) {
                    const data = new FormData();
                    data.append('product_id', productId);
                    data.append('action', 'track_view');
                    
                    navigator.sendBeacon('track_view.php', data);
                }
            }
        });
    });
});
</script>
<script src="assets/search-live.js"></script>
<script src="assets/auth.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('feedback-form');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const name  = this.querySelector('[name="name"]').value.trim();
        const phone = this.querySelector('[name="phone"]').value.trim();
        if (!name || !phone) {
            document.getElementById('feedbackError').textContent = 'Заполните имя и телефон';
            return;
        }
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
});


    window.switchToLogin = function() { document.getElementById('registerModal').close(); document.getElementById('loginModal').showModal(); };
    window.switchToRegister = function() { document.getElementById('loginModal').close(); document.getElementById('registerModal').showModal(); };
</script>
</body>
</html>
