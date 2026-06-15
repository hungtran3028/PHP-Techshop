# TechShop Frontend - Vanilla JavaScript + Tailwind CSS

Frontend SPA (Single Page Application) cho TechShop, sử dụng Vanilla JavaScript và Tailwind CSS, giao tiếp với backend PHP qua RESTful API.

## Công nghệ

- **Framework**: Vanilla JavaScript (không dùng React/Vue/Angular)
- **Styling**: Tailwind CSS (CDN)
- **HTTP Client**: Fetch API
- **State Management**: localStorage
- **Routing**: Hash-based routing

## Cấu trúc thư mục

```
frontend/
├── index.html                  # Entry point
├── css/
│   └── custom.css              # Custom styles
├── js/
│   ├── app.js                  # Main app, routing
│   ├── api/
│   │   └── client.js           # API client
│   ├── components/
│   │   ├── header.js           # Navigation
│   │   ├── footer.js           # Footer
│   │   ├── product-card.js     # Product card
│   │   └── modal.js            # Modal component
│   ├── pages/
│   │   ├── home.js             # Trang chủ
│   │   ├── products.js         # Danh sách sản phẩm
│   │   ├── product-detail.js   # Chi tiết sản phẩm
│   │   ├── cart.js             # Giỏ hàng
│   │   ├── checkout.js         # Thanh toán
│   │   ├── login.js            # Đăng nhập
│   │   ├── register.js         # Đăng ký
│   │   ├── profile.js          # Thông tin cá nhân
│   │   └── admin/
│   │       ├── dashboard.js    # Admin dashboard
│   │       ├── products.js     # CRUD sản phẩm
│   │       ├── categories.js   # CRUD danh mục
│   │       └── orders.js       # Quản lý đơn hàng
│   ├── state/
│   │   ├── auth.js             # Authentication state
│   │   └── cart.js             # Cart state
│   └── utils/
│       ├── router.js           # Hash router
│       ├── formatter.js        # Format dữ liệu
│       └── validator.js        # Form validation
└── assets/
    └── images/                 # Static images
```

## Cài đặt và chạy

### 1. Khởi động Backend (Docker)

```bash
# Từ thư mục gốc dự án
docker-compose up -d
```

Backend sẽ chạy tại: `http://localhost:8080`

### 2. Khởi động Frontend

**Option 1: Python HTTP Server (đơn giản nhất)**

```bash
cd frontend
python3 -m http.server 3000
```

**Option 2: Node.js serve**

```bash
cd frontend
npx serve -p 3000
```

**Option 3: Live Server (VS Code)**

- Cài extension "Live Server"
- Click chuột phải vào `index.html` → "Open with Live Server"

Frontend sẽ chạy tại: `http://localhost:3000`

## Tính năng

### Public Pages (không cần login)
- ✅ Trang chủ với sản phẩm nổi bật
- ✅ Danh sách sản phẩm (filter, search)
- ✅ Chi tiết sản phẩm
- ✅ Giỏ hàng
- ✅ Đăng nhập / Đăng ký

### User Pages (cần login)
- ✅ Thanh toán
- ✅ Thông tin cá nhân
- ✅ Lịch sử đơn hàng

### Admin Pages (cần login + role admin)
- ✅ Dashboard thống kê
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Quản lý danh mục (CRUD)
- ✅ Quản lý đơn hàng

## Tài khoản test

- **Admin**: `admin` / `admin123`
- **User**: `user` / `user123`

## API Endpoints

Frontend giao tiếp với backend qua các endpoints:

### Authentication
- `POST /api/auth/login` - Đăng nhập

### Products
- `GET /api/product` - Lấy tất cả sản phẩm
- `GET /api/product/{id}` - Lấy sản phẩm
- `POST /api/product` - Tạo sản phẩm (admin)
- `PUT /api/product/{id}` - Cập nhật sản phẩm (admin)
- `DELETE /api/product/{id}` - Xóa sản phẩm (admin)

### Categories
- `GET /api/category` - Lấy tất cả danh mục
- `POST /api/category` - Tạo danh mục (admin)
- `PUT /api/category/{id}` - Cập nhật danh mục (admin)
- `DELETE /api/category/{id}` - Xóa danh mục (admin)

### Orders
- `GET /api/order` - Lấy tất cả đơn hàng (admin)
- `GET /api/order/{id}` - Lấy đơn hàng
- `POST /api/order` - Tạo đơn hàng
- `PUT /api/order/{id}` - Cập nhật trạng thái (admin)

## Authentication Flow

1. User đăng nhập → nhận JWT token
2. Token lưu vào localStorage
3. Mỗi API request tự động gắn token vào header `Authorization: Bearer {token}`
4. Token hết hạn → tự động logout và redirect về login

## Cart Flow

1. Thêm sản phẩm vào giỏ → lưu vào localStorage
2. Cập nhật số lượng → update localStorage
3. Checkout → gọi API `POST /api/order`
4. Đặt hàng thành công → clear cart

## Lưu ý

### CORS Configuration

Nếu frontend chạy trên port khác backend, cần thêm CORS headers vào `src/index.php`:

```php
<?php
// Add CORS headers
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
```

### Image URLs

Hình ảnh sản phẩm được lưu với đường dẫn tương đối (ví dụ: `uploads/product_xxx.jpg`). Frontend tự động prefix với `http://localhost:8080/` để tạo URL đầy đủ.

## Ưu điểm

- ✅ Không cần build step, setup nhanh
- ✅ Vanilla JS giúp hiểu rõ fundamentals
- ✅ Tailwind CDN cho styling nhanh
- ✅ Tách biệt frontend/backend rõ ràng
- ✅ Code dễ đọc, dễ hiểu

## Hạn chế

- ⚠️ Không có hot reload (có thể dùng browser-sync)
- ⚠️ Vanilla JS verbose với complex UI
- ⚠️ Hash-based routing không SEO-friendly
- ⚠️ Client-side rendering chậm hơn SSR cho initial load

## Phát triển thêm

### Thêm trang mới

1. Tạo file trong `js/pages/` (ví dụ: `about.js`)
2. Export object với method `render()`
3. Import trong `index.html`
4. Thêm route trong `app.js`

### Thêm component

1. Tạo file trong `js/components/`
2. Export object với method `render()`
3. Import trong `index.html`

## License

Môn COS340 - Phát triển phần mềm mã nguồn mở - HUTECH
