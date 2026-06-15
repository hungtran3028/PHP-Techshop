<?php include 'app/views/shares/header.php'; ?>

<h2 class="section-title"><i class="fas fa-plus-circle me-2" style="color:var(--success)"></i>Thêm danh mục</h2>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
        <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <form method="POST" action="/Category/save">
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Tên danh mục <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="VD: Điện thoại">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label fw-bold">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Mô tả ngắn gọn về danh mục"></textarea>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-techshop px-4"><i class="fas fa-save me-1"></i>Lưu danh mục</button>
                <a href="/Category" class="btn btn-outline-secondary px-4"><i class="fas fa-times me-1"></i>Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
