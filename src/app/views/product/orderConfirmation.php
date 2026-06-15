<?php include 'app/views/shares/header.php'; ?>

<div class="text-center py-5">
    <div class="mb-4">
        <div class="d-inline-flex align-items-center justify-content-center" 
             style="width:100px; height:100px; border-radius:50%; background:rgba(0,184,148,0.1);">
            <i class="fas fa-check-circle fa-4x" style="color:var(--success);"></i>
        </div>
    </div>
    <h2 class="fw-bold mb-3">Đặt hàng thành công! 🎉</h2>
    <p class="text-muted fs-5">
        Đơn hàng <strong>#<?php echo $orderId; ?></strong> đã được xác nhận.<br>
        Chúng tôi sẽ liên hệ với bạn sớm nhất để giao hàng.
    </p>
    <div class="mt-4 d-flex gap-3 justify-content-center">
        <a href="/Product" class="btn btn-techshop btn-lg px-4">
            <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
        </a>
        <?php if (SessionHelper::isLoggedIn()): ?>
        <a href="/Order/show/<?php echo $orderId; ?>" class="btn btn-outline-primary btn-lg px-4" style="border-radius: 8px;">
            <i class="fas fa-file-invoice me-2"></i>Xem đơn hàng
        </a>
        <?php endif; ?>
        <a href="/" class="btn btn-outline-secondary btn-lg px-4">
            <i class="fas fa-home me-2"></i>Về trang chủ
        </a>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
