// Profile Page

const ProfilePage = {
    async render() {
        if (!Auth.isAuthenticated()) {
            router.redirectTo('/login');
            return;
        }

        const user = Auth.getUser();
        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            const orders = await api.getOrders();

            main.innerHTML = `
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                    <h1 class="text-2xl font-bold tracking-tight mb-6">Tài khoản</h1>

                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-lg border border-zinc-200 p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-lg bg-zinc-900 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                                        ${(user.fullname || user.username).charAt(0).toUpperCase()}
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="font-bold text-zinc-900 truncate">${user.fullname || user.username}</h2>
                                        <p class="text-xs text-zinc-500">@${user.username}</p>
                                    </div>
                                </div>
                                <span class="badge ${user.role === 'admin' ? 'badge-admin' : 'badge-user'} mb-4">${user.role === 'admin' ? 'Quản trị viên' : 'Người dùng'}</span>
                                <button onclick="Auth.logout()"
                                        class="w-full btn-danger !py-2 !rounded-md text-sm mt-2">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Đăng xuất
                                </button>
                            </div>
                        </div>

                        <div class="lg:col-span-3">
                            <div class="bg-white rounded-lg border border-zinc-200 p-6">
                                <h2 class="text-sm font-bold uppercase tracking-wider text-zinc-700 mb-4">Lịch sử đơn hàng</h2>
                                ${orders.length === 0 ? `
                                    <div class="text-center py-10">
                                        <i class="fas fa-bag-shopping text-4xl text-zinc-300 mb-3"></i>
                                        <p class="text-zinc-500 text-sm">Chưa có đơn hàng</p>
                                    </div>
                                ` : `
                                    <div class="space-y-3">
                                        ${orders.map(order => `
                                            <div class="border border-zinc-200 rounded-lg p-4 hover:border-zinc-300 transition">
                                                <div class="flex justify-between items-start mb-2">
                                                    <div>
                                                        <p class="font-semibold text-sm text-zinc-900" style="font-variant-numeric: tabular-nums">Đơn #${order.id}</p>
                                                        <p class="text-xs text-zinc-500">${Formatter.datetime(order.created_at)}</p>
                                                    </div>
                                                    <span class="badge ${this.getStatusClass(order.status)}">
                                                        ${this.getStatusText(order.status)}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-zinc-600 mb-2 truncate">
                                                    <i class="fas fa-location-dot mr-1.5 text-zinc-400 text-xs"></i>${order.address}
                                                </p>
                                                <div class="flex justify-between items-center">
                                                    <p class="text-xs text-zinc-500">
                                                        <i class="fas fa-phone mr-1"></i>${order.phone}
                                                    </p>
                                                    <p class="font-bold text-zinc-900" style="font-variant-numeric: tabular-nums">
                                                        ${Formatter.price(order.total_amount)}
                                                    </p>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                `}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } catch (error) {
            main.innerHTML = `
                <div class="max-w-6xl mx-auto px-6 py-16">
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Không thể tải thông tin. Vui lòng thử lại.
                    </div>
                </div>
            `;
        }
    },

    getStatusClass(status) {
        const classes = {
            pending: 'bg-amber-100 text-amber-800',
            confirmed: 'bg-zinc-200 text-zinc-800',
            shipping: 'bg-violet-100 text-violet-800',
            completed: 'bg-emerald-100 text-emerald-800',
            cancelled: 'bg-red-100 text-red-800'
        };
        return classes[status] || 'bg-zinc-100 text-zinc-800';
    },

    getStatusText(status) {
        const texts = {
            pending: 'Chờ xác nhận',
            confirmed: 'Đã xác nhận',
            shipping: 'Đang giao',
            completed: 'Hoàn thành',
            cancelled: 'Đã hủy'
        };
        return texts[status] || status;
    }
};
