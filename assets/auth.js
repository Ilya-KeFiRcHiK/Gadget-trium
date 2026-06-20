// Единый обработчик авторизации и регистрации для всех страниц
(function() {
    'use strict';

    function switchToRegister() {
        var lm = document.getElementById('loginModal');
        var rm = document.getElementById('registerModal');
        if (lm) lm.close();
        if (rm) rm.showModal();
    }
    function switchToLogin() {
        var rm = document.getElementById('registerModal');
        var lm = document.getElementById('loginModal');
        if (rm) rm.close();
        if (lm) lm.showModal();
    }
    window.switchToRegister = switchToRegister;
    window.switchToLogin    = switchToLogin;

    document.addEventListener('DOMContentLoaded', function() {

        // Форма входа
        var loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var btn = document.getElementById('loginBtn');
                var err = document.getElementById('loginError');
                
                // Проверка чекбоксов согласия
                var pdConsent = this.querySelector('input[name="pd_consent"]');
                var privacyConsent = this.querySelector('input[name="privacy_consent"]');
                
                if (err) err.textContent = '';
                
                if (!pdConsent || !pdConsent.checked) {
                    if (err) err.textContent = 'Необходимо согласиться на обработку персональных данных';
                    if (pdConsent) pdConsent.closest('.consent-checkbox')?.classList.add('error');
                    return;
                }
                
                if (!privacyConsent || !privacyConsent.checked) {
                    if (err) err.textContent = 'Необходимо согласиться с политикой конфиденциальности';
                    if (privacyConsent) privacyConsent.closest('.consent-checkbox')?.classList.add('error');
                    return;
                }
                
                // Убрать классы ошибок если они были
                if (pdConsent) pdConsent.closest('.consent-checkbox')?.classList.remove('error');
                if (privacyConsent) privacyConsent.closest('.consent-checkbox')?.classList.remove('error');
                
                if (btn) { btn.disabled = true; btn.textContent = 'Вход...'; }
                if (err) err.textContent = '';

                var data = new FormData(this);
                data.append('action', 'login');

                fetch('auth_handler.php', { method: 'POST', body: data })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        if (res.success) {
                            location.reload();
                        } else {
                            if (err) err.textContent = res.message || 'Ошибка входа';
                            if (btn) { btn.disabled = false; btn.textContent = 'Войти'; }
                        }
                    })
                    .catch(function() {
                        if (err) err.textContent = 'Ошибка соединения';
                        if (btn) { btn.disabled = false; btn.textContent = 'Войти'; }
                    });
            });
        }

        // Форма регистрации
        var registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var btn = document.getElementById('registerBtn');
                var err = document.getElementById('registerError');
                
                // Проверка чекбоксов согласия
                var pdConsent = this.querySelector('input[name="pd_consent"]');
                var privacyConsent = this.querySelector('input[name="privacy_consent"]');
                
                if (err) err.textContent = '';
                
                if (!pdConsent || !pdConsent.checked) {
                    if (err) err.textContent = 'Необходимо согласиться на обработку персональных данных';
                    if (pdConsent) pdConsent.closest('.consent-checkbox')?.classList.add('error');
                    return;
                }
                
                if (!privacyConsent || !privacyConsent.checked) {
                    if (err) err.textContent = 'Необходимо согласиться с политикой конфиденциальности';
                    if (privacyConsent) privacyConsent.closest('.consent-checkbox')?.classList.add('error');
                    return;
                }
                
                // Убрать классы ошибок если они были
                if (pdConsent) pdConsent.closest('.consent-checkbox')?.classList.remove('error');
                if (privacyConsent) privacyConsent.closest('.consent-checkbox')?.classList.remove('error');
                
                if (btn) { btn.disabled = true; btn.textContent = 'Регистрация...'; }

                var data = new FormData(this);
                data.append('action', 'register');

                fetch('auth_handler.php', { method: 'POST', body: data })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        if (res.success) {
                            location.reload();
                        } else {
                            if (err) err.textContent = res.message || 'Ошибка регистрации';
                            if (btn) { btn.disabled = false; btn.textContent = 'Зарегистрироваться'; }
                        }
                    })
                    .catch(function() {
                        if (err) err.textContent = 'Ошибка соединения';
                        if (btn) { btn.disabled = false; btn.textContent = 'Зарегистрироваться'; }
                    });
            });
        }

        // Кнопка выхода (если есть)
        var logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function() {
                fetch('auth_handler.php', { method: 'POST', body: new URLSearchParams({ action: 'logout' }) })
                    .then(function() { window.location.href = 'index.php'; });
            });
        }

        // Стили для auth-dialog если не подключены через style.css
        if (!document.querySelector('.auth-dialog')) return;
        var style = document.createElement('style');
        style.textContent = [
            '.auth-dialog{border:none;border-radius:24px;padding:0;width:420px;max-width:95vw;',
            'box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;position:fixed;',
            'top:50%;left:50%;transform:translate(-50%,-50%);margin:0;}',
            '.auth-dialog::backdrop{background:rgba(0,0,0,.5);backdrop-filter:blur(4px);}',
            '.auth-dialog__inner{padding:40px 36px 36px;background:#fff;position:relative;text-align:center;}',
            '.auth-dialog__close{position:absolute;top:16px;right:16px;background:#f1f3f5;border:none;',
            'border-radius:50%;width:32px;height:32px;font-size:14px;cursor:pointer;color:#555;',
            'line-height:32px;transition:background .2s,color .2s;}',
            '.auth-dialog__close:hover{background:#dc3545;color:white;}',
            '.auth-dialog__logo{font-size:40px;margin-bottom:12px;}',
            '.auth-dialog__title{font-size:22px;font-weight:700;color:#1a1a1a;margin-bottom:6px;text-transform:none;}',
            '.auth-dialog__sub{font-size:14px;color:#888;margin-bottom:20px;}',
            '.auth-dialog__sub a{color:#dc3545;text-decoration:none;font-weight:600;}',
            '.auth-dialog__form{display:flex;flex-direction:column;gap:14px;text-align:left;}',
            '.auth-dialog__field{display:flex;flex-direction:column;gap:5px;}',
            '.auth-dialog__field label{font-size:13px;font-weight:600;color:#444;}',
            '.auth-dialog__field input{width:100%;padding:11px 14px;border:2px solid #e9ecef;',
            'border-radius:12px;font-size:15px;outline:none;transition:border-color .2s;box-sizing:border-box;}',
            '.auth-dialog__field input:focus{border-color:#dc3545;box-shadow:0 0 0 4px rgba(220,53,69,.1);}',
            '.auth-dialog__error{font-size:13px;color:#dc3545;min-height:18px;}',
            '.auth-dialog__submit{width:100%;padding:13px;background:linear-gradient(135deg,#dc3545,#c82333);',
            'color:white;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;}',
            '.auth-dialog__submit:hover{opacity:.9;}',
            '.auth-dialog__submit:disabled{opacity:.6;cursor:not-allowed;}'
        ].join('');
        // Добавляем только если стилей ещё нет
        if (!document.querySelector('style[data-auth]')) {
            style.setAttribute('data-auth', '1');
            document.head.appendChild(style);
        }
    });
})();
