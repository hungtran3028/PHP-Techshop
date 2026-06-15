<?php include 'app/views/shares/header.php'; ?>

<!-- Hero Section -->
<div class="hero-section" style="margin:-1.5rem -12px 2rem; padding:3.5rem 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1>Công nghệ<br>cho <span style="color:var(--secondary)">cuộc sống</span> hiện đại</h1>
                <p class="mt-3 mb-4">Khám phá bộ sưu tập điện thoại, laptop, phụ kiện mới nhất<br>với giá ưu đãi hấp dẫn chỉ có tại TechShop.</p>
                <a href="/Product" class="btn btn-lg px-4 py-2" style="background:var(--secondary); color:#fff; font-weight:600; border-radius:10px;">
                    <i class="fas fa-shopping-bag me-2"></i>Mua sắm ngay
                </a>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <i class="fas fa-laptop" style="font-size:10rem; opacity:0.15;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Danh mục nổi bật -->
<h2 class="section-title"><i class="fas fa-tags me-2" style="color:var(--primary)"></i>Danh mục sản phẩm</h2>
<div class="row g-3 mb-5">
    <?php
    $icons = ['fas fa-mobile-alt', 'fas fa-laptop', 'fas fa-tablet-alt', 'fas fa-plug', 'fas fa-headphones'];
    $colors = ['#6C5CE7', '#00CEC9', '#FD79A8', '#FDCB6E', '#E17055'];
    foreach ($categories as $index => $cat):
        $icon = $icons[$index % count($icons)];
        $color = $colors[$index % count($colors)];
    ?>
    <div class="col-6 col-md-4 col-lg">
        <div class="card text-center p-3 border-0 h-100" style="border-radius:var(--radius); box-shadow:var(--shadow-sm); cursor:pointer; transition:all 0.3s;" 
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)'"
             onmouseout="this.style.transform=''; this.style.boxShadow='var(--shadow-sm)'">
            <div class="mx-auto mb-2 d-flex align-items-center justify-content-center" 
                 style="width:60px; height:60px; border-radius:50%; background:<?php echo $color; ?>15;">
                <i class="<?php echo $icon; ?>" style="font-size:1.5rem; color:<?php echo $color; ?>"></i>
            </div>
            <h6 class="mb-0 fw-600" style="font-size:0.9rem;"><?php echo htmlspecialchars($cat->name); ?></h6>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Sản phẩm nổi bật -->
<h2 class="section-title"><i class="fas fa-fire me-2" style="color:var(--danger)"></i>Sản phẩm nổi bật</h2>
<div class="row g-4">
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
                <div class="d-flex gap-2">
                    <a href="/Product/show/<?php echo $product->id; ?>" class="btn btn-outline-secondary btn-sm flex-fill">
                        <i class="fas fa-eye"></i> Chi tiết
                    </a>
                    <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-cart btn-sm flex-fill">
                        <i class="fas fa-cart-plus"></i> Mua
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>
