<?php
/**
 * ProductApiController - RESTful API cho Sản phẩm
 * Bài 5: API cơ bản | Bài 6: JWT bảo mật
 */
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

class ProductApiController
{
    private $db;
    private $productModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        header('Content-Type: application/json; charset=utf-8');
    }

    /**
     * GET /api/product - Lấy tất cả sản phẩm
     */
    public function index()
    {
        try {
            $products = $this->productModel->getProducts();
            $this->response(200, $products);
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /**
     * GET /api/product/{id} - Lấy sản phẩm theo ID
     */
    public function show($id)
    {
        try {
            $product = $this->productModel->getProductById($id);
            if ($product) {
                $this->response(200, $product);
            } else {
                $this->response(404, ['message' => 'Không tìm thấy sản phẩm']);
            }
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server']);
        }
    }

    /**
     * POST /api/product - Tạo sản phẩm (Yêu cầu JWT)
     */
    public function store()
    {
        // Xác thực JWT
        $user = $this->authenticate();
        if (!$user) return;

        // Kiểm tra quyền admin
        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;
        $image = $data['image'] ?? null;

        $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

        if (is_array($result)) {
            $this->response(422, ['errors' => $result]);
        } else {
            $this->response(201, ['message' => 'Tạo sản phẩm thành công']);
        }
    }

    /**
     * PUT /api/product/{id} - Cập nhật sản phẩm (Yêu cầu JWT)
     */
    public function update($id)
    {
        $user = $this->authenticate();
        if (!$user) return;

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            $this->response(404, ['message' => 'Không tìm thấy sản phẩm']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? $product->name;
        $description = $data['description'] ?? $product->description;
        $price = $data['price'] ?? $product->price;
        $category_id = $data['category_id'] ?? $product->category_id;
        $image = $data['image'] ?? $product->image;

        if ($this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image)) {
            $this->response(200, ['message' => 'Cập nhật sản phẩm thành công']);
        } else {
            $this->response(500, ['message' => 'Lỗi cập nhật sản phẩm']);
        }
    }

    /**
     * DELETE /api/product/{id} - Xóa sản phẩm (Yêu cầu JWT)
     */
    public function destroy($id)
    {
        $user = $this->authenticate();
        if (!$user) return;

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            $this->response(404, ['message' => 'Không tìm thấy sản phẩm']);
            return;
        }

        if ($this->productModel->deleteProduct($id)) {
            $this->response(200, ['message' => 'Xóa sản phẩm thành công']);
        } else {
            $this->response(500, ['message' => 'Lỗi khi xóa sản phẩm']);
        }
    }

    /**
     * Xác thực JWT Token từ Authorization header
     */
    private function authenticate()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $this->response(401, ['message' => 'Token không được cung cấp. Vui lòng đăng nhập.']);
            return null;
        }

        $token = $matches[1];

        try {
            require_once 'app/utils/JWTHandler.php';
            $jwtHandler = new JWTHandler();
            $decoded = $jwtHandler->decode($token);
            return json_decode(json_encode($decoded), true);
        } catch (Exception $e) {
            $this->response(401, ['message' => 'Token không hợp lệ hoặc đã hết hạn: ' . $e->getMessage()]);
            return null;
        }
    }

    /**
     * Trả response chuẩn JSON
     */
    private function response($statusCode, $data)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
