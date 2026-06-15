<?php
/**
 * CategoryApiController - RESTful API cho danh mục sản phẩm
 */
require_once 'app/config/database.php';
require_once 'app/models/CategoryModel.php';

class CategoryApiController
{
    private $db;
    private $categoryModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
        header('Content-Type: application/json; charset=utf-8');
    }

    /** GET /api/category */
    public function index()
    {
        try {
            $categories = $this->categoryModel->getCategories();
            $this->response(200, $categories);
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /** GET /api/category/{id} */
    public function show($id)
    {
        try {
            $category = $this->categoryModel->getCategoryById($id);
            if ($category) {
                $this->response(200, $category);
            } else {
                $this->response(404, ['message' => 'Không tìm thấy danh mục']);
            }
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server']);
        }
    }

    /** POST /api/category */
    public function store()
    {
        $user = $this->authenticate();
        if (!$user) {
            return;
        }

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';

        $result = $this->categoryModel->addCategory($name, $description);
        if (is_array($result)) {
            $this->response(422, ['errors' => $result]);
        } else {
            $this->response(201, ['message' => 'Tạo danh mục thành công']);
        }
    }

    /** PUT /api/category/{id} */
    public function update($id)
    {
        $user = $this->authenticate();
        if (!$user) {
            return;
        }

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            $this->response(404, ['message' => 'Không tìm thấy danh mục']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        $name = $data['name'] ?? $category->name;
        $description = $data['description'] ?? $category->description;

        if ($this->categoryModel->updateCategory($id, $name, $description)) {
            $this->response(200, ['message' => 'Cập nhật danh mục thành công']);
        } else {
            $this->response(500, ['message' => 'Lỗi cập nhật danh mục']);
        }
    }

    /** DELETE /api/category/{id} */
    public function destroy($id)
    {
        $user = $this->authenticate();
        if (!$user) {
            return;
        }

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            $this->response(404, ['message' => 'Không tìm thấy danh mục']);
            return;
        }

        if ($this->categoryModel->deleteCategory($id)) {
            $this->response(200, ['message' => 'Xóa danh mục thành công']);
        } else {
            $this->response(500, ['message' => 'Lỗi khi xóa danh mục']);
        }
    }

    private function authenticate()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $this->response(401, ['message' => 'Token không được cung cấp. Vui lòng đăng nhập.']);
            return null;
        }

        try {
            require_once 'app/utils/JWTHandler.php';
            $jwtHandler = new JWTHandler();
            $decoded = $jwtHandler->decode($matches[1]);
            return json_decode(json_encode($decoded), true);
        } catch (Exception $e) {
            $this->response(401, ['message' => 'Token không hợp lệ hoặc đã hết hạn: ' . $e->getMessage()]);
            return null;
        }
    }

    private function response($statusCode, $data)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}

