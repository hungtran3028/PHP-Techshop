<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5 py-5 text-center flex-grow-1 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: var(--radius); overflow: hidden;">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning mb-3"></i>
                        <h1 class="display-1 fw-bold text-dark mb-0">404</h1>
                        <h3 class="fw-semibold text-muted">Không tìm thấy trang</h3>
                    </div>
                    <p class="text-secondary mb-5">Đường dẫn bạn yêu cầu không tồn tại hoặc đã được di chuyển sang một vị trí khác.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="/" class="btn btn-techshop px-4 py-2"><i class="fas fa-home me-2"></i>Về trang chủ</a>
                        <a href="/Product" class="btn btn-outline-secondary px-4 py-2" style="border-radius: 8px;"><i class="fas fa-shopping-bag me-2"></i>Xem sản phẩm</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
