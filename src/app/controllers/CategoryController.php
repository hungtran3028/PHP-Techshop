<?php
/**
 * CategoryController - CRUD Danh mục
 * Bài 2: Quản lý danh mục sản phẩm
 */
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    /** Danh sách danh mục */
    public function index()
    {
        $this->list();
    }

    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    /** Form thêm danh mục */
    public function add()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        include 'app/views/category/add.php';
    }

    /** Lưu danh mục mới */
    public function save()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            $result = $this->categoryModel->addCategory($name, $description);

            if (is_array($result)) {
                $errors = $result;
                include 'app/views/category/add.php';
            } else {
                header('Location: /Category');
                exit;
            }
        }
    }

    /** Form sửa danh mục */
    public function edit($id)
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            include 'app/views/category/edit.php';
        } else {
            echo "Không tìm thấy danh mục.";
        }
    }

    /** Cập nhật danh mục */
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

            if ($this->categoryModel->updateCategory($id, $name, $description)) {
                header('Location: /Category');
                exit;
            } else {
                echo "Lỗi khi cập nhật danh mục.";
            }
        }
    }

    /** Xóa danh mục */
    public function delete($id)
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: /Category');
            exit;
        } else {
            echo "Lỗi khi xóa danh mục.";
        }
    }
}
