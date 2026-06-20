<?php
require_once('connect.php');
session_start();

// Проверка авторизации
$is_authenticated = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Обработка входа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Неверный логин или пароль']);
    }
    exit;
}

// Обработка выхода
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// API endpoints
if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $api_action = $_GET['api'];
    
    // Получение всех товаров
    if ($api_action === 'get_products') {
        $sql = "SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC";
        $result = $conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        echo json_encode($products);
        exit;
    }
    
    // Получение товара по ID с характеристиками
    if ($api_action === 'get_product' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        
        // Получаем характеристики товара
        $sql_char = "SELECT * FROM characteristic WHERE product_id = ?";
        $stmt_char = $conn->prepare($sql_char);
        $stmt_char->bind_param("i", $id);
        $stmt_char->execute();
        $characteristics = $stmt_char->get_result()->fetch_all(MYSQLI_ASSOC);
        
        echo json_encode(['product' => $product, 'characteristics' => $characteristics]);
        exit;
    }
    
    // Добавление/обновление товара с характеристиками
    if ($api_action === 'save_product') {
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? 0;
        $product_name = $data['product_name'] ?? '';
        $category_id = $data['category_id'] ?? 0;
        $price = $data['price'] ?? 0;
        $description = $data['description'] ?? '';
        $images = $data['images'] ?? '';
        $characteristics = $data['characteristics'] ?? [];
        
        $conn->begin_transaction();
        
        try {
            if ($product_id > 0) {
                $sql = "UPDATE products SET product_name=?, category_id=?, price=?, description=?, images=? WHERE product_id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("siissi", $product_name, $category_id, $price, $description, $images, $product_id);
                $stmt->execute();
            } else {
                $sql = "INSERT INTO products (product_name, category_id, price, description, images) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("siiss", $product_name, $category_id, $price, $description, $images);
                $stmt->execute();
                $product_id = $conn->insert_id;
            }
            
            // Обновляем характеристики - сначала удаляем старые
            $del_stmt = $conn->prepare("DELETE FROM characteristic WHERE product_id = ?");
            $del_stmt->bind_param("i", $product_id);
            $del_stmt->execute();
            
            // Добавляем новые характеристики
            if (!empty($characteristics)) {
                $insert_char = $conn->prepare("INSERT INTO characteristic (product_id, characteristic) VALUES (?, ?)");
                foreach ($characteristics as $char) {
                    if (!empty($char)) {
                        $insert_char->bind_param("is", $product_id, $char);
                        $insert_char->execute();
                    }
                }
                $insert_char->close();
            }
            
            $conn->commit();
            echo json_encode(['success' => true, 'id' => $product_id]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
    
    // Удаление товара
    if ($api_action === 'delete_product' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        
        $conn->begin_transaction();
        try {
            $conn->query("DELETE FROM characteristic WHERE product_id = $id");
            $conn->query("DELETE FROM product_review WHERE product_id = $id");
            $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $conn->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
    
    // Получение всех категорий
    if ($api_action === 'get_categories') {
        $sql = "SELECT c.*, COUNT(p.product_id) as product_count 
                FROM categories c 
                LEFT JOIN products p ON c.category_id = p.category_id 
                GROUP BY c.category_id 
                ORDER BY c.category_id DESC";
        $result = $conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        echo json_encode($categories);
        exit;
    }
    
    // Получение категории по ID
    if ($api_action === 'get_category' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_assoc());
        exit;
    }
    
    // Добавление/обновление категории
    if ($api_action === 'save_category') {
        $data = json_decode(file_get_contents('php://input'), true);
        $category_id = $data['category_id'] ?? 0;
        $category_name = $data['category_name'] ?? '';
        $category_image = $data['category_image'] ?? '';
        
        if ($category_id > 0) {
            $sql = "UPDATE categories SET category_name=?, category_image=? WHERE category_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $category_name, $category_image, $category_id);
        } else {
            $sql = "INSERT INTO categories (category_name, category_image) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $category_name, $category_image);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $category_id > 0 ? $category_id : $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
        exit;
    }
    
    // Удаление категории
    if ($api_action === 'delete_category' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $check = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE category_id = $id");
        $row = $check->fetch_assoc();
        
        if ($row['cnt'] > 0) {
            echo json_encode(['success' => false, 'error' => 'В категории есть товары. Сначала удалите товары из этой категории.']);
        } else {
            $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
            $stmt->bind_param("i", $id);
            echo json_encode(['success' => $stmt->execute()]);
        }
        exit;
    }
    
    // Получение отзывов
    if ($api_action === 'get_reviews') {
        $sql = "SELECT r.*, p.product_name 
                FROM product_review r 
                LEFT JOIN products p ON r.product_id = p.product_id 
                ORDER BY r.review_id DESC";
        $result = $conn->query($sql);
        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        echo json_encode($reviews);
        exit;
    }
    
    // Удаление отзыва
    if ($api_action === 'delete_review' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("DELETE FROM product_review WHERE review_id = ?");
        $stmt->bind_param("i", $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }
    
    // Получение статистики
    if ($api_action === 'get_stats') {
        $stats = [];
        $result = $conn->query("SELECT COUNT(*) as cnt FROM products");
        $stats['products'] = $result->fetch_assoc()['cnt'];
        $result = $conn->query("SELECT COUNT(*) as cnt FROM categories");
        $stats['categories'] = $result->fetch_assoc()['cnt'];
        $result = $conn->query("SELECT COUNT(*) as cnt FROM product_review");
        $stats['reviews'] = $result->fetch_assoc()['cnt'];
        $result = $conn->query("SELECT COUNT(*) as cnt FROM characteristic");
        $stats['characteristics'] = $result->fetch_assoc()['cnt'];
        echo json_encode($stats);
        exit;
    }
    
    echo json_encode(['error' => 'Invalid API action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ГаджетТриум | Административная панель</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
    <!-- Login Page -->
    <div id="loginPage" class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-store"></i>
                </div>
                <h1>ГаджетТриум</h1>
                <p>Вход в административную панель</p>
            </div>
            <form id="loginForm" class="login-form">
                <div id="loginError" class="error-message">
                    <i class="fas fa-exclamation-circle"></i> Неверный логин или пароль
                </div>
                <div class="form-group">
                    <label>Логин</label>
                    <input type="text" id="loginUsername" placeholder="admin" required>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" id="loginPassword" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-btn">Войти в систему</button>
            </form>
        </div>
    </div>

    <!-- Main Admin Panel -->
    <div id="adminPanel" style="display: none;">
        <div class="app">
            <div class="sidebar">
                <div class="logo">
                    <h2>Административная панель</h2>
                </div>
                <div class="nav-menu">
                    <div class="nav-item active" data-tab="dashboard">
                        <i class="fas fa-chart-line"></i>
                        <span>Дашборд</span>
                    </div>
                    <div class="nav-item" data-tab="products">
                        <i class="fas fa-box"></i>
                        <span>Товары</span>
                    </div>
                    <div class="nav-item" data-tab="categories">
                        <i class="fas fa-tags"></i>
                        <span>Категории</span>
                    </div>
                    <div class="nav-item" data-tab="reviews">
                        <i class="fas fa-star"></i>
                        <span>Отзывы</span>
                    </div>
                </div>
            </div>

            <div class="main-content">
                <div class="header">
                    <div class="navbar-logo-container">
                        <img src="assets/images/behoof_logo.png" alt="">
                        <h1>ГаджетТриум</h1>
                    </div>
                    <div class="admin-info">
                        <span id="adminName">Администратор</span>
                        <div class="admin-avatar" id="adminAvatar">A</div>
                        <button class="logout-btn" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i> Выйти
                        </button>
                    </div>
                </div>

                <!-- Dashboard Tab -->
                <div id="dashboard-tab" class="tab-content">
                    <div class="welcome-banner">
                        <h2>Добро пожаловать, <span id="welcomeAdminName">Администратор</span>!</h2>
                        <p>Вот сводка по вашему магазину. Управляйте товарами, категориями, характеристиками и отзывами.</p>
                    </div>
                    <div class="quick-actions">
                        <div class="quick-action-card" onclick="switchTab('products')">
                            <i class="fas fa-plus-circle"></i>
                            <h3>Добавить товар</h3>
                            <p>Создание нового товара с характеристиками</p>
                        </div>
                        <div class="quick-action-card" onclick="switchTab('categories')">
                            <i class="fas fa-folder-plus"></i>
                            <h3>Управление категориями</h3>
                            <p>Структурируйте товары</p>
                        </div>
                        <div class="quick-action-card" onclick="switchTab('reviews')">
                            <i class="fas fa-comment-dots"></i>
                            <h3>Модерация отзывов</h3>
                            <p>Проверка новых отзывов</p>
                        </div>
                    </div>
                    <div class="stats-grid" id="stats-grid"></div>
                </div>

                <!-- Products Tab -->
                <div id="products-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Управление товарами</h2>
                            <button class="btn btn-primary" onclick="openProductModal()">
                                <i class="fas fa-plus"></i> Добавить товар
                            </button>
                        </div>
                        <div style="overflow-x: auto;">
                            <table id="products-table">
                                <thead>
                                    <tr><th>ID</th><th>Изображение</th><th>Название</th><th>Цена</th><th>Категория</th><th>Действия</th></tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Categories Tab -->
                <div id="categories-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Управление категориями</h2>
                            <button class="btn btn-primary" onclick="openCategoryModal()">
                                <i class="fas fa-plus"></i> Добавить категорию
                            </button>
                        </div>
                        <div style="overflow-x: auto;">
                            <table id="categories-table">
                                <thead>
                                    <tr><th>ID</th><th>Название</th><th>Изображение</th><th>Товаров</th><th>Действия</th></tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div id="reviews-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Управление отзывами</h2>
                        </div>
                        <div style="overflow-x: auto;">
                            <table id="reviews-table">
                                <thead>
                                    <tr><th>ID</th><th>Товар</th><th>Отзыв</th><th>Действия</th></tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Modal with Characteristics -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <h3 id="modal-title">Добавить товар</h3>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="form-group">
                    <label>Название товара *</label>
                    <input type="text" id="productName" required>
                </div>
                <div class="form-group">
                    <label>Цена (₽) *</label>
                    <input type="number" id="productPrice" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Категория *</label>
                    <select id="productCategory" required></select>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea id="productDescription" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>URL изображения</label>
                    <input type="text" id="productImage" placeholder="https://...">
                </div>
                
                <!-- Характеристики товара -->
                <div class="characteristics-section">
                    <div class="characteristics-header">
                        <h4><i class="fas fa-microchip"></i> Характеристики товара</h4>
                        <button type="button" class="btn btn-secondary" onclick="addCharacteristicField()" style="padding: 6px 12px; font-size: 12px;">
                            <i class="fas fa-plus"></i> Добавить характеристику
                        </button>
                    </div>
                    <div id="characteristics-list" class="characteristics-list">
                        <div class="characteristic-item">
                            <input type="text" placeholder="Например: Процессор: Apple M4, 8 ядер" class="characteristic-input">
                            <button type="button" class="remove-char-btn" onclick="removeCharacteristicField(this)"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <small class="text-muted" style="display: block; margin-top: 12px; color: #64748b;">
                        <i class="fas fa-info-circle"></i> Формат: "Название: значение" (например: "Экран: 6.7\" AMOLED")
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeProductModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <h3 id="categoryModalTitle">Добавить категорию</h3>
            <form id="categoryForm">
                <input type="hidden" id="categoryId">
                <div class="form-group">
                    <label>Название категории *</label>
                    <input type="text" id="categoryName" required>
                </div>
                <div class="form-group">
                    <label>URL изображения</label>
                    <input type="text" id="categoryImage" placeholder="https://...">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeCategoryModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let characteristicsData = [];

        // Authentication
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;

            try {
                const response = await fetch('<?= $_SERVER['PHP_SELF'] ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=login&username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
                });
                const data = await response.json();
                
                if (data.success) {
                    sessionStorage.setItem('adminLoggedIn', 'true');
                    sessionStorage.setItem('adminUsername', username);
                    showAdminPanel();
                } else {
                    const errorDiv = document.getElementById('loginError');
                    errorDiv.classList.add('show');
                    setTimeout(() => {
                        errorDiv.classList.remove('show');
                    }, 3000);
                }
            } catch (error) {
                console.error('Login error:', error);
            }
        });

        function showAdminPanel() {
            document.getElementById('loginPage').style.display = 'none';
            document.getElementById('adminPanel').style.display = 'block';
            
            const username = sessionStorage.getItem('adminUsername') || 'Администратор';
            document.getElementById('adminName').textContent = username;
            document.getElementById('welcomeAdminName').textContent = username;
            document.getElementById('adminAvatar').textContent = username.charAt(0).toUpperCase();
            
            loadAllData();
        }

        function logout() {
            window.location.href = '<?= $_SERVER['PHP_SELF'] ?>?logout=1';
        }

        async function apiCall(endpoint, options = {}) {
            try {
                const response = await fetch(endpoint, options);
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                return { error: error.message };
            }
        }

        async function loadAllData() {
            await Promise.all([
                loadStats(),
                loadProducts(),
                loadCategories(),
                loadReviews()
            ]);
        }

        async function loadStats() {
            const stats = await apiCall('<?= $_SERVER['PHP_SELF'] ?>?api=get_stats');
            const statsGrid = document.getElementById('stats-grid');
            if (statsGrid && !stats.error) {
                statsGrid.innerHTML = `
                    <div class="stat-card"><div class="stat-header"><i class="fas fa-box"></i></div><div class="stat-value">${stats.products || 0}</div><div class="stat-label">Товаров</div></div>
                    <div class="stat-card"><div class="stat-header"><i class="fas fa-tags"></i></div><div class="stat-value">${stats.categories || 0}</div><div class="stat-label">Категорий</div></div>
                    <div class="stat-card"><div class="stat-header"><i class="fas fa-microchip"></i></div><div class="stat-value">${stats.characteristics || 0}</div><div class="stat-label">Характеристик</div></div>
                    <div class="stat-card"><div class="stat-header"><i class="fas fa-comment"></i></div><div class="stat-value">${stats.reviews || 0}</div><div class="stat-label">Отзывов</div></div>
                `;
            }
        }

        async function loadProducts() {
            const products = await apiCall('<?= $_SERVER['PHP_SELF'] ?>?api=get_products');
            const tbody = document.querySelector('#products-table tbody');
            if (tbody && !products.error) {
                tbody.innerHTML = products.map(product => `
                    <tr>
                        <td>${product.product_id}</td>
                        <td><img src="${product.images || 'https://via.placeholder.com/50'}" class="product-image-preview" onerror="this.src='https://via.placeholder.com/50'"></td>
                        <td><strong>${escapeHtml(product.product_name)}</strong></td>
                        <td>${Number(product.price).toLocaleString()} ₽</td>
                        <td>${escapeHtml(product.category_name || 'Без категории')}</td>
                        <td class="action-buttons">
                            <button class="icon-btn" onclick="editProduct(${product.product_id})"><i class="fas fa-edit" style="color:#3b82f6;"></i></button>
                            <button class="icon-btn" onclick="deleteProduct(${product.product_id})"><i class="fas fa-trash" style="color:#ef4444;"></i></button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadCategories() {
            const categories = await apiCall('<?= $_SERVER['PHP_SELF'] ?>?api=get_categories');
            const tbody = document.querySelector('#categories-table tbody');
            if (tbody && !categories.error) {
                tbody.innerHTML = categories.map(category => `
                    <tr>
                        <td>${category.category_id}</td>
                        <td><strong>${escapeHtml(category.category_name)}</strong></td>
                        <td><img src="${category.category_image || 'https://via.placeholder.com/50'}" style="width:50px;height:50px;object-fit:cover;border-radius:8px;" onerror="this.src='https://via.placeholder.com/50'"></td>
                        <td>${category.product_count || 0}</td>
                        <td class="action-buttons">
                            <button class="icon-btn" onclick="editCategory(${category.category_id})"><i class="fas fa-edit" style="color:#3b82f6;"></i></button>
                            <button class="icon-btn" onclick="deleteCategory(${category.category_id})"><i class="fas fa-trash" style="color:#ef4444;"></i></button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadReviews() {
            const reviews = await apiCall('<?= $_SERVER['PHP_SELF'] ?>?api=get_reviews');
            const tbody = document.querySelector('#reviews-table tbody');
            if (tbody && !reviews.error) {
                tbody.innerHTML = reviews.map(review => `
                    <tr>
                        <td>${review.review_id}</td>
                        <td>${escapeHtml(review.product_name || 'Неизвестный товар')}</td>
                        <td style="max-width: 400px;">${escapeHtml(review.review)}</td>
                        <td class="action-buttons">
                            <button class="icon-btn" onclick="deleteReview(${review.review_id})"><i class="fas fa-trash" style="color:#ef4444;"></i></button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function loadCategorySelect() {
            const categories = await apiCall('<?= $_SERVER['PHP_SELF'] ?>?api=get_categories');
            const select = document.getElementById('productCategory');
            if (select && !categories.error) {
                select.innerHTML = '<option value="">Выберите категорию</option>' + 
                    categories.map(cat => `<option value="${cat.category_id}">${escapeHtml(cat.category_name)}</option>`).join('');
            }
        }

        // Характеристики
        function addCharacteristicField(value = '') {
            const container = document.getElementById('characteristics-list');
            const div = document.createElement('div');
            div.className = 'characteristic-item';
            div.innerHTML = `
                <input type="text" placeholder="Например: Процессор: Apple M4, 8 ядер" class="characteristic-input" value="${escapeHtml(value)}">
                <button type="button" class="remove-char-btn" onclick="removeCharacteristicField(this)"><i class="fas fa-times"></i></button>
            `;
            container.appendChild(div);
        }

        function removeCharacteristicField(button) {
            const container = document.getElementById('characteristics-list');
            if (container.children.length > 1) {
                button.closest('.characteristic-item').remove();
            } else {
                alert('Должна быть хотя бы одна характеристика');
            }
        }

        function getCharacteristicsFromForm() {
            const inputs = document.querySelectorAll('#characteristics-list .characteristic-input');
            const characteristics = [];
            inputs.forEach(input => {
                const value = input.value.trim();
                if (value) {
                    characteristics.push(value);
                }
            });
            return characteristics;
        }

        function setCharacteristicsToForm(characteristics) {
            const container = document.getElementById('characteristics-list');
            container.innerHTML = '';
            if (characteristics && characteristics.length > 0) {
                characteristics.forEach(char => {
                    addCharacteristicField(char);
                });
            } else {
                addCharacteristicField('');
            }
        }

        // Product CRUD
        window.openProductModal = async function(productId = null) {
            await loadCategorySelect();
            const modal = document.getElementById('productModal');
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('modal-title').innerText = 'Добавить товар';
            
            // Сбрасываем характеристики
            setCharacteristicsToForm([]);
            
            if (productId) {
                const data = await apiCall(`<?= $_SERVER['PHP_SELF'] ?>?api=get_product&id=${productId}`);
                if (data && !data.error && data.product) {
                    const product = data.product;
                    document.getElementById('productId').value = product.product_id;
                    document.getElementById('productName').value = product.product_name;
                    document.getElementById('productPrice').value = product.price;
                    document.getElementById('productCategory').value = product.category_id;
                    document.getElementById('productDescription').value = product.description || '';
                    document.getElementById('productImage').value = product.images || '';
                    document.getElementById('modal-title').innerText = 'Редактировать товар';
                    
                    // Загружаем характеристики
                    if (data.characteristics && data.characteristics.length > 0) {
                        const chars = data.characteristics.map(c => c.characteristic);
                        setCharacteristicsToForm(chars);
                    }
                }
            }
            modal.classList.add('active');
        };

        window.closeProductModal = function() {
            document.getElementById('productModal').classList.remove('active');
        };

        document.getElementById('productForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const characteristics = getCharacteristicsFromForm();
            
            const productData = {
                product_id: parseInt(document.getElementById('productId').value) || 0,
                product_name: document.getElementById('productName').value,
                category_id: parseInt(document.getElementById('productCategory').value),
                price: parseFloat(document.getElementById('productPrice').value),
                description: document.getElementById('productDescription').value,
                images: document.getElementById('productImage').value,
                characteristics: characteristics
            };
            
            if (!productData.product_name || !productData.category_id || !productData.price) {
                alert('Пожалуйста, заполните все обязательные поля');
                return;
            }
            
            const response = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=save_product', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(productData)
            });
            const result = await response.json();
            
            if (result.success) {
                await loadProducts();
                await loadStats();
                closeProductModal();
                alert('Товар успешно сохранен!');
            } else {
                alert('Ошибка: ' + result.error);
            }
        });

        window.editProduct = function(id) { openProductModal(id); };
        
        window.deleteProduct = async function(id) {
            if (confirm('Удалить товар? Все характеристики и отзывы также будут удалены.')) {
                const response = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_product&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    await loadProducts();
                    await loadStats();
                    alert('Товар удален');
                } else {
                    alert('Ошибка: ' + result.error);
                }
            }
        };

        // Category CRUD
        window.openCategoryModal = async function(categoryId = null) {
            const modal = document.getElementById('categoryModal');
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryId').value = '';
            document.getElementById('categoryModalTitle').innerText = 'Добавить категорию';
            
            if (categoryId) {
                const category = await apiCall(`<?= $_SERVER['PHP_SELF'] ?>?api=get_category&id=${categoryId}`);
                if (category && !category.error) {
                    document.getElementById('categoryId').value = category.category_id;
                    document.getElementById('categoryName').value = category.category_name;
                    document.getElementById('categoryImage').value = category.category_image || '';
                    document.getElementById('categoryModalTitle').innerText = 'Редактировать категорию';
                }
            }
            modal.classList.add('active');
        };

        window.closeCategoryModal = function() {
            document.getElementById('categoryModal').classList.remove('active');
        };

        document.getElementById('categoryForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const categoryData = {
                category_id: parseInt(document.getElementById('categoryId').value) || 0,
                category_name: document.getElementById('categoryName').value,
                category_image: document.getElementById('categoryImage').value
            };
            
            const response = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=save_category', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(categoryData)
            });
            const result = await response.json();
            
            if (result.success) {
                await loadCategories();
                await loadStats();
                closeCategoryModal();
                alert('Категория успешно сохранена!');
            } else {
                alert('Ошибка: ' + result.error);
            }
        });

        window.editCategory = function(id) { openCategoryModal(id); };
        
        window.deleteCategory = async function(id) {
            if (confirm('Удалить категорию?')) {
                const response = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_category&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    await loadCategories();
                    await loadStats();
                    alert('Категория удалена');
                } else {
                    alert('Ошибка: ' + result.error);
                }
            }
        };

        window.deleteReview = async function(id) {
            if (confirm('Удалить отзыв?')) {
                const response = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_review&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    await loadReviews();
                    await loadStats();
                    alert('Отзыв удален');
                } else {
                    alert('Ошибка: ' + result.error);
                }
            }
        };

        // Navigation
        window.switchTab = function(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
            document.getElementById(`${tabId}-tab`).style.display = 'block';
            
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            document.querySelector(`[data-tab="${tabId}"]`).classList.add('active');
            
            if (tabId === 'dashboard') {
                loadStats();
            } else if (tabId === 'products') {
                loadProducts();
            } else if (tabId === 'categories') {
                loadCategories();
            } else if (tabId === 'reviews') {
                loadReviews();
            }
        };

        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', () => switchTab(item.dataset.tab));
        });

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        window.onclick = function(event) {
            const productModal = document.getElementById('productModal');
            const categoryModal = document.getElementById('categoryModal');
            if (event.target === productModal) closeProductModal();
            if (event.target === categoryModal) closeCategoryModal();
        };

        if (sessionStorage.getItem('adminLoggedIn') === 'true') {
            showAdminPanel();
        }
    </script>
</body>
</html>