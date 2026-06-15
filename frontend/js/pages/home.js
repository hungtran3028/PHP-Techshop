// Home Page

const HomePage = {
    async render() {
        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            const [products, categories] = await Promise.all([
                api.getProducts(),
                api.getCategories()
            ]);
            const featured = products.slice(0, 8);

            main.innerHTML = `
                <!-- Hero -->
                <section class="hero">
                    <div class="max-w-6xl mx-auto px-6 relative z-10">
                        <div class="max-w-xl">
                            <p class="text-sm font-medium text-zinc-500 uppercase tracking-widest mb-4">TechShop</p>
                            <h1>Công nghệ<br>cho cuộc sống</h1>
                            <p>Sản phẩm chính hãng, bảo hành đầy đủ. Giao nhanh trong ngày tại TP.HCM.</p>
                            <div class="flex items-center gap-4">
                                <a href="#/products" class="btn-hero">
                                    Xem sản phẩm
                                    <i class="fas fa-arrow-right text-sm"></i>
                                </a>
                                <a href="#/products" class="text-zinc-400 hover:text-white text-sm font-medium transition">
                                    Hoặc duyệt theo danh mục →
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Categories -->
                <section class="max-w-6xl mx-auto px-6 py-16">
                    <div class="flex items-baseline justify-between mb-8">
                        <h2 class="text-xl font-bold tracking-tight">Danh mục</h2>
                        <a href="#/products" class="text-sm text-zinc-500 hover:text-zinc-800 font-medium transition">
                            Tất cả sản phẩm →
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        ${categories.map(cat => `
                            <a href="#/products?category=${cat.id}"
                               class="bg-zinc-50 hover:bg-zinc-100 rounded-lg p-4 text-center transition group border border-zinc-100">
                                <div class="w-10 h-10 mx-auto mb-2 rounded-lg bg-white group-hover:bg-zinc-50 flex items-center justify-center transition border border-zinc-200">
                                    <i class="fas fa-${this.getCategoryIcon(cat.name)} text-zinc-700"></i>
                                </div>
                                <p class="font-semibold text-sm text-zinc-800">${cat.name}</p>
                            </a>
                        `).join('')}
                    </div>
                </section>

                <!-- Featured Products -->
                <section class="max-w-6xl mx-auto px-6 pb-16">
                    <div class="flex items-baseline justify-between mb-8">
                        <h2 class="text-xl font-bold tracking-tight">Nổi bật</h2>
                        <a href="#/products" class="text-sm text-zinc-500 hover:text-zinc-800 font-medium transition">
                            Xem tất cả →
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        ${featured.map(p => ProductCard.render(p)).join('')}
                    </div>
                </section>

                <!-- Features -->
                <section class="max-w-6xl mx-auto px-6 pb-20">
                    <div class="feature-section">
                        <div class="feature-card">
                            <i class="fas fa-truck-fast"></i>
                            <h3>Giao nhanh trong ngày</h3>
                            <p>Miễn phí với đơn từ 5 triệu. Nội thành TP.HCM giao trong 2-4 giờ.</p>
                        </div>
                        <div class="feature-card">
                            <i class="fas fa-rotate-left"></i>
                            <h3>Đổi trả 30 ngày</h3>
                            <p>Sản phẩm lỗi hoàn tiền hoặc đổi mới, không cần lý do.</p>
                        </div>
                        <div class="feature-card">
                            <i class="fas fa-certificate"></i>
                            <h3>Bảo hành chính hãng</h3>
                            <p>12 tháng bảo hành theo tiêu chuẩn nhà sản xuất.</p>
                        </div>
                        <div class="feature-card">
                            <i class="fas fa-comments"></i>
                            <h3>Tư vấn trực tiếp</h3>
                            <p>Chat hoặc gọi 0901 234 567, phản hồi trong 5 phút.</p>
                        </div>
                    </div>
                </section>
            `;
        } catch (error) {
            main.innerHTML = `
                <div class="max-w-md mx-auto px-6 py-20 text-center">
                    <i class="fas fa-wifi text-4xl text-zinc-300 mb-4"></i>
                    <h2 class="text-lg font-bold mb-2">Không thể kết nối</h2>
                    <p class="text-zinc-500 text-sm mb-6">Kiểm tra kết nối mạng và thử lại.</p>
                    <button onclick="HomePage.render()" class="btn-primary">
                        <i class="fas fa-redo mr-2"></i>Thử lại
                    </button>
                </div>
            `;
        }
    },

    getCategoryIcon(name) {
        const icons = {
            'Điện thoại': 'mobile-alt',
            'Laptop': 'laptop',
            'Máy tính bảng': 'tablet-alt',
            'Phụ kiện': 'headphones',
            'Thiết bị âm thanh': 'volume-up'
        };
        return icons[name] || 'tag';
    }
};
