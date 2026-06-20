<?php
if (!isset($categories) || empty($categories)) {
    if (isset($db)) {
        $stmt_f = $db->prepare("SELECT category_id, category_name FROM Categories ORDER BY category_id LIMIT 6");
        $stmt_f->execute();
        $categories = $stmt_f->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $categories = [];
    }
}
?>
<footer class="footer">
    <button class="scroll-to-top" id="scrollUp" aria-label="Прокрутить наверх">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/>
        </svg>
        <div class="scroll-progress"></div>
    </button>

    <div class="footer__container">
        <div class="footer__logo">
            <img src="assets/images/behoof_logo.png" alt="ГаджетТриум"> ГаджетТриум
        </div>

        <nav class="footer__links">
            <div class="footer__column">
                <h3 class="footer__title">Пользователю</h3>
                <ul class="footer__list">
                    <li><a href="sales.php" class="footer__link">Акции</a></li>
                    <li><a href="sales3.php" class="footer__link">Рассрочка 0%</a></li>
                    <li><a href="help.php" class="footer__link">Условия доставки</a></li>
                    <li><a href="help.php" class="footer__link">Гарантия и возврат</a></li>
                    <li><a href="help.php" class="footer__link">Способы оплаты</a></li>
                </ul>
            </div>

            <div class="footer__column">
                <h3 class="footer__title">Категории</h3>
                <ul class="footer__list">
                    <?php foreach ($categories as $cat): ?>
                        <li><a href="catalog.php?category=<?= (int)$cat['category_id'] ?>" class="footer__link">
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </a></li>
                    <?php endforeach; ?>
                    <li><a href="catalog.php" class="footer__link">Все товары →</a></li>
                </ul>
            </div>

            <div class="footer__column">
                <h3 class="footer__title">Компания</h3>
                <ul class="footer__list">
                    <li><a href="company.php" class="footer__link">О компании</a></li>
                    <li><a href="vacancy.php" class="footer__link">Вакансии</a></li>
                    <li><a href="obzor1.php" class="footer__link">Обзоры</a></li>
                    <li><a href="contacts.php" class="footer__link">Контакты</a></li>
                </ul>
            </div>

            <div class="footer__column">
                <h3 class="footer__title">Контакты</h3>
                <ul class="footer__list">
                    <li><a href="tel:+79632937333" class="footer__link">+7 963 293 73 33</a></li>
                    <li><a href="mailto:ilakabirov78@mail.ru" class="footer__link">ilakabirov78@mail.ru</a></li>
                </ul>

            </div>
        </nav>

        <div class="footer__copyright">
            <p class="footer-p">Copyright &copy; 2026 GadgetTrium, Inc. Все права защищены</p>
        </div>
    </div>
</footer>

<script>
(function() {
    var btn = document.getElementById('scrollUp');
    if (!btn) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 400) btn.classList.add('show');
        else btn.classList.remove('show');
    });
    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
</script>
