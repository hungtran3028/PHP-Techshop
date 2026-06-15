-- ============================================
-- TechShop Database Schema
-- Môn: [COS340] Phát triển phần mềm mã nguồn mở
-- ============================================

CREATE DATABASE IF NOT EXISTS techshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techshop;
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- -----------------------------------------
-- Bảng danh mục sản phẩm
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------
-- Bảng sản phẩm
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_name (name),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------
-- Bảng tài khoản người dùng
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    fullname VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------
-- Bảng đơn hàng (cập nhật: thêm user_id, status, total_amount)
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(12,2) DEFAULT 0,
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES account(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------
-- Bảng chi tiết đơn hàng
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DỮ LIỆU MẪU (SEED DATA)
-- ============================================

-- -----------------------------------------
-- Danh mục sản phẩm (7 danh mục)
-- -----------------------------------------
INSERT INTO category (name, description) VALUES
('Điện thoại', 'Smartphone các thương hiệu hàng đầu: Apple, Samsung, Xiaomi, OPPO'),
('Laptop', 'Laptop văn phòng, gaming, đồ hoạ và ultrabook mỏng nhẹ'),
('Máy tính bảng', 'Tablet cho giải trí, học tập và công việc'),
('Phụ kiện', 'Ốp lưng, sạc dự phòng, cáp, bàn phím, chuột, tai nghe'),
('Thiết bị âm thanh', 'Tai nghe, loa Bluetooth, micro chuyên dụng'),
('Đồng hồ thông minh', 'Smartwatch theo dõi sức khoẻ, thể thao, thông báo'),
('Gaming Gear', 'Chuột gaming, bàn phím cơ, ghế chơi game, tay cầm');

-- -----------------------------------------
-- Sản phẩm mẫu (34 sản phẩm)
-- -----------------------------------------

-- Điện thoại (category_id = 1) - màu xanh dương
INSERT INTO product (name, description, price, image, category_id) VALUES
('iPhone 15 Pro Max', 'Chip A17 Pro, camera 48MP, Dynamic Island, titan tự nhiên. Màn hình Super Retina XDR 6.7 inch, ProMotion 120Hz.', 29990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=iPhone+15+Pro+Max', 1),
('iPhone 15 Plus', 'Chip A16 Bionic, camera kép 48MP, Dynamic Island. Màn hình 6.7 inch Super Retina XDR, pin cả ngày.', 22990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=iPhone+15+Plus', 1),
('Samsung Galaxy S24 Ultra', 'Chip Snapdragon 8 Gen 3, S Pen tích hợp, camera 200MP. Galaxy AI thông minh, khung titan.', 27990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=Galaxy+S24+Ultra', 1),
('Samsung Galaxy S24 FE', 'Chip Exynos 2400e, camera 50MP, màn hình Dynamic AMOLED 2X 6.7 inch. Galaxy AI cơ bản.', 13990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=Galaxy+S24+FE', 1),
('Xiaomi 14 Ultra', 'Camera Leica Summilux, Snapdragon 8 Gen 3, sạc nhanh 90W. Cảm biến 1 inch, chụp đêm đỉnh cao.', 19990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=Xiaomi+14+Ultra', 1),
('OPPO Find X7 Ultra', 'Camera Hasselblad thế hệ 3, Snapdragon 8 Gen 3, sạc SUPERVOOC 100W. Pin 5000mAh.', 21990000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=OPPO+Find+X7+Ultra', 1),
('Samsung Galaxy A55 5G', 'Chip Exynos 1480, camera 50MP OIS, màn hình Super AMOLED 6.6 inch 120Hz. Chống nước IP67.', 8490000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=Galaxy+A55+5G', 1),
('Xiaomi Redmi Note 13 Pro+', 'Camera 200MP, sạc 120W HyperCharge, màn hình AMOLED 6.67 inch 120Hz. IP68 chống nước.', 9490000, 'https://placehold.co/600x600/1a1a2e/ffffff/png?text=Redmi+Note+13+Pro%2B', 1);

-- Laptop (category_id = 2) - màu xám đậm
INSERT INTO product (name, description, price, image, category_id) VALUES
('MacBook Pro 14 M3 Pro', 'Chip M3 Pro, RAM 18GB, SSD 512GB. Màn hình Liquid Retina XDR, thời lượng pin 17 giờ.', 44990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=MacBook+Pro+14', 2),
('MacBook Air 15 M3', 'Chip M3, RAM 8GB, SSD 256GB. Màn hình Liquid Retina 15.3 inch, mỏng nhất phân khúc.', 32990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=MacBook+Air+15', 2),
('ASUS ROG Strix G16', 'Intel Core i7-14700HX, RTX 4060, RAM 16GB, SSD 512GB. Màn hình 165Hz gaming.', 32990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=ROG+Strix+G16', 2),
('Lenovo ThinkPad X1 Carbon Gen 11', 'Intel Core i7-1365U, RAM 16GB, SSD 512GB. Màn hình 14 inch 2.8K OLED, vỏ carbon siêu nhẹ 1.12kg.', 39990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=ThinkPad+X1+Carbon', 2),
('Acer Nitro V 15', 'Intel Core i5-13420H, RTX 4050, RAM 16GB, SSD 512GB. Laptop gaming giá tốt cho sinh viên.', 18990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=Acer+Nitro+V+15', 2),
('Dell XPS 14', 'Intel Core Ultra 7 155H, RAM 16GB, SSD 512GB. Màn hình OLED 3.2K, thiết kế premium.', 36990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=Dell+XPS+14', 2),
('HP Victus 15', 'AMD Ryzen 5 7535HS, RTX 4050, RAM 8GB, SSD 512GB. Laptop gaming phổ thông, thiết kế tối giản.', 16990000, 'https://placehold.co/600x600/27272a/ffffff/png?text=HP+Victus+15', 2);

-- Máy tính bảng (category_id = 3) - màu xanh lá
INSERT INTO product (name, description, price, image, category_id) VALUES
('iPad Pro M4 11 inch', 'Chip M4, màn hình Ultra Retina XDR tandem OLED, hỗ trợ Apple Pencil Pro. Mỏng nhất lịch sử iPad.', 28990000, 'https://placehold.co/600x600/14532d/ffffff/png?text=iPad+Pro+M4', 3),
('iPad Air M2', 'Chip M2, màn hình 11 inch Liquid Retina, hỗ trợ Apple Pencil Pro. Mỏng nhẹ, mạnh mẽ.', 16990000, 'https://placehold.co/600x600/14532d/ffffff/png?text=iPad+Air+M2', 3),
('Samsung Galaxy Tab S9 FE', 'Exynos 1380, màn hình 10.9 inch, S Pen đi kèm. Chống nước IP68, pin 8000mAh.', 9990000, 'https://placehold.co/600x600/14532d/ffffff/png?text=Galaxy+Tab+S9+FE', 3),
('Xiaomi Pad 6', 'Snapdragon 870, màn hình 11 inch 2.8K 144Hz, 4 loa Dolby Atmos. Pin 8840mAh, sạc 33W.', 7990000, 'https://placehold.co/600x600/14532d/ffffff/png?text=Xiaomi+Pad+6', 3);

-- Phụ kiện (category_id = 4) - màu cam
INSERT INTO product (name, description, price, image, category_id) VALUES
('Chuột Logitech MX Master 3S', 'Chuột không dây cao cấp, cảm biến 8000 DPI, sạc USB-C, kết nối 3 thiết bị. Scroll MagSpeed.', 2190000, 'https://placehold.co/600x600/9a3412/ffffff/png?text=MX+Master+3S', 4),
('Bàn phím cơ Keychron K8 Pro', 'Switch Gateron G Pro, RGB per-key, kết nối Bluetooth + USB-C. Hotswap, tương thích Mac/Windows.', 2490000, 'https://placehold.co/600x600/9a3412/ffffff/png?text=Keychron+K8+Pro', 4),
('Sạc dự phòng Anker PowerCore 20000', 'Dung lượng 20000mAh, sạc nhanh PD 20W, 2 cổng USB-C + USB-A. Nhỏ gọn, an toàn.', 890000, 'https://placehold.co/600x600/9a3412/ffffff/png?text=Anker+PowerCore', 4),
('Cáp USB-C to Lightning Anker', 'Cáp sạc nhanh PD 20W, dài 1.8m, vỏ nylon bện chống rối. Tương thích iPhone/iPad.', 350000, 'https://placehold.co/600x600/9a3412/ffffff/png?text=USB-C+Lightning', 4),
('Webcam Logitech C920s', 'Full HD 1080p/30fps, autofocus, micro stereo kép. Phù hợp họp online, streaming.', 1590000, 'https://placehold.co/600x600/9a3412/ffffff/png?text=Logitech+C920s', 4);

-- Thiết bị âm thanh (category_id = 5) - màu đỏ
INSERT INTO product (name, description, price, image, category_id) VALUES
('Tai nghe Sony WH-1000XM5', 'Chống ồn chủ động hàng đầu, âm thanh Hi-Res, pin 30 giờ. Kết nối Bluetooth 5.3, multipoint.', 6990000, 'https://placehold.co/600x600/7f1d1d/ffffff/png?text=Sony+WH-1000XM5', 5),
('Loa JBL Flip 6', 'Loa Bluetooth chống nước IP67, pin 12 giờ, âm bass mạnh mẽ. Kết nối PartyBoost.', 2490000, 'https://placehold.co/600x600/7f1d1d/ffffff/png?text=JBL+Flip+6', 5),
('Tai nghe AirPods Pro 2', 'Chip H2, chống ồn chủ động, Adaptive Transparency, USB-C. Spatial Audio với head tracking.', 5990000, 'https://placehold.co/600x600/7f1d1d/ffffff/png?text=AirPods+Pro+2', 5),
('Loa Marshall Stanmore III', 'Loa Bluetooth vintage, âm thanh ấm, kết nối multi-room. Thiết kế iconic.', 9990000, 'https://placehold.co/600x600/7f1d1d/ffffff/png?text=Marshall+Stanmore+III', 5);

-- Đồng hồ thông minh (category_id = 6) - màu tím
INSERT INTO product (name, description, price, image, category_id) VALUES
('Apple Watch Series 9 GPS', 'Chip S9 SiP, màn hình Always-On Retina, theo dõi sức khoẻ toàn diện. Carbon neutral.', 10990000, 'https://placehold.co/600x600/4c1d95/ffffff/png?text=Apple+Watch+S9', 6),
('Samsung Galaxy Watch6 Classic', 'Wear OS, vòng bezel xoay, đo huyết áp, ECG. Pin 40 giờ, chống nước 5ATM.', 8990000, 'https://placehold.co/600x600/4c1d95/ffffff/png?text=Galaxy+Watch6+Classic', 6),
('Xiaomi Watch S3', 'AMOLED 1.43 inch, GPS, theo dõi SpO2, 150+ chế độ thể thao. Pin 15 ngày.', 2490000, 'https://placehold.co/600x600/4c1d95/ffffff/png?text=Xiaomi+Watch+S3', 6);

-- Gaming Gear (category_id = 7) - màu xanh teal
INSERT INTO product (name, description, price, image, category_id) VALUES
('Chuột Razer DeathAdder V3', 'Cảm biến Focus Pro 30K, switch Gen-3 Optical, trọng lượng 59g. Thiết kế công thái học.', 2190000, 'https://placehold.co/600x600/134e4a/ffffff/png?text=Razer+DeathAdder+V3', 7),
('Tay cầm Xbox Wireless', 'Kết nối Bluetooth + USB-C, rung haptic, tương thích PC/Xbox/Mobile. Pin 40 giờ.', 1490000, 'https://placehold.co/600x600/134e4a/ffffff/png?text=Xbox+Wireless', 7),
('Ghế gaming Secretlab TITAN Evo', 'Khung thép, đệm memory foam, tựa đầu từ tính. Chịu tải 130kg, bảo hành 5 năm.', 12990000, 'https://placehold.co/600x600/134e4a/ffffff/png?text=Secretlab+TITAN', 7);

-- -----------------------------------------
-- Tài khoản mẫu (5 tài khoản)
-- -----------------------------------------

-- admin / admin123
INSERT INTO account (username, fullname, password, role) VALUES
('admin', 'Quản trị viên TechShop', '$2y$12$KH8Hz0SR4CzkdKOv6WcS5OZuv2b7HT1gxt4C8ch.UYlV9upreAwVy', 'admin');

-- user / user123
INSERT INTO account (username, fullname, password, role) VALUES
('user', 'Nguyễn Văn An', '$2y$12$zsc36fPdTdOx7YUkPklrcexGaCQkVosXt/EG6e5cd7BQRHoy/NkTi', 'user');

-- minh / user123
INSERT INTO account (username, fullname, password, role) VALUES
('minh', 'Trần Văn Minh', '$2y$12$zsc36fPdTdOx7YUkPklrcexGaCQkVosXt/EG6e5cd7BQRHoy/NkTi', 'user');

-- hoa / user123
INSERT INTO account (username, fullname, password, role) VALUES
('hoa', 'Lê Thị Hoa', '$2y$12$zsc36fPdTdOx7YUkPklrcexGaCQkVosXt/EG6e5cd7BQRHoy/NkTi', 'user');

-- tuan / user123
INSERT INTO account (username, fullname, password, role) VALUES
('tuan', 'Phạm Anh Tuấn', '$2y$12$zsc36fPdTdOx7YUkPklrcexGaCQkVosXt/EG6e5cd7BQRHoy/NkTi', 'user');

-- -----------------------------------------
-- Đơn hàng mẫu (8 đơn hàng, nhiều trạng thái)
-- -----------------------------------------
INSERT INTO orders (user_id, name, phone, address, total_amount, status, created_at) VALUES
(2, 'Nguyễn Văn An', '0901234567', '123 Nguyễn Trãi, Quận 1, TP.HCM', 47980000, 'completed', '2025-01-10 09:30:00'),
(2, 'Nguyễn Văn An', '0901234567', '123 Nguyễn Trãi, Quận 1, TP.HCM', 6990000, 'shipping', '2025-02-14 14:20:00'),
(3, 'Trần Văn Minh', '0912345678', '456 Lê Văn Sỹ, Quận 3, TP.HCM', 29990000, 'completed', '2025-02-20 10:15:00'),
(3, 'Trần Văn Minh', '0912345678', '456 Lê Văn Sỹ, Quận 3, TP.HCM', 35180000, 'confirmed', '2025-03-05 16:45:00'),
(4, 'Lê Thị Hoa', '0987654321', '789 Cách Mạng Tháng 8, Quận 10, TP.HCM', 5990000, 'pending', '2025-03-12 08:00:00'),
(4, 'Lê Thị Hoa', '0987654321', '789 Cách Mạng Tháng 8, Quận 10, TP.HCM', 44990000, 'completed', '2025-03-18 11:30:00'),
(5, 'Phạm Anh Tuấn', '0934567890', '321 Điện Biên Phủ, Quận Bình Thạnh, TP.HCM', 18990000, 'shipping', '2025-04-01 09:00:00'),
(NULL, 'Khách vãng lai', '0999888777', '555 Nguyễn Thị Minh Khai, Quận 5, TP.HCM', 2490000, 'cancelled', '2025-04-10 15:30:00');

INSERT INTO order_details (order_id, product_id, quantity, price) VALUES
-- Đơn 1: Nguyễn Văn An mua iPhone 15 Pro Max + Samsung S24 Ultra
(1, 1, 1, 29990000),
(1, 3, 1, 17990000),
-- Đơn 2: Nguyễn Văn An mua tai nghe Sony WH-1000XM5
(2, 25, 1, 6990000),
-- Đơn 3: Trần Văn Minh mua iPhone 15 Pro Max
(3, 1, 1, 29990000),
-- Đơn 4: Trần Văn Minh mua MacBook Air 15 M3 + chuột Logitech
(4, 10, 1, 32990000),
(4, 20, 1, 2190000),
-- Đơn 5: Lê Thị Hoa mua AirPods Pro 2
(5, 27, 1, 5990000),
-- Đơn 6: Lê Thị Hoa mua MacBook Pro 14 M3 Pro
(6, 9, 1, 44990000),
-- Đơn 7: Phạm Anh Tuấn mua Acer Nitro V 15
(7, 13, 1, 18990000),
-- Đơn 8: Khách vãng lai mua loa JBL Flip 6
(8, 26, 1, 2490000);
