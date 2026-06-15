<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title mb-0"><i class="fas fa-box me-2" style="color:var(--primary)"></i>Danh sách sản phẩm</h2>
    <?php if (SessionHelper::isAdmin()): ?>
    <a href="/Product/add" class="btn btn-techshop"><i class="fas fa-plus me-1"></i>Thêm sản phẩm</a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <?php if (empty($products)): ?>
    <div class="col-12">
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
            <h5>Chưa có sản phẩm nào</h5>
            <p class="text-muted">Hãy thêm sản phẩm đầu tiên cho cửa hàng!</p>
        </div>
    </div>
    <?php endif; ?>

    <?php foreach ($products as $product): ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card card-product">
            <div style="overflow:hidden;">
                <?php if ($product->image): ?>
                <img src="/<?php echo htmlspecialchars($product->image); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product->name); ?>">
                <?php else: ?>
                <div class="card-img-top no-image" style="height:220px;">
                    <i class="fas fa-image"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-body d-flex flex-column">
                <span class="product-category mb-1">
                    <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại'); ?>
                </span>
                <a href="/Product/show/<?php echo $product->id; ?>" class="text-decoration-none">
                    <h5 class="product-name"><?php echo htmlspecialchars($product->name); ?></h5>
                </a>
                <p class="product-price mt-auto mb-2">
                    <?php echo number_format($product->price, 0, ',', '.'); ?> ₫
                </p>
                <div class="d-flex gap-2 mt-1">
                    <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-cart btn-sm flex-fill">
                        <i class="fas fa-cart-plus"></i> Thêm giỏ
                    </a>
                </div>
                <?php if (SessionHelper::isAdmin()): ?>
                <div class="d-flex gap-2 mt-2">
                    <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-warning btn-sm flex-fill">
                        <i class="fas fa-edit"></i> Sửa
                    </a>
                    <a href="/Product/delete/<?php echo $product->id; ?>" class="btn btn-danger btn-sm flex-fill"
                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                        <i class="fas fa-trash"></i> Xóa
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>
