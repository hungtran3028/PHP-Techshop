// Cart State Manager

const Cart = {
    // Lấy giỏ hàng
    getItems() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    },

    // Lưu giỏ hàng
    saveItems(items) {
        localStorage.setItem('cart', JSON.stringify(items));
        this.updateCartBadge();
    },

    // Thêm sản phẩm vào giỏ
    addItem(product) {
        const items = this.getItems();
        const existingIndex = items.findIndex(item => item.id === product.id);

        if (existingIndex >= 0) {
            items[existingIndex].quantity += 1;
        } else {
            items.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: 1
            });
        }

        this.saveItems(items);
        return items;
    },

    // Cập nhật số lượng
    updateQuantity(productId, quantity) {
        const items = this.getItems();
        const index = items.findIndex(item => item.id === productId);

        if (index >= 0) {
            if (quantity <= 0) {
                items.splice(index, 1);
            } else {
                items[index].quantity = quantity;
            }
            this.saveItems(items);
        }

        return items;
    },

    // Xóa sản phẩm
    removeItem(productId) {
        let items = this.getItems();
        items = items.filter(item => item.id !== productId);
        this.saveItems(items);
        return items;
    },

    // Xóa tất cả
    clear() {
        localStorage.removeItem('cart');
        this.updateCartBadge();
    },

    // Tính tổng tiền
    getTotal() {
        const items = this.getItems();
        return items.reduce((total, item) => total + (item.price * item.quantity), 0);
    },

    // Đếm số lượng sản phẩm
    getCount() {
        const items = this.getItems();
        return items.reduce((count, item) => count + item.quantity, 0);
    },

    // Cập nhật badge trên header
    updateCartBadge() {
        const badge = document.getElementById('cart-badge');
        if (badge) {
            const count = this.getCount();
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }
};
