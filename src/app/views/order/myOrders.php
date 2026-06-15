<?php include 'app/views/shares/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Trang chủ</a></li>
        <li class="breadcrumb-item active">Đơn hàng của tôi</li>
    </ol>
</nav>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0 text-dark"><i class="fas fa-history me-2 text-primary"></i>Lịch sử mua hàng</h3>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-3x mb-3 text-muted"></i>
                <h5>Bạn chưa đặt đơn hàng nào</h5>
                <p class="text-muted mb-4">Hãy khám phá các sản phẩm công nghệ tuyệt vời của chúng tôi và đặt đơn hàng đầu tiên!</p>
                <a href="/Product" class="btn btn-techshop"><i class="fas fa-shopping-cart me-1"></i>Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">Mã đơn hàng</th>
                            <th class="py-3">Người nhận</th>
                            <th class="py-3">Địa chỉ nhận</th>
                            <th class="py-3">Tổng thanh toán</th>
                            <th class="py-3">Thời gian đặt</th>
                            <th class="py-3">Trạng thái</th>
                            <th class="py-3 text-center">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $order->id; ?></td>
                                <td><?php echo htmlspecialchars($order->name); ?></td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($order->address); ?>">
                                        <?php echo htmlspecialchars($order->address); ?>
                                    </div>
                                </td>
                                <td class="fw-bold text-danger"><?php echo number_format($order->total_amount, 0, ',', '.'); ?> ₫</td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></td>
                                <td>
                                    <?php
                                    $statusClass = 'bg-secondary';
                                    $statusName = $order->status;
                                    switch ($order->status) {
                                        case 'pending':
                                            $statusClass = 'bg-warning text-dark';
                                            $statusName = 'Chờ xử lý';
                                            break;
                                        case 'confirmed':
                                            $statusClass = 'bg-info text-white';
                                            $statusName = 'Đã xác nhận';
                                            break;
                                        case 'shipping':
                                            $statusClass = 'bg-primary';
                                            $statusName = 'Đang giao hàng';
                                            break;
                                        case 'completed':
                                            $statusClass = 'bg-success';
                                            $statusName = 'Đã hoàn thành';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'bg-danger';
                                            $statusName = 'Đã hủy';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?> px-2.5 py-1.5" style="border-radius: 6px;">
                                        <?php echo $statusName; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="/Order/show/<?php echo $order->id; ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;">
                                        <i class="fas fa-eye me-1"></i> Xem chi tiết
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
