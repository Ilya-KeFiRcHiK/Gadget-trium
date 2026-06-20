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
    <title>О компании — ГаджетТриум</title>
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

        .nav-user-btn { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            text-decoration: none; 
            color: #333; 
            padding: 6px 14px; 
            border-radius: 10px; 
            border: 2px solid #e9ecef; 
            margin-left: 6px; 
        }

        .nav-user-btn:hover { 
            border-color: #dc3545; 
            color: #333; 
        }

        .nav-user-avatar { 
            width: 30px; 
            height: 30px; 
            background: #dc3545; 
            color: white; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: 700; 
            font-size: 14px; 
        }

        .nav-user-name { 
            font-weight: 600; 
            font-size: 14px; 
        }

        .company-hero { 
            background-color: #f8f9fa; 
            padding: 100px 0 80px;
            text-align: center; 
            position: relative; 
            overflow: hidden; 
            color:black; }

        .company-hero::before { 
            content: '';
            position: absolute; 
            inset: 0; 
            pointer-events: none; 
        }

        .company-hero__tag { 
            display: inline-block; 
            background: rgba(220,53,69,.2); 
            color: #ff6b7a; 
            border: 1px solid rgba(220,53,69,.3); 
            padding: 6px 18px; 
            border-radius: 20px; 
            font-size: 13px; 
            font-weight: 600; 
            letter-spacing: .5px; 
            margin-bottom: 24px;
            cursor: default;
        }

        .company-hero__title { 
            font-size: clamp(28px, 5vw, 52px);
            font-weight: 800;
            line-height: 1.15; 
            margin-bottom: 20px; 
            text-transform: none; 
            color:black; 
        }

        .company-hero__title span { 
            color: #dc3545; 
        }

        .company-hero__sub { 
            font-size: 18px; 
            opacity: .75; 
            max-width: 560px; 
            margin: 0 auto 36px; 
            line-height: 1.6; 
        }

        .company-hero__btns { 
            display: flex; 
            gap: 16px; 
            justify-content: center; 
            flex-wrap: wrap; color:black; 
        }

        .btn-hero-primary { 
            background: #dc3545; 
            color: white; 
            border: none; 
            padding: 14px 32px; 
            border-radius: 14px; 
            font-size: 16px; 
            font-weight: 700; 
            cursor: pointer; 
            text-decoration: none; 
            transition: background .2s, transform .1s; 
        }

        .btn-hero-primary:hover { 
            background: #c82333;
             transform: translateY(-2px);
              color: white; 
            }

        .btn-hero-outline { 
            color: black; 
            border: 2px solid black; 
            padding: 14px 32px; 
            border-radius: 14px; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            text-decoration: none; 
            transition: border-color .2s; 
        }

        .btn-hero-outline:hover { 
            border-color: white;
            background: black;
            color: white; 
            transition: 0.5s
        }

        .stats-section { 
            background: white; 
            padding: 60px 0; 
        }

        .stat-card { 
            text-align: center; 
            padding: 32px 20px; 
        }

        .stat-card__num { 
            font-size: 48px; 
            font-weight: 800; 
            color: #dc3545; 
            line-height: 1; 
            margin-bottom: 8px; 
        }

        .stat-card__label { 
            font-size: 15px; 
            color: #555; 
            font-weight: 500; 
        }

        .values-section { 
            padding: 80px 0; 
            background: #f5f7fb; 
        }

        .section-title { 
            font-size: 32px; 
            font-weight: 800; 
            text-align: center; 
            margin-bottom: 12px; 
            text-transform: none; 
        }

        .section-sub { 
            text-align: center; 
            color: #888; 
            font-size: 16px; 
            margin-bottom: 48px; 
        }

        .value-card { 
            background: white; 
            border-radius: 20px; 
            padding: 32px 24px; 
            height: 100%; 
            box-shadow: 0 2px 12px rgba(0,0,0,.06); 
            transition: transform .3s, box-shadow .3s; 
        }

        .value-card:hover {
            transform: translateY(-6px); 
            box-shadow: 0 12px 32px rgba(0,0,0,.1); 
        }

        .value-card__icon { 
            width: 56px; 
            height: 56px; 
            background: linear-gradient(135deg, #dc3545, #c82333); 
            border-radius: 16px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 26px; 
            margin-bottom: 20px; 
        }

        .value-card__title { 
            font-size: 17px; 
            font-weight: 700; 
            margin-bottom: 10px; 
        }

        .value-card__text { 
            font-size: 14px; 
            color: #666; 
            line-height: 1.7; 
        }

        .timeline-section { 
            padding: 80px 0; 
            background: white; 
        }

        .timeline { 
            position: relative; 
            max-width: 700px; 
            margin: 0 auto; 
        }

        .timeline::before { 
            content: ''; 
            position: absolute; 
            left: 50%; 
            top: 0;
            bottom: 0; 
            width: 2px; 
            background: #e9ecef; 
            transform: translateX(-50%); 
        }

        .timeline-item { 
            display: flex; 
            gap: 32px; 
            margin-bottom: 48px; 
            position: relative; 
        }

        .timeline-item:nth-child(odd) { 
            flex-direction: row; 
        }

        .timeline-item:nth-child(even) { 
            flex-direction: row-reverse; 
        }

        .timeline-dot { 
            position: absolute; 
            left: 50%; top: 8px; 
            width: 16px; 
            height: 16px; 
            background: #dc3545; 
            border-radius: 50%; 
            transform: translateX(-50%); 
            border: 3px solid white; 
            box-shadow: 0 0 0 3px #dc354530; z-index: 1; 
        }

        .timeline-content { 
            background: #f8f9fa; 
            border-radius: 16px; 
            padding: 20px 24px; 
            width: calc(50% - 32px); 
        }

        .timeline-content__year { 
            font-size: 13px; 
            font-weight: 700; 
            color: #dc3545; 
            margin-bottom: 6px; 
        }

        .timeline-content__title { 
            font-size: 16px; 
            font-weight: 700; 
            margin-bottom: 6px; 
        }

        .timeline-content__text { 
            font-size: 14px; 
            color: #666; 
            line-height: 1.6; 
        }

        .team-section { 
            padding: 80px 0; 
            background: #f5f7fb; 
        }

        .team-card { 
            background: white; 
            border-radius: 20px; 
            padding: 32px 20px; 
            text-align: center; 
            box-shadow: 0 2px 12px rgba(0,0,0,.06); 
            transition: transform .3s; 
            height: 100%; 
        }
        
        .team-card:hover { 
            transform: translateY(-4px); 
        }

        .team-card__avatar { 
            width: 80px; 
            height: 80px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 32px; 
            font-weight: 700; 
            color: white; 
            margin: 0 auto 16px;
            background-color: #dc3545;
            border-color: black;
        }

        .team-card__name { 
            font-size: 17px; 
            font-weight: 700; 
            margin-bottom: 4px; 
            cursor: default;
        }

        .team-card__role { 
            font-size: 13px; 
            color: #dc3545; 
            font-weight: 600; 
            margin-bottom: 12px; 
            cursor: default;
        }

        .team-card__bio { 
            font-size: 13px; 
            color: #666; 
            line-height: 1.6; 
            cursor: default;
        }

        .cta-section { 
            color: black; 
            padding: 80px 0; 
            text-align: center; 
        }

        .cta-section h2 { 
            font-size: 36px;
            font-weight: 800; 
            margin-bottom: 16px; 
            text-transform: none; 
        }

        .cta-section p { 
            font-size: 18px; 
            opacity: .85; 
            margin-bottom: 36px; 
        }

        .btn-cta-white { 
            background: white; 
            color: #dc3545; 
            border: none; 
            padding: 14px 36px; 
            border-radius: 14px; 
            font-size: 16px; 
            font-weight: 700; 
            cursor: pointer; 
            text-decoration: none; 
            transition: transform .2s, box-shadow .2s; 
            display: inline-block; 
        }

        .btn-cta-white:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 24px rgba(0,0,0,.2); 
            color: #dc3545; 
        }

.certificates-section {
    padding: 60px 0;
    background: white;
}
.certificates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin-top: 30px;
}
.cert-card {
    text-align: center;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 12px;
}

.cert-icon {
    font-size: 48px;
    margin-bottom: 15px;
    color: #dc3545;
}
.cert-card p {
    font-size: 14px;
    color: #555;
    margin: 0;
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

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" class="feedback-toggle-btn" id="feedbackToggleBtn" aria-label="Открыть форму обратной связи">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
        </svg>
    </button>

    <nav class="top-nav container">
        <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="index.php">Главная</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="sales.php">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.php">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.php">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.php">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.php">Гарантии</a></li>
        </ul>
    </nav>
</header>

<section class="company-hero">
    <div class="container" style="position:relative;z-index:1;">
        <div class="company-hero__tag">С 2025 года на рынке</div>
        <h1 class="company-hero__title">ГаджетТриум —<br><span>технологии будущего</span><br>уже сегодня</h1>
        <p class="company-hero__sub">Мы помогаем людям находить лучшие гаджеты по честным ценам. Качество, сервис и доверие — наши главные ценности.</p>
        <div class="company-hero__btns">
            <a href="catalog.php" class="btn-hero-primary">Перейти в каталог</a>
            <a href="contacts.php" class="btn-hero-outline">Связаться с нами</a>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <h2 class="section-title" style="text-align:left;">Кто мы такие?</h2>
                <p><strong>ГаджетТриум</strong> — это современная компания, специализирующаяся на продаже электроники и гаджетов. Мы объединяем лучшие мировые бренды и доступные цены.</p>
                <p>Наша миссия — сделать технологии доступными каждому, предоставляя качественный сервис и профессиональную консультацию.</p>
            </div>
            <div class="about-numbers">
                <div class="number-card">
                    <div class="number">99%</div>
                    <div class="number-label">положительных отзывов</div>
                </div>
                <div class="number-card">
                    <div class="number">24/7</div>
                    <div class="number-label">поддержка клиентов</div>
                </div>
                <div class="number-card">
                    <div class="number">8 ч</div>
                    <div class="number-label">рекордная доставка</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="partners-section">
    <div class="container">
        <h2 class="section-title">Наши партнеры</h2>
        <p class="section-sub">Мы сотрудничаем с ведущими мировыми брендами</p>
        <div class="partners-grid">
            <div class="partner-logo">Apple</div>
            <div class="partner-logo">Samsung</div>
            <div class="partner-logo">Xiaomi</div>
            <div class="partner-logo">Huawei</div>
            <div class="partner-logo">Sony</div>
            <div class="partner-logo">Lenovo</div>
            <div class="partner-logo">HP</div>
            <div class="partner-logo">Asus</div>
        </div>
    </div>
</section>

<section class="certificates-section">
    <div class="container">
        <h2 class="section-title">Лицензии и сертификаты</h2>
        <p class="section-sub">Наша работа подтверждена официальными документами</p>
        <div class="certificates-grid">
            <div class="cert-card">
                <div class="cert-icon">
                    <i class="bi bi-file-text-fill"></i>
                </div>
                <p>Лицензия на торговлю электроникой</p>
            </div>
            <div class="cert-card">
                <div class="cert-icon">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <p>Сертификат соответствия ISO 9001</p>
            </div>
            <div class="cert-card">
                <div class="cert-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <p>Аттестат безопасности данных</p>
            </div>
            <div class="cert-card">
                <div class="cert-icon">
                    <i class="bi bi-star-fill"></i>
                </div>
                <p>Лучший интернет-магазин 2024</p>
            </div>
        </div>
    </div>
</section>

<section class="team-section">
    <div class="container">
        <h2 class="section-title">Наша команда</h2>
        <p class="section-sub">Люди, которые делают ГаджетТриум лучше каждый день</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-card__avatar">А</div>
                    <div class="team-card__name">Алексей Каримов</div>
                    <div class="team-card__role">Основатель и CEO</div>
                    <div class="team-card__bio">Более 10 лет в сфере электроники. Верит, что технологии должны быть доступны каждому.</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-card__avatar">М</div>
                    <div class="team-card__name">Мария Соколова</div>
                    <div class="team-card__role">Директор по продажам</div>
                    <div class="team-card__bio">Выстраивает отношения с клиентами и партнёрами. Под её руководством продажи выросли в 3 раза.</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-card__avatar">Д</div>
                    <div class="team-card__name">Дмитрий Волков</div>
                    <div class="team-card__role">Технический директор</div>
                    <div class="team-card__bio">Отвечает за платформу и IT-инфраструктуру. Фанат чистого кода и быстрых интерфейсов.</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="team-card">
                    <div class="team-card__avatar">Е</div>
                    <div class="team-card__name">Елена Новикова</div>
                    <div class="team-card__role">Руководитель поддержки</div>
                    <div class="team-card__bio">Обеспечивает, чтобы каждый клиент получил помощь быстро и с улыбкой.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>

.about-section {
    padding: 60px 0;
    background: #f8f9fa;
}
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}
.about-list {
    list-style: none;
    padding: 0;
    margin-top: 20px;
}
.about-list li {
    padding: 8px 0;
    font-size: 16px;
}
.about-numbers {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.number-card {
    text-align: center;
    padding: 30px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.number {
    font-size: 36px;
    font-weight: 800;
    color: #dc3545;
    margin-bottom: 8px;
    cursor: default;
}
.number-label {
    font-size: 14px;
    color: #666;
    cursor: default;
}

.features-section {
    padding: 60px 0;
    background: white;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 20px;
}
.feature-item {
    text-align: center;
    padding: 30px 20px;
    background: #f8f9fa;
    border-radius: 16px;
    transition: transform 0.3s;
}
.feature-item:hover {
    transform: translateY(-5px);
}
.feature-icon {
    font-size: 48px;
    margin-bottom: 15px;
}
.feature-item h3 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #333;
}
.feature-item p {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
}

.partners-section {
    padding: 60px 0;
    background: #f8f9fa;
}
.partners-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
    margin-top: 30px;
    cursor: default;
}
.partner-logo {
    font-size: 18px;
    font-weight: 600;
    color: #555;
    padding: 10px 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}

.certificates-section {
    padding: 60px 0;
    background: white;
}
.certificates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin-top: 30px;
}
.cert-card {
    text-align: center;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: transform 0.3s;
}
.cert-card:hover {
    transform: translateY(-3px);
}
.cert-icon {
    font-size: 40px;
    margin-bottom: 12px;
}
.cert-card p {
    font-size: 14px;
    color: #555;
    margin: 0;
}

</style>

<section class="cta-section">
    <div class="container">
        <h2>Готовы найти свой идеальный гаджет?</h2>
        <p>Более 500 товаров от ведущих брендов. Доставка по Калининграду за 8 часов.</p>
    </div>
</section>

<?php include "includes/footer.php"; ?>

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

</body>
</html>
