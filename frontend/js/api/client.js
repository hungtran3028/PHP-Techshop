// API Client - Xử lý giao tiếp với backend API

class ApiClient {
    constructor(baseURL) {
        if (baseURL) {
            this.baseURL = baseURL;
        } else {
            const host = window.location.hostname || 'localhost';
            const port = window.location.port;
            if (port === '8080') {
                this.baseURL = `http://${host}:8080/api`;
            } else {
                this.baseURL = `http://${host}/src/api`;
            }
        }
    }

    async request(endpoint, options = {}) {
        const token = localStorage.getItem('token');
        const headers = {
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` }),
            ...options.headers
        };

        try {
            const response = await fetch(`${this.baseURL}${endpoint}`, {
                ...options,
                headers
            });

            // Handle 401 - Token expired or invalid
            if (response.status === 401) {
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                if (window.location.hash !== '#/login') {
                    alert('Phiên đăng nhập hết hạn. Vui lòng đăng nhập lại!');
                    window.location.hash = '#/login';
                }
                throw new Error('Phiên đăng nhập hết hạn');
            }

            const data = await response.json();

            if (!response.ok) {
                // Backend trả về validation errors
                if (data.errors && typeof data.errors === 'object') {
                    const messages = Object.values(data.errors).join(', ');
                    throw new Error(messages);
                }
                throw new Error(data.message || `Lỗi ${response.status}`);
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    async get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    }

    async post(endpoint, body) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(body)
        });
    }

    async put(endpoint, body) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(body)
        });
    }

    async delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }

    // === Authentication ===
    async login(username, password) {
        return this.post('/auth/login', { username, password });
    }

    // === Products ===
    async getProducts() {
        return this.get('/product');
    }

    async getProduct(id) {
        return this.get(`/product/${id}`);
    }

    async createProduct(data) {
        return this.post('/product', data);
    }

    async updateProduct(id, data) {
        return this.put(`/product/${id}`, data);
    }

    async deleteProduct(id) {
        return this.delete(`/product/${id}`);
    }

    // === Categories ===
    async getCategories() {
        return this.get('/category');
    }

    async getCategory(id) {
        return this.get(`/category/${id}`);
    }

    async createCategory(data) {
        return this.post('/category', data);
    }

    async updateCategory(id, data) {
        return this.put(`/category/${id}`, data);
    }

    async deleteCategory(id) {
        return this.delete(`/category/${id}`);
    }

    // === Orders ===
    async getOrders() {
        return this.get('/order');
    }

    async getOrder(id) {
        return this.get(`/order/${id}`);
    }

    async createOrder(data) {
        return this.post('/order', data);
    }

    async updateOrderStatus(id, status) {
        return this.put(`/order/${id}`, { status });
    }

    // === Stats ===
    async getStats() {
        return this.get('/stats');
    }
}

const api = new ApiClient();
