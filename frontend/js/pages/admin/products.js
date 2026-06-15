// Admin Products Page

const AdminProductsPage = {
    products: [],
    categories: [],

    async render() {
        if (!Auth.isAuthenticated() || !Auth.isAdmin()) {
            router.redirectTo('/login');
            return;
        }

        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            [this.products, this.categories] = await Promise.all([
                api.getProducts(),
                api.getCategories()
            ]);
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
                <div class="flex items-baseline justify-between mb-6">
                    <h1 class="text-2xl font-bold tracking-tight">Sản phẩm</h1>
                    <button onclick="AdminProductsPage.showAddForm()"
                            class="btn-primary !py-2 !px-4 !rounded-md text-sm">
                        <i class="fas fa-plus mr-2"></i>Thêm mới
                    </button>
                </div>

                <div class="bg-white rounded-lg border border-zinc-200 overflow-x-auto">
                    <table class="w-full data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hình</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th class="text-right">Giá</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${this.products.length === 0 ? `
                                <tr><td colspan="6" class="py-10 text-center text-zinc-400 text-sm">Chưa có sản phẩm</td></tr>
                            ` : this.products.map(product => {
                                const imageURL = !product.image
                                    ? 'https://via.placeholder.com/60x60?text=No+Image'
                                    : product.image.startsWith('http')
                                        ? product.image
                                        : `http://localhost:8080/${product.image}`;
                                return `
                                    <tr>
                                        <td class="font-semibold text-zinc-900" style="font-variant-numeric: tabular-nums">#${product.id}</td>
                                        <td>
                                            <img src="${imageURL}" alt="" class="w-10 h-10 object-cover rounded-md">
                                        </td>
                                        <td class="font-semibold text-zinc-900">${product.name}</td>
                                        <td class="text-zinc-600 text-sm">${product.category_name || 'Chưa phân loại'}</td>
                                        <td class="text-right font-semibold" style="font-variant-numeric: tabular-nums">${Formatter.price(product.price)}</td>
                                        <td class="text-center whitespace-nowrap">
                                            <button onclick="AdminProductsPage.showEditForm(${product.id})"
                                                    class="text-zinc-500 hover:text-zinc-900 mr-3 transition" title="Sửa">
                                                <i class="fas fa-pen-to-square"></i>
                                            </button>
                                            <button onclick="AdminProductsPage.confirmDelete(${product.id})"
                                                    class="text-zinc-500 hover:text-red-600 transition" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    },

    getFormHTML(product = null) {
        return `
            <form id="product-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Tên sản phẩm</label>
                    <input type="text" id="pf-name" required value="${product?.name || ''}"
                           class="input-field !rounded-md" placeholder="10-100 ký tự">
                    <p id="pf-name-error" class="text-red-600 text-xs mt-1 hidden"></p>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Mô tả</label>
                    <textarea id="pf-description" rows="3" required
                              class="input-field !rounded-md" placeholder="Mô tả sản phẩm">${product?.description || ''}</textarea>
                    <p id="pf-description-error" class="text-red-600 text-xs mt-1 hidden"></p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Giá (VNĐ)</label>
                        <input type="number" id="pf-price" required step="0.01" min="1"
                               value="${product?.price || ''}" class="input-field !rounded-md" placeholder="0">
                        <p id="pf-price-error" class="text-red-600 text-xs mt-1 hidden"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Danh mục</label>
                        <select id="pf-category_id" class="input-field !rounded-md">
                            <option value="">Chưa phân loại</option>
                            ${this.categories.map(cat => `
                                <option value="${cat.id}" ${product?.category_id == cat.id ? 'selected' : ''}>${cat.name}</option>
                            `).join('')}
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Hình ảnh (URL)</label>
                    <input type="text" id="pf-image" value="${product?.image || ''}" class="input-field !rounded-md"
                           placeholder="uploads/product_xxx.jpg">
                </div>
                <div id="pf-form-error" class="alert alert-error hidden"></div>
            </form>
        `;
    },

    getFormData() {
        return {
            name: document.getElementById('pf-name').value.trim(),
            description: document.getElementById('pf-description').value.trim(),
            price: parseFloat(document.getElementById('pf-price').value) || 0,
            category_id: document.getElementById('pf-category_id').value || null,
            image: document.getElementById('pf-image').value.trim() || null
        };
    },

    showFormErrors(errors) {
        if (typeof errors === 'string') {
            const el = document.getElementById('pf-form-error');
            if (el) { el.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errors}`; el.classList.remove('hidden'); }
            return;
        }
        for (const [field, message] of Object.entries(errors)) {
            const el = document.getElementById(`pf-${field}-error`);
            if (el) { el.textContent = message; el.classList.remove('hidden'); }
        }
    },

    showAddForm() {
        Modal.show('Thêm sản phẩm', this.getFormHTML(), async () => {
            const data = this.getFormData();
            try {
                await api.createProduct(data);
                Modal.alert('Đã thêm sản phẩm', 'success');
                setTimeout(() => this.render(), 1200);
            } catch (error) {
                this.showFormErrors(error.message || 'Có lỗi xảy ra');
                throw error;
            }
        });
    },

    showEditForm(productId) {
        const product = this.products.find(p => p.id === productId);
        if (!product) { Modal.alert('Không tìm thấy sản phẩm', 'error'); return; }

        Modal.show('Sửa sản phẩm', this.getFormHTML(product), async () => {
            const data = this.getFormData();
            try {
                await api.updateProduct(productId, data);
                Modal.alert('Đã cập nhật', 'success');
                setTimeout(() => this.render(), 1200);
            } catch (error) {
                this.showFormErrors(error.message || 'Có lỗi xảy ra');
                throw error;
            }
        });
    },

    confirmDelete(productId) {
        const product = this.products.find(p => p.id === productId);
        if (!product) return;

        Modal.show(
            'Xóa sản phẩm',
            `<p class="text-sm">Xóa <strong>"${product.name}"</strong>? Hành động này không thể hoàn tác.</p>`,
            async () => {
                try {
                    await api.deleteProduct(productId);
                    Modal.alert('Đã xóa', 'success');
                    setTimeout(() => this.render(), 1200);
                } catch (error) {
                    Modal.alert(error.message || 'Không thể xóa', 'error');
                }
            }
        );
    }
};
