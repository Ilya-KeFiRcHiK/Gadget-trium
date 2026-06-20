<?php
require_once('connect.php');
session_start();

$is_authenticated = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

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

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $api_action = $_GET['api'];
    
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
    
    if ($api_action === 'get_product' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        
        $sql_char = "SELECT * FROM characteristic WHERE product_id = ?";
        $stmt_char = $conn->prepare($sql_char);
        $stmt_char->bind_param("i", $id);
        $stmt_char->execute();
        $characteristics = $stmt_char->get_result()->fetch_all(MYSQLI_ASSOC);
        
        echo json_encode(['product' => $product, 'characteristics' => $characteristics]);
        exit;
    }
    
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
            
            $del_stmt = $conn->prepare("DELETE FROM characteristic WHERE product_id = ?");
            $del_stmt->bind_param("i", $product_id);
            $del_stmt->execute();
            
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
    
    if ($api_action === 'get_category' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode($stmt->get_result()->fetch_assoc());
        exit;
    }
    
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
    
    if ($api_action === 'delete_review' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("DELETE FROM product_review WHERE review_id = ?");
        $stmt->bind_param("i", $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }
    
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
        $result = $conn->query("SELECT COUNT(*) as cnt FROM feedback_requests");
        $stats['feedback'] = $result->fetch_assoc()['cnt'];
        $result = $conn->query("SELECT COUNT(*) as cnt FROM feedback_requests WHERE status='new'");
        $stats['feedback_new'] = $result->fetch_assoc()['cnt'];
        echo json_encode($stats);
        exit;
    }
    
    if ($api_action === 'get_feedback') {
        $result = $conn->query("SELECT * FROM feedback_requests ORDER BY created_at DESC");
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        exit;
    }

    if ($api_action === 'update_feedback_status' && isset($_GET['id'])) {
        $id     = (int)$_GET['id'];
        $status = $_GET['status'] ?? 'new';
        $allowed = ['new', 'in_progress', 'done'];
        if (!in_array($status, $allowed)) { echo json_encode(['success' => false]); exit; }
        $stmt = $conn->prepare("UPDATE feedback_requests SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }

    if ($api_action === 'delete_feedback' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("DELETE FROM feedback_requests WHERE id=?");
        $stmt->bind_param('i', $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }

    if ($api_action === 'get_promos') {
        $result = $conn->query("SELECT * FROM promo_codes ORDER BY id DESC");
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        exit;
    }

    if ($api_action === 'save_promo') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id       = (int)($data['id'] ?? 0);
        $code     = trim($data['code'] ?? '');
        $discount = (int)($data['discount_pct'] ?? 0);
        $max_uses = (int)($data['max_uses'] ?? 100);
        $active   = (int)($data['is_active'] ?? 1);
        if (!$code || $discount < 1 || $discount > 100) {
            echo json_encode(['success'=>false,'error'=>'Некорректные данные']); exit;
        }
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE promo_codes SET code=?,discount_pct=?,max_uses=?,is_active=? WHERE id=?");
            $stmt->bind_param('siiii', $code, $discount, $max_uses, $active, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO promo_codes (code,discount_pct,max_uses,is_active) VALUES (?,?,?,?)");
            $stmt->bind_param('siii', $code, $discount, $max_uses, $active);
        }
        if ($stmt->execute()) {
            echo json_encode(['success'=>true, 'id'=> $id ?: $conn->insert_id]);
        } else {
            echo json_encode(['success'=>false,'error'=>$conn->error]);
        }
        exit;
    }

    if ($api_action === 'delete_promo' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("DELETE FROM promo_codes WHERE id=?");
        $stmt->bind_param('i', $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }

    if ($api_action === 'get_orders') {
        $sql = "SELECT o.*, COUNT(oi.id) as items_count
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                GROUP BY o.id
                ORDER BY o.created_at DESC";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        exit;
    }

    if ($api_action === 'get_order_items' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $result = $conn->query("SELECT * FROM order_items WHERE order_id=$id");
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        exit;
    }

    if ($api_action === 'update_order_status' && isset($_GET['id'])) {
        $id     = (int)$_GET['id'];
        $status = $_GET['status'] ?? 'new';
        $allowed = ['new','processing','shipped','delivered','cancelled'];
        if (!in_array($status, $allowed)) { echo json_encode(['success'=>false]); exit; }
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }

    if ($api_action === 'get_vacancy_requests') {
        $result = $conn->query("SELECT * FROM vacancy_requests ORDER BY created_at DESC");
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode($rows);
        exit;
    }

    if ($api_action === 'update_vacancy_status' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $status = $_GET['status'] ?? 'new';
        $allowed = ['new','viewed','invited','rejected'];
        if (!in_array($status, $allowed)) { echo json_encode(['success'=>false]); exit; }
        $stmt = $conn->prepare("UPDATE vacancy_requests SET status=? WHERE id=?");
        $stmt->bind_param('si', $status, $id);
        echo json_encode(['success' => $stmt->execute()]);
        exit;
    }

    if ($api_action === 'delete_vacancy_request' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("DELETE FROM vacancy_requests WHERE id=?");
        $stmt->bind_param('i', $id);
        echo json_encode(['success' => $stmt->execute()]);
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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Montserrat', sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1e293b;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 32px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #64748b;
            font-size: 14px;
        }

        .login-form .form-group {
            margin-bottom: 24px;
        }

        .login-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #334155;
        }

        .login-form input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .login-form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
        }

        .error-message.show {
            display: block;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .app {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 100;
        }

        .logo {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 24px;
        }

        .logo h2 {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .nav-menu {
            padding: 0 16px;
        }

        .nav-item {
            padding: 12px 16px;
            margin: 4px 0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-item.active {
            background: linear-gradient(135deg, #3498db, #2ecc71);
            color: white;
            box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        }

        .nav-item i {
            width: 24px;
            font-size: 20px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 24px 32px;
        }

        .header {
            background: white;
            border-radius: 20px;
            padding: 20px 28px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .navbar-logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-logo-container h1 {
            margin-left: 5px;
            margin-right: 5px;
            color: black;
            font-weight: 600;
            font-size: 24px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-avatar {
            min-width: 48px;
            min-height: 48px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .admin-avatar:hover {
            transform: scale(1.05);
        }

        .logout-btn {
            padding: 8px 16px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }

        .stat-header {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-header i {
            font-size: 32px;
            color: #3b82f6;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
        }

        .section-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .section-header h2 {
            font-size: 20px;
            font-weight: 600;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59,130,246,0.4);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #1e293b;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        th {
            font-weight: 600;
            color: #64748b;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        .product-image-preview {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .action-buttons {
            gap: 8px;
        }

        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
            transition: transform 0.2s;
        }

        .icon-btn:hover {
            transform: scale(1.1);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 32px;
            max-width: 800px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 28px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        .welcome-banner h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            font-size: 16px;
            opacity: 0.9;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .quick-action-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }

        .quick-action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-color: #3b82f6;
        }

        .quick-action-card i {
            font-size: 32px;
            color: #3b82f6;
            margin-bottom: 12px;
        }

        .quick-action-card h3 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .quick-action-card p {
            font-size: 12px;
            color: #64748b;
        }

        .characteristics-section {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
        }

        .characteristics-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .characteristics-header h4 {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }

        .characteristics-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .characteristic-item {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .characteristic-item input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }

        .remove-char-btn {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .remove-char-btn:hover {
            background: #ef4444;
            color: white;
        }

        .add-char-btn {
            margin-top: 12px;
            padding: 8px 16px;
            background: #e2e8f0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }

        .add-char-btn:hover {
            background: #cbd5e1;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        @media (max-width: 768px){
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px 15px;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-radius: 0;
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            
            .logo {
                padding: 25px 20px;
                text-align: center;
                border-bottom: 1px solid rgba(255,255,255,0.15);
            }
            
            .logo h2 {
                font-size: 1.5rem;
                font-weight: 700;
                background: linear-gradient(135deg, #60a5fa 0%, #34d399 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                margin-bottom: 5px;
            }
            
            .logo p {
                font-size: 13px;
                color: #94a3b8;
            }
            
            .nav-menu {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                padding: 20px 15px;
            }
            
            .nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 15px 10px;
                border-radius: 12px;
                background: rgba(255,255,255,0.05);
                color: #cbd5e1;
                text-align: center;
                transition: all 0.3s;
                min-height: 90px;
            }
            
            .nav-item:hover {
                background: rgba(255,255,255,0.1);
                color: white;
                transform: translateY(-2px);
            }
            
            .nav-item.active {
                background: linear-gradient(135deg, #3b82f6, #10b981);
                color: white;
                box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            }
            
            .nav-item i {
                font-size: 22px;
                margin-bottom: 8px;
            }
            
            .nav-item span {
                font-size: 12px;
                font-weight: 500;
                line-height: 1.3;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
                border-radius: 18px;
                background: white;
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                margin-bottom: 25px;
            }
            
            .navbar-logo-container {
                flex-direction: column;
                text-align: center;
                gap: 12px;
            }
            
            .navbar-logo-container img {
                max-width: 60px;
            }
            
            .navbar-logo-container h1 {
                font-size: 1.5rem;
                color: #1e293b;
                font-weight: 700;
            }
            
            .admin-info {
                flex-direction: column;
                gap: 15px;
                width: 100%;
            }
            
            .admin-avatar {
                width: 56px;
                height: 56px;
                font-size: 20px;
                margin: 0 auto;
            }
            
            .logout-btn {
                width: 100%;
                padding: 14px;
                font-size: 16px;
                font-weight: 600;
                background: linear-gradient(135deg, #ef4444, #dc2626);
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 30px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                margin-bottom: 25px;
            }
            
            .section-header h2 {
                font-size: 1.3rem;
                font-weight: 700;
                color: #1e293b;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 15px;
                font-weight: 600;
                border-radius: 12px;
                width: 100%;
                margin-bottom: 10px;
            }
            
            .table-container {
                overflow-x: auto;
                border-radius: 12px;
                border: 1px solid #e2e8f0;
                margin-top: 15px;
            }
            
            table {
                width: 100%;
                min-width: 600px;
            }
            
            .modal-content {
                width: 95%;
                max-width: 95%;
                padding: 25px 20px;
                border-radius: 20px;
                background: white;
                box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                max-height: 85vh;
                overflow-y: auto;
            }
            
            .app {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }
        }

        @media (max-width: 640px) {
            .login-container {
                padding: 15px 10px;
            }
            
            .login-card {
                padding: 25px 20px;
                border-radius: 20px;
            }
            
            .login-header h1 {
                font-size: 1.6rem;
            }
            
            .login-header p {
                font-size: 0.9rem;
            }
            
            .login-logo img {
                max-width: 70px;
            }
            
            .form-group input {
                font-size: 15px;
                padding: 12px 14px;
            }
            
            .login-btn {
                padding: 14px;
                font-size: 16px;
            }
            
            .nav-menu {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
                padding: 15px 10px;
            }
            
            .nav-item {
                padding: 12px 8px;
                min-height: 80px;
            }
            
            .nav-item i {
                font-size: 20px;
            }
            
            .nav-item span {
                font-size: 11px;
            }
            
            .main-content {
                padding: 15px 10px;
            }
            
            .header {
                padding: 15px;
                gap: 15px;
            }
            
            .navbar-logo-container img {
                max-width: 50px;
            }
            
            .navbar-logo-container h1 {
                font-size: 1.3rem;
            }
            
            .admin-avatar {
                width: 48px;
                height: 48px;
                font-size: 18px;
            }
            
            .logout-btn {
                padding: 12px;
                font-size: 15px;
            }
            
            .stat-card {
                padding: 20px 15px;
            }
            
            .stat-value {
                font-size: 1.8rem;
            }
            
            .section-card {
                padding: 20px 15px;
            }
            
            .section-header h2 {
                font-size: 1.2rem;
            }
            
            .btn {
                padding: 10px 16px;
                font-size: 14px;
            }
            
            table {
                min-width: 500px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 13px;
            }
            
            .modal-content {
                width: 98%;
                max-width: 98%;
                padding: 20px 15px;
            }
            
            .modal-header h2 {
                font-size: 1.2rem;
            }
            
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 12px 14px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div id="loginPage" class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <img src="assets/images/behoof_logo.png" alt="">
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
                    <div class="nav-item" data-tab="feedback">
                        <i class="fas fa-envelope"></i>
                        <span>Заявки</span>
                    </div>
                    <div class="nav-item" data-tab="orders">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Заказы</span>
                    </div>
                    <div class="nav-item" data-tab="promos">
                        <i class="fas fa-percent"></i>
                        <span>Промокоды</span>
                    </div>
                    <div class="nav-item" data-tab="vacancy-requests">
                        <i class="fas fa-user-tie"></i>
                        <span>Заявки на вакансии</span>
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

                <div id="feedback-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Заявки обратной связи</h2>
                        </div>
                        <div style="overflow-x: auto;">
                            <table id="feedback-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Имя</th>
                                        <th>Телефон</th>
                                        <th>Сообщение</th>
                                        <th>Источник</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="orders-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Все заказы</h2>
                        </div>
                        <div style="overflow-x:auto;">
                            <table id="orders-table">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Клиент</th>
                                        <th>Телефон</th>
                                        <th>Адрес</th>
                                        <th>Товаров</th>
                                        <th>Сумма</th>
                                        <th>Скидка</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                        <th>Детали</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="promos-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Промокоды</h2>
                            <button class="btn btn-primary" onclick="openPromoModal()">+ Добавить промокод</button>
                        </div>
                        <div style="overflow-x:auto;">
                            <table id="promos-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Код</th>
                                        <th>Скидка</th>
                                        <th>Использований</th>
                                        <th>Макс.</th>
                                        <th>Активен</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="vacancy-requests-tab" class="tab-content" style="display:none;">
                    <div class="section-card">
                        <div class="section-header">
                            <h2>Заявки на вакансии</h2>
                        </div>
                        <div style="overflow-x:auto;">
                            <table id="vacancy-requests-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Имя</th>
                                        <th>Телефон</th>
                                        <th>Вакансия</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="orderItemsModal" class="modal">
        <div class="modal-content" style="max-width:600px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h3 id="orderItemsTitle">Состав заказа</h3>
                <button class="btn btn-secondary" onclick="document.getElementById('orderItemsModal').classList.remove('active')">✕</button>
            </div>
            <div id="orderItemsList"></div>
        </div>
    </div>

    <div id="promoModal" class="modal">
        <div class="modal-content" style="max-width:440px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h3 id="promoModalTitle">Добавить промокод</h3>
                <button class="btn btn-secondary" onclick="closePromoModal()">✕</button>
            </div>
            <form id="promoForm">
                <input type="hidden" id="promoId">
                <div class="form-group">
                    <label>Код промокода *</label>
                    <input type="text" id="promoCode" placeholder="SALE20" style="text-transform:uppercase;">
                </div>
                <div class="form-group">
                    <label>Скидка (%) *</label>
                    <input type="number" id="promoDiscount" min="1" max="100" placeholder="10">
                </div>
                <div class="form-group">
                    <label>Макс. использований</label>
                    <input type="number" id="promoMaxUses" min="1" value="100">
                </div>
                <div class="form-group">
                    <label>Активен</label>
                    <select id="promoActive">
                        <option value="1">Да</option>
                        <option value="0">Нет</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closePromoModal()">Отмена</button>
                    <button type="button" class="btn btn-primary" onclick="savePromo()">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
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

            sessionStorage.removeItem('adminLoggedIn');
            sessionStorage.removeItem('adminUsername');
            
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
                    <div class="stat-card" onclick="switchTab('products')"><div class="stat-header"><i class="fas fa-box"></i></div><div class="stat-value">${stats.products || 0}</div><div class="stat-label">Товаров</div></div>
                    <div class="stat-card" onclick="switchTab('categories')"><div class="stat-header"><i class="fas fa-tags"></i></div><div class="stat-value">${stats.categories || 0}</div><div class="stat-label">Категорий</div></div>
                    <div class="stat-card" onclick="switchTab('reviews')"><div class="stat-header"><i class="fas fa-comment"></i></div><div class="stat-value">${stats.reviews || 0}</div><div class="stat-label">Отзывов</div></div>
                    <div class="stat-card" onclick="switchTab('feedback')" style="border:2px solid ${stats.feedback_new > 0 ? '#3b82f6' : '#e2e8f0'}">
                        <div class="stat-header"><i class="fas fa-envelope" style="color:#3b82f6"></i></div>
                        <div class="stat-value">${stats.feedback || 0}</div>
                        <div class="stat-label">Заявок ${stats.feedback_new > 0 ? `<span style="color:#3b82f6;font-weight:600">(${stats.feedback_new} новых)</span>` : ''}</div>
                    </div>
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

        window.openProductModal = async function(productId = null) {
            await loadCategorySelect();
            const modal = document.getElementById('productModal');
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('modal-title').innerText = 'Добавить товар';
            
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
            } else if (tabId === 'feedback') {
                loadFeedback();
            } else if (tabId === 'orders') {
                loadOrders();
            } else if (tabId === 'promos') {
                loadPromos();
            } else if (tabId === 'vacancy-requests') {
                loadVacancyRequests();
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

        if (sessionStorage.getItem('adminLoggedIn') === 'true') {
            showAdminPanel();
        }

        const statusLabels = { new: 'Новая', in_progress: 'В работе', done: 'Выполнена' };
        const statusColors = { new: '#3b82f6', in_progress: '#f59e0b', done: '#10b981' };

        async function loadFeedback() {
            const res = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=get_feedback');
            const rows = await res.json();
            const tbody = document.querySelector('#feedback-table tbody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:32px">Заявок пока нет</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(r => `
                <tr>
                    <td>${r.id}</td>
                    <td>${escapeHtml(r.name)}</td>
                    <td>${escapeHtml(r.phone)}</td>
                    <td style="max-width:200px;font-size:13px;color:#555;">${escapeHtml(r.message || '—')}</td>
                    <td><span style="background:#f1f3f5;padding:2px 8px;border-radius:6px;font-size:12px;">${escapeHtml(r.source || 'site')}</span></td>
                    <td>
                        <select onchange="updateFeedbackStatus(${r.id}, this.value)"
                            style="padding:4px 8px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;color:${statusColors[r.status]}">
                            ${Object.entries(statusLabels).map(([val, label]) =>
                                `<option value="${val}" ${r.status === val ? 'selected' : ''}>${label}</option>`
                            ).join('')}
                        </select>
                    </td>
                    <td style="color:#64748b;font-size:13px">${new Date(r.created_at).toLocaleString('ru-RU')}</td>
                    <td>
                        <button class="icon-btn" onclick="deleteFeedback(${r.id})" title="Удалить"><i class="fas fa-trash" style="color:#ef4444;"></i></button>
                    </td>
                </tr>
            `).join('');
        }

        window.updateFeedbackStatus = async function(id, status) {
            await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=update_feedback_status&id=${id}&status=${status}`);
        };

        window.deleteFeedback = async function(id) {
            if (!confirm('Удалить заявку?')) return;
            const res = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_feedback&id=${id}`);
            const result = await res.json();
            if (result.success) loadFeedback();
        };

        const orderStatusLabels = { new:'Новый', processing:'В обработке', shipped:'Отправлен', delivered:'Доставлен', cancelled:'Отменён' };
        const orderStatusColors = { new:'#3b82f6', processing:'#f59e0b', shipped:'#8b5cf6', delivered:'#10b981', cancelled:'#ef4444' };

        async function loadOrders() {
            const res  = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=get_orders');
            const rows = await res.json();
            const tbody = document.querySelector('#orders-table tbody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;color:#94a3b8;padding:32px">Заказов пока нет</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(o => {
                const color = orderStatusColors[o.status] || '#888';
                const discount = o.discount_pct > 0 ? `<span style="color:#10b981;font-size:12px;">-${o.discount_pct}%</span>` : '—';
                return `<tr>
                    <td><strong>#${o.id}</strong></td>
                    <td>${escapeHtml(o.delivery_name)}</td>
                    <td>${escapeHtml(o.delivery_phone)}</td>
                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="${escapeHtml(o.delivery_address)}">${escapeHtml(o.delivery_address)}</td>
                    <td style="text-align:center;">${o.items_count}</td>
                    <td><strong>${Number(o.total_price).toLocaleString('ru-RU')} ₽</strong></td>
                    <td style="text-align:center;">${discount}</td>
                    <td>
                        <select onchange="updateOrderStatus(${o.id}, this.value)"
                            style="padding:4px 8px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;color:${color};font-weight:600;">
                            ${Object.entries(orderStatusLabels).map(([val, lbl]) =>
                                `<option value="${val}" ${o.status===val?'selected':''}>${lbl}</option>`
                            ).join('')}
                        </select>
                    </td>
                    <td style="color:#64748b;font-size:12px;">${new Date(o.created_at).toLocaleString('ru-RU')}</td>
                    <td>
                        <button class="icon-btn" onclick="showOrderItems(${o.id})" title="Состав заказа">📦</button>
                    </td>
                </tr>`;
            }).join('');
        }

        window.updateOrderStatus = async function(id, status) {
            await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=update_order_status&id=${id}&status=${status}`);
        };

        window.showOrderItems = async function(id) {
            const res   = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=get_order_items&id=${id}`);
            const items = await res.json();
            document.getElementById('orderItemsTitle').textContent = `Состав заказа #${id}`;
            document.getElementById('orderItemsList').innerHTML = items.length
                ? `<table style="width:100%;border-collapse:collapse;">
                    <thead><tr style="background:#f8fafc;">
                        <th style="padding:10px;text-align:left;font-size:13px;color:#64748b;">Товар</th>
                        <th style="padding:10px;text-align:center;font-size:13px;color:#64748b;">Кол-во</th>
                        <th style="padding:10px;text-align:right;font-size:13px;color:#64748b;">Цена</th>
                        <th style="padding:10px;text-align:right;font-size:13px;color:#64748b;">Сумма</th>
                      </tr></thead>
                    <tbody>${items.map(i => `
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:10px;">${escapeHtml(i.product_name)}</td>
                            <td style="padding:10px;text-align:center;">${i.quantity}</td>
                            <td style="padding:10px;text-align:right;">${Number(i.price).toLocaleString('ru-RU')} ₽</td>
                            <td style="padding:10px;text-align:right;font-weight:600;">${(i.price*i.quantity).toLocaleString('ru-RU')} ₽</td>
                          </tr>`).join('')}
                    </tbody>
                  </table>`
                : '<p style="color:#94a3b8;text-align:center;padding:20px;">Нет данных</p>';
            document.getElementById('orderItemsModal').classList.add('active');
        };

        window.onclick = function(event) {
            const productModal    = document.getElementById('productModal');
            const categoryModal   = document.getElementById('categoryModal');
            const orderItemsModal = document.getElementById('orderItemsModal');
            const promoModal      = document.getElementById('promoModal');
            if (event.target === productModal)    closeProductModal();
            if (event.target === categoryModal)   closeCategoryModal();
            if (event.target === orderItemsModal) orderItemsModal.classList.remove('active');
            if (event.target === promoModal)      closePromoModal();
        };

        async function loadPromos() {
            const res  = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=get_promos');
            const rows = await res.json();
            const tbody = document.querySelector('#promos-table tbody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:32px">Промокодов нет</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(p => `<tr>
                <td>${p.id}</td>
                <td><strong style="font-family:monospace;font-size:15px;color:#1e293b;">${escapeHtml(p.code)}</strong></td>
                <td><span style="background:#fee2e2;color:#dc2626;padding:3px 10px;border-radius:20px;font-weight:700;">${p.discount_pct}%</span></td>
                <td style="text-align:center;">${p.used_count}</td>
                <td style="text-align:center;">${p.max_uses}</td>
                <td style="text-align:center;">
                    <span style="background:${p.is_active?'#d1fae5':'#fee2e2'};color:${p.is_active?'#065f46':'#991b1b'};padding:3px 10px;border-radius:20px;font-size:13px;">
                        ${p.is_active ? 'Да' : 'Нет'}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="icon-btn" onclick="editPromo(${p.id},'${escapeHtml(p.code)}',${p.discount_pct},${p.max_uses},${p.is_active})" title="Редактировать"><i class="fas fa-edit" style="color:#3b82f6;"></i></button>
                        <button class="icon-btn" onclick="deletePromo(${p.id})" title="Удалить">
                        <i class="fas fa-trash" style="color:#ef4444;"></i>
                        </button>
                    </div>
                </td>
              </tr>`).join('');
        }

        window.openPromoModal = function(id='', code='', discount='', maxUses=100, active=1) {
            document.getElementById('promoId').value      = id;
            document.getElementById('promoCode').value    = code;
            document.getElementById('promoDiscount').value= discount;
            document.getElementById('promoMaxUses').value = maxUses;
            document.getElementById('promoActive').value  = active;
            document.getElementById('promoModalTitle').textContent = id ? 'Редактировать промокод' : 'Добавить промокод';
            document.getElementById('promoModal').classList.add('active');
        };

        window.editPromo = function(id, code, discount, maxUses, active) {
            openPromoModal(id, code, discount, maxUses, active);
        };

        window.closePromoModal = function() {
            document.getElementById('promoModal').classList.remove('active');
            document.getElementById('promoForm').reset();
        };

        window.savePromo = async function() {
            const data = {
                id:           parseInt(document.getElementById('promoId').value) || 0,
                code:         document.getElementById('promoCode').value.trim().toUpperCase(),
                discount_pct: parseInt(document.getElementById('promoDiscount').value),
                max_uses:     parseInt(document.getElementById('promoMaxUses').value),
                is_active:    parseInt(document.getElementById('promoActive').value),
            };
            if (!data.code || !data.discount_pct) { alert('Заполните код и скидку'); return; }
            const res    = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=save_promo', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(data) });
            const result = await res.json();
            if (result.success) { closePromoModal(); loadPromos(); }
            else alert('Ошибка: ' + result.error);
        };

        window.deletePromo = async function(id) {
            if (!confirm('Удалить промокод?')) return;
            const res = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_promo&id=${id}`);
            const result = await res.json();
            if (result.success) loadPromos();
        };

        const vacancyStatusLabels = { new:'Новая', viewed:'Просмотрена', invited:'Приглашён', rejected:'Отклонена' };
        const vacancyStatusColors = { new:'#3b82f6', viewed:'#f59e0b', invited:'#10b981', rejected:'#ef4444' };

        async function loadVacancyRequests() {
            const res  = await fetch('<?= $_SERVER['PHP_SELF'] ?>?api=get_vacancy_requests');
            const rows = await res.json();
            const tbody = document.querySelector('#vacancy-requests-table tbody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:32px">Заявок пока нет</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(r => {
                const color = vacancyStatusColors[r.status] || '#888';
                return `<tr>
                    <td>${r.id}</td>
                    <td>${escapeHtml(r.name)}</td>
                    <td>${escapeHtml(r.phone)}</td>
                    <td>${escapeHtml(r.vacancy || '—')}</td>
                    <td>
                        <select onchange="updateVacancyStatus(${r.id}, this.value)"
                            style="padding:4px 8px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;color:${color};font-weight:600;">
                            ${Object.entries(vacancyStatusLabels).map(([val, lbl]) =>
                                `<option value="${val}" ${r.status===val?'selected':''}>${lbl}</option>`
                            ).join('')}
                        </select>
                    </td>
                    <td style="color:#64748b;font-size:12px;">${new Date(r.created_at).toLocaleString('ru-RU')}</td>
                    <td>
                        <button class="icon-btn" onclick="deleteVacancyRequest(${r.id})" title="Удалить">
                        <i class="fas fa-trash" style="color:#ef4444;"></i>
                        </button>
                    </td>
                </tr>`;
            }).join('');
        }

        window.updateVacancyStatus = async function(id, status) {
            await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=update_vacancy_status&id=${id}&status=${status}`);
        };

        window.deleteVacancyRequest = async function(id) {
            if (!confirm('Удалить заявку?')) return;
            const res = await fetch(`<?= $_SERVER['PHP_SELF'] ?>?api=delete_vacancy_request&id=${id}`);
            const result = await res.json();
            if (result.success) loadVacancyRequests();
        };
    </script>
</body>
</html>