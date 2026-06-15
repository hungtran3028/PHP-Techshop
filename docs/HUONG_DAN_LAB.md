# HƯỚNG DẪN 6 BÀI LAB - TECHSHOP E-COMMERCE
## Khóa học: COS340 - Lập trình Web với PHP

---

## MỤC LỤC

1. [Bài 1: Thiết lập MVC Pattern và Routing](#bai-1)
2. [Bài 2: Quản lý Database và CRUD Category](#bai-2)
3. [Bài 3: Quản lý Product với Upload File](#bai-3)
4. [Bài 4: Xác thực người dùng (Authentication)](#bai-4)
5. [Bài 5: Giỏ hàng và Thanh toán](#bai-5)
6. [Bài 6: RESTful API với JWT](#bai-6)

---

<a name="bai-1"></a>
## BÀI 1: THIẾT LẬP MVC PATTERN VÀ ROUTING

### Mục tiêu
- Hiểu kiến trúc MVC (Model-View-Controller)
- Xây dựng Front Controller với routing động
- Tạo controller và view cơ bản

### Lý thuyết

#### MVC là gì?
- **Model**: Xử lý dữ liệu và logic nghiệp vụ
- **View**: Giao diện hiển thị cho người dùng
- **Controller**: Điều phối giữa Model và View

#### Front Controller Pattern
- Một điểm vào duy nhất (`index.php`)
- Nhận mọi request và route đến controller phù hợp
- Sử dụng `.htaccess` để redirect

### Thực hành

#### Bước 1: Tạo cấu trúc thư mục

```
src/
├── index.php              # Front controller
├── app/
│   ├── controllers/       # Các controller
│   ├── models/           # Các model
│   └── views/            # Các view
└── .htaccess             # URL rewriting
```

#### Bước 2: Tạo .htaccess

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

**Giải thích:**
- Kiểm tra nếu file/folder không tồn tại
- Redirect mọi request về `index.php?url=...`


#### Bước 3: Tạo Front Controller (index.php)

```php
<?php
// Lấy URL từ query string
$url = isset($_GET['url']) ? $_GET['url'] : 'default';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Parse URL: controller/action/params
$controllerName = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'DefaultController';
$action = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

// Load controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    call_user_func_array([$controller, $action], $params);
} else {
    echo "Controller không tồn tại";
}
```

**Giải thích:**
- URL `/product/show/5` → Controller: `ProductController`, Action: `show`, Params: `[5]`
- Sử dụng `call_user_func_array()` để gọi method động

#### Bước 4: Tạo DefaultController

```php
<?php
// app/controllers/DefaultController.php
class DefaultController {
    public function index() {
        require_once 'app/views/home.php';
    }
}
```

#### Bước 5: Tạo View

```php
<!DOCTYPE html>
<html>
<head>
    <title>TechShop - Trang chủ</title>
</head>
<body>
    <h1>Chào mừng đến TechShop</h1>
</body>
</html>
```

### Kiểm tra
- Truy cập `http://localhost:8080/` → Hiển thị trang chủ
- Truy cập `http://localhost:8080/default/index` → Kết quả giống

### Bài tập
1. Tạo `AboutController` với action `index()` hiển thị trang giới thiệu
2. Tạo routing `/about` → hiển thị view about

---

<a name="bai-2"></a>
## BÀI 2: QUẢN LÝ DATABASE VÀ CRUD CATEGORY

### Mục tiêu
- Kết nối PHP với MySQL qua PDO
- Xây dựng Model class cơ bản
- Thực hiện CRUD (Create, Read, Update, Delete)

### Lý thuyết

#### PDO (PHP Data Objects)
- Lớp trừu tượng để kết nối database
- Hỗ trợ nhiều loại database (MySQL, PostgreSQL, SQLite...)
- Bảo vệ khỏi SQL Injection bằng Prepared Statements

#### Prepared Statements
```php
// SAI - dễ bị SQL Injection
$sql = "SELECT * FROM users WHERE id = " . $_GET['id'];

// ĐÚNG - an toàn
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
```

### Thực hành

#### Bước 1: Tạo Database class

```php
<?php
// app/config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "techshop";
    private $username = "root";
    private $password = "root123";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            echo "Lỗi kết nối: " . $e->getMessage();
        }
        return $this->conn;
    }
}
```

#### Bước 2: Tạo bảng Category

```sql
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT
);
```

#### Bước 3: Tạo Category Model

```php
<?php
// app/models/Category.php
class Category {
    private $conn;
    private $table_name = "category";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy tất cả danh mục
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 1 danh mục theo ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm danh mục
    public function create($name, $description) {
        $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    // Cập nhật danh mục
    public function update($id, $name, $description) {
        $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    // Xóa danh mục
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
```


#### Bước 4: Tạo CategoryController

```php
<?php
// app/controllers/CategoryController.php
require_once 'app/config/database.php';
require_once 'app/models/Category.php';

class CategoryController {
    private $db;
    private $category;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->category = new Category($this->db);
    }

    // Hiển thị danh sách
    public function index() {
        $categories = $this->category->getAll();
        require_once 'app/views/category/index.php';
    }

    // Hiển thị form thêm
    public function add() {
        require_once 'app/views/category/add.php';
    }

    // Xử lý thêm
    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            
            if ($this->category->create($name, $description)) {
                header('Location: /category/index');
            } else {
                echo "Lỗi khi thêm danh mục";
            }
        }
    }

    // Hiển thị form sửa
    public function edit($id) {
        $cat = $this->category->getById($id);
        require_once 'app/views/category/edit.php';
    }

    // Xử lý cập nhật
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            
            if ($this->category->update($id, $name, $description)) {
                header('Location: /category/index');
            }
        }
    }

    // Xóa
    public function delete($id) {
        if ($this->category->delete($id)) {
            header('Location: /category/index');
        }
    }
}
```

#### Bước 5: Tạo Views

**Danh sách (app/views/category/index.php):**
```php
<h1>Danh sách danh mục</h1>
<a href="/category/add">Thêm mới</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Mô tả</th>
        <th>Thao tác</th>
    </tr>
    <?php foreach($categories as $cat): ?>
    <tr>
        <td><?= $cat['id'] ?></td>
        <td><?= $cat['name'] ?></td>
        <td><?= $cat['description'] ?></td>
        <td>
            <a href="/category/edit/<?= $cat['id'] ?>">Sửa</a>
            <a href="/category/delete/<?= $cat['id'] ?>" onclick="return confirm('Xóa?')">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
```

**Form thêm (app/views/category/add.php):**
```php
<h1>Thêm danh mục</h1>
<form method="POST" action="/category/save">
    <label>Tên:</label>
    <input type="text" name="name" required><br>
    
    <label>Mô tả:</label>
    <textarea name="description"></textarea><br>
    
    <button type="submit">Lưu</button>
    <a href="/category/index">Hủy</a>
</form>
```

### Kiểm tra
- `/category/index` → Danh sách danh mục
- `/category/add` → Thêm danh mục mới
- `/category/edit/1` → Sửa danh mục ID 1
- `/category/delete/1` → Xóa danh mục ID 1

### Bài tập
1. Thêm validation: tên không được để trống, tối thiểu 3 ký tự
2. Hiển thị thông báo thành công sau khi thêm/sửa/xóa
3. Thêm phân trang nếu có nhiều hơn 10 danh mục

---

<a name="bai-3"></a>
## BÀI 3: QUẢN LÝ PRODUCT VỚI UPLOAD FILE

### Mục tiêu
- Xử lý upload file ảnh trong PHP
- Validate file upload (kích thước, định dạng)
- Quản lý sản phẩm với quan hệ Foreign Key

### Lý thuyết

#### Upload File trong PHP
- Sử dụng `$_FILES` superglobal
- Kiểm tra `$_FILES['file']['error']` để phát hiện lỗi
- Dùng `move_uploaded_file()` để lưu file

#### Foreign Key
- Liên kết giữa bảng `product` và `category`
- Đảm bảo tính toàn vẹn dữ liệu

### Thực hành

#### Bước 1: Tạo bảng Product

```sql
CREATE TABLE product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id)
);
```

#### Bước 2: Tạo Product Model

```php
<?php
// app/models/Product.php
class Product {
    private $conn;
    private $table_name = "product";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN category c ON p.category_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $price, $image, $category_id) {
        $query = "INSERT INTO " . $this->table_name . 
                 " (name, description, price, image, category_id) 
                 VALUES (:name, :description, :price, :image, :category_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':category_id', $category_id);
        return $stmt->execute();
    }

    public function update($id, $name, $description, $price, $image, $category_id) {
        $query = "UPDATE " . $this->table_name . 
                 " SET name = :name, description = :description, price = :price, 
                 image = :image, category_id = :category_id WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':category_id', $category_id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
```

<a name="bai-3"></a>
## BÀI 3: QUẢN LÝ PRODUCT VỚI UPLOAD FILE

### Mục tiêu
- Xử lý upload file ảnh trong PHP
- Validate file upload (kích thước, định dạng)
- Quản lý sản phẩm với quan hệ Foreign Key

### Lý thuyết

#### Upload File trong PHP
- Sử dụng `$_FILES` superglobal
- Kiểm tra `$_FILES['file']['error']` để phát hiện lỗi
- Dùng `move_uploaded_file()` để lưu file

#### Foreign Key
- Liên kết giữa bảng `product` và `category`
- Đảm bảo tính toàn vẹn dữ liệu

### Thực hành

#### Bước 1: Tạo bảng Product

```sql
CREATE TABLE product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id)
);
```

#### Bước 2: Tạo Product Model

```php
<?php
// app/models/Product.php
class Product {
    private $conn;
    private $table_name = "product";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN category c ON p.category_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $price, $image, $category_id) {
        $query = "INSERT INTO " . $this->table_name . 
                 " (name, description, price, image, category_id) 
                 VALUES (:name, :description, :price, :image, :category_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':category_id', $category_id);
        return $stmt->execute();
    }
}
```


#### Bước 3: Xử lý Upload trong ProductController

```php
<?php
// app/controllers/ProductController.php
class ProductController {
    private $product;
    private $category;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->product = new Product($db);
        $this->category = new Category($db);
    }

    public function add() {
        $categories = $this->category->getAll();
        require_once 'app/views/product/add.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            
            // Xử lý upload ảnh
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $filename = $_FILES['image']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                // Validate extension
                if (!in_array($ext, $allowed)) {
                    die('Định dạng file không hợp lệ');
                }
                
                // Validate size (max 10MB)
                if ($_FILES['image']['size'] > 10 * 1024 * 1024) {
                    die('File quá lớn (max 10MB)');
                }
                
                // Tạo tên file unique
                $image = time() . '_' . $filename;
                $target = 'uploads/' . $image;
                
                // Di chuyển file
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    die('Lỗi khi upload file');
                }
            }
            
            if ($this->product->create($name, $description, $price, $image, $category_id)) {
                header('Location: /product/index');
            }
        }
    }
}
```

**Giải thích:**
- `$_FILES['image']['error'] == 0` → Không có lỗi
- `pathinfo()` → Lấy extension
- `time() . '_'` → Tránh trùng tên file
- `move_uploaded_file()` → Di chuyển từ temp sang thư mục đích

#### Bước 4: Form thêm sản phẩm

```php
<!-- app/views/product/add.php -->
<h1>Thêm sản phẩm</h1>
<form method="POST" action="/product/save" enctype="multipart/form-data">
    <label>Tên sản phẩm:</label>
    <input type="text" name="name" required><br>
    
    <label>Mô tả:</label>
    <textarea name="description"></textarea><br>
    
    <label>Giá:</label>
    <input type="number" name="price" step="0.01" required><br>
    
    <label>Danh mục:</label>
    <select name="category_id" required>
        <option value="">-- Chọn --</option>
        <?php foreach($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
        <?php endforeach; ?>
    </select><br>
    
    <label>Ảnh:</label>
    <input type="file" name="image" accept="image/*"><br>
    
    <button type="submit">Lưu</button>
</form>
```

**Lưu ý:** `enctype="multipart/form-data"` bắt buộc khi upload file

#### Bước 5: Hiển thị ảnh trong danh sách

```php
<!-- app/views/product/index.php -->
<table border="1">
    <tr>
        <th>Ảnh</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Danh mục</th>
    </tr>
    <?php foreach($products as $p): ?>
    <tr>
        <td>
            <?php if($p['image']): ?>
            <img src="/uploads/<?= $p['image'] ?>" width="50">
            <?php endif; ?>
        </td>
        <td><?= $p['name'] ?></td>
        <td><?= number_format($p['price']) ?> VNĐ</td>
        <td><?= $p['category_name'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
```

### Kiểm tra
- Tạo thư mục `uploads/` với quyền ghi
- Thêm sản phẩm có ảnh → Kiểm tra file trong `uploads/`
- Xem danh sách → Ảnh hiển thị đúng

### Bài tập
1. Thêm chức năng xóa ảnh cũ khi cập nhật sản phẩm
2. Resize ảnh về kích thước chuẩn (sử dụng GD library)
3. Validate: giá phải > 0

---

<a name="bai-4"></a>
## BÀI 4: XÁC THỰC NGƯỜI DÙNG (AUTHENTICATION)

### Mục tiêu
- Xây dựng hệ thống đăng ký/đăng nhập
- Sử dụng Session để lưu trạng thái đăng nhập
- Bảo mật mật khẩu với hashing
- Phân quyền Admin/User

### Lý thuyết

#### Session trong PHP
- Lưu dữ liệu người dùng trên server
- Session ID được lưu trong cookie trên client
- Khởi động: `session_start()`
- Lưu: `$_SESSION['key'] = value`
- Xóa: `session_destroy()`

#### Password Hashing
```php
// Hash mật khẩu
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Verify mật khẩu
if (password_verify($input, $hashed)) {
    // Đúng
}
```

**Tuyệt đối KHÔNG lưu mật khẩu plain text!**

### Thực hành

#### Bước 1: Tạo bảng Account

```sql
CREATE TABLE account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);
```

#### Bước 2: Tạo Account Model

```php
<?php
// app/models/Account.php
class Account {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $fullname, $password) {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO " . $this->table_name . 
                 " (username, fullname, password) VALUES (:username, :fullname, :password)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':password', $hashed);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            // Username đã tồn tại
            return false;
        }
    }

    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
```

#### Bước 3: AccountController

```php
<?php
// app/controllers/AccountController.php
class AccountController {
    private $account;

    public function __construct() {
        session_start(); // Bắt đầu session
        $database = new Database();
        $db = $database->getConnection();
        $this->account = new Account($db);
    }

    public function register() {
        require_once 'app/views/account/register.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $fullname = $_POST['fullname'];
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];
            
            // Validate
            if ($password !== $confirm) {
                die('Mật khẩu không khớp');
            }
            
            if (strlen($password) < 6) {
                die('Mật khẩu phải có ít nhất 6 ký tự');
            }
            
            if ($this->account->register($username, $fullname, $password)) {
                header('Location: /account/login');
            } else {
                die('Username đã tồn tại');
            }
        }
    }

    public function login() {
        require_once 'app/views/account/login.php';
    }

    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            $user = $this->account->login($username, $password);
            
            if ($user) {
                // Lưu thông tin vào session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];
                
                header('Location: /');
            } else {
                die('Sai username hoặc password');
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /account/login');
    }
}
```


#### Bước 4: Form đăng ký và đăng nhập

**Đăng ký (app/views/account/register.php):**
```php
<h1>Đăng ký tài khoản</h1>
<form method="POST" action="/account/save">
    <label>Username:</label>
    <input type="text" name="username" required><br>
    
    <label>Họ tên:</label>
    <input type="text" name="fullname" required><br>
    
    <label>Mật khẩu:</label>
    <input type="password" name="password" required><br>
    
    <label>Xác nhận mật khẩu:</label>
    <input type="password" name="confirm_password" required><br>
    
    <button type="submit">Đăng ký</button>
</form>
<p>Đã có tài khoản? <a href="/account/login">Đăng nhập</a></p>
```

**Đăng nhập (app/views/account/login.php):**
```php
<h1>Đăng nhập</h1>
<form method="POST" action="/account/checkLogin">
    <label>Username:</label>
    <input type="text" name="username" required><br>
    
    <label>Mật khẩu:</label>
    <input type="password" name="password" required><br>
    
    <button type="submit">Đăng nhập</button>
</form>
<p>Chưa có tài khoản? <a href="/account/register">Đăng ký</a></p>
```

#### Bước 5: Bảo vệ trang với Session

**Tạo SessionHelper:**
```php
<?php
// app/helpers/SessionHelper.php
class SessionHelper {
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /account/login');
            exit;
        }
    }
    
    public static function requireAdmin() {
        self::requireLogin();
        if ($_SESSION['role'] !== 'admin') {
            die('Bạn không có quyền truy cập');
        }
    }
    
    public static function getUser() {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'fullname' => $_SESSION['fullname'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
}
```

**Sử dụng trong Controller:**
```php
public function add() {
    SessionHelper::requireAdmin(); // Chỉ admin mới được thêm
    // ... code
}
```

#### Bước 6: Hiển thị thông tin user trên header

```php
<!-- app/views/layouts/header.php -->
<?php
session_start();
$user = SessionHelper::getUser();
?>
<header>
    <h1>TechShop</h1>
    <?php if(SessionHelper::isLoggedIn()): ?>
        <p>Xin chào, <?= $user['fullname'] ?> 
        <?php if($user['role'] == 'admin'): ?>
            <span style="color:red">[Admin]</span>
        <?php endif; ?>
        | <a href="/account/logout">Đăng xuất</a></p>
    <?php else: ?>
        <a href="/account/login">Đăng nhập</a> | 
        <a href="/account/register">Đăng ký</a>
    <?php endif; ?>
</header>
```

### Kiểm tra
1. Đăng ký tài khoản mới
2. Đăng nhập → Session được tạo
3. Kiểm tra quyền admin (sửa role trong database)
4. Logout → Session bị xóa

### Bài tập
1. Thêm "Remember Me" với cookie
2. Giới hạn số lần đăng nhập sai
3. Thêm chức năng đổi mật khẩu
4. Thêm validation: username chỉ chứa chữ và số

---

<a name="bai-5"></a>
## BÀI 5: GIỎ HÀNG VÀ THANH TOÁN

### Mục tiêu
- Xây dựng giỏ hàng lưu trong Session
- Thêm/sửa/xóa sản phẩm trong giỏ
- Xử lý thanh toán và tạo đơn hàng

### Lý thuyết

#### Giỏ hàng trong Session
- Lưu dạng mảng: `$_SESSION['cart'][$product_id] = $quantity`
- Ưu điểm: Đơn giản, không cần database
- Nhược điểm: Mất khi xóa session

#### Cấu trúc đơn hàng
- Bảng `orders`: Thông tin đơn hàng (user, địa chỉ, tổng tiền)
- Bảng `order_details`: Chi tiết sản phẩm trong đơn

### Thực hành

#### Bước 1: Tạo bảng Orders

```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES account(id)
);

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);
```

#### Bước 2: Thêm vào giỏ (ProductController)

```php
public function addToCart($product_id) {
    SessionHelper::requireLogin();
    
    $product = $this->product->getById($product_id);
    if (!$product) {
        die('Sản phẩm không tồn tại');
    }
    
    // Khởi tạo giỏ hàng nếu chưa có
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Thêm hoặc tăng số lượng
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => 1
        ];
    }
    
    header('Location: /product/cart');
}

public function cart() {
    SessionHelper::requireLogin();
    $cart = $_SESSION['cart'] ?? [];
    require_once 'app/views/product/cart.php';
}

public function updateCart() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $quantities = $_POST['quantity'];
        
        foreach ($quantities as $product_id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id]['quantity'] = $qty;
            }
        }
        
        header('Location: /product/cart');
    }
}

public function removeFromCart($product_id) {
    unset($_SESSION['cart'][$product_id]);
    header('Location: /product/cart');
}
```


#### Bước 3: View giỏ hàng

```php
<!-- app/views/product/cart.php -->
<h1>Giỏ hàng của bạn</h1>

<?php if (empty($cart)): ?>
    <p>Giỏ hàng trống</p>
    <a href="/product/index">Tiếp tục mua sắm</a>
<?php else: ?>
    <form method="POST" action="/product/updateCart">
        <table border="1">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Xóa</th>
            </tr>
            <?php 
            $total = 0;
            foreach($cart as $id => $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><img src="/uploads/<?= $item['image'] ?>" width="50"></td>
                <td><?= $item['name'] ?></td>
                <td><?= number_format($item['price']) ?> VNĐ</td>
                <td>
                    <input type="number" name="quantity[<?= $id ?>]" 
                           value="<?= $item['quantity'] ?>" min="1">
                </td>
                <td><?= number_format($subtotal) ?> VNĐ</td>
                <td>
                    <a href="/product/removeFromCart/<?= $id ?>" 
                       onclick="return confirm('Xóa?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4"><strong>Tổng cộng</strong></td>
                <td colspan="2"><strong><?= number_format($total) ?> VNĐ</strong></td>
            </tr>
        </table>
        <button type="submit">Cập nhật giỏ hàng</button>
        <a href="/product/checkout">Thanh toán</a>
    </form>
<?php endif; ?>
```

#### Bước 4: Tạo Order Model

```php
<?php
// app/models/Order.php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $name, $phone, $address, $total_amount, $cart) {
        try {
            $this->conn->beginTransaction();
            
            // Tạo order
            $query = "INSERT INTO orders (user_id, name, phone, address, total_amount) 
                      VALUES (:user_id, :name, :phone, :address, :total_amount)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                'user_id' => $user_id,
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'total_amount' => $total_amount
            ]);
            
            $order_id = $this->conn->lastInsertId();
            
            // Tạo order details
            $query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $this->conn->prepare($query);
            
            foreach ($cart as $product_id => $item) {
                $stmt->execute([
                    'order_id' => $order_id,
                    'product_id' => $product_id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }
            
            $this->conn->commit();
            return $order_id;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
```

#### Bước 5: Xử lý Checkout

```php
// ProductController
public function checkout() {
    SessionHelper::requireLogin();
    $cart = $_SESSION['cart'] ?? [];
    
    if (empty($cart)) {
        header('Location: /product/cart');
        exit;
    }
    
    $user = SessionHelper::getUser();
    require_once 'app/views/product/checkout.php';
}

public function processCheckout() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $cart = $_SESSION['cart'];
        
        // Tính tổng tiền
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $database = new Database();
        $db = $database->getConnection();
        $order = new Order($db);
        
        $user = SessionHelper::getUser();
        $order_id = $order->create($user['id'], $name, $phone, $address, $total, $cart);
        
        if ($order_id) {
            // Xóa giỏ hàng
            unset($_SESSION['cart']);
            header('Location: /order/show/' . $order_id);
        } else {
            die('Lỗi khi tạo đơn hàng');
        }
    }
}
```


#### Bước 6: Form thanh toán

```php
<!-- app/views/product/checkout.php -->
<h1>Thanh toán</h1>
<form method="POST" action="/product/processCheckout">
    <h3>Thông tin người nhận</h3>
    
    <label>Họ tên:</label>
    <input type="text" name="name" value="<?= $user['fullname'] ?>" required><br>
    
    <label>Số điện thoại:</label>
    <input type="tel" name="phone" required><br>
    
    <label>Địa chỉ giao hàng:</label>
    <textarea name="address" required></textarea><br>
    
    <h3>Đơn hàng của bạn</h3>
    <table border="1">
        <tr>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php 
        $total = 0;
        foreach($cart as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($subtotal) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2"><strong>Tổng cộng</strong></td>
            <td><strong><?= number_format($total) ?> VNĐ</strong></td>
        </tr>
    </table>
    
    <button type="submit">Đặt hàng</button>
    <a href="/product/cart">Quay lại giỏ hàng</a>
</form>
```

### Kiểm tra
1. Thêm sản phẩm vào giỏ hàng
2. Cập nhật số lượng, xóa sản phẩm
3. Thanh toán → Tạo order trong database
4. Kiểm tra bảng `orders` và `order_details`

### Bài tập
1. Thêm chức năng áp dụng mã giảm giá
2. Hiển thị lịch sử đơn hàng của user
3. Admin có thể cập nhật trạng thái đơn hàng
4. Gửi email xác nhận sau khi đặt hàng

---


#### Bước 6: Form thanh toán

```php
<!-- app/views/product/checkout.php -->
<h1>Thanh toán</h1>
<form method="POST" action="/product/processCheckout">
    <h3>Thông tin người nhận</h3>
    
    <label>Họ tên:</label>
    <input type="text" name="name" value="<?= $user['fullname'] ?>" required><br>
    
    <label>Số điện thoại:</label>
    <input type="tel" name="phone" required><br>
    
    <label>Địa chỉ giao hàng:</label>
    <textarea name="address" required></textarea><br>
    
    <h3>Đơn hàng của bạn</h3>
    <table border="1">
        <tr>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php 
        $total = 0;
        foreach($cart as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($subtotal) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2"><strong>Tổng cộng</strong></td>
            <td><strong><?= number_format($total) ?> VNĐ</strong></td>
        </tr>
    </table>
    
    <button type="submit">Đặt hàng</button>
    <a href="/product/cart">Quay lại giỏ hàng</a>
</form>
```

### Kiểm tra
1. Thêm sản phẩm vào giỏ hàng
2. Cập nhật số lượng, xóa sản phẩm
3. Thanh toán → Tạo order trong database
4. Kiểm tra bảng `orders` và `order_details`

### Bài tập
1. Thêm chức năng áp dụng mã giảm giá
2. Hiển thị lịch sử đơn hàng của user
3. Admin có thể cập nhật trạng thái đơn hàng
4. Gửi email xác nhận sau khi đặt hàng

---

<a name="bai-6"></a>
## BÀI 6: RESTFUL API VỚI JWT

### Mục tiêu
- Hiểu kiến trúc RESTful API
- Xử lý các HTTP methods (GET, POST, PUT, DELETE)
- Xác thực API với JWT (JSON Web Token)
- Trả về dữ liệu JSON

### Lý thuyết

#### RESTful API
Sử dụng HTTP methods để thao tác resource:
- **GET** - Lấy dữ liệu
- **POST** - Tạo mới
- **PUT** - Cập nhật
- **DELETE** - Xóa

#### JWT (JSON Web Token)
- Token dạng: `header.payload.signature`
- Không cần lưu session trên server
- Client gửi token qua header: `Authorization: Bearer <token>`

#### Cấu trúc Response JSON
```json
{
    "success": true,
    "message": "Lấy dữ liệu thành công",
    "data": [...]
}
```

### Thực hành

#### Bước 1: Cài đặt JWT Library

```bash
composer require firebase/php-jwt
```

#### Bước 2: Tạo JWTHandler

```php
<?php
// app/utils/JWTHandler.php
require_once __DIR__ . '/../../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler {
    private static $secret_key = "your_secret_key_here"; // Đổi trong production
    private static $algorithm = "HS256";
    
    // Tạo token
    public static function encode($data) {
        $issuedAt = time();
        $expire = $issuedAt + (60 * 60 * 24); // 24 giờ
        
        $payload = array(
            "iat" => $issuedAt,
            "exp" => $expire,
            "data" => $data
        );
        
        return JWT::encode($payload, self::$secret_key, self::$algorithm);
    }
    
    // Giải mã token
    public static function decode($token) {
        try {
            $decoded = JWT::decode($token, new Key(self::$secret_key, self::$algorithm));
            return $decoded->data;
        } catch (Exception $e) {
            return false;
        }
    }
}
```

#### Bước 3: API Authentication

```php
<?php
// app/controllers/AuthApiController.php
require_once 'app/utils/JWTHandler.php';

class AuthApiController {
    private $account;
    
    public function __construct() {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->getConnection();
        $this->account = new Account($db);
    }
    
    public function login() {
        // Lấy dữ liệu JSON từ request
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['username']) || !isset($input['password'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Thiếu username hoặc password'
            ]);
            return;
        }
        
        $user = $this->account->login($input['username'], $input['password']);
        
        if ($user) {
            // Tạo JWT token
            $token = JWTHandler::encode([
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Đăng nhập thành công',
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'fullname' => $user['fullname'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Sai username hoặc password'
            ]);
        }
    }
}
```


#### Bước 4: Product API Controller

```php
<?php
// app/controllers/ProductApiController.php
class ProductApiController {
    private $product;
    private $user;
    
    public function __construct() {
        header('Content-Type: application/json');
        $database = new Database();
        $db = $database->getConnection();
        $this->product = new Product($db);
        
        // Authenticate cho các route cần bảo vệ
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->authenticate();
        }
    }
    
    private function authenticate() {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
            exit;
        }
        
        // Lấy token từ "Bearer <token>"
        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $this->user = JWTHandler::decode($token);
        
        if (!$this->user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Token không hợp lệ']);
            exit;
        }
    }
    
    private function requireAdmin() {
        if ($this->user->role !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
            exit;
        }
    }
    
    // GET /api/product
    public function index() {
        $products = $this->product->getAll();
        echo json_encode([
            'success' => true,
            'data' => $products
        ]);
    }
    
    // GET /api/product/5
    public function show($id) {
        $product = $this->product->getById($id);
        
        if ($product) {
            echo json_encode([
                'success' => true,
                'data' => $product
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm'
            ]);
        }
    }
    
    // POST /api/product
    public function store() {
        $this->requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($this->product->create(
            $input['name'],
            $input['description'],
            $input['price'],
            $input['image'] ?? '',
            $input['category_id']
        )) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Tạo sản phẩm thành công'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi khi tạo sản phẩm'
            ]);
        }
    }
    
    // PUT /api/product/5
    public function update($id) {
        $this->requireAdmin();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($this->product->update(
            $id,
            $input['name'],
            $input['description'],
            $input['price'],
            $input['image'] ?? '',
            $input['category_id']
        )) {
            echo json_encode([
                'success' => true,
                'message' => 'Cập nhật thành công'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi khi cập nhật'
            ]);
        }
    }
    
    // DELETE /api/product/5
    public function destroy($id) {
        $this->requireAdmin();
        
        if ($this->product->delete($id)) {
            echo json_encode([
                'success' => true,
                'message' => 'Xóa thành công'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi khi xóa'
            ]);
        }
    }
}
```


#### Bước 5: Routing API trong index.php

```php
// index.php - Thêm routing cho API
if (strpos($url[0], 'api') === 0) {
    // API routing
    array_shift($url); // Bỏ "api"
    
    $resource = !empty($url[0]) ? $url[0] : '';
    $id = isset($url[1]) && is_numeric($url[1]) ? $url[1] : null;
    
    $controllerName = ucfirst($resource) . 'ApiController';
    $controllerFile = 'app/controllers/' . $controllerName . '.php';
    
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerName();
        
        // Map HTTP method to action
        $method = $_SERVER['REQUEST_METHOD'];
        switch ($method) {
            case 'GET':
                $action = $id ? 'show' : 'index';
                break;
            case 'POST':
                $action = 'store';
                break;
            case 'PUT':
                $action = 'update';
                break;
            case 'DELETE':
                $action = 'destroy';
                break;
            default:
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
                exit;
        }
        
        $params = $id ? [$id] : [];
        call_user_func_array([$controller, $action], $params);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'API endpoint not found']);
    }
    exit;
}
```

#### Bước 6: Test API với cURL hoặc Postman

**Login để lấy token:**
```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"123456"}'
```

Response:
```json
{
  "success": true,
  "message": "Đăng nhập thành công",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {...}
}
```

**Lấy danh sách sản phẩm:**
```bash
curl -X GET http://localhost:8080/api/product
```

**Tạo sản phẩm mới (cần token):**
```bash
curl -X POST http://localhost:8080/api/product \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "iPhone 15",
    "description": "Smartphone mới nhất",
    "price": 25000000,
    "category_id": 1
  }'
```

**Cập nhật sản phẩm:**
```bash
curl -X PUT http://localhost:8080/api/product/5 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "iPhone 15 Pro",
    "description": "Updated",
    "price": 30000000,
    "category_id": 1
  }'
```

**Xóa sản phẩm:**
```bash
curl -X DELETE http://localhost:8080/api/product/5 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Test với Postman

1. Tạo collection mới "TechShop API"
2. Thêm request "Login" → Lưu token vào Environment
3. Thêm các request CRUD với header `Authorization: Bearer {{token}}`

### Kiểm tra
1. Login qua API → Nhận token
2. GET /api/product → Lấy danh sách
3. POST /api/product (không token) → Lỗi 401
4. POST /api/product (có token admin) → Tạo thành công
5. PUT/DELETE → Chỉ admin mới được phép

### Bài tập
1. Thêm API cho Category
2. Thêm phân trang cho API (limit, offset)
3. Thêm tìm kiếm sản phẩm qua query parameter
4. Thêm rate limiting (giới hạn số request)
5. Log tất cả API request vào file

---

## PHỤ LỤC

### Cấu trúc thư mục hoàn chỉnh

```
techshop/
├── database/
│   └── init.sql
├── src/
│   ├── index.php
│   ├── .htaccess
│   ├── uploads/
│   ├── app/
│   │   ├── config/
│   │   │   └── database.php
│   │   ├── controllers/
│   │   │   ├── DefaultController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ProductController.php
│   │   │   ├── AccountController.php
│   │   │   ├── OrderController.php
│   │   │   ├── AuthApiController.php
│   │   │   └── ProductApiController.php
│   │   ├── models/
│   │   │   ├── Category.php
│   │   │   ├── Product.php
│   │   │   ├── Account.php
│   │   │   └── Order.php
│   │   ├── views/
│   │   │   ├── layouts/
│   │   │   ├── category/
│   │   │   ├── product/
│   │   │   ├── account/
│   │   │   └── order/
│   │   ├── helpers/
│   │   │   └── SessionHelper.php
│   │   └── utils/
│   │       └── JWTHandler.php
│   ├── vendor/
│   └── composer.json
├── docker-compose.yml
└── Dockerfile
```

### Checklist hoàn thành

- [ ] Bài 1: MVC Pattern và Routing
- [ ] Bài 2: CRUD Category với PDO
- [ ] Bài 3: CRUD Product với Upload
- [ ] Bài 4: Authentication với Session
- [ ] Bài 5: Giỏ hàng và Checkout
- [ ] Bài 6: RESTful API với JWT

### Tài liệu tham khảo

- PHP Manual: https://www.php.net/manual/en/
- PDO: https://www.php.net/manual/en/book.pdo.php
- JWT: https://jwt.io/
- RESTful API: https://restfulapi.net/

---

**Chúc các bạn học tốt!** 🚀

