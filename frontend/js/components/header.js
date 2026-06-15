// Header Component

const Header = {
    render() {
        const user = Auth.getUser();
        const isAuthenticated = Auth.isAuthenticated();
        const isAdmin = Auth.isAdmin();
        const cartCount = Cart.getCount();
        const currentPath = window.location.hash.slice(1) || '/';

        const headerHTML = `
            <header class="site-header">
                <div class="max-w-6xl mx-auto px-4 sm:px-6">
                    <div class="flex items-center justify-between h-14">
                        <a href="#/" class="logo">
                            <i class="fas fa-cube"></i>
                            <span>TechShop</span>
                        </a>

                        <nav class="hidden md:flex items-center gap-1">
                            <a href="#/" class="${currentPath === '/' ? 'active' : ''}">Trang chủ</a>
                            <a href="#/products" class="${currentPath.startsWith('/products') ? 'active' : ''}">Sản phẩm</a>
                            ${isAdmin ? `<a href="#/admin" class="${currentPath.startsWith('/admin') ? 'active' : ''}">Quản trị</a>` : ''}
                        </nav>

                        <div class="flex items-center gap-2">
                            <a href="#/cart" class="relative p-2 text-zinc-500 hover:text-zinc-900 transition">
                                <i class="fas fa-shopping-bag text-lg"></i>
                                ${cartCount > 0 ? `<span class="cart-badge">${cartCount}</span>` : ''}
                            </a>

                            ${isAuthenticated ? `
                                <div class="relative group">
                                    <button class="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-zinc-100 transition">
                                        <div class="w-7 h-7 rounded-md bg-zinc-900 flex items-center justify-center text-white font-semibold text-xs">
                                            ${(user.fullname || user.username).charAt(0).toUpperCase()}
                                        </div>
                                        <span class="hidden md:block text-sm font-medium text-zinc-700">${user.fullname || user.username}</span>
                                        <i class="fas fa-chevron-down text-[10px] text-zinc-400 hidden md:block"></i>
                                    </button>
                                    <div class="absolute right-0 mt-1 w-52 bg-white rounded-lg shadow-lg border border-zinc-100 py-1.5 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 z-50">
                                        <div class="px-3 py-2 border-b border-zinc-100">
                                            <p class="font-semibold text-sm text-zinc-900">${user.fullname || user.username}</p>
                                            <p class="text-xs text-zinc-500">${user.username}</p>
                                        </div>
                                        <a href="#/profile" class="flex items-center gap-2.5 px-3 py-2 text-zinc-700 hover:bg-zinc-50 text-sm">
                                            <i class="fas fa-user w-4 text-zinc-400"></i>Thông tin cá nhân
                                        </a>
                                        ${isAdmin ? `
                                            <a href="#/admin" class="flex items-center gap-2.5 px-3 py-2 text-zinc-700 hover:bg-zinc-50 text-sm">
                                                <i class="fas fa-chart-line w-4 text-zinc-400"></i>Dashboard
                                            </a>
                                        ` : ''}
                                        <div class="border-t border-zinc-100 mt-1 pt-1">
                                            <button onclick="Auth.logout()" class="w-full flex items-center gap-2.5 px-3 py-2 text-red-600 hover:bg-red-50 text-sm">
                                                <i class="fas fa-sign-out-alt w-4"></i>Đăng xuất
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            ` : `
                                <a href="#/login" class="text-sm text-zinc-600 hover:text-zinc-900 font-medium px-3 py-2 transition">
                                    Đăng nhập
                                </a>
                                <a href="#/register" class="text-sm bg-zinc-900 hover:bg-zinc-800 text-white px-4 py-2 rounded-md font-semibold transition">
                                    Đăng ký
                                </a>
                            `}
                        </div>
                    </div>

                    <nav class="md:hidden flex gap-1 pb-3 overflow-x-auto">
                        <a href="#/" class="text-xs text-zinc-600 hover:text-zinc-900 whitespace-nowrap px-3 py-1.5 rounded-md hover:bg-zinc-100 transition ${currentPath === '/' ? 'bg-zinc-100 font-semibold text-zinc-900' : ''}">Trang chủ</a>
                        <a href="#/products" class="text-xs text-zinc-600 hover:text-zinc-900 whitespace-nowrap px-3 py-1.5 rounded-md hover:bg-zinc-100 transition ${currentPath.startsWith('/products') ? 'bg-zinc-100 font-semibold text-zinc-900' : ''}">Sản phẩm</a>
                        <a href="#/cart" class="text-xs text-zinc-600 hover:text-zinc-900 whitespace-nowrap px-3 py-1.5 rounded-md hover:bg-zinc-100 transition">Giỏ hàng</a>
                        ${isAdmin ? `<a href="#/admin" class="text-xs text-zinc-600 hover:text-zinc-900 whitespace-nowrap px-3 py-1.5 rounded-md hover:bg-zinc-100 transition">Quản trị</a>` : ''}
                    </nav>
                </div>
            </header>
        `;

        document.getElementById('header').innerHTML = headerHTML;
    }
};
