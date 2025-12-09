-- Technova E-Commerce Database
-- Complete database schema for Electronics E-Commerce Website

CREATE DATABASE IF NOT EXISTS technova_db;
USE technova_db;

-- ====================================
-- ROLES TABLE
-- ====================================
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) UNIQUE NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- USERS TABLE
-- ====================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL DEFAULT 3,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100),
    profile_image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (role_id) REFERENCES roles(id),
    INDEX idx_email (email),
    INDEX idx_role_id (role_id),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- CATEGORIES TABLE
-- ====================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(150) UNIQUE NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    icon VARCHAR(255),
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_is_active (is_active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- BRANDS TABLE
-- ====================================
CREATE TABLE brands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand_name VARCHAR(150) UNIQUE NOT NULL,
    slug VARCHAR(150) UNIQUE,
    logo VARCHAR(255),
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_is_active (is_active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- PRODUCTS TABLE
-- ====================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    brand_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description LONGTEXT,
    specifications JSON,
    price DECIMAL(10, 2) NOT NULL,
    discount_percentage DECIMAL(5, 2) DEFAULT 0,
    final_price DECIMAL(10, 2),
    stock INT DEFAULT 0,
    sku VARCHAR(100) UNIQUE,
    main_image VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(3, 2) DEFAULT 0,
    total_reviews INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (brand_id) REFERENCES brands(id),
    INDEX idx_category_id (category_id),
    INDEX idx_brand_id (brand_id),
    INDEX idx_is_featured (is_featured),
    INDEX idx_is_active (is_active),
    INDEX idx_price (price),
    FULLTEXT INDEX ft_product_search (product_name, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- PRODUCT IMAGES TABLE
-- ====================================
CREATE TABLE product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product_id (product_id),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- BANNERS TABLE
-- ====================================
CREATE TABLE banners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    banner_title VARCHAR(255) NOT NULL,
    banner_image VARCHAR(255) NOT NULL,
    banner_url VARCHAR(255),
    banner_text TEXT,
    position INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_position (position),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- WISHLIST TABLE
-- ====================================
CREATE TABLE wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- CARTS TABLE
-- ====================================
CREATE TABLE carts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_cart (user_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- CART ITEMS TABLE
-- ====================================
CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    UNIQUE KEY unique_cart_product (cart_id, product_id),
    INDEX idx_cart_id (cart_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- ORDERS TABLE
-- ====================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    shipping_cost DECIMAL(10, 2) DEFAULT 50,
    final_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cod',
    payment_status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100),
    shipping_state VARCHAR(100),
    shipping_postal_code VARCHAR(20),
    shipping_country VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- ORDER ITEMS TABLE
-- ====================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255),
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- REVIEWS TABLE
-- ====================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    order_id INT,
    rating INT NOT NULL,
    title VARCHAR(255),
    comment TEXT,
    is_verified TINYINT(1) DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    INDEX idx_product_id (product_id),
    INDEX idx_user_id (user_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- INSERT DEFAULT ROLES
-- ====================================
INSERT INTO roles (role_name, description) VALUES 
('admin', 'Full access to all features'),
('editor', 'Limited access - Products, Categories, Brands only'),
('user', 'Standard customer account');

-- ====================================
-- INSERT SAMPLE DATA - CATEGORIES
-- ====================================
INSERT INTO categories (category_name, slug, description, display_order, is_active) VALUES 
('Smartphones', 'smartphones', 'Latest smartphones and mobile devices', 1, 1),
('Laptops', 'laptops', 'Premium laptops and notebooks', 2, 1),
('Tablets', 'tablets', 'iPad and Android tablets', 3, 1),
('Headphones', 'headphones', 'Audio headphones and earbuds', 4, 1),
('Cameras', 'cameras', 'Digital cameras and action cameras', 5, 1),
('Smart Watches', 'smartwatches', 'Wearable smartwatches', 6, 1),
('Accessories', 'accessories', 'Cables, chargers, and phone accessories', 7, 1);

-- ====================================
-- INSERT SAMPLE DATA - BRANDS
-- ====================================
INSERT INTO brands (brand_name, slug, display_order, is_active) VALUES 
('Apple', 'apple', 1, 1),
('Samsung', 'samsung', 2, 1),
('Sony', 'sony', 3, 1),
('Dell', 'dell', 4, 1),
('HP', 'hp', 5, 1),
('Canon', 'canon', 6, 1),
('Nikon', 'nikon', 7, 1),
('LG', 'lg', 8, 1);

-- ====================================
-- INSERT SAMPLE DATA - DEMO USERS
-- ====================================
INSERT INTO users (role_id, first_name, last_name, email, phone, password, city, country, is_active) VALUES 
(1, 'Admin', 'User', 'admin@technova.com', '+1234567890', '$2y$10$Rn2QYWU5LiU4Z8qK.JhVueJQ5d5gGqGvC2QG5RJVH4LLxKdLC0LBy', 'New York', 'USA', 1),
(2, 'Editor', 'User', 'editor@technova.com', '+1234567891', '$2y$10$Rn2QYWU5LiU4Z8qK.JhVueJQ5d5gGqGvC2QG5RJVH4LLxKdLC0LBy', 'Los Angeles', 'USA', 1),
(3, 'John', 'Doe', 'customer@technova.com', '+1234567892', '$2y$10$Rn2QYWU5LiU4Z8qK.JhVueJQ5d5gGqGvC2QG5RJVH4LLxKdLC0LBy', 'Chicago', 'USA', 1);

-- ====================================
-- INSERT SAMPLE DATA - PRODUCTS
-- ====================================
INSERT INTO products (category_id, brand_id, product_name, slug, description, specifications, price, discount_percentage, stock, sku, is_featured, rating, total_reviews, is_active) VALUES 
(1, 1, 'iPhone 15 Pro', 'iphone-15-pro', 'Latest Apple iPhone 15 Pro with A17 Pro chip', '{"processor":"A17 Pro","ram":"8GB","storage":"256GB","display":"6.1 inch Super Retina","camera":"48MP main"}', 1099.99, 5, 50, 'SKU001', 1, 4.8, 125, 1),
(1, 2, 'Samsung Galaxy S24', 'samsung-galaxy-s24', 'Flagship Samsung smartphone with Snapdragon 8 Gen 3', '{"processor":"Snapdragon 8 Gen 3","ram":"12GB","storage":"256GB","display":"6.2 inch Dynamic AMOLED","camera":"50MP main"}', 999.99, 8, 45, 'SKU002', 1, 4.7, 98, 1),
(2, 4, 'Dell XPS 13', 'dell-xps-13', 'Ultra-portable laptop with powerful performance', '{"processor":"Intel i7-13700H","ram":"16GB","storage":"512GB SSD","display":"13.3 inch FHD","gpu":"Intel Iris Xe"}', 1299.99, 10, 30, 'SKU003', 1, 4.6, 87, 1),
(2, 5, 'HP Pavilion 15', 'hp-pavilion-15', 'Affordable everyday laptop for work and entertainment', '{"processor":"AMD Ryzen 5","ram":"8GB","storage":"256GB SSD","display":"15.6 inch HD","gpu":"Radeon Graphics"}', 599.99, 15, 40, 'SKU004', 1, 4.5, 65, 1),
(3, 1, 'iPad Pro 12.9', 'ipad-pro-12-9', 'Premium tablet for professionals', '{"processor":"M2","ram":"8GB","storage":"256GB","display":"12.9 inch Liquid Retina","camera":"12MP main"}', 1199.99, 5, 25, 'SKU005', 1, 4.7, 110, 1),
(4, 3, 'Sony WH-1000XM5', 'sony-wh-1000xm5', 'Best noise-cancelling headphones', '{"driver":"40mm","frequency":"4Hz - 40kHz","battery":"30 hours","connectivity":"Bluetooth 5.3","weight":"250g"}', 399.99, 0, 60, 'SKU006', 1, 4.9, 230, 1),
(5, 6, 'Canon EOS R5', 'canon-eos-r5', 'Professional mirrorless camera', '{"sensor":"Full Frame","resolution":"45MP","processor":"DIGIC X","video":"8K","autofocus":"5045 points"}', 3899.99, 12, 15, 'SKU007', 1, 4.8, 42, 1),
(6, 1, 'Apple Watch Series 9', 'apple-watch-series-9', 'Advanced health and fitness tracker', '{"display":"LTPO OLED","processor":"S9","battery":"18 hours","water_resistant":"50m","sensors":"ECG, Temperature"}', 399.99, 10, 50, 'SKU008', 1, 4.6, 89, 1),
(7, 1, 'Apple Lightning Cable', 'apple-lightning-cable', 'Original Apple charging cable', '{"length":"1m","connector":"USB-A to Lightning","material":"Nylon"}', 19.99, 0, 200, 'SKU009', 0, 4.4, 45, 1),
(1, 2, 'Samsung Galaxy Buds', 'samsung-galaxy-buds', 'True wireless earbuds with active noise cancellation', '{"driver":"6.5mm","frequency":"20Hz - 20kHz","battery":"6 hours","connectivity":"Bluetooth 5.3","anc":"Yes"}', 149.99, 20, 80, 'SKU010', 1, 4.5, 156, 1);

-- ====================================
-- INSERT SAMPLE DATA - PRODUCT IMAGES
-- ====================================
INSERT INTO product_images (product_id, image_url, alt_text) VALUES 
(1, '/uploads/products/iphone15-pro-1.jpg', 'iPhone 15 Pro Front View'),
(1, '/uploads/products/iphone15-pro-2.jpg', 'iPhone 15 Pro Side View'),
(2, '/uploads/products/galaxy-s24-1.jpg', 'Galaxy S24 Front View'),
(3, '/uploads/products/dell-xps-1.jpg', 'Dell XPS 13'),
(4, '/uploads/products/hp-pavilion-1.jpg', 'HP Pavilion 15');

-- ====================================
-- INSERT SAMPLE DATA - BANNERS
-- ====================================
INSERT INTO banners (banner_title, banner_image, banner_text, position, is_active) VALUES 
('Summer Tech Sale', '/uploads/banners/banner1.jpg', 'Up to 50% off on select electronics', 1, 1),
('New Arrivals', '/uploads/banners/banner2.jpg', 'Check out the latest tech gadgets', 2, 1),
('Flash Deal', '/uploads/banners/banner3.jpg', '24-hour exclusive offers', 3, 1);
