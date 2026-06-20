<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="registration.css">
    <link rel="stylesheet" href="style.css">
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
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Переключатель навигации">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <div class="catalog-dropdown">
        
  <button class="catalog-dropdown__toggle" type="button" aria-expanded="false" aria-controls="catalog-dropdown-menu" aria-label="Открыть каталог товаров">
    Каталог товаров
    <svg class="catalog-dropdown__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </button>
  
  <div class="catalog-dropdown__menu" id="catalog-dropdown-menu">
    <div class="catalog-dropdown__categories">
      <section class="catalog-dropdown__category">
        <ul class="catalog-dropdown__list">
<?php
$stmt = $db->prepare("SELECT * FROM categories");
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all();   
           
foreach($rows as $row ){
    echo sprintf('<li><a href="#" class="catalog-dropdown__link">%s</a></li>', $row[1]);
}
?> 
</ul>
      </section>
    </div>
  </div>
</div>
  <div class="container-fluid">
    <form class="d-flex" role="search">
      <input class="form-control me-2" type="search" placeholder="Поиск" aria-label="Поиск">
      <button class="button-search"><img src="assets/images/search.svg" alt=""></button>
    </form>
  </div>
<svg onclick="document.getElementById('formModal').showModal()" xmlns="http://www.w3.org/2000/svg"  href="registration.html" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
  <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
  <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
  <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
</svg>
<svg onclick="document.getElementById('formModal-2').showModal()" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16">
  <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5"/>
</svg>
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"  class="bi bi-cart-check-fill" viewBox="0 0 16 16">
  <a href="cart.html"><path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0m7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-1.646-7.646-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708.708"/></a>
</svg>
</nav>
<nav class=" top-nav container">

       <ul class="top-nav-ul">
        <li class="top-nav-li"><a class="top-nav-link" href="sales.html">Акции</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="company.html">О компании</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="vacancy.html">Вакансии</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="obzor1.html">Обзоры</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="contacts.html">Контакты</a></li>
        <li class="top-nav-li"><a class="top-nav-link" href="help.html">Помощь</a></li>
       </ul>
</nav>

<div class="vacancy-card">
        <div class="vacancy-header">
            <h1 class="vacancy-title">Стань частью нашей дружной команды!</h1>
            <div class="vacancy-salary">Зарплата от 60 000 руб.</div>
        </div>
        
        <p>Заполните форму, нажав на кнопку «Оставить заявку на вакансию», и мы свяжемся с вами в ближайшее рабочее время.</p>
        
        <div class="highlight">
            Мы используем в работе все актуальные инструменты, на что имеем и желание, и компетенцию, и финансовые возможности. Работать с нами честно, интересно и перспективно!
        </div>
        
        <h2 class="section-title">Вакансия: Продавец в магазин электроники</h2>
        
        <h3 class="section-title">Обязанности:</h3>
        <ul>
            <li>Ведение ежедневной отчётности;</li>
            <li>Обслуживание и консультирование покупателей в соответствии с технологиями продаж;</li>
            <li>Предоставление качественного сервиса;</li>
            <li>Работа на компьютере: заполнение таблиц, работа с различными системами и сервисами, размещение объявлений на площадках;</li>
            <li>Учёт товара в магазине, приём поставок, сверка остатков, маркировка.</li>
        </ul>
        
        <h3 class="section-title">Мы ищем кандидата, который:</h3>
        <ul>
            <li>Быстро и легко обучается;</li>
            <li>Готов полностью погружаться в рабочий процесс с первого дня, не ищет отговорок, умеет преодолевать страх нового;</li>
            <li>Добросовестно относится к работе, проявляет инициативу;</li>
            <li>Готов нести ответственность за свои поступки;</li>
            <li>Коммуникабелен, легко находит общий язык с незнакомыми людьми.</li>
        </ul>
        
        <h3 class="section-title">Условия работы:</h3>
        
        <div class="benefits-grid">
            <div class="benefit-item">График работы: с 09:00 до 18:00 или до 20:00 (обсуждается индивидуально)</div>
            <div class="benefit-item">Адекватное руководство, дружный коллектив</div>
            <div class="benefit-item">Конкурентная заработная плата, выплачивается без задержек</div>
            <div class="benefit-item">Реальные возможности для карьерного роста</div>
        </div>
        
        <p style="text-align: center; font-weight: 600; margin-top: 30px;">
            Будем рады получить ваше резюме и познакомиться ближе!
        </p>
        
        <div class="cta-buttons">
            <button class="cta-button" onclick="document.getElementById('vacancyFormContainer').showModal()" id="vacancyApplyBtn">Оставить заявку на вакансию</button>
        </div>
    </div>

    <script>
        // Обработка формы обратной связи (кнопка звонка)
        const feedbackForm = document.getElementById('feedback-form');
        if (feedbackForm) {
            feedbackForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Форма обратной связи отправлена! В реальном проекте данные отправлялись бы на сервер.');
                this.reset();
                document.getElementById('feedbackFormContainer11').close();
            });
        }
        
        // Обработка формы вакансии
        const vacancyForm = document.getElementById('vacancy-form');
        if (vacancyForm) {
            vacancyForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Заявка на вакансию отправлена! В реальном проекте данные отправлялись бы на сервер.');
                this.reset();
                document.getElementById('vacancyFormContainer').close();
            });
        }
    </script>

  
  <div class="catalog-dropdown__menu" id="catalog-dropdown-menu">
    <div class="catalog-dropdown__categories">
      <section class="catalog-dropdown__category">
        <ul class="catalog-dropdown__list">
          <li><a href="#" class="catalog-dropdown__link">Смартфоны</a></li>
          <li><a href="#" class="catalog-dropdown__link">Умные часы</a></li>
          <li><a href="#" class="catalog-dropdown__link">Наушники</a></li>
          <li><a href="#" class="catalog-dropdown__link">Ноутбуки</a></li>
          <li><a href="#" class="catalog-dropdown__link">Планшеты</a></li>
          <li><a href="#" class="catalog-dropdown__link">Портативные колонки</a></li>
          <li><a href="#" class="catalog-dropdown__link">Аксессуары</a></li>
        </ul>
      </section>
    </div>
  </div>
  </div>
    </div>
  </div>
</nav>
</header>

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

    <!-- <div class="overlay" id="overlay"></div> -->

<dialog class="auth-dialog" id="vacancyFormContainer">
    <div class="auth-dialog__inner" style="max-width:460px;">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <h2 class="auth-dialog__title">Заявка на вакансию</h2>
        <p class="auth-dialog__sub">Оставьте данные — HR-менеджер свяжется с вами в течение дня</p>
        <form id="vacancy-form" class="auth-dialog__form" autocomplete="off" novalidate>
            <div class="auth-dialog__field">
                <label>Ваше имя</label>
                <input type="text" name="name" id="vacancy-name" placeholder="Иван Иванов" required>
            </div>
            <div class="auth-dialog__field">
                <label>Номер телефона</label>
                <input type="tel" name="phone" id="vacancy-phone" placeholder="+7 999 000 00 00" required>
            </div>
            <div class="auth-dialog__field">
                <label>На какую вакансию претендуете?</label>
                <input type="text" name="vacancy" id="vacancy-field" placeholder="Продавец-консультант">
            </div>
            <button id="vacancy-submit-btn" type="submit" class="auth-dialog__submit">Отправить заявку на вакансию</button>
        </form>
    </div>
</dialog>

<dialog class="auth-dialog" id="feedbackFormContainer11">
    <div class="auth-dialog__inner" style="max-width:460px;">
        <button class="auth-dialog__close" onclick="this.closest('dialog').close()">&#x2715;</button>
        <h2 class="auth-dialog__title">Оставьте свои данные и наш менеджер свяжется с вами</h2>
        <p class="auth-dialog__sub">Наш менеджер свяжется с вами в ближайшее время</p>
        <form id="feedback-form" class="auth-dialog__form" autocomplete="off" novalidate>
            <div class="auth-dialog__field">
                <label>Ваше имя</label>
                <input type="text" name="name" id="name" placeholder="Иван" required>
            </div>
            <div class="auth-dialog__field">
                <label>Номер телефона</label>
                <input type="tel" name="phone" id="phone" placeholder="+7 (___) ___-__-__" required>
            </div>
            <button id="submit-btn" type="submit" class="auth-dialog__submit">Отправить заявку</button>
        </form>
    </div>
</dialog>

<button onclick="document.getElementById('feedbackFormContainer11').showModal()" 
        class="feedback-toggle-btn" 
        id="feedbackToggleBtn"
        aria-label="Открыть форму обратной связи">
</button>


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
  </div>
    </div>
  </div>
</nav>
</header>
<script src="script.js"></script>
</body>
</html>