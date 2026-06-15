<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop — Cửa hàng công nghệ</title>
    <meta name="description" content="TechShop - Website bán hàng công nghệ hàng đầu Việt Nam">
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C5CE7;
            --primary-dark: #5A4BD1;
            --secondary: #00CEC9;
            --accent: #FD79A8;
            --dark: #1A1A2E;
            --dark-2: #16213E;
            --dark-3: #0F3460;
            --light: #F8F9FA;
            --success: #00B894;
            --warning: #FDCB6E;
            --danger: #E17055;
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--dark-3) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.12);
            --shadow-lg: 0 8px 40px rgba(0,0,0,0.15);
            --radius: 12px;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: #F0F2F5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar-techshop {
            background: var(--gradient-primary) !important;
            padding: 0.8rem 0;
            box-shadow: var(--shadow-md);
            border-bottom: 3px solid var(--secondary);
        }
        .navbar-techshop .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff !important;
            letter-spacing: -0.5px;
        }
        .navbar-techshop .navbar-brand i {
            color: var(--secondary);
            margin-right: 8px;
        }
        .navbar-techshop .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .navbar-techshop .nav-link:hover,
        .navbar-techshop .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.15);
        }
        .navbar-toggler {
            border-color: rgba(255,255,255,0.3) !important;
        }
        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        /* Cart badge */
        .cart-badge {
            position: relative;
        }
        .cart-badge .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: var(--accent);
            font-size: 0.65rem;
            padding: 3px 6px;
            border-radius: 50%;
        }

        /* ===== CARDS ===== */
        .card-product {
            border: none;
            border-radius: var(--radius);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: var(--shadow-sm);
            height: 100%;
        }
        .card-product:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }
        .card-product .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .card-product:hover .card-img-top {
            transform: scale(1.05);
        }
        .card-product .card-body {
            padding: 1.2rem;
        }
        .card-product .product-name {
            font-weight: 600;
            font-size: 1rem;
            color: var(--dark);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 48px;
        }
        .card-product .product-price {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--danger);
        }
        .card-product .product-category {
            font-size: 0.8rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ===== BUTTONS ===== */
        .btn-techshop {
            background: var(--gradient-primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-techshop:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(108,92,231,0.4);
            color: #fff;
        }
        .btn-cart {
            background: var(--secondary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-cart:hover {
            background: #00B5B0;
            color: #fff;
            transform: translateY(-2px);
        }

        /* ===== HERO ===== */
        .hero-section {
            background: var(--gradient-primary);
            color: #fff;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: rgba(0,206,201,0.1);
        }
        .hero-section h1 {
            font-weight: 800;
            font-size: 2.5rem;
            line-height: 1.2;
        }
        .hero-section p {
            font-size: 1.1rem;
            opacity: 0.85;
        }

        /* ===== SECTION TITLES ===== */
        .section-title {
            font-weight: 700;
            color: var(--dark);
            position: relative;
            padding-bottom: 12px;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }

        /* ===== FORMS ===== */
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(108,92,231,0.25);
        }

        /* ===== FOOTER ===== */
        .footer-techshop {
            background: var(--dark);
            color: rgba(255,255,255,0.7);
            margin-top: auto;
        }
        .footer-techshop h5 {
            color: #fff;
            font-weight: 600;
        }
        .footer-techshop a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: color 0.3s;
        }
        .footer-techshop a:hover {
            color: var(--secondary);
        }
        .footer-bottom {
            background: rgba(0,0,0,0.3);
        }

        /* ===== TABLE ===== */
        .table-techshop {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .table-techshop thead {
            background: var(--gradient-primary);
            color: #fff;
        }

        /* ===== ALERTS ===== */
        .alert { border-radius: var(--radius); border: none; }

        /* ===== NO IMAGE PLACEHOLDER ===== */
        .no-image {
            background: linear-gradient(135deg, #e0e0e0, #f5f5f5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #bbb;
            font-size: 3rem;
        }

        /* ===== CONTENT WRAPPER ===== */
        .content-wrapper {
            flex: 1;
            padding-top: 1.5rem;
            padding-bottom: 2rem;
        }

        /* ===== AUTH PAGES ===== */
        .auth-card {
            background: var(--dark);
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        .auth-card .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            border-radius: 8px;
        }
        .auth-card .form-control:focus {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        .auth-card .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }
        .auth-card label {
            color: rgba(255,255,255,0.7);
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-techshop">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="fas fa-microchip"></i>TechShop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/"><i class="fas fa-home me-1"></i>Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Product"><i class="fas fa-box me-1"></i>Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Category"><i class="fas fa-tags me-1"></i>Danh mục</a>
                </li>
                <?php if (SessionHelper::isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/Product/add"><i class="fas fa-plus-circle me-1"></i>Thêm SP</a>
                </li>
                <?php endif; ?>
                <?php if (SessionHelper::isLoggedIn()): ?>
                    <?php if (SessionHelper::isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/Order"><i class="fas fa-list-alt me-1"></i>Quản lý đơn hàng</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/Order/myOrders"><i class="fas fa-history me-1"></i>Đơn hàng của tôi</a>
                    </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link cart-badge" href="/Product/cart">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng
                        <?php
                        $cartCount = 0;
                        if (isset($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $item) {
                                $cartCount += $item['quantity'];
                            }
                        }
                        if ($cartCount > 0):
                        ?>
                        <span class="badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if (SessionHelper::isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link">
                        <i class="fas fa-user-circle me-1"></i>
                        <?php echo htmlspecialchars(SessionHelper::getUsername()); ?>
                        <?php if (SessionHelper::isAdmin()): ?>
                        <span class="badge bg-warning text-dark ms-1" style="font-size:0.65rem;">ADMIN</span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Account/logout"><i class="fas fa-sign-out-alt me-1"></i>Đăng xuất</a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="/Account/login"><i class="fas fa-sign-in-alt me-1"></i>Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Account/register"><i class="fas fa-user-plus me-1"></i>Đăng ký</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="content-wrapper">
<div class="container">
