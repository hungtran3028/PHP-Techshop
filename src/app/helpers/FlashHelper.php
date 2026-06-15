<?php
/**
 * FlashHelper - Quản lý thông báo flash (toast notifications)
 * Lưu thông báo vào session, hiển thị 1 lần rồi xóa
 */
class FlashHelper
{
    /** Đặt thông báo flash */
    public static function setFlash($type, $message)
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = [
            'type' => $type,     // success, danger, warning, info
            'message' => $message
        ];
    }

    /** Lấy thông báo flash (và xóa khỏi session) */
    public static function getFlash()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /** Kiểm tra có thông báo flash không */
    public static function hasFlash()
    {
        return isset($_SESSION['flash']);
    }
}
