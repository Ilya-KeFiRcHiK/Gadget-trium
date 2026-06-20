// Живой поиск в реальном времени — подключается на всех страницах
(function () {
    'use strict';

    // Определяем базовый путь к корню сайта
    var base = (function () {
        var scripts = document.querySelectorAll('script[src*="search-live.js"]');
        if (scripts.length) {
            var src = scripts[scripts.length - 1].src;
            return src.replace(/assets\/search-live\.js.*$/, '');
        }
        return '/';
    })();

    // Инжектируем стили
    var css = `
        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 0;
        }
        .search-wrap input[type="search"],
        .search-wrap input[type="text"] {
            width: 100%;
            box-sizing: border-box;
        }
        .search-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            min-width: 320px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,.18);
            z-index: 99999;
            overflow: hidden;
            display: none;
            border: 1px solid #e9ecef;
        }
        .search-dropdown.show { display: block; }

        .search-drop-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            text-decoration: none;
            color: #1a1a1a;
            transition: background .12s;
            border-bottom: 1px solid #f1f3f5;
        }
        .search-drop-item:last-of-type { border-bottom: none; }
        .search-drop-item:hover { background: #f8f9fa; }

        .search-drop-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
            padding: 4px;
            flex-shrink: 0;
            border: 1px solid #f1f3f5;
        }
        .search-drop-info {
            flex: 1;
            min-width: 0;
        }
        .search-drop-name {
            font-size: 13px;
            font-weight: 600;
            color: #1a1a1a;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }
        .search-drop-cat {
            font-size: 11px;
            color: #aaa;
            margin-top: 2px;
            display: block;
        }
        .search-drop-price {
            font-size: 14px;
            font-weight: 700;
            color: #dc3545;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .search-drop-all {
            display: block;
            text-align: center;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #dc3545;
            text-decoration: none;
            background: #fff8f8;
            border-top: 1px solid #f1f3f5;
            transition: background .12s;
        }
        .search-drop-all:hover { background: #fee2e2; color: #dc3545; }
        .search-drop-empty {
            padding: 18px 16px;
            text-align: center;
            color: #888;
            font-size: 13px;
        }
        .search-drop-loading {
            padding: 14px 16px;
            text-align: center;
            color: #aaa;
            font-size: 13px;
        }
    `;

    var styleEl = document.createElement('style');
    styleEl.textContent = css;
    document.head.appendChild(styleEl);

    function escHtml(s) {
        if (!s) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function fetchResults(q, drop) {
        drop.innerHTML = '<div class="search-drop-loading">Поиск...</div>';
        drop.classList.add('show');

        fetch(base + 'search_api.php?q=' + encodeURIComponent(q))
            .then(function (r) { return r.json(); })
            .then(function (items) {
                if (!items || !items.length) {
                    drop.innerHTML = '<div class="search-drop-empty">По запросу «' + escHtml(q) + '» ничего не найдено</div>';
                    return;
                }

                var html = items.map(function (p) {
                    var price = Number(p.price).toLocaleString('ru-RU') + ' ₽';
                    var img = p.images || (base + 'assets/images/Telephone.png');
                    return '<a href="' + base + 'product.php?id=' + p.product_id + '" class="search-drop-item">' +
                        '<img class="search-drop-img" src="' + escHtml(img) + '" ' +
                        'onerror="this.src=\'' + base + 'assets/images/Telephone.png\'" alt="">' +
                        '<span class="search-drop-info">' +
                        '<span class="search-drop-name">' + escHtml(p.product_name) + '</span>' +
                        '</span>' +
                        '<span class="search-drop-price">' + price + '</span>' +
                        '</a>';
                }).join('');

                html += '<a href="' + base + 'search.php?q=' + encodeURIComponent(q) + '" class="search-drop-all">' +
                    'Смотреть все результаты (' + items.length + '+) →</a>';

                drop.innerHTML = html;
            })
            .catch(function () {
                drop.innerHTML = '<div class="search-drop-empty">Ошибка поиска</div>';
            });
    }

    function initSearch() {
        document.querySelectorAll('form[action="search.php"], form[action*="search.php"]').forEach(function (form) {
            var input = form.querySelector('input[name="q"]');
            if (!input || input.dataset.searchLive) return;
            input.dataset.searchLive = '1';

            // Оборачиваем input в .search-wrap
            var wrap = document.createElement('div');
            wrap.className = 'search-wrap';
            input.parentNode.insertBefore(wrap, input);
            wrap.appendChild(input);

            // Создаём дропдаун
            var drop = document.createElement('div');
            drop.className = 'search-dropdown';
            wrap.appendChild(drop);

            var timer = null;
            var lastQ = '';

            input.addEventListener('input', function () {
                clearTimeout(timer);
                var q = this.value.trim();
                if (q === lastQ) return;
                lastQ = q;
                if (q.length < 2) {
                    drop.classList.remove('show');
                    drop.innerHTML = '';
                    return;
                }
                timer = setTimeout(function () { fetchResults(q, drop); }, 220);
            });

            input.addEventListener('focus', function () {
                var q = this.value.trim();
                if (q.length >= 2 && drop.innerHTML) {
                    drop.classList.add('show');
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    drop.classList.remove('show');
                    this.blur();
                }
                if (e.key === 'Enter') {
                    drop.classList.remove('show');
                }
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    drop.classList.remove('show');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSearch);
    } else {
        initSearch();
    }
})();
