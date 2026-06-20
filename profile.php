<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$stmt_cat = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id");
$stmt_cat->execute();
$categories = $stmt_cat->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt_orders = $db->prepare("SELECT o.*, COUNT(oi.id) as items_count FROM orders o LEFT JOIN order_items oi ON o.id=oi.order_id WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC");
$stmt_orders->bind_param('i', $user_id);
$stmt_orders->execute();
$orders = $stmt_orders->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt_viewed = $db->prepare("
    SELECT p.product_id, p.product_name, p.price, p.images, vp.viewed_at 
    FROM viewed_products vp
    JOIN products p ON vp.product_id = p.product_id
    WHERE vp.user_id = ?
    ORDER BY vp.viewed_at DESC
    LIMIT 20
");
$stmt_viewed->bind_param('i', $user_id);
$stmt_viewed->execute();
$viewed_products = $stmt_viewed->get_result()->fetch_all(MYSQLI_ASSOC);

$success = '';
$error   = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name  = trim($_POST['name']  ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $stmt  = $db->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
    $stmt->bind_param('ssi', $name, $phone, $user_id);
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        $user['name']  = $name;
        $user['phone'] = $phone;
        $success = 'Профиль успешно обновлён';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    if (!password_verify($old, $user['password'])) {
        $error = 'Неверный текущий пароль';
    } elseif (strlen($new) < 6) {
        $error = 'Новый пароль должен быть не менее 6 символов';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param('si', $hash, $user_id);
        $stmt->execute();
        $success = 'Пароль успешно изменён';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — ГаджетТриум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .nav-auth-btn { 
            padding: 7px 16px; 
            border-radius: 10px; 
            border: 2px solid #dc3545; 
            background: transparent; 
            color: #dc3545; 
            font-weight: 600; 
            font-size: 14px; 
            cursor: pointer; 
            transition: all .2s; 
            margin-left: 6px; 
        }

        .nav-auth-btn:hover { 
            background: #dc3545; 
            color: white; 
        }

        .nav-auth-btn--primary { 
            background: #dc3545; 
            color: white; 
        }

        .nav-auth-btn--primary:hover { 
            background: #c82333; 
            border-color: #c82333; 
        }

        .nav-user-btn:hover { 
            color: #dc3545; 
        }

        .nav-user-avatar { 
            width: 30px; 
            height: 30px; 
            background: #dc3545; 
            color: white; 
            border-radius: 
            50%; display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: 700; 
            font-size: 14px; 
        }

        .nav-user-name { 
            font-weight: 600; 
            font-size: 14px; 
        }

        .profile-hero { 
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
            padding: 48px 0 80px; 
            color: white; 
        }

        .profile-hero__avatar { 
            width: 88px; 
            height: 88px; 
            background: rgba(255,255,255,.2); 
            border: 3px solid rgba(255,255,255,.5); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 36px; 
            font-weight: 700; 
            margin-bottom: 16px; 
        }

        .profile-hero__name { 
            font-size: 26px; 
            font-weight: 700; 
            margin-bottom: 4px; 
        }

        .profile-hero__email { 
            opacity: .8; 
            font-size: 15px; 
        }

        .profile-hero__meta { 
            display: flex; 
            gap: 24px; 
            margin-top: 16px; 
            flex-wrap: wrap; 
        }

        .profile-hero__meta span { 
            background: rgba(255,255,255,.15); 
            padding: 6px 14px; 
            border-radius: 20px; 
            font-size: 13px; 
        }

        .profile-body { 
            margin-top: -48px; 
            padding-bottom: 60px; 
        }

        .profile-card { 
            background: white; 
            border-radius: 20px; 
            padding: 32px; 
            box-shadow: 0 4px 20px rgba(0,0,0,.07); 
            margin-bottom: 24px; 
        }

        .profile-card__title { 
            font-size: 17px; 
            font-weight: 700; 
            color: #1a1a1a; 
            margin-bottom: 24px; 
            padding-bottom: 14px; 
            border-bottom: 2px solid #f1f3f5; 
            text-transform: none; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }

        .profile-card__title i { 
            color: #dc3545; 
            font-size: 18px; 
        }

        .profile-form-label { 
            font-size: 13px; 
            font-weight: 600; 
            color: #555; 
            margin-bottom: 6px; 
        }


        .profile-form-control { 
            width: 100%; 
            padding: 11px 14px; 
            border: 2px solid #e9ecef; 
            border-radius: 12px; 
            font-size: 15px; 
            outline: none; 
            transition: border-color .2s, box-shadow .2s; 
            font-family: inherit; 
            background: white; }


        .profile-form-control:focus { 
            border-color: #dc3545; 
            box-shadow: 0 0 0 4px rgba(220,53,69,.1); 
        }


        .profile-form-control:disabled { 
            background: #f8f9fa; 
            color: #888; 
            cursor: not-allowed; 
        }

        .btn-profile-save { 
            background: linear-gradient(135deg, #dc3545, #c82333); 
            color: white; 
            border: none; 
            padding: 11px 28px; 
            border-radius: 12px; 
            font-size: 15px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: opacity .2s, transform .1s; 
        }


        .btn-profile-save:hover { 
            opacity: .9; 
            transform: translateY(-1px); 
        }

        .btn-profile-logout { 
            background: #f1f3f5; 
            color: #555; 
            border: none; 
            padding: 11px 24px; 
            border-radius: 12px; 
            font-size: 15px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: background .2s; 
        }


        .btn-profile-logout:hover { 
            background: #e2e8f0; 
        }

        .alert-profile { 
            padding: 12px 18px; 
            border-radius: 12px; 
            font-size: 14px; 
            font-weight: 500; 
            margin-bottom: 20px; 
        }

        .alert-profile--success { 
            background: #d1fae5; 
            color: #065f46; 
        }

        .alert-profile--error   { 
            background: #fee2e2; 
            color: #991b1b; 
        }
    
    .feedback-dialog {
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
    .feedback-dialog::backdrop {
        background: rgba(0,0,0,.5);
        backdrop-filter: blur(4px);
    }
    .feedback-dialog__inner {
        padding: 40px 36px 36px;
        background: #fff;
        position: relative;
        text-align: center;
    }
    .feedback-dialog__close {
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
        transition: background .2s, color .2s;
    }
    .feedback-dialog__close:hover {
        background: #dc3545;
        color: white;
    }
    .feedback-dialog__icon {
        font-size: 40px;
        margin-bottom: 12px;
    }
    .feedback-dialog__title {
        font-size: 22px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
        text-transform: none;
    }
    .feedback-dialog__subtitle {
        font-size: 15px;
        color: #666;
        margin-bottom: 28px;
        line-height: 1.4;
    }
    .feedback-dialog__form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .feedback-dialog__field {
        text-align: left;
    }
    .feedback-dialog__label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #444;
        margin-bottom: 5px;
    }
    .feedback-dialog__input {
        width: 100%;
        padding: 11px 14px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        box-sizing: border-box;
    }
    .feedback-dialog__input:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 4px rgba(220,53,69,.1);
    }
    .feedback-dialog__hint {
        font-size: 12px;
        color: #888;
        margin-top: 4px;
        min-height: 16px;
    }
    .feedback-dialog__submit {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity .2s;
    }
    .feedback-dialog__submit:hover {
        opacity: .9;
    }
    .feedback-dialog__submit:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(-50%) translateY(20px); }
        to { opacity: 1; transform: translateX(-50%) translateY(0); }
    }
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(-50%) translateY(0); }
        to { opacity: 0; transform: translateX(-50%) translateY(20px); }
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
            <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
            <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

<div class="profile-hero">
    <div class="container">
        <div class="profile-hero__avatar" style="position: relative;">
            <?php if (!empty($user['avatar']) && file_exists($user['avatar'])): ?>
                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="<?= htmlspecialchars($user['name']) ?>" 
                     style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,.5);">
            <?php else: ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700;">
                    <?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="profile-hero__name"><?= htmlspecialchars($user['name']) ?></div>
        <div class="profile-hero__email"><?= htmlspecialchars($user['email']) ?></div>
        <div class="profile-hero__meta">
            <span>На сайте с <?= date('d.m.Y', strtotime($user['created_at'])) ?></span>
            <?php if (!empty($user['phone'])): ?>
                <span><?= htmlspecialchars($user['phone']) ?></span>
            <?php endif; ?>
            <span>Заказов: <?= count($orders) ?></span>
        </div>
    </div>
</div>

<div class="profile-body">
    <div class="container" style="max-width:760px;">

        <?php if ($success): ?>
            <div class="alert-profile alert-profile--success mt-3">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-profile alert-profile--error mt-3">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-card__title">
                <i class="bi bi-person-fill"></i> Личные данные
            </div>
            <form method="POST">
                <input type="hidden" name="update_profile" value="1">
                <div class="mb-3">
                    <label class="profile-form-label">Имя</label>
                    <input type="text" name="name" class="profile-form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="profile-form-label">Email</label>
                    <input type="email" class="profile-form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                </div>
                <div class="mb-4">
                    <label class="profile-form-label">Телефон</label>
                    <input type="tel" name="phone" class="profile-form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+7 999 000 00 00">
                </div>
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    <button type="submit" class="btn-profile-save">Сохранить изменения</button>
                    <button type="button" class="btn-profile-logout" onclick="logout()">
                        <i class="bi bi-box-arrow-right"></i> Выйти
                    </button>
                </div>
            </form>
        </div>

        <div class="profile-card">
            <div class="profile-card__title">
                <i class="bi bi-shield-lock-fill"></i> Изменить пароль
            </div>
            <form method="POST">
                <input type="hidden" name="change_password" value="1">
                <div class="mb-3">
                    <label class="profile-form-label">Текущий пароль</label>
                    <input type="password" name="old_password" class="profile-form-control" placeholder="Введите текущий пароль" required>
                </div>
                <div class="mb-4">
                    <label class="profile-form-label">Новый пароль</label>
                    <input type="password" name="new_password" class="profile-form-control" placeholder="Минимум 6 символов" minlength="6" required>
                </div>
                <button type="submit" class="btn-profile-save">Изменить пароль</button>
            </form>
        </div>

        <div class="profile-card">
            <div class="profile-card__title">
                <i class="bi bi-bag-check-fill"></i> История заказов
            </div>
            <?php if (empty($orders)): ?>
                <div style="text-align:center;padding:32px 0;color:#888;">
                    <i class="bi bi-bag-x" style="font-size:48px;color:#e9ecef;display:block;margin-bottom:12px;"></i>
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:16px;">
                <?php
                $status_labels = [
                    'new'        => 'Новый',
                    'processing' => 'В обработке',
                    'shipped'    => 'Отправлен',
                    'delivered'  => 'Доставлен',
                    'cancelled'  => 'Отменён'
                ];
                $status_colors = [
                    'new'        => '#3b82f6',
                    'processing' => '#f59e0b',
                    'shipped'    => '#8b5cf6',
                    'delivered'  => '#10b981',
                    'cancelled'  => '#ef4444'
                ];
                foreach ($orders as $order):
                    $status = $order['status'];
                    $color  = $status_colors[$status] ?? '#888';
                    $label  = $status_labels[$status]  ?? $status;
                ?>
                    <div style="border:2px solid #f1f3f5;border-radius:14px;padding:20px;transition:border-color .2s;" onmouseover="this.style.borderColor='#dc3545'" onmouseout="this.style.borderColor='#f1f3f5'">
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
                            <div>
                                <span style="font-weight:700;font-size:16px;">Заказ #<?= $order['id'] ?></span>
                                <span style="color:#888;font-size:13px;margin-left:12px;"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span>
                            </div>
                            <span style="background:<?= $color ?>20;color:<?= $color ?>;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:600;"><?= $label ?></span>
                        </div>
                        <div style="display:flex;gap:24px;flex-wrap:wrap;font-size:14px;color:#555;">
                            <span><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($order['delivery_address']) ?></span>
                            <span><i class="bi bi-box-seam"></i> <?= $order['items_count'] ?> товар(а)</span>
                            <?php if (!empty($order['discount_pct']) && $order['discount_pct'] > 0): ?>
                                <span style="color:#dc3545;"><i class="bi bi-tag"></i> Скидка <?= $order['discount_pct'] ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div style="margin-top:12px;font-size:18px;font-weight:700;color:#dc3545;">
                            <?= number_format($order['total_price'], 0, ',', ' ') ?> ₽
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="profile-card">
            <div class="profile-card__title" style="display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="bi bi-eye-fill"></i> Недавно просмотренные товары
                </div>
                <?php if (!empty($viewed_products)): ?>
                <button onclick="clearViewedProducts()" style="background:#f1f3f5;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;transition:background 0.2s;" 
                        onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f3f5'">
                    <i class="bi bi-trash"></i> Очистить историю
                </button>
                <?php endif; ?>
            </div>
            <?php if (empty($viewed_products)): ?>
                <div style="text-align:center;padding:32px 0;color:#888;">
                    <i class="bi bi-eye-slash" style="font-size:48px;color:#e9ecef;display:block;margin-bottom:12px;"></i>
                    <p>Вы еще не просматривали товары</p>
                    <a href="catalog.php" style="color:#dc3545;font-weight:600;">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));gap:20px;margin-top:20px;">
                <?php foreach ($viewed_products as $product): ?>
                    <div style="border:1px solid #f1f3f5;border-radius:12px;padding:15px;transition:all 0.3s;background:white;" 
                         onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)';this.style.borderColor='#dc3545'" 
                         onmouseout="this.style.boxShadow='none';this.style.borderColor='#f1f3f5'">
                        <a href="product.php?id=<?= $product['product_id'] ?>" style="text-decoration:none;color:inherit;">
                            <div style="height:140px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                <?php if (!empty($product['images'])): ?>
                                    <img src="<?= htmlspecialchars($product['images']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" 
                                         style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:#f8f9fa;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#888;">
                                        <i class="bi bi-image" style="font-size:32px;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h3 style="font-size:14px;font-weight:600;margin-bottom:8px;color:#1a1a1a;height:40px;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                                <?= htmlspecialchars($product['product_name']) ?>
                            </h3>
                            <div style="font-size:16px;font-weight:700;color:#dc3545;margin-bottom:8px;">
                                <?= number_format($product['price'], 0, ',', ' ') ?> ₽
                            </div>
                            <div style="font-size:11px;color:#888;">
                                Просмотрено: <?= date('d.m.Y', strtotime($product['viewed_at'])) ?>
                            </div>
                        </a>
                        <button class="add-to-cart-profile" 
                                onclick="addToCartProfile(<?= $product['product_id'] ?>, '<?= addslashes(htmlspecialchars($product['product_name'])) ?>', this)"
                                style="width:100%;padding:8px 12px;background:#f1f3f5;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;margin-top:10px;transition:background 0.2s;">
                            В корзину
                        </button>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelector('.catalog-dropdown__toggle')?.addEventListener('click', function() {
        this.closest('.catalog-dropdown').classList.toggle('open');
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.catalog-dropdown')) {
            document.querySelector('.catalog-dropdown')?.classList.remove('open');
        }
    });

    function logout() {
        fetch('auth_handler.php', { method: 'POST', body: new URLSearchParams({ action: 'logout' }) })
            .then(() => window.location.href = 'index.php');
    }

    fetch('cart.php?action=get').then(r => r.json()).then(d => {
        const badge = document.getElementById('cartBadge');
        if (badge && d.count > 0) { badge.textContent = d.count; badge.style.display = 'flex'; }
    });

    async function addToCartProfile(productId, productName, button) {
        const originalText = button.textContent;
        button.textContent = 'Добавляем...';
        button.disabled = true;
        
        try {
            const response = await fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'add',
                    product_id: productId,
                    qty: 1
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                button.textContent = 'Добавлено!';
                button.style.background = '#dc3545';
                button.style.color = 'white';
                
                const badge = document.getElementById('cartBadge');
                if (badge) {
                    badge.textContent = result.count;
                    badge.style.display = 'flex';
                }
                
                showNotification('✓ ' + productName + ' добавлен в корзину');
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '#dc3545';
                    button.style.color = 'inherit';
                    button.disabled = false;
                }, 1500);
            } else {
                button.textContent = 'Ошибка';
                button.style.background = '#ef4444';
                button.style.color = 'white';
                
                if (result.message && result.message.includes('войти в аккаунт')) {
                    setTimeout(() => {
                        if (confirm('Для добавления товаров в корзину необходимо войти в аккаунт. Перейти на страницу входа?')) {
                            window.location.href = 'index.php#auth';
                        }
                    }, 100);
                } else if (result.message) {
                    setTimeout(() => {
                        alert(result.message);
                    }, 100);
                }
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '#f1f3f5';
                    button.style.color = 'inherit';
                    button.disabled = false;
                }, 1500);
            }
        } catch (error) {
            button.textContent = 'Ошибка';
            button.style.background = '#ef4444';
            button.style.color = 'white';
            
            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = '#f1f3f5';
                button.style.color = 'inherit';
                button.disabled = false;
            }, 1500);
        }
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #1a1a1a;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 2500);
    }

    async function clearViewedProducts() {
        if (!confirm('Вы уверены, что хотите очистить историю просмотренных товаров?')) {
            return;
        }
        
        try {
            const response = await fetch('clear_viewed.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('История просмотренных товаров очищена');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                alert('Ошибка при очистке истории: ' + (result.message || 'Неизвестная ошибка'));
            }
        } catch (error) {
            alert('Ошибка при очистке истории: ' + error.message);
        }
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
                    Я даю свое согласие на обработку моих персональных данных, в соответствии с Федеральным закон от 27.07.2006 года №152-ФЗ «О персональных данных», на условиях и для целей, определенных в <a href="soglasie.php">Согласии на обработку персональных данных</a>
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
                    btn.disabled = false;
                    btn.textContent = 'Отправить заявку';
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.textContent = 'Отправить заявку';
            });
    });
}
</script>

<script src="assets/search-live.js"></script>
</body>
</html>



