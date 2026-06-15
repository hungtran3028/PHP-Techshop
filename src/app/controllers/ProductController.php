<?php
/**
 * ProductController - CRUD sản phẩm + Giỏ hàng + Đặt hàng
 * Bài 2: CRUD | Bài 3: Giỏ hàng, thanh toán
 */
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/models/OrderModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // =============================================
    // CRUD SẢN PHẨM (Bài 2)
    // =============================================

    /** Danh sách sản phẩm */
    public function index()
    {
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) $page = 1;
        $limit = 6; // 6 sản phẩm mỗi trang

        $categoryId = isset($_GET['category']) ? intval($_GET['category']) : null;
        if ($categoryId === 0) $categoryId = null;

        $keyword = isset($_GET['search']) ? trim($_GET['search']) : null;
        if ($keyword === '') $keyword = null;

        $products = $this->productModel->getProductsPaginated($page, $limit, $categoryId, $keyword);
        $totalProducts = $this->productModel->countProducts($categoryId, $keyword);
        $totalPages = ceil($totalProducts / $limit);
        if ($totalPages < 1) $totalPages = 1;

        $categories = (new CategoryModel($this->db))->getCategories();

        include 'app/views/product/list.php';
    }

    /** Chi tiết sản phẩm */
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    /** Form thêm sản phẩm (chỉ admin) */
    public function add()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        $categories = (new CategoryModel($this->db))->getCategories();
        include 'app/views/product/add.php';
    }

    /** Lưu sản phẩm mới */
    public function save()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            // Xử lý upload ảnh
            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                try {
                    $image = $this->uploadImage($_FILES['image']);
                } catch (Exception $e) {
                    $errors = ['image' => $e->getMessage()];
                    $categories = (new CategoryModel($this->db))->getCategories();
                    include 'app/views/product/add.php';
                    return;
                }
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            if (is_array($result)) {
                // Có lỗi validation
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                FlashHelper::setFlash('success', 'Thêm sản phẩm thành công!');
                header('Location: /Product');
                exit;
            }
        }
    }

    /** Form sửa sản phẩm */
    public function edit($id)
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    /** Cập nhật sản phẩm */
    public function update()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $product = $this->productModel->getProductById($id);
            $categories = (new CategoryModel($this->db))->getCategories();

            // Xử lý upload ảnh mới hoặc giữ ảnh cũ
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                try {
                    $image = $this->uploadImage($_FILES['image']);
                } catch (Exception $e) {
                    $errors = ['image' => $e->getMessage()];
                    if ($product) {
                        $product->name = $name;
                        $product->description = $description;
                        $product->price = $price;
                        $product->category_id = $category_id;
                    }
                    include 'app/views/product/edit.php';
                    return;
                }
            } else {
                $image = $_POST['existing_image'] ?? null;
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            if ($edit) {
                FlashHelper::setFlash('success', 'Cập nhật sản phẩm thành công!');
                header('Location: /Product');
                exit;
            } else {
                FlashHelper::setFlash('danger', 'Đã xảy ra lỗi khi cập nhật sản phẩm.');
                header('Location: /Product');
                exit;
            }
        }
    }

    /** Xóa sản phẩm */
    public function delete($id)
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        if ($this->productModel->deleteProduct($id)) {
            FlashHelper::setFlash('success', 'Xóa sản phẩm thành công!');
            header('Location: /Product');
            exit;
        } else {
            FlashHelper::setFlash('danger', 'Đã xảy ra lỗi khi xóa sản phẩm.');
            header('Location: /Product');
            exit;
        }
    }

    /** Upload ảnh sản phẩm */
    private function uploadImage($file)
    {
        $uploadDir = dirname(__DIR__, 2) . '/uploads';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
            throw new Exception("Không thể tạo thư mục lưu hình ảnh.");
        }

        if (!is_writable($uploadDir)) {
            throw new Exception("Thư mục lưu hình ảnh chưa có quyền ghi.");
        }

        // Tạo tên file unique
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $newFilename = uniqid('product_') . '.' . $extension;
        $targetFile = $uploadDir . '/' . $newFilename;
        $relativePath = 'uploads/' . $newFilename;

        // Kiểm tra file hợp lệ
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn (tối đa 10MB).");
        }
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif", "webp"])) {
            throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG, GIF và WEBP.");
        }

        if (!move_uploaded_file($file["tmp_name"], $targetFile)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }
        return $relativePath;
    }

    // =============================================
    // GIỎ HÀNG (Bài 3)
    // =============================================

    /** Thêm sản phẩm vào giỏ hàng */
    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        FlashHelper::setFlash('success', 'Đã thêm "' . $product->name . '" vào giỏ hàng!');
        header('Location: /Product/cart');
        exit;
    }

    /** Hiển thị giỏ hàng */
    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/cart.php';
    }

    /** Cập nhật số lượng trong giỏ */
    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $quantity = intval($_POST['quantity'] ?? 1);

            if ($id && isset($_SESSION['cart'][$id])) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$id]['quantity'] = $quantity;
                    FlashHelper::setFlash('success', 'Cập nhật số lượng thành công!');
                } else {
                    unset($_SESSION['cart'][$id]);
                    FlashHelper::setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
                }
            }
        }
        header('Location: /Product/cart');
        exit;
    }

    /** Xóa sản phẩm khỏi giỏ */
    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            FlashHelper::setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        }
        header('Location: /Product/cart');
        exit;
    }

    /** Trang thanh toán */
    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /Product/cart');
            exit;
        }
        include 'app/views/product/checkout.php';
    }

    /** Xử lý đặt hàng */
    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /Product/cart');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /Product/cart');
            exit;
        }

        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $userId = SessionHelper::getUserId();

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $orderModel = new OrderModel($this->db);
        $orderId = $orderModel->createOrder($name, $phone, $address, $userId, $totalAmount);

        if ($orderId) {
            foreach ($cart as $productId => $item) {
                $orderModel->addOrderDetail($orderId, $productId, $item['quantity'], $item['price']);
            }
            // Xóa giỏ hàng
            unset($_SESSION['cart']);
            FlashHelper::setFlash('success', 'Đặt hàng thành công!');
            include 'app/views/product/orderConfirmation.php';
        } else {
            FlashHelper::setFlash('danger', 'Đã xảy ra lỗi khi đặt hàng.');
            header('Location: /Product/cart');
            exit;
        }
    }
}
