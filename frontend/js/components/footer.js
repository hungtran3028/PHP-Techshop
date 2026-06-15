// Footer Component

const Footer = {
    render() {
        const footerHTML = `
            <footer class="site-footer mt-16">
                <div class="max-w-6xl mx-auto px-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-10">
                        <div class="md:col-span-5">
                            <div class="flex items-center gap-2 mb-4">
                                <i class="fas fa-cube text-xl text-zinc-400"></i>
                                <span class="text-lg font-bold text-white tracking-tight">TechShop</span>
                            </div>
                            <p class="text-sm leading-relaxed text-zinc-500 max-w-xs">
                                Sản phẩm công nghệ chính hãng với giá tốt nhất. Giao nhanh, bảo hành đầy đủ.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <h3>Trang</h3>
                            <ul class="space-y-2.5">
                                <li><a href="#/">Trang chủ</a></li>
                                <li><a href="#/products">Sản phẩm</a></li>
                                <li><a href="#/cart">Giỏ hàng</a></li>
                            </ul>
                        </div>

                        <div class="md:col-span-3">
                            <h3>Liên hệ</h3>
                            <ul class="space-y-2.5">
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-zinc-600 w-4 text-xs"></i>
                                    123 Nguyễn Trãi, Q.1, TP.HCM
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-phone text-zinc-600 w-4 text-xs"></i>
                                    0901 234 567
                                </li>
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-envelope text-zinc-600 w-4 text-xs"></i>
                                    contact@techshop.vn
                                </li>
                            </ul>
                        </div>

                        <div class="md:col-span-2">
                            <h3>Kết nối</h3>
                            <div class="flex gap-2">
                                <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-zinc-800 pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-zinc-600">
                        <p>&copy; 2025 TechShop. COS340 - HUTECH.</p>
                        <div class="flex gap-4">
                            <a href="#" class="hover:text-zinc-400 transition">Chính sách bảo mật</a>
                            <a href="#" class="hover:text-zinc-400 transition">Điều khoản sử dụng</a>
                        </div>
                    </div>
                </div>
            </footer>
        `;

        document.getElementById('footer').innerHTML = footerHTML;
    }
};
