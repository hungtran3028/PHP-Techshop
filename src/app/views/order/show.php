<?php include 'app/views/shares/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Trang chủ</a></li>
        <?php if (SessionHelper::isAdmin()): ?>
            <li class="breadcrumb-item"><a href="/Order" class="text-decoration-none">Quản lý đơn hàng</a></li>
        <?php else: ?>
            <li class="breadcrumb-item"><a href="/Order/myOrders" class="text-decoration-none">Đơn hàng của tôi</a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active">Chi tiết đơn hàng #<?php echo $order->id; ?></li>
    </ol>
</nav>

<?php if (FlashHelper::hasFlash()): ?>
    <?php $flash = FlashHelper::getFlash(); ?>
    <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
        <?php echo $flash['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Cột trái: Chi tiết sản phẩm đã đặt -->
    <div class="col-lg-8">
        <div class="card border-0 mb-4" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-shopping-basket me-2 text-primary"></i>Sản phẩm đã đặt</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Đơn giá</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Tạm tính</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderDetails as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item->image): ?>
                                                <img src="/<?php echo htmlspecialchars($item->image); ?>" class="rounded me-3" style="width:60px; height:60px; object-fit:cover;">
                                            <?php else: ?>
                                                <div class="rounded me-3 d-flex align-items-center justify-content-center bg-light" style="width:60px; height:60px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark"><?php echo htmlspecialchars($item->product_name); ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?php echo number_format($item->price, 0, ',', '.'); ?> ₫</td>
                                    <td class="text-center fw-semibold"><?php echo $item->quantity; ?></td>
                                    <td class="text-end fw-bold text-dark"><?php echo number_format($item->price * $item->quantity, 0, ',', '.'); ?> ₫</td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="3" class="text-end fw-bold py-3 fs-5">Tổng cộng:</td>
                                <td class="text-end fw-bold py-3 fs-5 text-danger"><?php echo number_format($order->total_amount, 0, ',', '.'); ?> ₫</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Cột phải: Thông tin giao hàng & Trạng thái -->
    <div class="col-lg-4">
        <!-- Thông tin giao nhận -->
        <div class="card border-0 mb-4" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-shipping-fast me-2 text-primary"></i>Thông tin giao nhận</h5>
                <div class="mb-3">
                    <label class="text-muted small d-block">Người nhận</label>
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($order->name); ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Số điện thoại</label>
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($order->phone); ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Địa chỉ giao hàng</label>
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($order->address); ?></span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Thời gian đặt</label>
                    <span class="fw-semibold text-dark"><?php echo date('d/m/Y H:i:s', strtotime($order->created_at)); ?></span>
                </div>
            </div>
        </div>

        <!-- Trạng thái đơn hàng -->
        <div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-info-circle me-2 text-primary"></i>Trạng thái đơn hàng</h5>
                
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
                <div class="mb-4">
                    <span class="badge <?php echo $statusClass; ?> px-3 py-2 fs-6 w-100 text-center" style="border-radius: 8px;">
                        <?php echo $statusName; ?>
                    </span>
                </div>

                <?php if (SessionHelper::isAdmin()): ?>
                    <hr class="my-4">
                    <form action="/Order/updateStatus" method="POST">
                        <input type="hidden" name="id" value="<?php echo $order->id; ?>">
                        <div class="mb-3">
                            <label for="statusSelect" class="form-label fw-semibold text-dark">Cập nhật trạng thái</label>
                            <select class="form-select" id="statusSelect" name="status" style="border-radius: 8px;">
                                <option value="pending" <?php echo $order->status === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="confirmed" <?php echo $order->status === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                                <option value="shipping" <?php echo $order->status === 'shipping' ? 'selected' : ''; ?>>Đang giao hàng</option>
                                <option value="completed" <?php echo $order->status === 'completed' ? 'selected' : ''; ?>>Đã hoàn thành</option>
                                <option value="cancelled" <?php echo $order->status === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-techshop w-100" style="border-radius: 8px;">
                            <i class="fas fa-save me-1"></i> Lưu trạng thái
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
