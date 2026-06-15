// Admin Orders Page

const AdminOrdersPage = {
    orders: [],

    async render() {
        if (!Auth.isAuthenticated() || !Auth.isAdmin()) {
            router.redirectTo('/login');
            return;
        }

        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            this.orders = await api.getOrders();
            this.renderTable();
        } catch (error) {
            main.innerHTML = `
                <div class="max-w-6xl mx-auto px-6 py-16">
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Không thể tải dữ liệu: ${error.message}
                    </div>
                </div>
            `;
        }
    },

    renderTable() {
        const main = document.getElementById('main-content');
        main.innerHTML = `
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                <h1 class="text-2xl font-bold tracking-tight mb-6">Đơn hàng</h1>

                <div class="bg-white rounded-lg border border-zinc-200 overflow-x-auto">
                    <table class="w-full data-table">
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Khách hàng</th>
                                <th>SĐT</th>
                                <th>Ngày đặt</th>
                                <th class="text-right">Tổng tiền</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody>
                            ${this.orders.length === 0 ? `
                                <tr><td colspan="7" class="py-10 text-center text-zinc-400 text-sm">Chưa có đơn hàng</td></tr>
                            ` : this.orders.map(order => `
                                <tr>
                                    <td class="font-semibold text-zinc-900" style="font-variant-numeric: tabular-nums">#${order.id}</td>
                                    <td>
                                        <p class="font-semibold text-zinc-900">${order.name}</p>
                                        <p class="text-xs text-zinc-500 truncate max-w-[200px]">${order.address}</p>
                                    </td>
                                    <td class="text-zinc-600 text-sm">${order.phone}</td>
                                    <td class="text-zinc-600 text-sm">${Formatter.datetime(order.created_at)}</td>
                                    <td class="text-right font-semibold" style="font-variant-numeric: tabular-nums">${Formatter.price(order.total_amount)}</td>
                                    <td class="text-center">
                                        <select onchange="AdminOrdersPage.updateStatus(${order.id}, this.value)"
                                                class="text-xs font-semibold rounded-md border border-zinc-200 px-2 py-1 cursor-pointer ${this.getStatusClass(order.status)}">
                                            <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Chờ xác nhận</option>
                                            <option value="confirmed" ${order.status === 'confirmed' ? 'selected' : ''}>Đã xác nhận</option>
                                            <option value="shipping" ${order.status === 'shipping' ? 'selected' : ''}>Đang giao</option>
                                            <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Hoàn thành</option>
                                            <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Đã hủy</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <button onclick="AdminOrdersPage.viewDetails(${order.id})"
                                                class="text-zinc-500 hover:text-zinc-900 transition" title="Chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    },

    async updateStatus(orderId, status) {
        try {
            await api.updateOrderStatus(orderId, status);
            Modal.alert('Đã cập nhật trạng thái', 'success');
        } catch (error) {
            Modal.alert(error.message || 'Không thể cập nhật', 'error');
            this.render();
        }
    },

    async viewDetails(orderId) {
        try {
            const order = await api.getOrder(orderId);
            const modalContent = `
                <div class="space-y-4">
                    <div class="bg-zinc-50 rounded-lg p-4 border border-zinc-200">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500 mb-3">Khách hàng</h4>
                        <div class="space-y-1.5 text-sm">
                            <p><span class="text-zinc-500">Họ tên:</span> <strong>${order.name}</strong></p>
                            <p><span class="text-zinc-500">SĐT:</span> ${order.phone}</p>
                            <p><span class="text-zinc-500">Địa chỉ:</span> ${order.address}</p>
                            <p><span class="text-zinc-500">Ngày đặt:</span> ${Formatter.datetime(order.created_at)}</p>
                            <p><span class="text-zinc-500">Trạng thái:</span>
                                <span class="badge ${this.getStatusClass(order.status)}">${this.getStatusText(order.status)}</span>
                            </p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500 mb-3">Sản phẩm</h4>
                        <div class="space-y-2">
                            ${order.details && order.details.length > 0 ? order.details.map(item => {
                                const imageURL = !item.image
                                    ? 'https://via.placeholder.com/40x40?text=No'
                                    : item.image.startsWith('http')
                                        ? item.image
                                        : `http://localhost:8080/${item.image}`;
                                return `
                                    <div class="flex items-center gap-3 p-2 bg-zinc-50 rounded-lg border border-zinc-100">
                                        <img src="${imageURL}" alt="" class="w-10 h-10 object-cover rounded-md">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold truncate">${item.product_name || 'Sản phẩm'}</p>
                                            <p class="text-xs text-zinc-500">x${item.quantity} · ${Formatter.price(item.price)}</p>
                                        </div>
                                        <p class="font-semibold text-sm whitespace-nowrap" style="font-variant-numeric: tabular-nums">${Formatter.price(item.price * item.quantity)}</p>
                                    </div>
                                `;
                            }).join('') : '<p class="text-zinc-500 text-sm">Không có chi tiết</p>'}
                        </div>
                    </div>
                    <div class="border-t border-zinc-200 pt-3 flex justify-between items-center">
                        <span class="text-sm font-bold text-zinc-700">Tổng cộng</span>
                        <span class="font-bold text-lg" style="font-variant-numeric: tabular-nums">${Formatter.price(order.total_amount)}</span>
                    </div>
                </div>
            `;

            Modal.show(`Đơn #${orderId}`, modalContent);
        } catch (error) {
            Modal.alert('Không thể tải chi tiết: ' + error.message, 'error');
        }
    },

    getStatusClass(status) {
        const classes = {
            pending: 'bg-amber-100 text-amber-800 border-amber-200',
            confirmed: 'bg-zinc-200 text-zinc-800 border-zinc-300',
            shipping: 'bg-violet-100 text-violet-800 border-violet-200',
            completed: 'bg-emerald-100 text-emerald-800 border-emerald-200',
            cancelled: 'bg-red-100 text-red-800 border-red-200'
        };
        return classes[status] || 'bg-zinc-100 text-zinc-800 border-zinc-200';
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
