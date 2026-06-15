// Register Page

const RegisterPage = {
    render() {
        if (Auth.isAuthenticated()) {
            router.redirectTo('/');
            return;
        }

        const main = document.getElementById('main-content');
        main.innerHTML = `
            <div class="min-h-[calc(100dvh-120px)] flex items-center justify-center py-12 px-4">
                <div class="w-full max-w-sm">
                    <div class="text-center mb-8">
                        <a href="#/" class="inline-flex items-center gap-2 text-2xl font-bold tracking-tight text-zinc-900 mb-6">
                            <i class="fas fa-cube text-xl"></i>
                            TechShop
                        </a>
                        <h1 class="text-xl font-bold tracking-tight">Tạo tài khoản</h1>
                        <p class="text-zinc-500 text-sm mt-1">Đăng ký để bắt đầu mua sắm</p>
                    </div>

                    <div class="bg-white rounded-xl border border-zinc-200 p-6">
                        <form id="register-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Họ và tên</label>
                                <input type="text" id="fullname" required class="input-field" placeholder="Nguyễn Văn A">
                                <p id="fullname-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Tên đăng nhập</label>
                                <input type="text" id="username" required class="input-field" placeholder="username" autocomplete="username">
                                <p id="username-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Mật khẩu</label>
                                <input type="password" id="password" required class="input-field" placeholder="Ít nhất 6 ký tự" autocomplete="new-password">
                                <p id="password-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Xác nhận mật khẩu</label>
                                <input type="password" id="confirmPassword" required class="input-field" placeholder="Nhập lại mật khẩu" autocomplete="new-password">
                                <p id="confirmPassword-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div id="form-error" class="alert alert-error hidden"></div>
                            <div id="form-success" class="alert alert-success hidden"></div>

                            <button type="submit" class="w-full btn-primary !py-2.5 !rounded-md">
                                Đăng ký
                            </button>
                        </form>
                    </div>

                    <p class="mt-4 text-center text-sm text-zinc-500">
                        Đã có tài khoản?
                        <a href="#/login" class="text-zinc-900 font-semibold hover:underline ml-1">Đăng nhập</a>
                    </p>

                    <div class="mt-6 bg-amber-50 rounded-lg border border-amber-200 p-4 text-sm text-amber-800">
                        <p class="font-semibold text-xs uppercase tracking-wider mb-1">Lưu ý</p>
                        <p class="text-xs">API đăng ký chưa được triển khai. Dùng tài khoản test: <strong>admin/admin123</strong> hoặc <strong>user/user123</strong></p>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.handleRegister();
        });
    },

    async handleRegister() {
        const fullname = document.getElementById('fullname').value.trim();
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        document.querySelectorAll('[id$="-error"]').forEach(el => { el.classList.add('hidden'); });
        document.getElementById('form-error').classList.add('hidden');

        const errors = {};
        if (!fullname) errors.fullname = 'Vui lòng nhập họ và tên';
        if (!username) errors.username = 'Vui lòng nhập tên đăng nhập';
        if (password.length < 6) errors.password = 'Mật khẩu phải có ít nhất 6 ký tự';
        if (password !== confirmPassword) errors.confirmPassword = 'Mật khẩu xác nhận không khớp';

        if (Object.keys(errors).length > 0) {
            Object.entries(errors).forEach(([field, msg]) => {
                const el = document.getElementById(`${field}-error`);
                if (el) { el.textContent = msg; el.classList.remove('hidden'); }
            });
            return;
        }

        const el = document.getElementById('form-error');
        el.innerHTML = '<i class="fas fa-info-circle"></i> API đăng ký chưa được triển khai. Dùng tài khoản test: admin/admin123 hoặc user/user123';
        el.classList.remove('hidden');
    }
};
