# Tài liệu hướng dẫn - Bài 5 & Bài 6
## RESTful API và JWT Authentication
### Môn: Phát triển phần mềm mã nguồn mở (COS340) - HUTECH

---

## Mục lục

1. [Tổng quan dự án](#1-tong-quan-du-an)
2. [Cài đặt và chạy dự án](#2-cai-dat-va-chay-du-an)
3. [Bài 5: RESTful API](#3-bai-5-restful-api)
4. [Bài 6: JWT Authentication](#4-bai-6-jwt-authentication)
5. [Cơ sở dữ liệu](#5-co-so-du-lieu)
6. [Frontend tích hợp API](#6-frontend-tich-hop-api)
7. [Kiểm thử API](#7-kiem-thu-api)
8. [Câu hỏi ôn tập](#8-cau-hoi-on-tap)

---

## 1. Tổng quan dự án

### 1.1 Mô tả

**TechShop** là ứng dụng thương mại điện tử bán hàng công nghệ, được xây dựng theo kiến trúc **MVC** (Model-View-Controller) với PHP ở backend và tách biệt frontend bằng Vanilla JavaScript.

Backend cung cấp **RESTful API** trả về JSON, frontend gọi API thông qua **Fetch API** và sử dụng **JWT (JSON Web Token)** để xác thực người dùng.

### 1.2 Kiến trúc tổng thể

```
┌─────────────────────────┐         ┌──────────────────────────┐
│      Frontend (SPA)      │         │     Backend (PHP MVC)     │
│                          │         │                          │
│  Vanilla JS + Tailwind   │────────▶│  RESTful API (JSON)      │
│  Port 3000               │  HTTP   │  Port 8080 (Docker)      │
│                          │◀────────│                          │
│  localStorage (JWT)      │  JSON   │  MySQL + JWT Auth        │
└─────────────────────────┘         └──────────────────────────┘
```

### 1.3 Công nghệ sử dụng

| Thành phần | Công nghệ | Vai trò |
|---|---|---|
| Backend | PHP 8.0+ | Xử lý logic, truy vấn database |
| Database | MySQL 8.0 | Lưu trữ dữ liệu |
| API Format | JSON | Trao đổi dữ liệu client-server |
| Authentication | JWT (firebase/php-jwt) | Bảo mật API stateless |
| Frontend | Vanilla JavaScript | Giao diện người dùng |
| Styling | Tailwind CSS (CDN) | Giao diện |
| Container | Docker + Docker Compose | Môi trường phát triển |

### 1.4 Cấu trúc thư mục

```
PHP-MaNguonMo/
├── docker-compose.yml              # Cấu hình Docker
├── Dockerfile                      # Build image PHP + Apache
├── database/
│   └── init.sql                    # Schema + dữ liệu mẫu
├── src/
│   ├── index.php                   # Entry point + Routing
│   ├── composer.json               # Dependencies (firebase/php-jwt)
│   ├── vendor/                     # Composer packages
│   └── app/
│       ├── config/
│       │   └── database.php        # Kết nối MySQL (PDO)
│       ├── models/
│       │   ├── ProductModel.php    # CRUD sản phẩm
│       │   ├── CategoryModel.php   # CRUD danh mục
│       │   ├── OrderModel.php      # CRUD đơn hàng
│       │   └── AccountModel.php    # Tài khoản
│       ├── controllers/
│       │   ├── ProductApiController.php    # API sản phẩm
│       │   ├── CategoryApiController.php   # API danh mục
│       │   ├── OrderApiController.php      # API đơn hàng
│       │   ├── StatsApiController.php      # API thống kê
│       │   └── AccountController.php       # Đăng nhập JWT
│       └── utils/
│           └── JWTHandler.php      # Tạo và giải mã JWT
└── frontend/
    ├── index.html                  # SPA entry point
    ├── css/custom.css              # Styles
    └── js/
        ├── api/client.js           # HTTP client gọi API
        ├── state/auth.js           # Quản lý JWT token
        ├── state/cart.js           # Giỏ hàng
        ├── utils/router.js         # Hash-based routing
        ├── pages/                  # Các trang
        └── app.js                  # Khởi tạo ứng dụng
```

---

## 2. Cài đặt và chạy dự án

### 2.1 Yêu cầu hệ thống

- Docker Desktop (hoặc Docker Engine + Docker Compose)
- Trình duyệt web
- Công cụ test API: Postman, cURL, hoặc trình duyệt

### 2.2 Các bước cài đặt

**Bước 1: Clone hoặc tải dự án**

```bash
cd PHP-MaNguonMo
```

**Bước 2: Khởi động Docker**

```bash
docker compose up -d --build
```

Lệnh này sẽ:
- Build container PHP + Apache (port 8080)
- Khởi chạy MySQL 8.0 (port 3306)
- Khởi chạy phpMyAdmin (port 8081)
- Tự động import file `database/init.sql`
- Cài đặt Composer packages (firebase/php-jwt)

**Bước 3: Kiểm tra**

| Dịch vụ | URL | Mô tả |
|---|---|---|
| Backend API | http://localhost:8080 | PHP API server |
| phpMyAdmin | http://localhost:8081 | Quản lý database (root/root123) |
| Frontend | http://localhost:3000 | Giao diện web |

**Bước 4: Chạy frontend**

```bash
cd frontend
python3 -m http.server 3000
```

### 2.3 Tài khoản test

| Username | Password | Role |
|---|---|---|
| admin | admin123 | admin (quản trị) |
| user | user123 | user (khách hàng) |

---

## 3. Bài 5: RESTful API

### 3.1 RESTful API là gì?

**REST** (Representational State Transfer) là một kiến trúc thiết kế cho web services. **RESTful API** là API tuân theo các nguyên tắc REST:

- **Stateless**: Mỗi request đều chứa đầy đủ thông tin, server không lưu session
- **Resource-based**: Mọi thứ là "tài nguyên" (resource), truy cập qua URI
- **HTTP Methods**: Sử dụng đúng phương thức HTTP cho mỗi hành động
- **JSON**: Dữ liệu trao đổi dưới dạng JSON

### 3.2 Ánh xạ HTTP Methods với CRUD

| Hành động | HTTP Method | URL | Ý nghĩa |
|---|---|---|---|
| Đọc tất cả | `GET` | `/api/product` | Lấy danh sách sản phẩm |
| Đọc 1 mục | `GET` | `/api/product/{id}` | Lấy sản phẩm theo ID |
| Tạo mới | `POST` | `/api/product` | Thêm sản phẩm mới |
| Cập nhật | `PUT` | `/api/product/{id}` | Sửa sản phẩm |
| Xóa | `DELETE` | `/api/product/{id}` | Xóa sản phẩm |

### 3.3 Hệ thống Routing

File `src/index.php` đóng vai trò là **router chính**, phân tích URL và điều hướng request đến đúng controller.

#### Luồng xử lý request:

```
Request: GET http://localhost:8080/api/product/5
                              │
                              ▼
                    ┌─────────────────┐
                    │  src/index.php   │
                    │  (Router)        │
                    └────────┬────────┘
                             │
                    URL = api/product/5
                    url[0] = "api"
                    url[1] = "product"
                    url[2] = "5"
                             │
                             ▼
                    ┌─────────────────┐
                    │ Phát hiện API?   │
                    │ url[0] == "api"  │
                    └────────┬────────┘
                             │ Yes
                             ▼
                    ┌─────────────────┐
                    │ Xác định:        │
                    │ Controller:      │
                    │ ProductApi       │
                    │ Controller       │
                    │                  │
                    │ Method = GET     │
                    │ ID = 5           │
                    │ → Action: show   │
                    └────────┬────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │ controller       │
                    │  ->show(5)       │
                    └─────────────────┘
```

#### Logic routing trong index.php:

```php
// Tách URL: /api/product/5 → ['api', 'product', '5']
$url = explode('/', $_GET['url']);

// Phát hiện API request
if (strtolower($url[0]) === 'api' && isset($url[1])) {
    $resource = strtolower($url[1]); // "product"

    // Loại bỏ 's' cuối (products → product)
    if (str_ends_with($resource, 's')) {
        $resource = substr($resource, 0, -1);
    }

    // Tạo tên controller: ProductApiController
    $apiControllerName = ucfirst($resource) . 'ApiController';

    // Xác định action từ HTTP Method
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':    $action = $id ? 'show' : 'index'; break;
        case 'POST':   $action = 'store';    break;
        case 'PUT':    $action = 'update';   break;
        case 'DELETE': $action = 'destroy';  break;
    }

    // Gọi controller
    $controller->$action($id);
}
```

### 3.4 Cấu trúc một API Controller

Mỗi API Controller tuân theo pattern chuẩn:

```php
class ProductApiController
{
    private $db;          // Kết nối database (PDO)
    private $productModel; // Model xử lý truy vấn

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        header('Content-Type: application/json; charset=utf-8');
    }

    // GET /api/product → lấy tất cả
    public function index() { ... }

    // GET /api/product/{id} → lấy 1 sản phẩm
    public function show($id) { ... }

    // POST /api/product → tạo mới (cần JWT admin)
    public function store() { ... }

    // PUT /api/product/{id} → cập nhật (cần JWT admin)
    public function update($id) { ... }

    // DELETE /api/product/{id} → xóa (cần JWT admin)
    public function destroy($id) { ... }

    // Helper: xác thực JWT
    private function authenticate() { ... }

    // Helper: trả JSON response
    private function response($statusCode, $data) {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
```

### 3.5 Danh sách API Endpoints

#### Authentication

| Method | Endpoint | Xác thực | Mô tả |
|---|---|---|---|
| POST | `/api/auth/login` | Không | Đăng nhập, trả JWT token |

#### Products (Sản phẩm)

| Method | Endpoint | Xác thực | Mô tả |
|---|---|---|---|
| GET | `/api/product` | Không | Lấy tất cả sản phẩm |
| GET | `/api/product/{id}` | Không | Lấy sản phẩm theo ID |
| POST | `/api/product` | JWT + Admin | Tạo sản phẩm mới |
| PUT | `/api/product/{id}` | JWT + Admin | Cập nhật sản phẩm |
| DELETE | `/api/product/{id}` | JWT + Admin | Xóa sản phẩm |

#### Categories (Danh mục)

| Method | Endpoint | Xác thực | Mô tả |
|---|---|---|---|
| GET | `/api/category` | Không | Lấy tất cả danh mục |
| GET | `/api/category/{id}` | Không | Lấy danh mục theo ID |
| POST | `/api/category` | JWT + Admin | Tạo danh mục mới |
| PUT | `/api/category/{id}` | JWT + Admin | Cập nhật danh mục |
| DELETE | `/api/category/{id}` | JWT + Admin | Xóa danh mục |

#### Orders (Đơn hàng)

| Method | Endpoint | Xác thực | Mô tả |
|---|---|---|---|
| GET | `/api/order` | JWT | Admin: tất cả; User: của mình |
| GET | `/api/order/{id}` | JWT | Xem chi tiết (admin hoặc chủ đơn) |
| POST | `/api/order` | Tùy chọn | Đặt hàng (hỗ trợ ẩn danh) |
| PUT | `/api/order/{id}` | JWT + Admin | Cập nhật trạng thái |

#### Stats (Thống kê)

| Method | Endpoint | Xác thực | Mô tả |
|---|---|---|---|
| GET | `/api/stats` | JWT + Admin | Dashboard thống kê |

### 3.6 Mã trạng thái HTTP (Status Codes)

| Code | Ý nghĩa | Khi nào dùng |
|---|---|---|
| `200` | OK | GET, PUT, DELETE thành công |
| `201` | Created | POST tạo mới thành công |
| `400` | Bad Request | Thiếu hoặc sai dữ liệu đầu vào |
| `401` | Unauthorized | Chưa đăng nhập hoặc token hết hạn |
| `403` | Forbidden | Không đủ quyền (user thực hiện admin) |
| `404` | Not Found | Không tìm thấy tài nguyên |
| `405` | Method Not Allowed | HTTP method không được hỗ trợ |
| `422` | Unprocessable Entity | Validation thất bại |
| `500` | Internal Server Error | Lỗi server |

### 3.7 Chi tiết từng API

#### 3.7.1 Đăng nhập (Login)

**Request:**
```http
POST /api/auth/login
Content-Type: application/json

{
    "username": "admin",
    "password": "admin123"
}
```

**Response thành công (200):**
```json
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOi..."
}
```

**Response thất bại (401):**
```json
{
    "message": "Invalid credentials"
}
```

#### 3.7.2 Lấy danh sách sản phẩm

**Request:**
```http
GET /api/product
```

**Response (200):**
```json
[
    {
        "id": "1",
        "name": "iPhone 15 Pro Max",
        "description": "Chip A17 Pro, camera 48MP...",
        "price": "29990000.00",
        "image": null,
        "category_id": "1",
        "category_name": "Điện thoại",
        "created_at": "2025-01-15 10:30:00"
    },
    ...
]
```

#### 3.7.3 Lấy sản phẩm theo ID

**Request:**
```http
GET /api/product/1
```

**Response (200):**
```json
{
    "id": "1",
    "name": "iPhone 15 Pro Max",
    "description": "Chip A17 Pro, camera 48MP...",
    "price": "29990000.00",
    "image": null,
    "category_id": "1",
    "category_name": "Điện thoại",
    "created_at": "2025-01-15 10:30:00"
}
```

#### 3.7.4 Tạo sản phẩm (Admin)

**Request:**
```http
POST /api/product
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...

{
    "name": "Samsung Galaxy Z Fold 6",
    "description": "Màn hình gập thế hệ mới",
    "price": 35990000,
    "category_id": 1,
    "image": "uploads/fold6.jpg"
}
```

**Response thành công (201):**
```json
{
    "message": "Tạo sản phẩm thành công"
}
```

**Response lỗi validation (422):**
```json
{
    "errors": {
        "name": "Tên sản phẩm không được để trống",
        "price": "Giá phải lớn hơn 0"
    }
}
```

#### 3.7.5 Cập nhật sản phẩm (Admin)

**Request:**
```http
PUT /api/product/1
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...

{
    "name": "iPhone 15 Pro Max 256GB",
    "price": 28990000
}
```

**Response (200):**
```json
{
    "message": "Cập nhật sản phẩm thành công"
}
```

#### 3.7.6 Xóa sản phẩm (Admin)

**Request:**
```http
DELETE /api/product/5
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...
```

**Response (200):**
```json
{
    "message": "Xóa sản phẩm thành công"
}
```

#### 3.7.7 Đặt hàng

**Request:**
```http
POST /api/order
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...

{
    "name": "Nguyen Van A",
    "phone": "0901234567",
    "address": "123 Nguyễn Trãi, Q.1, TP.HCM",
    "items": [
        { "product_id": 1, "quantity": 2, "price": 29990000 },
        { "product_id": 9, "quantity": 1, "price": 6990000 }
    ]
}
```

**Response (201):**
```json
{
    "message": "Đặt hàng thành công",
    "order_id": 3
}
```

#### 3.7.8 Cập nhật trạng thái đơn hàng (Admin)

**Request:**
```http
PUT /api/order/1
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...

{
    "status": "shipping"
}
```

Trạng thái cho phép: `pending`, `confirmed`, `shipping`, `completed`, `cancelled`

#### 3.7.9 Thống kê Dashboard (Admin)

**Request:**
```http
GET /api/stats
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOi...
```

**Response (200):**
```json
{
    "summary": {
        "total_revenue": 47980000,
        "total_orders": 2,
        "today_orders": 0,
        "total_products": 12,
        "total_categories": 5,
        "total_users": 2,
        "pending_orders": 0
    },
    "revenue_by_month": [...],
    "orders_by_status": [...],
    "top_products": [...],
    "revenue_by_category": [...],
    "recent_orders": [...]
}
```

### 3.8 CORS (Cross-Origin Resource Sharing)

Frontend chạy trên port 3000, backend chạy trên port 8080. Trình duyệt mặc định chặn request giữa các origin khác nhau (CORS policy). Backend cần gửi các header cho phép:

```php
// src/index.php
$allowedOrigins = [
    'http://localhost:3000',
    'http://localhost:8080'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

// Xử lý preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
```

**Giải thích:**
- `Access-Control-Allow-Origin`: Cho phép origin nào được gọi API
- `Access-Control-Allow-Methods`: Cho phép các HTTP method nào
- `Access-Control-Allow-Headers`: Cho phép gửi các header nào (cần `Authorization` cho JWT)
- `OPTIONS`: Trình duyệt gửi preflight request trước khi gửi request thật

---

## 4. Bài 6: JWT Authentication

### 4.1 JWT là gì?

**JWT (JSON Web Token)** là một tiêu chuẩn mở (RFC 7519) để truyền tải thông tin an toàn giữa các bên dưới dạng đối tượng JSON. Token được **ký số** (signed) để đảm bảo tính toàn vẹn.

#### Ưu điểm của JWT so với Session:

| Đặc điểm | Session | JWT |
|---|---|---|
| Lưu trữ | Server (RAM/DB) | Client (localStorage) |
| Stateless | Không (server nhớ session) | Có (server không lưu gì) |
| Scaling | Khó (cần shared session) | Dễ (mọi server đều verify được) |
| Cross-domain | Khó (cookie same-origin) | Dễ (gửi qua header) |
| Phù hợp | Web app truyền thống | API, SPA, Mobile app |

### 4.2 Cấu trúc JWT Token

Một JWT token gồm 3 phần, ngăn cách bởi dấu chấm (`.`):

```
HEADER.PAYLOAD.SIGNATURE
```

**Ví dụ:**
```
eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJUZWNoU2hvcCIsImlhdCI6MTcwNTMwMDAwMCwiZXhwIjoxNzA1Mzg2NDAwLCJkYXRhIjp7ImlkIjoxLCJ1c2VybmFtZSI6ImFkbWluIiwicm9sZSI6ImFkbWluIn19.xYz123abc456...
```

#### Phần 1: Header

```json
{
    "typ": "JWT",
    "alg": "HS256"
}
```

- `typ`: Loại token (JWT)
- `alg`: Thuật toán ký (HS256 = HMAC SHA-256)

#### Phần 2: Payload

```json
{
    "iss": "TechShop",
    "iat": 1705300000,
    "exp": 1705386400,
    "data": {
        "id": 1,
        "username": "admin",
        "role": "admin"
    }
}
```

- `iss` (Issuer): Bên phát hành token
- `iat` (Issued At): Thời điểm tạo (Unix timestamp)
- `exp` (Expiration): Thời điểm hết hạn (Unix timestamp)
- `data`: Dữ liệu tùy chỉnh (id, username, role)

#### Phần 3: Signature

```
HMACSHA256(
    base64UrlEncode(header) + "." + base64UrlEncode(payload),
    secret_key
)
```

Chữ ký đảm bảo payload không bị thay đổi. Nếu ai đó sửa `role: "user"` thành `role: "admin"` trong payload, chữ ký sẽ không khớp và token bị từ chối.

### 4.3 Luồng xác thực JWT

```
Client                          Server (Backend)
  │                                │
  │  POST /api/auth/login          │
  │  { username, password }        │
  │───────────────────────────────▶│
  │                                │ Kiểm tra username/password
  │                                │ trong database
  │                                │ (password_verify với bcrypt)
  │                                │
  │                                │ Nếu đúng:
  │                                │ Tạo JWT token
  │                                │ (JWTHandler::encode)
  │                                │
  │  { "token": "eyJ..." }        │
  │◀───────────────────────────────│
  │                                │
  │ Lưu token vào localStorage     │
  │                                │
  │  GET /api/product              │
  │  Authorization: Bearer eyJ...  │
  │───────────────────────────────▶│
  │                                │ Lấy token từ header
  │                                │ Giải mã (JWTHandler::decode)
  │                                │ Kiểm tra chữ ký + hết hạn
  │                                │ Lấy user data từ payload
  │                                │ Kiểm tra role (admin?)
  │                                │
  │  { "message": "..." }         │
  │◀───────────────────────────────│
```

### 4.4 Tạo JWT Token (Backend)

File `src/app/utils/JWTHandler.php` sử dụng thư viện `firebase/php-jwt`:

```php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler
{
    private $secret_key = 'techshop_secret_key_2025_cos340_hutech';
    private $algorithm = 'HS256';

    public function encode($data) {
        $payload = [
            'iss' => 'TechShop',         // Bên phát hành
            'iat' => time(),             // Thời điểm tạo
            'exp' => time() + 86400,     // Hết hạn sau 24h
            'data' => $data              // {id, username, role}
        ];

        return JWT::encode($payload, $this->secret_key, $this->algorithm);
    }

    public function decode($token) {
        try {
            $decoded = JWT::decode($token, new Key($this->secret_key, $this->algorithm));
            return $decoded->data;
        } catch (ExpiredException $e) {
            throw new Exception('Token đã hết hạn');
        } catch (SignatureInvalidException $e) {
            throw new Exception('Chữ ký không hợp lệ');
        }
    }
}
```

#### Quá trình tạo token khi đăng nhập:

```php
// AccountController::checkLogin_jwt()
public function checkLogin_jwt()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    // 1. Tìm user trong database
    $user = $this->accountModel->getAccountByUsername($username);

    // 2. Xác minh mật khẩu (bcrypt)
    if ($user && password_verify($password, $user->password)) {

        // 3. Tạo JWT token
        $jwtHandler = new JWTHandler();
        $token = $jwtHandler->encode([
            'id'       => $user->id,
            'username' => $user->username,
            'role'     => $user->role
        ]);

        // 4. Trả token về client
        echo json_encode(['token' => $token]);
    } else {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid credentials']);
    }
}
```

### 4.5 Xác thực JWT trên mỗi request (Backend)

Mỗi API endpoint cần bảo vệ sẽ gọi hàm `authenticate()`:

```php
private function authenticate()
{
    // 1. Lấy Authorization header
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';

    // 2. Kiểm tra định dạng "Bearer <token>"
    if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $this->response(401, ['message' => 'Token không được cung cấp']);
        return null;
    }

    $token = $matches[1];

    // 3. Giải mã token
    try {
        $jwtHandler = new JWTHandler();
        $decoded = $jwtHandler->decode($token);
        return json_decode(json_encode($decoded), true);
        // Trả về: ['id' => 1, 'username' => 'admin', 'role' => 'admin']
    } catch (Exception $e) {
        $this->response(401, ['message' => 'Token không hợp lệ: ' . $e->getMessage()]);
        return null;
    }
}
```

#### Sử dụng trong các action:

```php
public function store()
{
    // Xác thực JWT
    $user = $this->authenticate();
    if (!$user) return; // Dừng nếu không có token

    // Kiểm tra quyền admin
    if (($user['role'] ?? '') !== 'admin') {
        $this->response(403, ['message' => 'Không có quyền']);
        return;
    }

    // Xử lý tạo sản phẩm...
}
```

### 4.6 Lưu và sử dụng JWT (Frontend)

#### Lưu token sau khi đăng nhập:

```javascript
// frontend/js/state/auth.js
const Auth = {
    async login(username, password) {
        const response = await api.login(username, password);
        if (response.token) {
            localStorage.setItem('token', response.token);
            localStorage.setItem('user', JSON.stringify(this.decodeToken(response.token)));
        }
    },

    decodeToken(token) {
        const base64Url = token.split('.')[1];
        const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        const payload = JSON.parse(atob(base64));
        return payload.data; // {id, username, role}
    }
};
```

#### Gửi token trong mỗi request:

```javascript
// frontend/js/api/client.js
class ApiClient {
    async request(endpoint, options = {}) {
        const token = localStorage.getItem('token');

        const headers = {
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` })
        };

        const response = await fetch(`http://localhost:8080/api${endpoint}`, {
            ...options,
            headers
        });

        // Tự động đăng xuất khi token hết hạn (401)
        if (response.status === 401) {
            localStorage.removeItem('token');
            window.location.hash = '#/login';
        }

        return response.json();
    }
}
```

### 4.7 Phân quyền (Authorization)

Dự án có 2 cấp quyền:

| Role | Quyền |
|---|---|
| `user` | Xem sản phẩm, xem danh mục, đặt hàng, xem đơn hàng của mình |
| `admin` | Tất cả quyền của user + CRUD sản phẩm, CRUD danh mục, quản lý đơn hàng, xem thống kê |

#### Kiểm tra quyền trên backend:

```php
// Trong mỗi action cần bảo vệ
$user = $this->authenticate();

if (($user['role'] ?? '') !== 'admin') {
    $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
    return;
}
```

#### Kiểm tra quyền trên frontend (Router Guard):

```javascript
// frontend/js/app.js
router.before((path, params) => {
    if (path.startsWith('/admin')) {
        if (!Auth.isAuthenticated()) {
            router.redirectTo('/login');
            return false;
        }
        if (!Auth.isAdmin()) {
            Modal.alert('Bạn không có quyền truy cập trang quản trị', 'warning');
            router.redirectTo('/');
            return false;
        }
    }
    return true;
});
```

### 4.8 Bảo mật JWT - Những lưu ý

| Vấn đề | Giải pháp trong dự án |
|---|---|
| Token bị đánh cắp | Token hết hạn sau 24h (`exp` claim) |
| Token bị sửa payload | Chữ ký HMAC SHA-256 phát hiện thay đổi |
| Secret key bị lộ | Đặt trong biến môi trường (`JWT_SECRET`) |
| XSS đánh cắp token | Không dùng `eval()`, validate input |
| Replay attack | Kiểm tra `exp` trên mỗi request |

---

## 5. Cơ sở dữ liệu

### 5.1 Sơ đồ ERD

```
┌─────────────┐     ┌──────────────┐     ┌─────────────┐
│  category   │     │   product    │     │  account    │
├─────────────┤     ├──────────────┤     ├─────────────┤
│ id (PK)     │◀────│ category_id  │     │ id (PK)     │
│ name        │     │ id (PK)      │     │ username    │
│ description │     │ name         │     │ fullname    │
│ created_at  │     │ description  │     │ password    │
└─────────────┘     │ price        │     │ role        │
                    │ image        │     │ created_at  │
                    │ created_at   │     └──────┬──────┘
                    └──────┬───────┘            │
                           │                    │
                    ┌──────┴───────┐            │
                    │ order_details│     ┌──────┴──────┐
                    ├──────────────┤     │   orders    │
                    │ id (PK)      │     ├─────────────┤
                    │ order_id(FK) │────▶│ id (PK)     │
                    │ product_id   │     │ user_id(FK) │
                    │ quantity     │     │ name        │
                    │ price        │     │ phone       │
                    └──────────────┘     │ address     │
                                         │ total_amount│
                                         │ status      │
                                         │ created_at  │
                                         └─────────────┘
```

### 5.2 SQL Schema

```sql
-- Danh mục sản phẩm
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sản phẩm
CREATE TABLE product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL
);

-- Tài khoản
CREATE TABLE account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    fullname VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,        -- Lưu bcrypt hash
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Đơn hàng
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(12,2) DEFAULT 0,
    status ENUM('pending','confirmed','shipping','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES account(id) ON DELETE SET NULL
);

-- Chi tiết đơn hàng
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
);
```

### 5.3 Mật khẩu bcrypt

Mật khẩu được hash bằng `password_hash()` (bcrypt) trước khi lưu vào database:

```php
// Khi đăng ký
$hash = password_hash($password, PASSWORD_DEFAULT);
// Ví dụ: $2y$12$KH8Hz0SR4CzkdKOv6WcS5O...

// Khi đăng nhập
if (password_verify($password, $user->password)) {
    // Mật khẩu đúng
}
```

**Tại sao không lưu mật khẩu thuần (plaintext)?**
- Nếu database bị lộ, hacker không biết mật khẩu thật
- Bcrypt tự động thêm salt, chống rainbow table attack
- `password_verify()` so sánh an toàn, chống timing attack

---

## 6. Frontend tích hợp API

### 6.1 Kiến trúc Frontend

Frontend là **Single Page Application (SPA)** sử dụng Vanilla JavaScript:

```
index.html (SPA entry point)
    │
    ├── Tailwind CSS (CDN)        → Styling
    ├── Font Awesome (CDN)        → Icons
    ├── Chart.js (CDN)            → Biểu đồ
    │
    ├── js/utils/
    │   ├── formatter.js          → Format giá, ngày tháng
    │   ├── validator.js          → Validate form
    │   └── router.js             → Hash-based routing
    │
    ├── js/api/
    │   └── client.js             → HTTP client (Fetch API)
    │
    ├── js/state/
    │   ├── auth.js               → JWT state management
    │   └── cart.js               → Cart state (localStorage)
    │
    ├── js/components/
    │   ├── header.js             → Navigation
    │   ├── footer.js             → Footer
    │   ├── product-card.js       → Product card
    │   └── modal.js              → Modal dialogs
    │
    └── js/pages/                 → Các trang
        ├── home.js
        ├── products.js
        ├── product-detail.js
        ├── cart.js
        ├── checkout.js
        ├── login.js
        ├── register.js
        ├── profile.js
        └── admin/
            ├── dashboard.js
            ├── products.js
            ├── categories.js
            └── orders.js
```

### 6.2 Hash-based Routing

Frontend sử dụng hash routing (`#/path`) để điều hướng mà không reload trang:

```javascript
class Router {
    constructor() {
        this.routes = {};
        window.addEventListener('hashchange', () => this.navigate());
    }

    addRoute(path, handler) {
        this.routes[path] = handler;
        return this;
    }

    navigate() {
        const hash = window.location.hash.slice(1) || '/';
        const parts = hash.split('/').filter(Boolean);

        // Match route từ dài nhất đến ngắn nhất
        for (let i = parts.length; i > 0; i--) {
            const testPath = '/' + parts.slice(0, i).join('/');
            if (this.routes[testPath]) {
                this.routes[testPath](parts.slice(i));
                return;
            }
        }

        // Fallback về trang chủ
        this.routes['/']([]);
    }
}
```

### 6.3 API Client

```javascript
class ApiClient {
    constructor(baseURL) {
        this.baseURL = baseURL || 'http://localhost:8080/api';
    }

    async request(endpoint, options = {}) {
        // Tự động đính kèm JWT token
        const token = localStorage.getItem('token');
        const headers = {
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` })
        };

        const response = await fetch(`${this.baseURL}${endpoint}`, {
            ...options, headers
        });

        // Xử lý 401: tự động logout
        if (response.status === 401) {
            localStorage.removeItem('token');
            window.location.hash = '#/login';
            throw new Error('Phiên đăng nhập hết hạn');
        }

        return response.json();
    }

    get(endpoint)       { return this.request(endpoint); }
    post(endpoint, body){ return this.request(endpoint, { method: 'POST', body: JSON.stringify(body) }); }
    put(endpoint, body) { return this.request(endpoint, { method: 'PUT', body: JSON.stringify(body) }); }
    delete(endpoint)    { return this.request(endpoint, { method: 'DELETE' }); }
}
```

---

## 7. Kiểm thử API

### 7.1 Sử dụng cURL

#### Đăng nhập lấy token:
```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

Output:
```json
{"token":"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."}
```

#### Lấy danh sách sản phẩm (không cần token):
```bash
curl http://localhost:8080/api/product
```

#### Lấy sản phẩm theo ID:
```bash
curl http://localhost:8080/api/product/1
```

#### Tạo sản phẩm (cần token admin):
```bash
TOKEN="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."

curl -X POST http://localhost:8080/api/product \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"name":"Pixel 8 Pro","description":"Google Tensor G3","price":22990000,"category_id":1}'
```

#### Cập nhật sản phẩm:
```bash
curl -X PUT http://localhost:8080/api/product/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"price":27990000}'
```

#### Xóa sản phẩm:
```bash
curl -X DELETE http://localhost:8080/api/product/5 \
  -H "Authorization: Bearer $TOKEN"
```

#### Đặt hàng:
```bash
curl -X POST http://localhost:8080/api/order \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "name":"Nguyen Van A",
    "phone":"0901234567",
    "address":"123 Nguyen Trai, Q.1",
    "items":[{"product_id":1,"quantity":1,"price":29990000}]
  }'
```

#### Xem thống kê (admin):
```bash
curl http://localhost:8080/api/stats \
  -H "Authorization: Bearer $TOKEN"
```

### 7.2 Sử dụng Postman

1. Tạo collection mới: "TechShop API"
2. Thêm request cho mỗi endpoint
3. Đặt biến `{{token}}` trong Postman:
   - Tạo request Login, trong tab Tests thêm:
   ```javascript
   var jsonData = pm.response.json();
   pm.environment.set("token", jsonData.token);
   ```
   - Các request khác dùng header: `Authorization: Bearer {{token}}`

### 7.3 Sử dụng trình duyệt

Các endpoint GET có thể test trực tiếp trên trình duyệt:

- http://localhost:8080/api/product
- http://localhost:8080/api/category
- http://localhost:8080/api/product/1

---

## 8. Câu hỏi ôn tập

### Bài 5: RESTful API

1. **RESTful API là gì?** Nêu các nguyên tắc cơ bản của kiến trúc REST.

2. **HTTP Methods:** Sự khác biệt giữa GET, POST, PUT, DELETE? Cho ví dụ với API sản phẩm.

3. **Routing:** Giải thích cách file `index.php` phân tích URL `/api/product/5` và điều hướng đến `ProductApiController::show(5)`.

4. **Status Codes:** Khi nào trả về 200, 201, 401, 403, 404, 422, 500? Cho ví dụ cụ thể trong dự án.

5. **CORS:** Tại sao cần cấu hình CORS? Điều gì xảy ra nếu không có CORS headers?

6. **JSON Response:** Tại sao API cần set header `Content-Type: application/json`?

7. **CRUD:** Viết pseudocode cho một API Controller quản lý "Bài viết" (Post) với đầy đủ CRUD.

### Bài 6: JWT Authentication

1. **JWT là gì?** So sánh JWT với Session-based authentication. Ưu nhược điểm của mỗi cách?

2. **Cấu trúc JWT:** Mô tả 3 phần (Header, Payload, Signature) của một JWT token.

3. **Luồng xác thực:** Vẽ sơ đồ luồng: Client đăng nhập → nhận token → gửi token trong request tiếp theo → server verify.

4. **Chữ ký số:** Tại sao cần ký (sign) JWT token? Điều gì xảy ra nếu ai đó sửa payload?

5. **Secret Key:** Secret key được sử dụng ở đâu? Tại sao không nên hardcode secret key trong source code?

6. **Phân quyền:** Giải thích cách dự án kiểm tra `role === 'admin'` sau khi giải mã JWT. Endpoint nào cần quyền admin, endpoint nào không?

7. **Token Expiration:** Tại sao JWT cần có thời gian hết hạn (`exp`)? Điều gì xảy ra khi token hết hạn?

8. **Frontend Integration:** Frontend lưu JWT ở đâu? Tại sao? Token được gửi kèm request như thế nào?

9. **Bảo mật:** Nêu các rủi ro bảo mật khi sử dụng JWT và cách phòng tránh trong dự án.

---

## Phụ lục: Cài đặt thủ công (không dùng Docker)

### A. Cài đặt PHP + MySQL thủ công

```bash
# Cài PHP 8.0+ và MySQL
sudo apt install php8.2 php8.2-mysql php8.2-mbserver

# Tạo database
mysql -u root -p < database/init.sql

# Cài Composer dependencies
cd src
composer install

# Chạy PHP built-in server
php -S localhost:8080 -t src/
```

### B. Cấu hình `.htaccess` cho Apache

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

File `.htaccess` chuyển mọi URL không phải file/thư mục thật về `index.php` để router xử lý.

---

*Tài liệu được tạo cho dự án TechShop - COS340 HUTECH*
