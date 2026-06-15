<?php include 'app/views/shares/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="/Product" class="text-decoration-none">Sản phẩm</a></li>
        <li class="breadcrumb-item active"><?php echo htmlspecialchars($product->name); ?></li>
    </ol>
</nav>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <?php if ($product): ?>
        <div class="row">
            <!-- Ảnh sản phẩm -->
            <div class="col-md-5 mb-4 mb-md-0">
                <?php if ($product->image): ?>
                <img src="/<?php echo htmlspecialchars($product->image); ?>" class="img-fluid rounded" 
                     alt="<?php echo htmlspecialchars($product->name); ?>" style="border-radius:var(--radius); width:100%; object-fit:cover;">
                <?php else: ?>
                <div class="no-image rounded d-flex align-items-center justify-content-center" style="height:350px; border-radius:var(--radius);">
                    <i class="fas fa-image fa-5x"></i>
                </div>
                <?php endif; ?>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-7">
                <span class="badge mb-2" style="background:var(--primary); font-size:0.8rem;">
                    <i class="fas fa-tag me-1"></i>
                    <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại'); ?>
                </span>

                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product->name); ?></h2>

                <p class="fs-5 mb-3" style="color:var(--danger); font-weight:700;">
                    💰 <?php echo number_format($product->price, 0, ',', '.'); ?> ₫
                </p>

                <div class="mb-4">
                    <h6 class="fw-bold text-muted">Mô tả sản phẩm:</h6>
                    <p style="line-height:1.8; color:#555;">
                        <?php echo nl2br(htmlspecialchars($product->description)); ?>
                    </p>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-cart btn-lg px-4">
                        <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ hàng
                    </a>
                    <a href="/Product" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="fas fa-arrow-left me-2"></i>Quay lại
                    </a>
                </div>

                <?php if (SessionHelper::isAdmin()): ?>
                <hr class="my-4">
                <div class="d-flex gap-2">
                    <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Sửa sản phẩm
                    </a>
                    <a href="/Product/delete/<?php echo $product->id; ?>" class="btn btn-danger"
                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                        <i class="fas fa-trash me-1"></i>Xóa sản phẩm
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-danger text-center py-5">
            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
            <h4>Không tìm thấy sản phẩm!</h4>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
