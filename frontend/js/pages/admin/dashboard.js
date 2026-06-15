// Admin Dashboard

const AdminDashboardPage = {
    charts: {},

    async render() {
        if (!Auth.isAuthenticated() || !Auth.isAdmin()) {
            router.redirectTo('/login');
            return;
        }

        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            const stats = await api.getStats();
            this.renderDashboard(stats);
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

    renderDashboard(stats) {
        const main = document.getElementById('main-content');
        const s = stats.summary;

        main.innerHTML = `
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                <div class="flex items-baseline justify-between mb-8">
                    <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
                    <p class="text-sm text-zinc-500">${new Date().toLocaleDateString('vi-VN', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="stat-card" style="border-color: #1a1a2e">
                        <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-1">Doanh thu</p>
                        <p class="text-2xl font-bold text-zinc-900 tracking-tight" style="font-variant-numeric: tabular-nums">${this.formatShortPrice(s.total_revenue)}</p>
                        <i class="fas fa-arrow-trend-up text-zinc-300 text-lg absolute top-4 right-4"></i>
                    </div>
                    <div class="stat-card" style="border-color: #059669">
                        <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-1">Đơn hàng</p>
                        <p class="text-2xl font-bold text-zinc-900 tracking-tight" style="font-variant-numeric: tabular-nums">${s.total_orders}</p>
                        <i class="fas fa-bag-shopping text-zinc-300 text-lg absolute top-4 right-4"></i>
                    </div>
                    <div class="stat-card" style="border-color: #d97706">
                        <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-1">Sản phẩm</p>
                        <p class="text-2xl font-bold text-zinc-900 tracking-tight" style="font-variant-numeric: tabular-nums">${s.total_products}</p>
                        <i class="fas fa-box text-zinc-300 text-lg absolute top-4 right-4"></i>
                    </div>
                    <div class="stat-card" style="border-color: #7c3aed">
                        <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-1">Người dùng</p>
                        <p class="text-2xl font-bold text-zinc-900 tracking-tight" style="font-variant-numeric: tabular-nums">${s.total_users}</p>
                        <i class="fas fa-users text-zinc-300 text-lg absolute top-4 right-4"></i>
                    </div>
                </div>

                <!-- Today Stats -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white rounded-xl border border-zinc-200 p-5 flex items-center gap-4">
                        <div class="w-10 h-10 bg-zinc-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-day text-zinc-700"></i>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-500 font-medium">Đơn hôm nay</p>
                            <p class="text-xl font-bold text-zinc-900" style="font-variant-numeric: tabular-nums">${s.today_orders}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border border-zinc-200 p-5 flex items-center gap-4">
                        <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-amber-700"></i>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-500 font-medium">Chờ xử lý</p>
                            <p class="text-xl font-bold text-zinc-900" style="font-variant-numeric: tabular-nums">${s.pending_orders}</p>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 1 -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="lg:col-span-2 bg-white rounded-xl border border-zinc-200 p-6">
                        <h3 class="text-sm font-bold mb-4 text-zinc-700 uppercase tracking-wider">Doanh thu theo tháng</h3>
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                    <div class="bg-white rounded-xl border border-zinc-200 p-6">
                        <h3 class="text-sm font-bold mb-4 text-zinc-700 uppercase tracking-wider">Trạng thái đơn</h3>
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Charts Row 2 -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl border border-zinc-200 p-6">
                        <h3 class="text-sm font-bold mb-4 text-zinc-700 uppercase tracking-wider">Top sản phẩm</h3>
                        <canvas id="topProductsChart" height="200"></canvas>
                    </div>
                    <div class="bg-white rounded-xl border border-zinc-200 p-6">
                        <h3 class="text-sm font-bold mb-4 text-zinc-700 uppercase tracking-wider">Doanh thu theo danh mục</h3>
                        <canvas id="categoryChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8">
                    <a href="#/admin/products" class="bg-white rounded-xl border border-zinc-200 p-4 hover:border-zinc-300 hover:bg-zinc-50 transition flex items-center gap-4">
                        <div class="w-10 h-10 bg-zinc-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-box text-zinc-700"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Sản phẩm</h3>
                            <p class="text-xs text-zinc-500" style="font-variant-numeric: tabular-nums">${s.total_products} mục</p>
                        </div>
                    </a>
                    <a href="#/admin/categories" class="bg-white rounded-xl border border-zinc-200 p-4 hover:border-zinc-300 hover:bg-zinc-50 transition flex items-center gap-4">
                        <div class="w-10 h-10 bg-zinc-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tags text-zinc-700"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Danh mục</h3>
                            <p class="text-xs text-zinc-500" style="font-variant-numeric: tabular-nums">${s.total_categories} mục</p>
                        </div>
                    </a>
                    <a href="#/admin/orders" class="bg-white rounded-xl border border-zinc-200 p-4 hover:border-zinc-300 hover:bg-zinc-50 transition flex items-center gap-4">
                        <div class="w-10 h-10 bg-zinc-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-bag-shopping text-zinc-700"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Đơn hàng</h3>
                            <p class="text-xs text-zinc-500" style="font-variant-numeric: tabular-nums">${s.total_orders} đơn</p>
                        </div>
                    </a>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white rounded-xl border border-zinc-200 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-bold text-zinc-700 uppercase tracking-wider">Đơn gần đây</h3>
                        <a href="#/admin/orders" class="text-xs text-zinc-500 hover:text-zinc-800 font-medium transition">Xem tất cả →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full data-table">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Khách hàng</th>
                                    <th>Ngày đặt</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-right">Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${stats.recent_orders.length === 0 ? `
                                    <tr><td colspan="5" class="py-10 text-center text-zinc-400 text-sm">Chưa có đơn hàng</td></tr>
                                ` : stats.recent_orders.map(order => `
                                    <tr>
                                        <td class="font-semibold text-zinc-900" style="font-variant-numeric: tabular-nums">#${order.id}</td>
                                        <td>
                                            <p class="font-semibold text-zinc-900">${order.name}</p>
                                            <p class="text-xs text-zinc-500">${order.phone}</p>
                                        </td>
                                        <td class="text-sm text-zinc-600">${Formatter.datetime(order.created_at)}</td>
                                        <td class="text-center">
                                            <span class="badge ${this.getStatusClass(order.status)}">
                                                ${this.getStatusText(order.status)}
                                            </span>
                                        </td>
                                        <td class="text-right font-semibold" style="font-variant-numeric: tabular-nums">${Formatter.price(order.total_amount)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

        setTimeout(() => this.renderCharts(stats), 100);
    },

    renderCharts(stats) {
        Object.values(this.charts).forEach(c => c.destroy());
        this.charts = {};

        Chart.defaults.font.family = "'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif";
        Chart.defaults.color = '#71717a';

        this.renderRevenueChart(stats.revenue_by_month);
        this.renderStatusChart(stats.orders_by_status);
        this.renderTopProductsChart(stats.top_products);
        this.renderCategoryChart(stats.revenue_by_category);
    },

    renderRevenueChart(data) {
        const ctx = document.getElementById('revenueChart');
        if (!ctx) return;

        this.charts.revenue = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.label),
                datasets: [
                    {
                        label: 'Doanh thu',
                        data: data.map(d => d.revenue),
                        backgroundColor: 'rgba(26, 26, 46, 0.75)',
                        borderRadius: 4,
                        borderSkipped: false,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Đơn hàng',
                        data: data.map(d => d.order_count),
                        type: 'line',
                        borderColor: '#d97706',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: '#d97706',
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleColor: '#fff',
                        bodyColor: '#d4d4d8',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => {
                                if (ctx.dataset.label === 'Doanh thu') return ` ${Formatter.price(ctx.raw)}`;
                                return ` ${ctx.raw} đơn`;
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: {
                        type: 'linear', position: 'left',
                        grid: { color: '#f4f4f5' },
                        ticks: { callback: (v) => this.formatShortPrice(v), font: { size: 11 } }
                    },
                    y1: {
                        type: 'linear', position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1, font: { size: 11 } }
                    }
                }
            }
        });
    },

    renderStatusChart(data) {
        const ctx = document.getElementById('statusChart');
        if (!ctx) return;

        const colors = {
            pending: '#d97706',
            confirmed: '#1a1a2e',
            shipping: '#7c3aed',
            completed: '#059669',
            cancelled: '#dc2626'
        };

        this.charts.status = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.map(d => d.label),
                datasets: [{
                    data: data.map(d => d.count),
                    backgroundColor: data.map(d => colors[d.status] || '#71717a'),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 }, usePointStyle: true, pointStyle: 'rectRounded' } },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => {
                                const item = data[ctx.dataIndex];
                                return ` ${item.label}: ${item.count} đơn`;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    },

    renderTopProductsChart(data) {
        const ctx = document.getElementById('topProductsChart');
        if (!ctx) return;

        if (data.length === 0) {
            ctx.parentElement.innerHTML += '<p class="text-center text-zinc-400 py-8 text-sm">Chưa có dữ liệu</p>';
            return;
        }

        const palette = ['#1a1a2e', '#3f3f46', '#52525b', '#71717a', '#a1a1aa', '#d97706', '#059669', '#7c3aed', '#dc2626', '#1d4ed8'];

        this.charts.topProducts = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.name.length > 25 ? d.name.substring(0, 25) + '...' : d.name),
                datasets: [{
                    label: 'Đã bán',
                    data: data.map(d => d.total_sold),
                    backgroundColor: palette.slice(0, data.length),
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => {
                                const item = data[ctx.dataIndex];
                                return [` Đã bán: ${item.total_sold}`, ` Doanh thu: ${Formatter.price(item.total_revenue)}`];
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { color: '#f4f4f5' }, ticks: { stepSize: 1, font: { size: 11 } } },
                    y: { grid: { display: false }, ticks: { font: { size: 11 } } }
                }
            }
        });
    },

    renderCategoryChart(data) {
        const ctx = document.getElementById('categoryChart');
        if (!ctx) return;

        if (data.length === 0) {
            ctx.parentElement.innerHTML += '<p class="text-center text-zinc-400 py-8 text-sm">Chưa có dữ liệu</p>';
            return;
        }

        const colors = ['#1a1a2e', '#059669', '#d97706', '#dc2626', '#7c3aed', '#0891b2', '#e11d48'];

        this.charts.category = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.map(d => d.name),
                datasets: [{
                    data: data.map(d => d.total_revenue),
                    backgroundColor: colors.slice(0, data.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 }, usePointStyle: true, pointStyle: 'rectRounded' } },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => {
                                const item = data[ctx.dataIndex];
                                const total = data.reduce((s, d) => s + d.total_revenue, 0);
                                const percent = total > 0 ? ((item.total_revenue / total) * 100).toFixed(1) : 0;
                                return ` ${item.name}: ${Formatter.price(item.total_revenue)} (${percent}%)`;
                            }
                        }
                    }
                }
            }
        });
    },

    formatShortPrice(price) {
        if (price >= 1000000000) return (price / 1000000000).toFixed(1) + ' tỷ';
        if (price >= 1000000) return (price / 1000000).toFixed(1) + 'tr';
        if (price >= 1000) return (price / 1000).toFixed(0) + 'k';
        return price.toString();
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
