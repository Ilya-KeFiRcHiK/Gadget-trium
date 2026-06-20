
const CART_KEY = 'gadget_cart';

function getCart() {
    const cartJson = localStorage.getItem(CART_KEY);
    return cartJson ? JSON.parse(cartJson) : {};
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function updateCartCount() {
    const cart = getCart();
    const count = Object.values(cart).reduce((sum, item) => sum + item.qty, 0);
    
    document.querySelectorAll('.cart-badge, #cartBadge').forEach(badge => {
        if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'inline-flex';
        } else {
            badge.style.display = 'none';
        }
    });
    
    return count;
}

function addToCartLocal(id, name, price, image = '') {
    console.log('addToCartLocal вызвана с параметрами:', {id, name, price, image});
    
    const saleId = id <= 0 ? id : -Math.abs(id);
    console.log('saleId:', saleId);
    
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
    
    showNotification('✓ ' + name + ' добавлен в корзину', 'success');
    
    return { success: true, count: count };
}

function showNotification(message, type = 'success') {

    let notificationContainer = document.getElementById('notification-container');
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.id = 'notification-container';
        notificationContainer.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;';
        document.body.appendChild(notificationContainer);
    }
    
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        background: ${type === 'success' ? '#1a1a1a' : '#dc3545'};
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 10px;
        animation: slideIn 0.3s ease;
    `;
    
    notificationContainer.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 2500);
}

if (!document.getElementById('notification-styles')) {
    const style = document.createElement('style');
    style.id = 'notification-styles';
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}


document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    

    document.querySelectorAll('button[onclick*="addToCart"]').forEach(button => {
        const onclick = button.getAttribute('onclick');
        if (onclick && onclick.includes('addToCart')) {

            const match = onclick.match(/addToCart\(([^)]+)\)/);
            if (match) {
                const params = match[1];
                button.setAttribute('onclick', `addToCartLocal(${params})`);
                console.log('Заменен обработчик для кнопки:', button);
            }
        }
    });
});


window.addToCartLocal = addToCartLocal;
window.updateCartCount = updateCartCount;
window.showNotification = showNotification;