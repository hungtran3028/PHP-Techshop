<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center" style="margin-top:2rem;">
    <div class="col-md-5">
        <div class="auth-card">
            <div class="p-4 text-center" style="background:var(--gradient-primary);">
                <i class="fas fa-user-plus fa-2x text-white mb-2"></i>
                <h3 class="text-white fw-bold mb-0">Đăng ký</h3>
                <p class="text-white-50 mb-0">Tạo tài khoản mới tại TechShop</p>
            </div>
            <div class="p-4">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" action="/Account/save">
                    <div class="mb-3">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" id="username" name="username" class="form-control" required
                               placeholder="Nhập tên đăng nhập" 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Họ và tên</label>
                        <input type="text" id="fullname" name="fullname" class="form-control" required
                               placeholder="Nhập họ tên đầy đủ"
                               value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" id="password" name="password" class="form-control" required
                               placeholder="Tối thiểu 6 ký tự" minlength="6">
                    </div>
                    <div class="mb-4">
                        <label for="confirmpassword" class="form-label">Xác nhận mật khẩu</label>
                        <input type="password" id="confirmpassword" name="confirmpassword" class="form-control" required
                               placeholder="Nhập lại mật khẩu" minlength="6">
                    </div>
                    <button type="submit" class="btn w-100 py-2 fw-bold" style="background:var(--secondary); color:#fff; border-radius:8px;">
                        <i class="fas fa-user-plus me-1"></i>Đăng ký
                    </button>
                </form>

                <div class="text-center mt-3">
                    <span style="color:rgba(255,255,255,0.5)">Đã có tài khoản?</span>
                    <a href="/Account/login" style="color:var(--secondary); text-decoration:none; font-weight:600;">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
