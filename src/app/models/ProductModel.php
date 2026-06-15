<?php
/**
 * ProductModel - Quản lý dữ liệu sản phẩm
 * Bài 2: CRUD sản phẩm với MySQL
 */
class ProductModel
{
    private $conn;
    private $table_name = "product";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /** Lấy tất cả sản phẩm (JOIN category) */
    public function getProducts()
    {
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.category_id,
                         c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /** Lấy sản phẩm theo ID */
    public function getProductById($id)
    {
        $query = "SELECT p.*, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /** Thêm sản phẩm mới (có validate) */
    public function addProduct($name, $description, $price, $category_id, $image = null)
    {
        $errors = [];
        if (empty($name)) {
            $errors['name'] = 'Tên sản phẩm không được để trống.';
        } elseif (mb_strlen($name) < 10 || mb_strlen($name) > 100) {
            $errors['name'] = 'Tên sản phẩm phải có từ 10 đến 100 ký tự.';
        }
        if (empty($description)) {
            $errors['description'] = 'Mô tả không được để trống.';
        }
        if (!is_numeric($price) || $price <= 0) {
            $errors['price'] = 'Giá phải là số dương lớn hơn 0.';
        }
        if (count($errors) > 0) {
            return $errors;
        }

        $query = "INSERT INTO " . $this->table_name .
            " (name, description, price, category_id, image) 
             VALUES (:name, :description, :price, :category_id, :image)";
        $stmt = $this->conn->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = floatval($price);
        $category_id = $category_id ? intval($category_id) : null;

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    /** Cập nhật sản phẩm */
    public function updateProduct($id, $name, $description, $price, $category_id, $image = null)
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, 
                      category_id=:category_id, image=:image 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        $price = floatval($price);
        $category_id = $category_id ? intval($category_id) : null;

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    /** Xóa sản phẩm */
    public function deleteProduct($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /** Lấy sản phẩm theo danh mục */
    public function getProductsByCategory($category_id)
    {
        $query = "SELECT p.*, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.category_id = :category_id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /** Đếm tổng số sản phẩm (hỗ trợ lọc theo danh mục và tìm kiếm) */
    public function countProducts($categoryId = null, $keyword = null)
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE 1=1";
        if ($categoryId) {
            $query .= " AND category_id = :category_id";
        }
        if ($keyword) {
            $query .= " AND (name LIKE :keyword OR description LIKE :keyword)";
        }

        $stmt = $this->conn->prepare($query);

        if ($categoryId) {
            $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        }
        if ($keyword) {
            $keywordParam = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $keywordParam);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return $row ? (int)$row->total : 0;
    }

    /** Lấy sản phẩm phân trang (hỗ trợ lọc theo danh mục và tìm kiếm) */
    public function getProductsPaginated($page, $limit, $categoryId = null, $keyword = null)
    {
        $offset = ($page - 1) * $limit;
        $query = "SELECT p.id, p.name, p.description, p.price, p.image, p.category_id,
                         c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE 1=1";
        
        if ($categoryId) {
            $query .= " AND p.category_id = :category_id";
        }
        if ($keyword) {
            $query .= " AND (p.name LIKE :keyword OR p.description LIKE :keyword)";
        }

        $query .= " ORDER BY p.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);

        if ($categoryId) {
            $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        }
        if ($keyword) {
            $keywordParam = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $keywordParam);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
