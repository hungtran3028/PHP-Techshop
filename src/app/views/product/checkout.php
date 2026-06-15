<?php include 'app/views/shares/header.php'; ?>

<h2 class="section-title"><i class="fas fa-credit-card me-2" style="color:var(--primary)"></i>Thanh toán</h2>

<div class="row g-4">
    <!-- Form thông tin -->
    <div class="col-lg-7">
        <div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Thông tin giao hàng</h5>
                <form method="POST" action="/Product/processCheckout">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="Nhập họ tên người nhận">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" id="phone" name="phone" class="form-control" required placeholder="Nhập số điện thoại">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                        <textarea id="address" name="address" class="form-control" rows="3" required placeholder="Nhập địa chỉ chi tiết"></textarea>
                    </div>

                    <div class="mb-3 p-3 rounded" style="background:rgba(108,92,231,0.05);">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment" id="cod" value="cod" checked>
                            <label class="form-check-label fw-bold" for="cod">
                                <i class="fas fa-money-bill-wave me-1" style="color:var(--success)"></i>Thanh toán khi nhận hàng (COD)
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-techshop btn-lg w-100 py-3">
                        <i class="fas fa-check-circle me-2"></i>Xác nhận đặt hàng
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tóm tắt đơn hàng -->
    <div class="col-lg-5">
        <div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md); background:var(--dark); color:#fff;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-receipt me-2"></i>Đơn hàng của bạn</h5>
                <?php 
                $total = 0;
                foreach ($cart as $id => $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:rgba(255,255,255,0.1)!important;">
                    <div>
                        <span class="d-block"><?php echo htmlspecialchars($item['name']); ?></span>
                        <small class="text-muted">x<?php echo $item['quantity']; ?></small>
                    </div>
                    <span class="fw-bold"><?php echo number_format($subtotal, 0, ',', '.'); ?> ₫</span>
                </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:rgba(255,255,255,0.1)!important;">
                    <span>Phí vận chuyển</span>
                    <span style="color:var(--success);" class="fw-bold">Miễn phí</span>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3">
                    <span class="fs-5 fw-bold">Tổng cộng</span>
                    <span class="fs-4 fw-bold" style="color:var(--secondary);"><?php echo number_format($total, 0, ',', '.'); ?> ₫</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
