<?php include 'app/views/shares/header.php'; ?>

<h2 class="section-title"><i class="fas fa-edit me-2" style="color:var(--warning)"></i>Sửa danh mục</h2>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <form method="POST" action="/Category/update">
            <input type="hidden" name="id" value="<?php echo $category->id; ?>">
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Tên danh mục <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" required
                       value="<?php echo htmlspecialchars($category->name); ?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label fw-bold">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?php echo htmlspecialchars($category->description); ?></textarea>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-techshop px-4"><i class="fas fa-save me-1"></i>Cập nhật</button>
                <a href="/Category" class="btn btn-outline-secondary px-4"><i class="fas fa-times me-1"></i>Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
