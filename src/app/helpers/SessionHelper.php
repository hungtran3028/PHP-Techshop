<?php
/**
 * SessionHelper - Quản lý trạng thái phiên đăng nhập
 * Bài 4: Xác thực người dùng
 */
class SessionHelper
{
    /** Khởi động session nếu chưa bắt đầu */
    public static function start()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Kiểm tra người dùng đã đăng nhập chưa */
    public static function isLoggedIn()
    {
        self::start();
        return isset($_SESSION['username']);
    }

    /** Kiểm tra người dùng có phải admin không */
    public static function isAdmin()
    {
        self::start();
        return isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /** Lấy vai trò của người dùng, mặc định là 'guest' */
    public static function getRole()
    {
        self::start();
        return $_SESSION['role'] ?? 'guest';
    }

    /** Lấy username */
    public static function getUsername()
    {
        self::start();
        return $_SESSION['username'] ?? '';
    }

    /** Lấy fullname */
    public static function getFullname()
    {
        self::start();
        return $_SESSION['fullname'] ?? '';
    }

    /** Lấy user_id */
    public static function getUserId()
    {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }
}
