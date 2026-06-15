<?php
/**
 * OrderController - Quản lý đơn hàng trên Web
 * Bài 3: Giỏ hàng, đặt hàng, thanh toán
 */
require_once('app/config/database.php');
require_once('app/models/OrderModel.php');

class OrderController
{
    private $orderModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    /** Danh sách đơn hàng (Admin) */
    public function index()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }

        $orders = $this->orderModel->getOrders();
        include 'app/views/order/list.php';
    }

    /** Chi tiết đơn hàng */
    public function show($id)
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /Account/login');
            exit;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            http_response_code(404);
            include 'app/views/errors/404.php';
            exit;
        }

        // Kiểm tra phân quyền: Admin hoặc đúng chủ đơn hàng
        if (!SessionHelper::isAdmin() && $order->user_id != SessionHelper::getUserId()) {
            header('Location: /Product');
            exit;
        }

        $orderDetails = $this->orderModel->getOrderDetails($id);
        include 'app/views/order/show.php';
    }

    /** Lịch sử mua hàng của tôi (User) */
    public function myOrders()
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: /Account/login');
            exit;
        }

        $userId = SessionHelper::getUserId();
        $orders = $this->orderModel->getOrdersByUserId($userId);
        include 'app/views/order/myOrders.php';
    }

    /** Cập nhật trạng thái đơn hàng (Admin) */
    public function updateStatus()
    {
        if (!SessionHelper::isAdmin()) {
            header('Location: /Account/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($id && $status) {
                if ($this->orderModel->updateOrderStatus($id, $status)) {
                    FlashHelper::setFlash('success', 'Cập nhật trạng thái đơn hàng thành công!');
                } else {
                    FlashHelper::setFlash('danger', 'Cập nhật trạng thái đơn hàng thất bại!');
                }
            } else {
                FlashHelper::setFlash('danger', 'Thiếu thông tin cập nhật!');
            }
            header("Location: /Order/show/$id");
            exit;
        }
    }
}
