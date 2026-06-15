<?php include 'app/views/shares/header.php'; ?>

<h2 class="section-title"><i class="fas fa-edit me-2" style="color:var(--warning)"></i>Sửa sản phẩm</h2>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle me-2"></i><strong>Vui lòng sửa các lỗi sau:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $error): ?>
        <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <form method="POST" action="/Product/update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product->id; ?>">
            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product->image ?? ''); ?>">

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required
                               minlength="10" maxlength="100"
                               value="<?php echo htmlspecialchars($product->name); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Mô tả <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description); ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="price" class="form-label fw-bold">Giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" id="price" name="price" class="form-control" step="1000" min="1" required
                               value="<?php echo $product->price; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold">Danh mục</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat->id; ?>"
                                <?php echo ($product->category_id == $cat->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat->name); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold">Hình ảnh</label>
                        <?php if ($product->image): ?>
                        <div class="mb-2">
                            <img src="/<?php echo htmlspecialchars($product->image); ?>" style="max-width:150px; border-radius:8px;" alt="Current">
                        </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Để trống nếu giữ ảnh cũ</small>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-techshop px-4">
                    <i class="fas fa-save me-1"></i>Cập nhật
                </button>
                <a href="/Product" class="btn btn-outline-secondary px-4">
                    <i class="fas fa-times me-1"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
