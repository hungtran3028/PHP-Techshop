<?php
/**
 * StatsApiController - API thống kê cho Admin Dashboard
 */
require_once 'app/config/database.php';

class StatsApiController
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        header('Content-Type: application/json; charset=utf-8');
    }

    /** GET /api/stats - Tổng hợp thống kê dashboard */
    public function index()
    {
        $user = $this->authenticate();
        if (!$user) return;

        if (($user['role'] ?? '') !== 'admin') {
            $this->response(403, ['message' => 'Bạn không có quyền truy cập']);
            return;
        }

        try {
            $stats = [
                'summary' => $this->getSummary(),
                'revenue_by_month' => $this->getRevenueByMonth(),
                'orders_by_status' => $this->getOrdersByStatus(),
                'top_products' => $this->getTopProducts(),
                'revenue_by_category' => $this->getRevenueByCategory(),
                'recent_orders' => $this->getRecentOrders()
            ];

            $this->response(200, $stats);
        } catch (Exception $e) {
            $this->response(500, ['message' => 'Lỗi server: ' . $e->getMessage()]);
        }
    }

    /** Tổng quan: tổng doanh thu, đơn hàng, sản phẩm, danh mục */
    private function getSummary()
    {
        // Tổng doanh thu (đơn hoàn thành)
        $stmt = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = 'completed'");
        $revenue = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Tổng đơn hàng
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders");
        $orders = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Đơn hàng hôm nay
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()");
        $todayOrders = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Doanh thu hôm nay
        $stmt = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'completed'");
        $todayRevenue = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Tổng sản phẩm
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM product");
        $products = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Tổng danh mục
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM category");
        $categories = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Tổng tài khoản
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM account");
        $users = $stmt->fetch(PDO::FETCH_OBJ)->total;

        // Đơn chờ xử lý
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
        $pending = $stmt->fetch(PDO::FETCH_OBJ)->total;

        return [
            'total_revenue' => (float)$revenue,
            'total_orders' => (int)$orders,
            'today_orders' => (int)$todayOrders,
            'today_revenue' => (float)$todayRevenue,
            'total_products' => (int)$products,
            'total_categories' => (int)$categories,
            'total_users' => (int)$users,
            'pending_orders' => (int)$pending
        ];
    }

    /** Doanh thu theo tháng (12 tháng gần nhất) */
    private function getRevenueByMonth()
    {
        $query = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as month,
                    COUNT(*) as order_count,
                    SUM(total_amount) as revenue
                  FROM orders
                  WHERE status = 'completed'
                  AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                  GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                  ORDER BY month ASC";

        $stmt = $this->db->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        // Điền đủ 12 tháng (tháng nào không có đơn thì revenue = 0)
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $label = date('m/Y', strtotime("-$i months"));
            $found = null;
            foreach ($results as $r) {
                if ($r->month === $month) {
                    $found = $r;
                    break;
                }
            }
            $months[] = [
                'month' => $month,
                'label' => $label,
                'revenue' => $found ? (float)$found->revenue : 0,
                'order_count' => $found ? (int)$found->order_count : 0
            ];
        }

        return $months;
    }

    /** Đơn hàng theo trạng thái */
    private function getOrdersByStatus()
    {
        $query = "SELECT status, COUNT(*) as count, SUM(total_amount) as revenue
                  FROM orders
                  GROUP BY status
                  ORDER BY count DESC";

        $stmt = $this->db->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'shipping' => 'Đang giao',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy'
        ];

        return array_map(function ($r) use ($statusLabels) {
            return [
                'status' => $r->status,
                'label' => $statusLabels[$r->status] ?? $r->status,
                'count' => (int)$r->count,
                'revenue' => (float)($r->revenue ?? 0)
            ];
        }, $results);
    }

    /** Top 10 sản phẩm bán chạy */
    private function getTopProducts()
    {
        $query = "SELECT 
                    p.id,
                    p.name,
                    p.price,
                    p.image,
                    c.name as category_name,
                    SUM(od.quantity) as total_sold,
                    SUM(od.quantity * od.price) as total_revenue
                  FROM order_details od
                  JOIN product p ON od.product_id = p.id
                  LEFT JOIN category c ON p.category_id = c.id
                  JOIN orders o ON od.order_id = o.id
                  WHERE o.status = 'completed'
                  GROUP BY p.id, p.name, p.price, p.image, c.name
                  ORDER BY total_sold DESC
                  LIMIT 10";

        $stmt = $this->db->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(function ($r) {
            return [
                'id' => (int)$r->id,
                'name' => $r->name,
                'price' => (float)$r->price,
                'image' => $r->image,
                'category_name' => $r->category_name,
                'total_sold' => (int)$r->total_sold,
                'total_revenue' => (float)$r->total_revenue
            ];
        }, $results);
    }

    /** Doanh thu theo danh mục */
    private function getRevenueByCategory()
    {
        $query = "SELECT 
                    c.id,
                    c.name,
                    COUNT(DISTINCT od.order_id) as order_count,
                    SUM(od.quantity) as total_sold,
                    SUM(od.quantity * od.price) as total_revenue
                  FROM order_details od
                  JOIN product p ON od.product_id = p.id
                  JOIN category c ON p.category_id = c.id
                  JOIN orders o ON od.order_id = o.id
                  WHERE o.status = 'completed'
                  GROUP BY c.id, c.name
                  ORDER BY total_revenue DESC";

        $stmt = $this->db->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(function ($r) {
            return [
                'id' => (int)$r->id,
                'name' => $r->name,
                'order_count' => (int)$r->order_count,
                'total_sold' => (int)$r->total_sold,
                'total_revenue' => (float)$r->total_revenue
            ];
        }, $results);
    }

    /** 10 đơn hàng gần nhất */
    private function getRecentOrders()
    {
        $query = "SELECT o.*, a.username
                  FROM orders o
                  LEFT JOIN account a ON o.user_id = a.id
                  ORDER BY o.created_at DESC
                  LIMIT 10";

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    private function authenticate()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $this->response(401, ['message' => 'Token không được cung cấp']);
            return null;
        }

        try {
            require_once 'app/utils/JWTHandler.php';
            $jwtHandler = new JWTHandler();
            $decoded = $jwtHandler->decode($matches[1]);
            return json_decode(json_encode($decoded), true);
        } catch (Exception $e) {
            $this->response(401, ['message' => 'Token không hợp lệ: ' . $e->getMessage()]);
            return null;
        }
    }

    private function response($statusCode, $data)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
