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
    <title>Корзина — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { background: #f5f7fb; }
        .nav-auth-btn { padding:7px 16px;border-radius:10px;border:2px solid #dc3545;background:transparent;color:#dc3545;font-weight:600;font-size:14px;cursor:pointer;transition:all .2s;margin-left:6px; }
        .nav-auth-btn:hover { background:#dc3545;color:white; }
        .nav-auth-btn--primary { background:#dc3545;color:white; }
        .nav-user-btn { display:flex;align-items:center;gap:8px;text-decoration:none;color:#333;padding:6px 14px;border-radius:10px;border:2px solid #e9ecef;margin-left:6px; }
        .nav-user-btn:hover { border-color:#dc3545;color:#333; }
        .nav-user-avatar { width:30px;height:30px;background:#dc3545;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px; }
        .nav-user-name { font-weight:600;font-size:14px; }

        .cart-page { padding: 40px 0 80px; }
        .cart-title { font-size: 28px; font-weight: 700; margin-bottom: 32px; text-transform: none; }

        .cart-card {
            background: white; border-radius: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden;
        }
        .cart-item {
            display: flex; align-items: center; gap: 16px;
            padding: 20px 24px; border-bottom: 1px solid #f1f3f5;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item__img {
            width: 80px; height: 80px; object-fit: contain;
            border-radius: 12px; background: #f8f9fa; padding: 6px; flex-shrink: 0;
        }
        .cart-item__name { font-weight: 600; font-size: 15px; margin-bottom: 4px; }
        .cart-item__price { color: #dc3545; font-weight: 700; font-size: 16px; }
        .cart-item__qty {
            display: flex; align-items: center; gap: 8px; margin-top: 8px;
        }
        .qty-btn {
            width: 30px; height: 30px; border-radius: 8px;
            border: 2px solid #e9ecef; background: white;
            font-size: 16px; cursor: pointer; display: flex;
            align-items: center; justify-content: center;
            transition: border-color .2s;
        }
        .qty-btn:hover { border-color: #dc3545; color: #dc3545; }
        .qty-val { font-weight: 600; min-width: 24px; text-align: center; }
        .cart-item__remove {
            margin-left: auto; background: none; border: none;
            color: #ccc; font-size: 20px; cursor: pointer;
            transition: color .2s; flex-shrink: 0;
        }
        .cart-item__remove:hover { color: #dc3545; }

        .cart-empty {
            text-align: center; padding: 60px 20px; color: #888;
        }
        .cart-empty i { font-size: 64px; color: #e9ecef; margin-bottom: 16px; display: block; }

        /* Сводка */
        .summary-card {
            background: white; border-radius: 20px;
            padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
            position: sticky; top: 20px;
        }
        .summary-card h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: none; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px; }
        .summary-row--total { font-weight: 700; font-size: 18px; color: #dc3545; border-top: 2px solid #f1f3f5; padding-top: 12px; margin-top: 4px; }
        .summary-discount { color: #28a745; font-weight: 600; }

        .promo-wrap { display: flex; gap: 8px; margin-bottom: 20px; }
        .promo-input {
            flex: 1; padding: 10px 14px; border: 2px solid #e9ecef;
            border-radius: 12px; font-size: 14px; outline: none;
            transition: border-color .2s;
        }
        .promo-input:focus { border-color: #dc3545; }
        .promo-btn {
            padding: 10px 16px; background: #f1f3f5; border: none;
            border-radius: 12px; font-weight: 600; cursor: pointer;
            transition: background .2s; white-space: nowrap;
        }
        .promo-btn:hover { background: #e2e8f0; }
        .promo-msg { font-size: 13px; margin-bottom: 12px; min-height: 18px; }

        .checkout-btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white; border: none; border-radius: 14px;
            font-size: 16px; font-weight: 700; cursor: pointer;
            transition: opacity .2s, transform .1s;
        }
        .checkout-btn:hover { opacity: .9; transform: translateY(-1px); }
        .checkout-btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }

        /* Форма доставки */
        .delivery-form { display: none; margin-top: 20px; }
        .delivery-form.show { display: block; }
        .delivery-label { font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; display: block; }
        .delivery-input {
            width: 100%; padding: 10px 14px; border: 2px solid #e9ecef;
            border-radius: 12px; font-size: 14px; outline: none;
            transition: border-color .2s; margin-bottom: 12px;
            font-family: inherit;
        }
        .delivery-input:focus { border-color: #dc3545; box-shadow: 0 0 0 3px rgba(220,53,69,.1); }
        .delivery-input::placeholder { color: #bbb; }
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
    <nav class="top-nav container">
        <ul class="top-nav-ul">
            <li class="top-nav-li"><a class="top-nav-link" href="sales.html">Акции</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="company.html">О компании</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="catalog.php">Каталог</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.html">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.html">Гарантии</a></li>
        </ul>
    </nav>
</header>

<div class="cart-page">
    <div class="container">
        <h1 class="cart-title">🛒 Корзина</h1>
        <div class="row g-4">
            <!-- Товары -->
            <div class="col-lg-8">
                <div class="cart-card" id="cartItems">
                    <div class="cart-empty">
                        <i class="bi bi-cart-x"></i>
                        <p>Корзина пуста</p>
                        <a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a>
                    </div>
                </div>
            </div>
            <!-- Сводка -->
            <div class="col-lg-4">
                <div class="summary-card">
                    <h3>Итого</h3>
                    <div class="summary-row"><span>Товары</span><span id="sumItems">0 ₽</span></div>
                    <div class="summary-row summary-discount" id="sumDiscountRow" style="display:none">
                        <span>Скидка (<span id="discountPct">0</span>%)</span>
                        <span id="sumDiscount">-0 ₽</span>
                    </div>
                    <div class="summary-row summary-row--total"><span>К оплате</span><span id="sumTotal">0 ₽</span></div>

                    <!-- Промокод -->
                    <div class="promo-wrap">
                        <input class="promo-input" type="text" id="promoInput" placeholder="Промокод">
                        <button class="promo-btn" onclick="applyPromo()">Применить</button>
                    </div>
                    <div class="promo-msg" id="promoMsg"></div>

                    <button class="checkout-btn" id="checkoutBtn" onclick="startCheckout()">Оформить заказ</button>

                    <!-- Форма доставки -->
                    <div class="delivery-form" id="deliveryForm">
                        <hr style="margin:20px 0;">
                        <p style="font-weight:700;margin-bottom:16px;">📦 Детали доставки</p>
                        <label class="delivery-label">Имя получателя *</label>
                        <input class="delivery-input" type="text" id="dName" placeholder="Иван Иванов">
                        <label class="delivery-label">Телефон *</label>
                        <input class="delivery-input" type="tel" id="dPhone" placeholder="+7 999 000 00 00">
                        <label class="delivery-label">Адрес доставки *</label>
                        <input class="delivery-input" type="text" id="dAddress" placeholder="г. Москва, ул. Примерная, д. 1, кв. 1">
                        <label class="delivery-label">Комментарий к заказу</label>
                        <textarea class="delivery-input" id="dComment" rows="2" placeholder="Позвонить за час до доставки..."></textarea>
                        <div class="promo-msg" id="checkoutError"></div>
                        <button class="checkout-btn" onclick="submitOrder()">Подтвердить заказ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

<?php if (!isset($_SESSION['user_id'])): ?>
<!-- Auth modals (копия из index.php) -->
<dialog class="auth-dialog" id="loginModal">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <div class="auth-dialog__logo">🔑</div>
        <h2 class="auth-dialog__title">Вход в аккаунт</h2>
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
</style>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const fmt = n => Number(n).toLocaleString('ru-RU') + ' ₽';
let cartData = [], promoDiscount = 0;

async function loadCart() {
    const res = await fetch('cart.php?action=get');
    const data = await res.json();
    cartData = data.cart;
    promoDiscount = data.promo ? data.promo.discount : 0;
    if (data.promo) {
        document.getElementById('promoInput').value = data.promo.code;
        showPromoSuccess(data.promo.discount, data.promo.code);
    }
    renderCart();
}

function renderCart() {
    const el = document.getElementById('cartItems');
    if (!cartData.length) {
        el.innerHTML = `<div class="cart-empty"><i class="bi bi-cart-x"></i><p>Корзина пуста</p><a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a></div>`;
        updateSummary();
        return;
    }
    el.innerHTML = cartData.map(item => `
        <div class="cart-item" id="item-${item.product_id}">
            <img class="cart-item__img" src="${item.image}" onerror="this.src='assets/images/placeholder.png'" alt="">
            <div style="flex:1">
                <div class="cart-item__name">${item.product_name}</div>
                <div class="cart-item__price">${fmt(item.price)}</div>
                <div class="cart-item__qty">
                    <button class="qty-btn" onclick="changeQty(${item.product_id}, ${item.qty - 1})">−</button>
                    <span class="qty-val">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${item.product_id}, ${item.qty + 1})">+</button>
                    <span style="color:#888;font-size:13px;margin-left:8px;">= ${fmt(item.price * item.qty)}</span>
                </div>
            </div>
            <button class="cart-item__remove" onclick="removeItem(${item.product_id})"><i class="bi bi-x-lg"></i></button>
        </div>
    `).join('');
    updateSummary();
}

function updateSummary() {
    const subtotal = cartData.reduce((s, i) => s + i.price * i.qty, 0);
    const discount = subtotal * promoDiscount / 100;
    const total    = subtotal - discount;
    document.getElementById('sumItems').textContent  = fmt(subtotal);
    document.getElementById('sumTotal').textContent  = fmt(total);
    const discRow = document.getElementById('sumDiscountRow');
    if (promoDiscount > 0) {
        discRow.style.display = 'flex';
        document.getElementById('discountPct').textContent  = promoDiscount;
        document.getElementById('sumDiscount').textContent  = '-' + fmt(discount);
    } else {
        discRow.style.display = 'none';
    }
    document.getElementById('checkoutBtn').disabled = cartData.length === 0;
}

async function changeQty(id, qty) {
    await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'update', product_id:id, qty}) });
    const item = cartData.find(i => i.product_id == id);
    if (item) { if (qty <= 0) cartData = cartData.filter(i => i.product_id != id); else item.qty = qty; }
    renderCart();
}

async function removeItem(id) {
    await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'remove', product_id:id}) });
    cartData = cartData.filter(i => i.product_id != id);
    renderCart();
}

async function applyPromo() {
    const code = document.getElementById('promoInput').value.trim();
    if (!code) return;
    const res  = await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'promo', code}) });
    const data = await res.json();
    const msg  = document.getElementById('promoMsg');
    if (data.success) {
        promoDiscount = data.discount;
        showPromoSuccess(data.discount, data.code);
        updateSummary();
    } else {
        promoDiscount = 0;
        msg.textContent = data.message;
        msg.style.color = '#dc3545';
        updateSummary();
    }
}

function showPromoSuccess(pct, code) {
    const msg = document.getElementById('promoMsg');
    msg.textContent = `✓ Промокод «${code}» — скидка ${pct}%`;
    msg.style.color = '#28a745';
}

function startCheckout() {
    <?php if (!isset($_SESSION['user_id'])): ?>
        document.getElementById('loginModal')?.showModal();
        return;
    <?php endif; ?>
    document.getElementById('deliveryForm').classList.add('show');
    document.getElementById('checkoutBtn').style.display = 'none';
    document.getElementById('deliveryForm').scrollIntoView({behavior:'smooth'});
}

async function submitOrder() {
    const name    = document.getElementById('dName').value.trim();
    const phone   = document.getElementById('dPhone').value.trim();
    const address = document.getElementById('dAddress').value.trim();
    const comment = document.getElementById('dComment').value.trim();
    const errEl   = document.getElementById('checkoutError');

    if (!name || !phone || !address) {
        errEl.textContent = 'Заполните обязательные поля (*)';
        errEl.style.color = '#dc3545';
        return;
    }
    errEl.textContent = '';

    const res  = await fetch('cart.php', { method:'POST', body: new URLSearchParams({action:'checkout', name, phone, address, comment}) });
    const data = await res.json();
    if (data.success) {
        window.location.href = `order_success.php?id=${data.order_id}`;
    } else {
        errEl.textContent = data.message;
        errEl.style.color = '#dc3545';
    }
}

// Каталог dropdown
document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
    this.closest('.catalog-dropdown').classList.toggle('open');
});
document.addEventListener('click', e => {
    if (!e.target.closest('.catalog-dropdown')) document.querySelector('.catalog-dropdown')?.classList.remove('open');
});

<?php if (!isset($_SESSION['user_id'])): ?>
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const data = new FormData(this);
    data.append('action','login');
    fetch('auth_handler.php',{method:'POST',body:data}).then(r=>r.json()).then(res=>{
        if(res.success) location.reload(); else document.getElementById('loginError').textContent=res.message;
    });
});
<?php endif; ?>

loadCart();
</script>
</body>
</html>
