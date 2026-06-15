<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center" style="margin-top:2rem;">
    <div class="col-md-5">
        <div class="auth-card">
            <div class="p-4 text-center" style="background:var(--gradient-primary);">
                <i class="fas fa-sign-in-alt fa-2x text-white mb-2"></i>
                <h3 class="text-white fw-bold mb-0">Đăng nhập</h3>
                <p class="text-white-50 mb-0">Chào mừng bạn quay lại TechShop</p>
            </div>
            <div class="p-4">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    <?php echo $errors['login'] ?? ''; ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="/Account/checklogin">
                    <div class="mb-3">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" id="username" name="username" class="form-control" required 
                               placeholder="Nhập tên đăng nhập" autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" id="password" name="password" class="form-control" required 
                               placeholder="Nhập mật khẩu">
                    </div>
                    <button type="submit" class="btn w-100 py-2 fw-bold" style="background:var(--secondary); color:#fff; border-radius:8px;">
                        <i class="fas fa-sign-in-alt me-1"></i>Đăng nhập
                    </button>
                </form>

                <div class="text-center mt-3">
                    <span style="color:rgba(255,255,255,0.5)">Chưa có tài khoản?</span>
                    <a href="/Account/register" style="color:var(--secondary); text-decoration:none; font-weight:600;">Đăng ký</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
