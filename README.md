# TechShop - E-commerce MVC Application

[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker&logoColor=white)](https://www.docker.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> 🎓 **Môn học**: [COS340] Phát triển phần mềm mã nguồn mở - HUTECH
> 🏗️ **Kiến trúc**: PHP MVC + RESTful API + JWT Authentication
> 🎯 **Mục đích**: Xây dựng ứng dụng thương mại điện tử hoàn chỉnh với quản lý sản phẩm, giỏ hàng, đơn hàng

---

## 📋 Mục lục

- [Tính năng](#-tính-năng)
- [Demo](#-demo)
- [Công nghệ](#️-công-nghệ)
- [Cài đặt](#-cài-đặt)
- [Sử dụng](#-sử-dụng)
- [Cấu trúc dự án](#-cấu-trúc-dự-án)
- [API Documentation](#-api-documentation)
- [Tài khoản demo](#-tài-khoản-demo)
- [Screenshots](#-screenshots)
- [Đóng góp](#-đóng-góp)
- [License](#-license)

---

## ✨ Tính năng

### 👤 Người dùng

- ✅ Xem danh sách sản phẩm theo danh mục
- ✅ Tìm kiếm và lọc sản phẩm
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm/xóa sản phẩm vào giỏ hàng
- ✅ Thanh toán đơn hàng
- ✅ Đăng ký/đăng nhập tài khoản
- ✅ Xem lịch sử đơn hàng

### 👨‍💼 Admin

- ✅ Quản lý sản phẩm (CRUD + Upload hình ảnh)
- ✅ Quản lý danh mục (CRUD)
- ✅ Quản lý đơn hàng (Xem, cập nhật trạng thái)
- ✅ Dashboard thống kê
- ✅ RESTful API với JWT authentication

### 🔐 Bảo mật

- ✅ Password hashing với bcrypt
- ✅ JWT token cho API authentication
- ✅ Session-based authentication cho web
- ✅ Role-based access control (Admin/User)
- ✅ Prepared statements (PDO) - Chống SQL injection

---

## 🎬 Demo

**Web Application**: `http://localhost:8080`
**API Endpoint**: `http://localhost:8080/api`
**phpMyAdmin**: `http://localhost:8081`

---

## 🛠️ Công nghệ

### Backend

- **PHP 8.2** - Server-side scripting
- **MySQL 8.0** - Database
- **Apache 2.4** - Web server
- **Composer** - Dependency management
- **firebase/php-jwt** - JWT authentication

### Frontend

- **Vanilla JavaScript (ES6+)** - SPA với hash routing
- **Bootstrap 5** - UI framework
- **Font Awesome** - Icons

### DevOps

- **Docker & Docker Compose** - Containerization
- **Git** - Version control

---

## 📦 Cài đặt

### Yêu cầu

- Docker & Docker Compose
- Git

### Bước 1: Clone repository

```bash
git clone https://github.com/your-username/PHP-Techshop.git
cd PHP-Techshop
```

### Bước 2: Khởi động Docker containers

```bash
docker-compose up -d
```

### Bước 3: Cài đặt Composer dependencies

```bash
docker-compose exec web composer install
```

### Bước 4: Khởi tạo database

```bash
docker-compose exec db mysql -uroot -proot123 techshop < database/init.sql
```

### Bước 5: Truy cập ứng dụng

- **Web**: http://localhost:8080
- **Frontend SPA**: http://localhost:8080/frontend/
- **phpMyAdmin**: http://localhost:8081

---

## 🚀 Sử dụng

### Web Application (MVC)

```bash
# Trang chủ
http://localhost:8080

# Danh sách sản phẩm
http://localhost:8080/product

# Admin panel
http://localhost:8080/category/list
http://localhost:8080/product/list
```

### RESTful API

#### Authentication

```bash
# Login và nhận JWT token
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

#### Products API

```bash
# Get all products
curl http://localhost:8080/api/product

# Get product by ID
curl http://localhost:8080/api/product/1

# Create product (requires JWT)
curl -X POST http://localhost:8080/api/product \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"New Product","price":1000000,"category_id":1}'
```

### Docker Commands

```bash
# Xem logs
docker-compose logs -f web

# Stop containers
docker-compose down

# Rebuild sau khi sửa Dockerfile
docker-compose up -d --build

# Truy cập MySQL CLI
docker-compose exec db mysql -uroot -proot123 techshop
```

---

## 📁 Cấu trúc dự án

```
PHP-Techshop/
├── src/                          # Source code chính
│   ├── index.php                 # Front controller
│   ├── app/
│   │   ├── controllers/          # Controllers (MVC + API)
│   │   ├── models/               # Models (Database layer)
│   │   ├── views/                # Views (PHP templates)
│   │   ├── config/               # Configuration
│   │   ├── helpers/              # Helper functions
│   │   └── utils/                # Utilities (JWT Handler)
│   ├── uploads/                  # Product images
│   └── vendor/                   # Composer dependencies
│
├── frontend/                     # SPA Frontend
│   ├── index.html
│   ├── js/                       # JavaScript modules
│   │   ├── api/                  # API clients
│   │   ├── components/           # UI components
│   │   ├── pages/                # Page controllers
│   │   ├── state/                # State management
│   │   └── utils/                # Utilities
│   ├── css/                      # Stylesheets
│   └── assets/                   # Static assets
│
├── database/
│   └── init.sql                  # Database schema + seed data
│
├── docs/                         # Documentation
│   ├── latex/                    # LaTeX giáo trình (27 trang)
│   └── slides/                   # Beamer slides (32 slides)
│
├── docker/                       # Docker config files
├── Dockerfile
├── docker-compose.yml
└── CLAUDE.md                     # Project instructions
```

---

## 📚 API Documentation

### Base URL

```
http://localhost:8080/api
```

### Authentication Endpoints

| Method | Endpoint            | Description               | Auth Required |
| ------ | ------------------- | ------------------------- | ------------- |
| POST   | `/api/auth/login` | Login và nhận JWT token | ❌            |

### Product Endpoints

| Method | Endpoint              | Description                | Auth Required |
| ------ | --------------------- | -------------------------- | ------------- |
| GET    | `/api/product`      | Lấy danh sách sản phẩm | ❌            |
| GET    | `/api/product/{id}` | Lấy chi tiết sản phẩm  | ❌            |
| POST   | `/api/product`      | Tạo sản phẩm mới       | ✅ Admin      |
| PUT    | `/api/product/{id}` | Cập nhật sản phẩm      | ✅ Admin      |
| DELETE | `/api/product/{id}` | Xóa sản phẩm            | ✅ Admin      |

### Category Endpoints

| Method | Endpoint               | Description               | Auth Required |
| ------ | ---------------------- | ------------------------- | ------------- |
| GET    | `/api/category`      | Lấy danh sách danh mục | ❌            |
| GET    | `/api/category/{id}` | Lấy chi tiết danh mục  | ❌            |
| POST   | `/api/category`      | Tạo danh mục mới       | ✅ Admin      |
| PUT    | `/api/category/{id}` | Cập nhật danh mục      | ✅ Admin      |
| DELETE | `/api/category/{id}` | Xóa danh mục            | ✅ Admin      |

### Order Endpoints

| Method | Endpoint            | Description                 | Auth Required |
| ------ | ------------------- | --------------------------- | ------------- |
| GET    | `/api/order`      | Lấy danh sách đơn hàng | ✅ Admin      |
| GET    | `/api/order/{id}` | Lấy chi tiết đơn hàng  | ✅            |
| POST   | `/api/order`      | Tạo đơn hàng mới       | ✅            |
| PUT    | `/api/order/{id}` | Cập nhật đơn hàng      | ✅ Admin      |

### Stats Endpoints

| Method | Endpoint       | Description                | Auth Required |
| ------ | -------------- | -------------------------- | ------------- |
| GET    | `/api/stats` | Lấy thống kê tổng quan | ✅ Admin      |

---

## 🔑 Tài khoản demo

### Admin

- **Username**: `admin`
- **Password**: `admin123`

### User

- **Username**: `user`
- **Password**: `user123`

---


## 🤝 Đóng góp

Contributions, issues và feature requests đều được chào đón!

1. Fork dự án
2. Tạo branch mới (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

---

## 📄 License

Dự án này được phân phối dưới MIT License. Xem file `LICENSE` để biết thêm thông tin.

---

## 🙏 Acknowledgments

- HUTECH University - Môn [COS340] Phát triển phần mềm mã nguồn mở
- Bootstrap Team
- Firebase PHP-JWT Library
- Docker Community

---

<div align="center">
  <p>Made with ❤️ for HUTECH COS340</p>
</div>
