-- Technova Database Schema
-- Created for user and admin authentication

-- ===== USERS TABLE =====
-- For regular customers/users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `username` VARCHAR(100),
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== ADMINS TABLE =====
-- For admin and editor accounts
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` TINYINT(1) NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=Editor',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_username (username),
  INDEX idx_role_id (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== INSERT DEMO DATA =====
-- Admin user (role_id=1)
-- Username: admin | Password: admin123
INSERT IGNORE INTO `admins` (name, email, username, password, role_id) 
VALUES ('Admin User', 'admin@technova.com', 'admin', '$2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm', 1);

-- Editor user (role_id=2)
-- Username: editor | Password: editor123
INSERT IGNORE INTO `admins` (name, email, username, password, role_id) 
VALUES ('Editor User', 'editor@technova.com', 'editor', '$2y$10$k8xdBLRZd7FlKsBqL/C5.OhGfV3sxvX/H6Y5v5nHWoJi1e5nI.Zdi', 2);

-- Demo customer user
-- Email: customer@technova.com | Password: customer123
INSERT IGNORE INTO `users` (name, email, username, password) 
VALUES ('Demo Customer', 'customer@technova.com', 'customer', '$2y$10$xEHl2o1X4lYvSJxHvBR7Cux3L7j7A5q2W3R1n5L5K8H9V7Q8Z1Zka');

-- ===== BCRYPT PASSWORD HASHES =====
-- To generate password hashes in PHP:
-- echo password_hash('admin123', PASSWORD_BCRYPT);
-- echo password_hash('editor123', PASSWORD_BCRYPT);
-- echo password_hash('customer123', PASSWORD_BCRYPT);

-- Hash values used above:
-- admin123 -> $2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm
-- editor123 -> $2y$10$k8xdBLRZd7FlKsBqL/C5.OhGfV3sxvX/H6Y5v5nHWoJi1e5nI.Zdi
-- customer123 -> $2y$10$xEHl2o1X4lYvSJxHvBR7Cux3L7j7A5q2W3R1n5L5K8H9V7Q8Z1Zka

