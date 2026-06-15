<?php
/**
 * AccountModel - Quản lý tài khoản người dùng
 * Bài 4: Xác thực người dùng
 */
class AccountModel
{
    private $conn;
    private $table_name = "account";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /** Lấy tài khoản theo username */
    public function getAccountByUsername($username)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /** Đăng ký tài khoản mới */
    public function save($username, $fullName, $password, $role = 'user')
    {
        // Kiểm tra username đã tồn tại chưa
        if ($this->getAccountByUsername($username)) {
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET username=:username, fullname=:fullname, password=:password, role=:role";
        $stmt = $this->conn->prepare($query);

        $username = htmlspecialchars(strip_tags($username));
        $fullName = htmlspecialchars(strip_tags($fullName));
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $role = htmlspecialchars(strip_tags($role));

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':fullname', $fullName);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);

        return $stmt->execute();
    }

    /** Lấy tài khoản theo ID */
    public function getAccountById($id)
    {
        $query = "SELECT id, username, fullname, role, created_at FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
