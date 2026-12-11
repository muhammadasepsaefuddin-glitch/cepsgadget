CREATE DATABASE IF NOT EXISTS ceps_gadget CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ceps_gadget;
CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE, phone VARCHAR(30) NULL, password VARCHAR(255) NOT NULL,
 role ENUM('admin','customer') NOT NULL DEFAULT 'customer', is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE,
 description TEXT NULL, keyword VARCHAR(255) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE currencies (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(80) NOT NULL,
 code CHAR(3) NOT NULL UNIQUE, value DECIMAL(18,8) NOT NULL DEFAULT 1,
 status TINYINT(1) NOT NULL DEFAULT 1, is_default TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(180) NOT NULL, category VARCHAR(100) NOT NULL,
 meta_description VARCHAR(255) NULL, meta_keyword VARCHAR(255) NULL, description TEXT NULL,
 full_description LONGTEXT NULL, price DECIMAL(14,2) NOT NULL, stock INT NOT NULL DEFAULT 0,
 icon VARCHAR(80) NOT NULL DEFAULT 'bi-box', image_path VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL,
 order_code VARCHAR(30) NOT NULL UNIQUE, total_amount DECIMAL(14,2) NOT NULL,
 status ENUM('Menunggu Pembayaran','Diproses','Dikirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
 payment_method ENUM('Transfer Bank','COD') NOT NULL DEFAULT 'Transfer Bank', shipping_address TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, order_id INT UNSIGNED NOT NULL,
 product_id INT UNSIGNED NOT NULL, product_name VARCHAR(180) NOT NULL,
 quantity INT UNSIGNED NOT NULL, unit_price DECIMAL(14,2) NOT NULL, subtotal DECIMAL(14,2) NOT NULL,
 CONSTRAINT fk_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_items_product FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;
INSERT INTO categories(name,description,keyword) VALUES
('Smartphone','Kategori telepon pintar.','smartphone, handphone, ponsel'),
('Laptop','Kategori laptop dan notebook.','laptop, notebook, komputer'),
('Audio','Kategori perangkat audio.','audio, earbuds, headphone'),
('Wearable','Kategori perangkat yang dikenakan.','wearable, smartwatch, jam pintar'),
('Aksesoris','Kategori aksesoris gadget.','aksesoris, gadget'),
('Monitor','Kategori monitor komputer.','monitor, display');
INSERT INTO currencies(title,code,value,status,is_default) VALUES ('Rupiah','IDR',1,1,1);
INSERT INTO products(name,category,meta_description,meta_keyword,description,full_description,price,stock,icon) VALUES
('Smartphone Ceps X5','Smartphone','Smartphone untuk aktivitas harian dengan performa andal.','smartphone, ceps x5, gadget','Smartphone untuk aktivitas harian dengan performa andal.','Smartphone Ceps X5 dirancang untuk mendukung komunikasi, hiburan, dan produktivitas sehari-hari.',2899000,30,'bi-phone'),
('Laptop CepsBook 14','Laptop','Laptop ringkas untuk pekerjaan, kuliah, dan produktivitas.','laptop, cepsbook 14, notebook','Laptop ringkas untuk pekerjaan, kuliah, dan produktivitas.','Laptop ringkas untuk kebutuhan belajar, bekerja, dan aktivitas produktif.',7499000,15,'bi-laptop'),
('Wireless Earbuds Pro','Audio','Earbuds nirkabel dengan desain praktis untuk aktivitas harian.','earbuds, audio, wireless','Earbuds nirkabel dengan desain praktis untuk aktivitas harian.','Perangkat audio nirkabel untuk menemani aktivitas sehari-hari.',499000,60,'bi-headphones'),
('Smartwatch Active','Wearable','Jam pintar untuk mendukung aktivitas dan produktivitas.','smartwatch, wearable, jam pintar','Jam pintar untuk mendukung aktivitas dan produktivitas.','Smartwatch untuk membantu memantau aktivitas dan mendukung produktivitas.',899000,40,'bi-smartwatch'),
('Mechanical Keyboard','Aksesoris','Keyboard mekanikal untuk kebutuhan kerja dan gaming.','keyboard, mechanical, aksesoris','Keyboard mekanikal untuk kebutuhan kerja dan gaming.','Keyboard mekanikal untuk penggunaan komputer, kerja, dan hiburan.',650000,25,'bi-keyboard'),
('Monitor 24 Inch','Monitor','Monitor 24 inci untuk menunjang kebutuhan kerja.','monitor, display, 24 inch','Monitor 24 inci untuk menunjang kebutuhan kerja.','Monitor untuk menunjang kebutuhan kerja dan penggunaan komputer.',1799000,18,'bi-display'),
('Powerbank 20000mAh','Aksesoris','Powerbank kapasitas besar untuk perjalanan dan aktivitas.','powerbank, charger, aksesoris','Powerbank kapasitas besar untuk perjalanan dan aktivitas.','Powerbank untuk membantu mengisi daya perangkat saat bepergian.',399000,70,'bi-battery-charging'),
('Wireless Mouse','Aksesoris','Mouse nirkabel ergonomis untuk penggunaan sehari-hari.','mouse, wireless, aksesoris','Mouse nirkabel ergonomis untuk penggunaan sehari-hari.','Mouse nirkabel untuk menunjang penggunaan komputer sehari-hari.',199000,80,'bi-mouse');
