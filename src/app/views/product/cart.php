<?php include 'app/views/shares/header.php'; ?>

<h2 class="section-title"><i class="fas fa-shopping-cart me-2" style="color:var(--secondary)"></i>Giỏ hàng</h2>

<?php if (empty($cart)): ?>
<div class="card border-0 text-center p-5" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
    <h4 class="text-muted">Giỏ hàng trống</h4>
    <p class="text-muted">Hãy thêm sản phẩm yêu thích vào giỏ hàng!</p>
    <a href="/Product" class="btn btn-techshop mt-2"><i class="fas fa-shopping-bag me-1"></i>Tiếp tục mua sắm</a>
</div>
<?php else: ?>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle table-techshop">
                <thead>
                    <tr>
                        <th style="width:80px">Ảnh</th>
                        <th>Sản phẩm</th>
                        <th style="width:130px">Đơn giá</th>
                        <th style="width:130px">Số lượng</th>
                        <th style="width:130px" class="text-end">Thành tiền</th>
                        <th style="width:70px"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($cart as $id => $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td>
                            <?php if ($item['image']): ?>
                            <img src="/<?php echo htmlspecialchars($item['image']); ?>" style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
                            <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light" style="width:60px; height:60px; border-radius:8px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> ₫</td>
                        <td>
                            <form method="POST" action="/Product/updateCart" class="d-flex align-items-center gap-1">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" 
                                       class="form-control form-control-sm" style="width:65px;" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td class="text-end fw-bold" style="color:var(--danger);">
                            <?php echo number_format($subtotal, 0, ',', '.'); ?> ₫
                        </td>
                        <td class="text-center">
                            <a href="/Product/removeFromCart/<?php echo $id; ?>" class="btn btn-outline-danger btn-sm" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <td colspan="4" class="text-end fw-bold fs-5">Tổng cộng:</td>
                        <td class="text-end fw-bold fs-5" style="color:var(--danger);"><?php echo number_format($total, 0, ',', '.'); ?> ₫</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="/Product" class="btn btn-outline-secondary px-4"><i class="fas fa-arrow-left me-1"></i>Tiếp tục mua</a>
            <a href="/Product/checkout" class="btn btn-techshop btn-lg px-5"><i class="fas fa-credit-card me-2"></i>Thanh toán</a>
        </div>
    </div>
</div>

<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
