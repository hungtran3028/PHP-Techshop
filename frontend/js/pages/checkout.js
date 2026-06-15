// Checkout Page

const CheckoutPage = {
    async render() {
        if (!Auth.isAuthenticated()) {
            router.redirectTo('/login');
            return;
        }

        const items = Cart.getItems();
        if (items.length === 0) {
            router.redirectTo('/cart');
            return;
        }

        const user = Auth.getUser();
        const total = Cart.getTotal();
        const main = document.getElementById('main-content');

        main.innerHTML = `
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                <h1 class="text-2xl font-bold tracking-tight mb-6">Thanh toán</h1>

                <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                    <div class="lg:col-span-3">
                        <div class="bg-white rounded-lg border border-zinc-200 p-6">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-zinc-700 mb-4">Thông tin giao hàng</h2>
                            <form id="checkout-form" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Họ và tên</label>
                                    <input type="text" id="name" required value="${user.fullname || ''}" class="input-field !rounded-md">
                                    <p id="name-error" class="text-red-600 text-xs mt-1 hidden"></p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Số điện thoại</label>
                                    <input type="tel" id="phone" required class="input-field !rounded-md" placeholder="0901234567">
                                    <p id="phone-error" class="text-red-600 text-xs mt-1 hidden"></p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Địa chỉ giao hàng</label>
                                    <textarea id="address" required rows="3" class="input-field !rounded-md" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
                                    <p id="address-error" class="text-red-600 text-xs mt-1 hidden"></p>
                                </div>

                                <div id="form-error" class="alert alert-error hidden"></div>

                                <button type="submit" class="w-full btn-primary !py-2.5 !rounded-md">
                                    Xác nhận đặt hàng
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg border border-zinc-200 p-6 sticky top-20">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-zinc-700 mb-4">Đơn hàng</h2>
                            <div class="space-y-3 mb-4">
                                ${items.map(item => `
                                    <div class="flex justify-between items-start gap-3">
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-sm text-zinc-900 truncate">${item.name}</p>
                                            <p class="text-xs text-zinc-500" style="font-variant-numeric: tabular-nums">x${item.quantity}</p>
                                        </div>
                                        <p class="font-semibold text-sm text-zinc-900 whitespace-nowrap" style="font-variant-numeric: tabular-nums">
                                            ${Formatter.price(item.price * item.quantity)}
                                        </p>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="border-t border-zinc-200 pt-4 space-y-2">
                                <div class="flex justify-between text-zinc-600 text-sm">
                                    <span>Tạm tính</span>
                                    <span style="font-variant-numeric: tabular-nums">${Formatter.price(total)}</span>
                                </div>
                                <div class="flex justify-between text-zinc-600 text-sm">
                                    <span>Phí giao hàng</span>
                                    <span class="text-emerald-700 font-medium">Miễn phí</span>
                                </div>
                                <div class="flex justify-between text-base font-bold border-t border-zinc-200 pt-3">
                                    <span>Tổng cộng</span>
                                    <span class="text-zinc-900" style="font-variant-numeric: tabular-nums">${Formatter.price(total)}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('checkout-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.handleCheckout();
        });
    },

    async handleCheckout() {
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();
        const items = Cart.getItems();

        document.querySelectorAll('[id$="-error"]').forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });

        const errors = {};
        if (!Validator.required(name)) errors.name = 'Vui lòng nhập họ và tên';
        if (!Validator.required(phone)) errors.phone = 'Vui lòng nhập số điện thoại';
        else if (!Validator.phone(phone)) errors.phone = 'Số điện thoại không hợp lệ';
        if (!Validator.required(address)) errors.address = 'Vui lòng nhập địa chỉ giao hàng';

        if (Object.keys(errors).length > 0) {
            Object.entries(errors).forEach(([field, message]) => {
                const errorEl = document.getElementById(`${field}-error`);
                if (errorEl) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                }
            });
            return;
        }

        try {
            const orderData = {
                name,
                phone,
                address,
                items: items.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    price: item.price
                }))
            };

            await api.createOrder(orderData);
            Cart.clear();

            const main = document.getElementById('main-content');
            main.innerHTML = `
                <div class="max-w-md mx-auto px-6 py-20 text-center">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-emerald-50 flex items-center justify-center">
                        <i class="fas fa-check text-emerald-600 text-2xl"></i>
                    </div>
                    <h1 class="text-xl font-bold tracking-tight mb-2">Đặt hàng thành công</h1>
                    <p class="text-zinc-500 text-sm mb-8">Chúng tôi sẽ liên hệ xác nhận đơn hàng trong thời gian sớm nhất.</p>
                    <a href="#/products" class="btn-primary !rounded-md inline-block">
                        Tiếp tục mua sắm
                    </a>
                </div>
            `;
        } catch (error) {
            const formError = document.getElementById('form-error');
            formError.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${error.message || 'Có lỗi xảy ra khi đặt hàng'}`;
            formError.classList.remove('hidden');
        }
    }
};
