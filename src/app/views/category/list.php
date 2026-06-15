<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title mb-0"><i class="fas fa-tags me-2" style="color:var(--primary)"></i>Danh sách danh mục</h2>
    <?php if (SessionHelper::isAdmin()): ?>
    <a href="/Category/add" class="btn btn-techshop"><i class="fas fa-plus me-1"></i>Thêm danh mục</a>
    <?php endif; ?>
</div>

<div class="card border-0" style="border-radius:var(--radius); box-shadow:var(--shadow-md);">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle table-techshop mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                        <?php if (SessionHelper::isAdmin()): ?>
                        <th style="width:200px" class="text-center">Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-muted">Chưa có danh mục nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $cat->id; ?></td>
                        <td class="fw-bold"><?php echo htmlspecialchars($cat->name); ?></td>
                        <td class="text-muted"><?php echo htmlspecialchars($cat->description); ?></td>
                        <?php if (SessionHelper::isAdmin()): ?>
                        <td class="text-center">
                            <a href="/Category/edit/<?php echo $cat->id; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Sửa</a>
                            <a href="/Category/delete/<?php echo $cat->id; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Xóa danh mục này?');"><i class="fas fa-trash"></i> Xóa</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
