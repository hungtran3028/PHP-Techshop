// Cart Page

const CartPage = {
    render() {
        const main = document.getElementById('main-content');
        const items = Cart.getItems();
        const total = Cart.getTotal();

        if (items.length === 0) {
            main.innerHTML = `
                <div class="max-w-md mx-auto px-6 py-20 text-center">
                    <i class="fas fa-bag-shopping text-5xl text-zinc-300 mb-4"></i>
                    <h1 class="text-xl font-bold tracking-tight mb-2">Giỏ hàng trống</h1>
                    <p class="text-zinc-500 text-sm mb-6">Chưa có sản phẩm nào trong giỏ</p>
                    <a href="#/products" class="btn-primary !rounded-md">
                        Xem sản phẩm
                    </a>
                </div>
            `;
            return;
        }

        main.innerHTML = `
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                <h1 class="text-2xl font-bold tracking-tight mb-6">Giỏ hàng <span class="text-zinc-400 font-normal text-lg" style="font-variant-numeric: tabular-nums">(${items.length})</span></h1>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-3">
                        ${items.map(item => {
                            const fallback = `https://ui-avatars.com/api/?text=${encodeURIComponent(item.name.charAt(0))}&size=100&background=f4f4f5`;
                            const imageURL = !item.image
                                ? fallback
                                : item.image.startsWith('http')
                                    ? item.image
                                    : `http://localhost:8080/${item.image}`;
                            return `
                                <div class="bg-white rounded-lg border border-zinc-200 p-4 flex gap-4">
                                    <img src="${imageURL}" alt="${item.name}"
                                         class="w-20 h-20 object-cover rounded-md flex-shrink-0"
                                         onerror="this.src='https://ui-avatars.com/api/?text=${encodeURIComponent(item.name.charAt(0))}&size=100&background=f4f4f5'">
                                    <div class="flex-1 min-w-0">
                                        <a href="#/product/${item.id}" class="font-semibold text-zinc-900 hover:text-zinc-700 block truncate text-sm">${item.name}</a>
                                        <p class="text-zinc-900 font-semibold mt-1 text-sm" style="font-variant-numeric: tabular-nums">${Formatter.price(item.price)}</p>
                                        <div class="flex items-center gap-2 mt-2">
                                            <button onclick="CartPage.updateQuantity(${item.id}, ${item.quantity - 1})"
                                                    class="w-7 h-7 rounded-md bg-zinc-100 hover:bg-zinc-200 flex items-center justify-center transition text-xs">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <span class="w-8 text-center font-semibold text-sm" style="font-variant-numeric: tabular-nums">${item.quantity}</span>
                                            <button onclick="CartPage.updateQuantity(${item.id}, ${item.quantity + 1})"
                                                    class="w-7 h-7 rounded-md bg-zinc-100 hover:bg-zinc-200 flex items-center justify-center transition text-xs">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="text-right flex flex-col items-end justify-between">
                                        <p class="font-semibold text-sm text-zinc-900" style="font-variant-numeric: tabular-nums">${Formatter.price(item.price * item.quantity)}</p>
                                        <button onclick="CartPage.removeItem(${item.id})"
                                                class="text-zinc-400 hover:text-red-600 text-xs transition">
                                            <i class="fas fa-trash mr-1"></i>Xóa
                                        </button>
                                    </div>
                                </div>
                            `;
                        }).join('')}
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg border border-zinc-200 p-6 sticky top-20">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-zinc-700 mb-4">Tóm tắt</h2>
                            <div class="space-y-2 mb-4">
                                <div class="flex justify-between text-zinc-600 text-sm">
                                    <span>Tạm tính</span>
                                    <span style="font-variant-numeric: tabular-nums">${Formatter.price(total)}</span>
                                </div>
                                <div class="flex justify-between text-zinc-600 text-sm">
                                    <span>Phí giao hàng</span>
                                    <span class="text-emerald-700 font-medium">Miễn phí</span>
                                </div>
                            </div>
                            <div class="border-t border-zinc-200 pt-4 mb-4">
                                <div class="flex justify-between text-base font-bold">
                                    <span>Tổng cộng</span>
                                    <span class="text-zinc-900" style="font-variant-numeric: tabular-nums">${Formatter.price(total)}</span>
                                </div>
                            </div>
                            <a href="#/checkout" class="block w-full btn-primary !py-2.5 text-center !rounded-md">
                                Thanh toán
                            </a>
                            <a href="#/products" class="block w-full text-center text-sm text-zinc-500 hover:text-zinc-900 mt-3 font-medium transition">
                                ← Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        `;
    },

    updateQuantity(productId, quantity) {
        Cart.updateQuantity(productId, quantity);
        this.render();
    },

    removeItem(productId) {
        const item = Cart.getItems().find(i => i.id === productId);
        Modal.show(
            'Xóa sản phẩm',
            `<p class="text-sm">Xóa <strong>"${item?.name || 'sản phẩm này'}"</strong> khỏi giỏ hàng?</p>`,
            () => {
                Cart.removeItem(productId);
                this.render();
            }
        );
    }
};
