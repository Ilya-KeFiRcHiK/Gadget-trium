<?php
session_start();
require_once('connect.php');

$category_id = (int)($_GET['category'] ?? 0);
$search      = trim($_GET['q'] ?? '');
$sort        = $_GET['sort'] ?? 'default';

// Категории
$stmt_cat = $db->prepare("SELECT category_id, category_name, category_image FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

// Текущая категория
$current_cat = null;
if ($category_id) {
    foreach ($categories as $c) { if ($c['category_id'] == $category_id) { $current_cat = $c; break; } }
}

// Товары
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCatalog">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCatalog">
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
                    <form class="d-flex" role="search" action="catalog.php" method="GET">
                        <?php if ($category_id): ?><input type="hidden" name="category" value="<?= $category_id ?>"><?php endif; ?>
                        <input class="form-control me-2" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Поиск товаров">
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
                    <span id="cartBadge" style="display:none" class="cart-badge-nav">0</span>
                </a>
            </div>
        </div>
    </nav>
    <nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="catalog.php">Все товары</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.html">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.html">Гарантии</a></li>
        </ul>
    </nav>
</header>

<!-- Hero -->
<div class="catalog-hero">
    <div class="container">
        <h1><?= $current_cat ? htmlspecialchars($current_cat['category_name']) : ($search ? "Поиск: «$search»" : 'Каталог товаров') ?></h1>
        <p>Найдено товаров: <?= count($products) ?></p>
    </div>
</div>

<div class="container" style="padding-top:24px; padding-bottom:60px;">
    <!-- Категории-пилюли -->
    <div class="catalog-cats">
        <a href="catalog.php" class="cat-pill <?= !$category_id ? 'active' : '' ?>">Все</a>
        <?php foreach ($categories as $cat): ?>
            <a href="catalog.php?category=<?= $cat['category_id'] ?>" class="cat-pill <?= $category_id == $cat['category_id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Сортировка -->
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

    <!-- Сетка товаров -->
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

<!-- Auth modals -->
<?php if (!isset($_SESSION['user_id'])): ?>
<dialog class="auth-dialog" id="loginModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <div class="auth-dialog__logo">🔑</div>
        <h2 class="auth-dialog__title">Вход в аккаунт</h2>
        <p style="font-size:14px;color:#888;margin-bottom:20px;">Нет аккаунта? <a href="#" onclick="switchToRegister()" style="color:#dc3545;font-weight:600;">Зарегистрироваться</a></p>
        <form id="loginForm" class="auth-dialog__form" novalidate>
            <div class="auth-dialog__field"><label>Email</label><input type="email" name="email" placeholder="example@mail.ru" required></div>
            <div class="auth-dialog__field"><label>Пароль</label><input type="password" name="password" placeholder="••••••••" required></div>
            <div class="auth-dialog__error" id="loginError"></div>
            <button type="submit" class="auth-dialog__submit" id="loginBtn">Войти</button>
        </form>
    </div>
</dialog>
<dialog class="auth-dialog" id="registerModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <div class="auth-dialog__logo">👤</div>
        <h2 class="auth-dialog__title">Регистрация</h2>
        <p style="font-size:14px;color:#888;margin-bottom:20px;">Уже есть аккаунт? <a href="#" onclick="switchToLogin()" style="color:#dc3545;font-weight:600;">Войти</a></p>
        <form id="registerForm" class="auth-dialog__form" novalidate>
            <div class="auth-dialog__field"><label>Имя</label><input type="text" name="name" placeholder="Иван" required></div>
            <div class="auth-dialog__field"><label>Email</label><input type="email" name="email" placeholder="example@mail.ru" required></div>
            <div class="auth-dialog__field"><label>Пароль</label><input type="password" name="password" placeholder="Минимум 6 символов" required></div>
            <div class="auth-dialog__error" id="registerError"></div>
            <button type="submit" class="auth-dialog__submit" id="registerBtn">Зарегистрироваться</button>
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
        btn.textContent = '✓ Добавлено';
        btn.classList.add('added');
        updateCartBadge(data.count);
        setTimeout(() => { btn.textContent = 'В корзину'; btn.classList.remove('added'); btn.disabled = false; }, 1500);
    } else {
        btn.disabled = false;
    }
}

async function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    if (count > 0) { badge.textContent = count; badge.style.display = 'flex'; }
    else badge.style.display = 'none';
}

// Загрузить счётчик корзины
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
</script>
</body>
</html>
