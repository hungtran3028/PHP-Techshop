// Product Detail Page

const ProductDetailPage = {
    async render(params) {
        const productId = params[0];
        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            const product = await api.getProduct(productId);
            const fallback = `https://ui-avatars.com/api/?text=${encodeURIComponent(product.name.charAt(0))}&size=600&background=f4f4f5&color=3f3f46&font-size=0.3`;
            const imageURL = !product.image
                ? fallback
                : product.image.startsWith('http')
                    ? product.image
                    : `http://localhost:8080/${product.image}`;

            main.innerHTML = `
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                    <nav class="flex items-center gap-2 text-sm text-zinc-500 mb-8">
                        <a href="#/" class="hover:text-zinc-900 transition">Trang chủ</a>
                        <span class="text-zinc-300">/</span>
                        <a href="#/products" class="hover:text-zinc-900 transition">Sản phẩm</a>
                        <span class="text-zinc-300">/</span>
                        <span class="text-zinc-900 font-medium truncate">${product.name}</span>
                    </nav>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                        <div class="relative overflow-hidden rounded-xl bg-zinc-100">
                            <img src="${imageURL}" alt="${product.name}"
                                 class="w-full h-[420px] object-cover"
                                 onerror="this.src='https://ui-avatars.com/api/?text=${encodeURIComponent(product.name.charAt(0))}&size=600&background=f4f4f5'">
                        </div>

                        <div class="flex flex-col">
                            <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">${product.category_name || 'Sản phẩm'}</p>
                            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-zinc-900 mb-4 leading-tight">${product.name}</h1>
                            <p class="text-3xl font-bold text-zinc-900 mb-6" style="font-variant-numeric: tabular-nums">${Formatter.price(product.price)}</p>

                            <div class="border-t border-zinc-200 pt-6 mb-6">
                                <h3 class="text-sm font-bold text-zinc-700 uppercase tracking-wider mb-3">Mô tả</h3>
                                <p class="text-zinc-600 leading-relaxed text-sm">${product.description || 'Chưa có mô tả'}</p>
                            </div>

                            <div class="mt-auto space-y-3 pt-4">
                                <button onclick="ProductDetailPage.addToCart(${product.id})"
                                        class="w-full btn-primary !py-3 text-base !rounded-md">
                                    <i class="fas fa-bag-shopping mr-2"></i>Thêm vào giỏ hàng
                                </button>
                                <a href="#/products" class="block text-center text-zinc-500 hover:text-zinc-900 text-sm font-medium transition">
                                    ← Tiếp tục mua sắm
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } catch (error) {
            main.innerHTML = `
                <div class="max-w-md mx-auto px-6 py-20 text-center">
                    <i class="fas fa-box-open text-4xl text-zinc-300 mb-4"></i>
                    <h2 class="text-lg font-bold mb-2">Không tìm thấy sản phẩm</h2>
                    <a href="#/products" class="btn-primary inline-block mt-4 !rounded-md">Quay lại</a>
                </div>
            `;
        }
    },

    async addToCart(productId) {
        try {
            const product = await api.getProduct(productId);
            Cart.addItem(product);
            Modal.alert(`Đã thêm "${product.name}" vào giỏ hàng`, 'success');
        } catch (error) {
            Modal.alert('Không thể thêm sản phẩm', 'error');
        }
    }
};
