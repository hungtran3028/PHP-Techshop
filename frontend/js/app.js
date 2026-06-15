// Main Application - Khởi động và cấu hình routing

// Setup routes
router
    .addRoute('/', () => HomePage.render())
    .addRoute('/products', () => ProductsPage.render())
    .addRoute('/product', (params) => ProductDetailPage.render(params))
    .addRoute('/cart', () => CartPage.render())
    .addRoute('/login', () => LoginPage.render())
    .addRoute('/register', () => RegisterPage.render())
    .addRoute('/checkout', () => CheckoutPage.render())
    .addRoute('/profile', () => ProfilePage.render())
    .addRoute('/admin', () => AdminDashboardPage.render())
    .addRoute('/admin/products', () => AdminProductsPage.render())
    .addRoute('/admin/categories', () => AdminCategoriesPage.render())
    .addRoute('/admin/orders', () => AdminOrdersPage.render());

// Before hook - Authentication & Authorization guard
router.before((path, params) => {
    // Render header/footer
    Header.render();
    Footer.render();

    // Admin routes guard
    if (path.startsWith('/admin')) {
        // Chưa đăng nhập → login
        if (!Auth.isAuthenticated()) {
            router.redirectTo('/login');
            return false;
        }
        
        // Không phải admin → về trang chủ + alert
        if (!Auth.isAdmin()) {
            Modal.alert('Bạn không có quyền truy cập trang quản trị', 'warning');
            router.redirectTo('/');
            return false;
        }
    }

    // Checkout & Profile require login
    if (path === '/checkout' || path === '/profile') {
        if (!Auth.isAuthenticated()) {
            router.redirectTo('/login');
            return false;
        }
    }

    return true;
});

// Initialize app
document.addEventListener('DOMContentLoaded', () => {
    Cart.updateCartBadge();
    
    if (!window.location.hash) {
        window.location.hash = '#/';
    }
});

window.addEventListener('error', (e) => {
    console.error('Application Error:', e.error);
});

console.log('TechShop Frontend App initialized!');
