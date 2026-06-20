// Локальная корзина в localStorage - упрощенная версия
const CART_KEY = 'gadget_cart';

// Получить корзину
function getCart() {
    try {
        const cartJson = localStorage.getItem(CART_KEY);
        return cartJson ? JSON.parse(cartJson) : {};
    } catch (error) {
        console.error('Ошибка чтения корзины:', error);
        return {};
    }
}

// Сохранить корзину
function saveCart(cart) {
    try {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
    } catch (error) {
        console.error('Ошибка сохранения корзины:', error);
    }
}

// Обновить счетчик корзины
function updateCartCount() {
    try {
        const cart = getCart();
        const count = Object.values(cart).reduce((sum, item) => sum + (item.qty || 0), 0);
        
        // Обновляем все бейджи корзины на странице
        document.querySelectorAll('.cart-badge, #cartBadge').forEach(badge => {
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'inline-flex';
            } else {
                badge.style.display = 'none';
            }
        });
        
        return count;
    } catch (error) {
        console.error('Ошибка обновления счетчика:', error);
        return 0;
    }
}

// Добавить товар в корзину
function addToCartLocal(id, name, price, image = '') {
    console.log('Добавление товара:', {id, name, price, image});
    
    try {
        const saleId = id <= 0 ? id : -Math.abs(id);
        const cart = getCart();
        
        if (cart[saleId]) {
            cart[saleId].qty += 1;
        } else {
            cart[saleId] = {
                product_id: saleId,
                product_name: name,
                price: price,
                image: image,
                qty: 1,
                is_sale: saleId < 0
            };
        }
        
        saveCart(cart);
        const count = updateCartCount();
        
        // Показать уведомление
        showNotification('✓ ' + name + ' добавлен в корзину', 'success');
        
        return { success: true, count: count };
    } catch (error) {
        console.error('Ошибка добавления в корзину:', error);
        showNotification('Ошибка добавления товара', 'error');
        return { success: false, error: error.message };
    }
}

// Показать уведомление
function showNotification(message, type = 'success') {
    try {
        // Создаем уведомление
        const notification = document.createElement('div');
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: ${type === 'success' ? '#1a1a1a' : '#dc3545'};
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        `;
        
        // Добавляем стили для анимации
        if (!document.getElementById('notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateX(-50%) translateY(20px); }
                    to { opacity: 1; transform: translateX(-50%) translateY(0); }
                }
                @keyframes fadeOut {
                    from { opacity: 1; transform: translateX(-50%) translateY(0); }
                    to { opacity: 0; transform: translateX(-50%) translateY(20px); }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(notification);
        
        // Удаляем через 2.5 секунды
        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 2500);
    } catch (error) {
        console.error('Ошибка показа уведомления:', error);
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

// Экспортируем функции
window.addToCartLocal = addToCartLocal;
window.updateCartCount = updateCartCount;
window.showNotification = showNotification;