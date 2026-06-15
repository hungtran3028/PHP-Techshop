// Admin Categories Page

const AdminCategoriesPage = {
    categories: [],

    async render() {
        if (!Auth.isAuthenticated() || !Auth.isAdmin()) {
            router.redirectTo('/login');
            return;
        }

        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            this.categories = await api.getCategories();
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
                    <h1 class="text-2xl font-bold tracking-tight">Danh mục</h1>
                    <button onclick="AdminCategoriesPage.showAddForm()"
                            class="btn-primary !py-2 !px-4 !rounded-md text-sm">
                        <i class="fas fa-plus mr-2"></i>Thêm mới
                    </button>
                </div>

                <div class="bg-white rounded-lg border border-zinc-200 overflow-hidden">
                    <table class="w-full data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên danh mục</th>
                                <th>Mô tả</th>
                                <th>Ngày tạo</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${this.categories.length === 0 ? `
                                <tr><td colspan="5" class="py-10 text-center text-zinc-400 text-sm">Chưa có danh mục</td></tr>
                            ` : this.categories.map(category => `
                                <tr>
                                    <td class="font-semibold text-zinc-900" style="font-variant-numeric: tabular-nums">#${category.id}</td>
                                    <td class="font-semibold text-zinc-900">${category.name}</td>
                                    <td class="text-zinc-600 text-sm">${Formatter.truncate(category.description || '', 60)}</td>
                                    <td class="text-zinc-600 text-sm">${Formatter.datetime(category.created_at)}</td>
                                    <td class="text-center whitespace-nowrap">
                                        <button onclick="AdminCategoriesPage.showEditForm(${category.id})"
                                                class="text-zinc-500 hover:text-zinc-900 mr-3 transition" title="Sửa">
                                            <i class="fas fa-pen-to-square"></i>
                                        </button>
                                        <button onclick="AdminCategoriesPage.confirmDelete(${category.id})"
                                                class="text-zinc-500 hover:text-red-600 transition" title="Xóa">
                                            <i class="fas fa-trash"></i>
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

    getFormHTML(category = null) {
        return `
            <form id="category-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Tên danh mục</label>
                    <input type="text" id="cf-name" required value="${category?.name || ''}"
                           class="input-field !rounded-md" placeholder="Tên danh mục">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5 text-zinc-700">Mô tả</label>
                    <textarea id="cf-description" rows="3" class="input-field !rounded-md"
                              placeholder="Mô tả danh mục">${category?.description || ''}</textarea>
                </div>
                <div id="cf-form-error" class="alert alert-error hidden"></div>
            </form>
        `;
    },

    getFormData() {
        return {
            name: document.getElementById('cf-name').value.trim(),
            description: document.getElementById('cf-description').value.trim()
        };
    },

    showAddForm() {
        Modal.show('Thêm danh mục', this.getFormHTML(), async () => {
            const data = this.getFormData();
            try {
                await api.createCategory(data);
                Modal.alert('Đã thêm danh mục', 'success');
                setTimeout(() => this.render(), 1200);
            } catch (error) {
                const el = document.getElementById('cf-form-error');
                if (el) { el.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${error.message}`; el.classList.remove('hidden'); }
                throw error;
            }
        });
    },

    showEditForm(categoryId) {
        const category = this.categories.find(c => c.id === categoryId);
        if (!category) { Modal.alert('Không tìm thấy danh mục', 'error'); return; }

        Modal.show('Sửa danh mục', this.getFormHTML(category), async () => {
            const data = this.getFormData();
            try {
                await api.updateCategory(categoryId, data);
                Modal.alert('Đã cập nhật', 'success');
                setTimeout(() => this.render(), 1200);
            } catch (error) {
                const el = document.getElementById('cf-form-error');
                if (el) { el.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${error.message}`; el.classList.remove('hidden'); }
                throw error;
            }
        });
    },

    confirmDelete(categoryId) {
        const category = this.categories.find(c => c.id === categoryId);
        if (!category) return;

        Modal.show(
            'Xóa danh mục',
            `<p class="text-sm">Xóa danh mục <strong>"${category.name}"</strong>? Sản phẩm thuộc danh mục này sẽ mất phân loại.</p>`,
            async () => {
                try {
                    await api.deleteCategory(categoryId);
                    Modal.alert('Đã xóa', 'success');
                    setTimeout(() => this.render(), 1200);
                } catch (error) {
                    Modal.alert(error.message || 'Không thể xóa', 'error');
                }
            }
        );
    }
};
