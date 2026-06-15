// Product Card Component

const ProductCard = {
    render(product) {
        const fallback = `https://ui-avatars.com/api/?text=${encodeURIComponent(product.name.charAt(0))}&size=300&background=f4f4f5&color=3f3f46&font-size=0.4`;
        const imageURL = !product.image
            ? fallback
            : product.image.startsWith('http')
                ? product.image
                : `http://localhost:8080/${product.image}`;

        return `
            <div class="product-card">
                <a href="#/product/${product.id}" class="block overflow-hidden">
                    <img src="${imageURL}" alt="${product.name}" loading="lazy"
                         onerror="this.src='https://ui-avatars.com/api/?text=${encodeURIComponent(product.name.charAt(0))}&size=300&background=f4f4f5&color=3f3f46'">
                </a>
                <div class="card-body">
                    <p class="product-category">${product.category_name || 'Chưa phân loại'}</p>
                    <a href="#/product/${product.id}" class="block">
                        <h3 class="product-name">${product.name}</h3>
                    </a>
                    <div class="flex items-center justify-between mt-3">
                        <p class="product-price">${Formatter.price(product.price)}</p>
                    </div>
                    <button onclick="ProductCard.addToCart(${product.id})"
                            class="w-full mt-3 btn-primary !py-2 text-sm !rounded-md">
                        Thêm vào giỏ
                    </button>
                </div>
            </div>
        `;
    },

    async addToCart(productId) {
        try {
            const product = await api.getProduct(productId);
            Cart.addItem(product);
            Modal.alert(`Đã thêm "${product.name}" vào giỏ hàng`, 'success');
        } catch (error) {
            Modal.alert('Không thể thêm sản phẩm vào giỏ hàng', 'error');
        }
    }
};
