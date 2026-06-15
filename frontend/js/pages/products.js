// Products Page

const ProductsPage = {
    allProducts: [],
    categories: [],

    async render() {
        const main = document.getElementById('main-content');
        main.innerHTML = '<div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i><p>Đang tải...</p></div>';

        try {
            [this.allProducts, this.categories] = await Promise.all([
                api.getProducts(),
                api.getCategories()
            ]);

            const hash = window.location.hash;
            const urlParams = new URLSearchParams(hash.split('?')[1] || '');
            const initCategory = urlParams.get('category') || '';

            this.renderPage(initCategory);
        } catch (error) {
            main.innerHTML = `
                <div class="max-w-md mx-auto px-6 py-20 text-center">
                    <i class="fas fa-wifi text-4xl text-zinc-300 mb-4"></i>
                    <h2 class="text-lg font-bold mb-2">Không thể tải sản phẩm</h2>
                    <button onclick="ProductsPage.render()" class="btn-primary !rounded-md mt-4">
                        <i class="fas fa-redo mr-2"></i>Thử lại
                    </button>
                </div>
            `;
        }
    },

    renderPage(initCategory = '') {
        const main = document.getElementById('main-content');
        main.innerHTML = `
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
                <div class="flex items-baseline justify-between mb-6">
                    <h1 class="text-2xl font-bold tracking-tight">Sản phẩm</h1>
                    <p class="text-sm text-zinc-500" style="font-variant-numeric: tabular-nums">${this.allProducts.length} mục</p>
                </div>

                <div class="bg-white rounded-lg border border-zinc-200 p-3 mb-6">
                    <div class="flex flex-wrap gap-3">
                        <div class="flex-1 min-w-[200px]">
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 text-sm"></i>
                                <input type="text" id="search-input"
                                       placeholder="Tìm kiếm..."
                                       class="input-field !pl-9 !py-2 !text-sm !rounded-md">
                            </div>
                        </div>
                        <div class="min-w-[160px]">
                            <select id="category-filter" class="input-field !py-2 !text-sm !rounded-md">
                                <option value="">Tất cả danh mục</option>
                                ${this.categories.map(cat => `
                                    <option value="${cat.id}" ${cat.id == initCategory ? 'selected' : ''}>${cat.name}</option>
                                `).join('')}
                            </select>
                        </div>
                    </div>
                </div>

                <div id="products-grid" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    ${this.allProducts.map(p => ProductCard.render(p)).join('')}
                </div>

                ${this.allProducts.length === 0 ? `
                    <div class="text-center py-16">
                        <i class="fas fa-box-open text-4xl text-zinc-300 mb-4"></i>
                        <p class="text-zinc-500 text-sm">Chưa có sản phẩm</p>
                    </div>
                ` : ''}
            </div>
        `;

        document.getElementById('search-input').addEventListener('input', (e) => {
            this.filter(e.target.value, document.getElementById('category-filter').value);
        });

        document.getElementById('category-filter').addEventListener('change', (e) => {
            this.filter(document.getElementById('search-input').value, e.target.value);
        });

        if (initCategory) {
            this.filter('', initCategory);
        }
    },

    filter(searchTerm, categoryId) {
        let filtered = this.allProducts;

        if (searchTerm) {
            const term = searchTerm.toLowerCase();
            filtered = filtered.filter(p =>
                p.name.toLowerCase().includes(term) ||
                (p.description && p.description.toLowerCase().includes(term))
            );
        }

        if (categoryId) {
            filtered = filtered.filter(p => p.category_id == categoryId);
        }

        const grid = document.getElementById('products-grid');
        if (filtered.length > 0) {
            grid.innerHTML = filtered.map(p => ProductCard.render(p)).join('');
        } else {
            grid.innerHTML = `
                <div class="col-span-full text-center py-16">
                    <i class="fas fa-search text-4xl text-zinc-300 mb-4"></i>
                    <p class="text-zinc-500 text-sm">Không tìm thấy sản phẩm phù hợp</p>
                </div>
            `;
        }
    }
};
