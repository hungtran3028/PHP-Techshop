<?php
/**
 * AccountController - Đăng ký, Đăng nhập, Đăng xuất
 * Bài 4: Xác thực người dùng | Bài 6: JWT
 */
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');

class AccountController
{
    private $accountModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    /** Trang đăng ký */
    public function register()
    {
        include 'app/views/account/register.php';
    }

    /** Lưu tài khoản mới */
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $fullName = $_POST['fullname'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirmpassword'] ?? '';

            $errors = [];

            if (empty($username)) {
                $errors['username'] = "Vui lòng nhập tên đăng nhập!";
            }
            if (empty($fullName)) {
                $errors['fullname'] = "Vui lòng nhập họ tên!";
            }
            if (empty($password)) {
                $errors['password'] = "Vui lòng nhập mật khẩu!";
            } elseif (strlen($password) < 6) {
                $errors['password'] = "Mật khẩu phải có ít nhất 6 ký tự!";
            }
            if ($password !== $confirmPassword) {
                $errors['confirmPass'] = "Mật khẩu xác nhận không khớp!";
            }

            // Kiểm tra username đã tồn tại
            $account = $this->accountModel->getAccountByUsername($username);
            if ($account) {
                $errors['account'] = "Tên đăng nhập này đã được sử dụng!";
            }

            if (count($errors) > 0) {
                include 'app/views/account/register.php';
            } else {
                $result = $this->accountModel->save($username, $fullName, $password);
                if ($result) {
                    header('Location: /Account/login');
                    exit;
                }
            }
        }
    }

    /** Trang đăng nhập */
    public function login()
    {
        include 'app/views/account/login.php';
    }

    /** Xử lý đăng nhập (session-based, Bài 4) */
    public function checklogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->accountModel->getAccountByUsername($username);

            if ($user && password_verify($password, $user->password)) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['fullname'] = $user->fullname;
                $_SESSION['role'] = $user->role;

                header('Location: /Product');
                exit;
            } else {
                $errors['login'] = "Tên đăng nhập hoặc mật khẩu không đúng!";
                include 'app/views/account/login.php';
            }
        }
    }

    /** Đăng xuất */
    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['fullname']);
        unset($_SESSION['role']);
        header('Location: /');
        exit;
    }

    /** API Đăng nhập trả JWT Token (Bài 6) */
    public function checkLogin_jwt()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->accountModel->getAccountByUsername($username);

        if ($user && password_verify($password, $user->password)) {
            // Tạo JWT Token
            if (file_exists('app/utils/JWTHandler.php')) {
                require_once 'app/utils/JWTHandler.php';
                $jwtHandler = new JWTHandler();
                $token = $jwtHandler->encode([
                    'id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role
                ]);
                echo json_encode(['token' => $token]);
            } else {
                echo json_encode(['message' => 'JWT not configured']);
            }
        } else {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid credentials']);
        }
    }
}
