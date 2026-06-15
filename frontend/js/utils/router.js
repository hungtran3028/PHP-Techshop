// Hash-based Router - hỗ trợ multi-level paths

class Router {
    constructor() {
        this.routes = {};
        this.beforeHooks = [];
        window.addEventListener('hashchange', () => this.navigate());
        window.addEventListener('load', () => this.navigate());
    }

    addRoute(path, handler) {
        this.routes[path] = handler;
        return this;
    }

    before(hook) {
        this.beforeHooks.push(hook);
        return this;
    }

    async navigate() {
        const hash = window.location.hash.slice(1) || '/';
        const parts = hash.split('/').filter(Boolean);

        // Thử match từ dài nhất đến ngắn nhất
        // VD: #/admin/products → thử /admin/products trước, rồi /admin
        let matchedRoute = null;
        let matchedParams = [];

        for (let i = parts.length; i > 0; i--) {
            const testPath = '/' + parts.slice(0, i).join('/');
            if (this.routes[testPath]) {
                matchedRoute = this.routes[testPath];
                matchedParams = parts.slice(i);
                break;
            }
        }

        // Fallback về route /
        if (!matchedRoute) {
            matchedRoute = this.routes['/'];
            matchedParams = parts;
        }

        // Run before hooks
        const fullPath = '/' + parts.join('/');
        for (const hook of this.beforeHooks) {
            const canProceed = await hook(fullPath, parts);
            if (canProceed === false) return;
        }

        if (matchedRoute) {
            matchedRoute(matchedParams);
        } else {
            this.render404();
        }
    }

    redirectTo(path) {
        window.location.hash = '#' + path;
    }

    render404() {
        const main = document.getElementById('main-content');
        main.innerHTML = `
            <div class="container mx-auto px-4 py-16 text-center">
                <i class="fas fa-exclamation-triangle text-6xl text-gray-400 mb-4"></i>
                <h1 class="text-4xl font-bold text-gray-800 mb-4">404 - Không tìm thấy trang</h1>
                <p class="text-gray-600 mb-8">Trang bạn đang tìm kiếm không tồn tại.</p>
                <a href="#/" class="btn-primary">
                    <i class="fas fa-home mr-2"></i>Về trang chủ
                </a>
            </div>
        `;
    }
}

// Global router instance
const router = new Router();
