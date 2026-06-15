<?php
/**
 * OrderApiController - RESTful API cho quản lý đơn hàng
 */
require_once 'app/config/database.php';
require_once 'app/models/OrderModel.php';

class OrderApiController
{
    private $db;
    private $orderModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
        header('Content-Type: application/json; charset=utf-8');
    }

    /** GET /api/order - Admin xem tất cả, user xem đơn hàng của mình */
    public function index()
    {
        $user = $this->authenticate(true);
        if (!$user) return;

        try {
            if (($user['role'] ?? '') === 'admin') {
                $orders = $this->orderModel->getOrders();
            } else {
                $orders = $this->orderModel->getOrdersByUserId($user['id']);
            }
            $this->response(200, $orders);
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /** GET /api/order/{id} */
    public function show($id)
    {
        $user = $this->authenticate(true);
        if (!$user) return;

        try {
            $order = $this->orderModel->getOrderById($id);
            if (!$order) {
                $this->response(404, ['message' => 'Không tìm thấy đơn hàng']);
                return;
            }

            // Phân quyền: Admin hoặc chủ sở hữu đơn hàng mới được xem
            if (($user['role'] ?? '') !== 'admin' && $order->user_id != $user['id']) {
                $this->response(403, ['message' => 'Bạn không có quyền xem đơn hàng này']);
                return;
            }

            $orderDetails = $this->orderModel->getOrderDetails($id);
            $order->details = $orderDetails;

            $this->response(200, $order);
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /** POST /api/order */
    public function store()
    {
        // Có thể đặt hàng ẩn danh (không bắt buộc token)
        $user = $this->authenticate(false);

        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        $name = $data['name'] ?? '';
        $phone = $data['phone'] ?? '';
        $address = $data['address'] ?? '';
        $items = $data['items'] ?? [];

        if (empty($name) || empty($phone) || empty($address)) {
            $this->response(400, ['message' => 'Thiếu thông tin người nhận (name, phone, address)']);
            return;
        }

        if (empty($items) || !is_array($items)) {
            $this->response(400, ['message' => 'Giỏ hàng không được để trống']);
            return;
        }

        try {
            // Tính tổng tiền từ items
            $totalAmount = 0;
            foreach ($items as $item) {
                $totalAmount += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
            }

            $userId = $user ? $user['id'] : null;

            $this->db->beginTransaction();

            $orderId = $this->orderModel->createOrder($name, $phone, $address, $userId, $totalAmount);

            if ($orderId) {
                foreach ($items as $item) {
                    $productId = $item['product_id'] ?? null;
                    $quantity = $item['quantity'] ?? 0;
                    $price = $item['price'] ?? 0;

                    if ($productId) {
                        $this->orderModel->addOrderDetail($orderId, $productId, $quantity, $price);
                    }
                }
                $this->db->commit();
                $this->response(201, ['message' => 'Đặt hàng thành công', 'order_id' => $orderId]);
            } else {
                $this->db->rollBack();
                $this->response(500, ['message' => 'Không thể tạo đơn hàng']);
            }
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /** PUT /api/order/{id} */
    public function update($id)
    {
        $user = $this->authenticate(true);
        if (!$user) return;

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền thực hiện thao tác này']);
            return;
        }

        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            $this->response(404, ['message' => 'Không tìm thấy đơn hàng']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        $status = $data['status'] ?? '';

        $allowedStatuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            $this->response(400, ['message' => 'Trạng thái không hợp lệ. Cho phép: ' . implode(', ', $allowedStatuses)]);
            return;
        }

        try {
            if ($this->orderModel->updateOrderStatus($id, $status)) {
                $this->response(200, ['message' => 'Cập nhật trạng thái đơn hàng thành công']);
            } else {
                $this->response(500, ['message' => 'Không thể cập nhật trạng thái đơn hàng']);
            }
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    private function authenticate($required = true)
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader)) {
            if ($required) {
                $this->response(401, ['message' => 'Token không được cung cấp. Vui lòng đăng nhập.']);
                exit;
            }
            return null;
        }

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            if ($required) {
                $this->response(401, ['message' => 'Token không đúng định dạng Bearer.']);
                exit;
            }
            return null;
        }

        try {
            require_once 'app/utils/JWTHandler.php';
            $jwtHandler = new JWTHandler();
            $decoded = $jwtHandler->decode($matches[1]);
            return json_decode(json_encode($decoded), true);
        } catch (Exception $e) {
            if ($required) {
                $this->response(401, ['message' => 'Token không hợp lệ hoặc đã hết hạn: ' . $e->getMessage()]);
                exit;
            }
            return null;
        }
    }

    private function response($statusCode, $data)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
