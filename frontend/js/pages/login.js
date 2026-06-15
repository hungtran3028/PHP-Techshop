// Login Page

const LoginPage = {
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
                        <h1 class="text-xl font-bold tracking-tight">Đăng nhập</h1>
                        <p class="text-zinc-500 text-sm mt-1">Nhập thông tin tài khoản của bạn</p>
                    </div>

                    <div class="bg-white rounded-xl border border-zinc-200 p-6">
                        <form id="login-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Tên đăng nhập</label>
                                <input type="text" id="username" required class="input-field" placeholder="username" autocomplete="username">
                                <p id="username-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Mật khẩu</label>
                                <input type="password" id="password" required class="input-field" placeholder="••••••••" autocomplete="current-password">
                                <p id="password-error" class="text-red-600 text-xs mt-1 hidden"></p>
                            </div>

                            <div id="form-error" class="alert alert-error hidden"></div>

                            <button type="submit" class="w-full btn-primary !py-2.5 !rounded-md">
                                Đăng nhập
                            </button>
                        </form>
                    </div>

                    <p class="mt-4 text-center text-sm text-zinc-500">
                        Chưa có tài khoản?
                        <a href="#/register" class="text-zinc-900 font-semibold hover:underline ml-1">Đăng ký</a>
                    </p>

                    <div class="mt-6 bg-zinc-50 rounded-lg border border-zinc-200 p-4 text-sm">
                        <p class="font-semibold text-zinc-700 mb-2 text-xs uppercase tracking-wider">Tài khoản test</p>
                        <div class="grid grid-cols-2 gap-3 text-zinc-600 text-xs">
                            <div>
                                <span class="font-semibold text-zinc-900">Admin</span><br>
                                admin / admin123
                            </div>
                            <div>
                                <span class="font-semibold text-zinc-900">User</span><br>
                                user / user123
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.handleLogin();
        });
    },

    async handleLogin() {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;

        document.querySelectorAll('[id$="-error"]').forEach(el => { el.classList.add('hidden'); });

        if (!username || !password) {
            const el = document.getElementById('form-error');
            el.innerHTML = '<i class="fas fa-exclamation-circle"></i> Vui lòng nhập đầy đủ thông tin';
            el.classList.remove('hidden');
            return;
        }

        try {
            await Auth.login(username, password);
            const user = Auth.getUser();
            Modal.alert('Đăng nhập thành công', 'success');
            setTimeout(() => {
                router.redirectTo(user?.role === 'admin' ? '/admin' : '/');
            }, 600);
        } catch (error) {
            const el = document.getElementById('form-error');
            el.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${error.message || 'Sai tên đăng nhập hoặc mật khẩu'}`;
            el.classList.remove('hidden');
        }
    }
};
