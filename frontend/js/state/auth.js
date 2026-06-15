// Auth State Manager - Secure version

const Auth = {
    // Lưu token và user info (clear old data first)
    setToken(token) {
        // Clear old data trước
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        
        // Decode và verify token
        const decoded = this.decodeToken(token);
        if (!decoded) {
            throw new Error('Invalid token');
        }
        
        // Lưu token mới
        localStorage.setItem('token', token);
        localStorage.setItem('user', JSON.stringify(decoded));
    },

    // Lấy token
    getToken() {
        return localStorage.getItem('token');
    },

    // Lấy user info (chỉ khi token còn hợp lệ)
    getUser() {
        if (!this.isAuthenticated()) {
            return null;
        }
        const user = localStorage.getItem('user');
        try {
            return user ? JSON.parse(user) : null;
        } catch (e) {
            return null;
        }
    },

    // Decode JWT token
    decodeToken(token) {
        try {
            const base64Url = token.split('.')[1];
            const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
            const jsonPayload = decodeURIComponent(atob(base64).split('').map(c =>
                '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2)
            ).join(''));
            const payload = JSON.parse(jsonPayload);
            
            // Verify payload có data
            if (!payload.data || !payload.data.role) {
                return null;
            }
            
            return payload.data;
        } catch (error) {
            console.error('Error decoding token:', error);
            return null;
        }
    },

    // Kiểm tra token có hết hạn không
    isTokenExpired(token) {
        try {
            const base64Url = token.split('.')[1];
            const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
            const payload = JSON.parse(atob(base64));
            
            if (payload.exp && payload.exp * 1000 < Date.now()) {
                return true;
            }
            return false;
        } catch (error) {
            return true; // Coi như expired nếu không decode được
        }
    },

    // Kiểm tra đã đăng nhập chưa
    isAuthenticated() {
        const token = this.getToken();
        if (!token) return false;

        // Kiểm tra token có hết hạn không
        if (this.isTokenExpired(token)) {
            this.clearSession();
            return false;
        }

        // Verify token có thể decode được
        const decoded = this.decodeToken(token);
        if (!decoded) {
            this.clearSession();
            return false;
        }

        return true;
    },

    // Kiểm tra có phải admin không (verify từ token, không chỉ localStorage)
    isAdmin() {
        const token = this.getToken();
        if (!token) return false;

        // Token hết hạn thì không phải admin
        if (this.isTokenExpired(token)) {
            this.clearSession();
            return false;
        }

        // Decode token để lấy role thật
        const decoded = this.decodeToken(token);
        if (!decoded) {
            this.clearSession();
            return false;
        }

        return decoded.role === 'admin';
    },

    // Xóa session (không redirect)
    clearSession() {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    },

    // Đăng xuất (xóa session + redirect)
    logout() {
        this.clearSession();
        window.location.hash = '#/login';
    },

    // Login
    async login(username, password) {
        try {
            // Clear old session trước khi login
            this.clearSession();
            
            const response = await api.login(username, password);
            if (response.token) {
                this.setToken(response.token);
                return true;
            }
            return false;
        } catch (error) {
            throw error;
        }
    }
};
