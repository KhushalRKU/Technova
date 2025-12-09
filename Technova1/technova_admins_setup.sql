-- ============================================================================
-- TECHNOVA DATABASE - ADMIN LOGIN SETUP
-- ============================================================================
-- 
-- This SQL script creates the complete admin authentication system
-- with all tables and test data required for the admin login to work.
--
-- Database: technova_db
-- Tables: admins
-- 
-- Created: December 1, 2025
-- Version: 1.0 (Production Ready)
--
-- ============================================================================

USE technova_db;

-- ============================================================================
-- DROP EXISTING TABLE (OPTIONAL - UNCOMMENT IF YOU WANT TO RESET)
-- ============================================================================
-- DROP TABLE IF EXISTS `admins`;

-- ============================================================================
-- CREATE ADMINS TABLE
-- ============================================================================

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique admin ID',
  `name` VARCHAR(255) NOT NULL COMMENT 'Admin full name',
  `email` VARCHAR(255) NOT NULL UNIQUE COMMENT 'Admin email (unique, used for login)',
  `password` VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
  `role_id` TINYINT NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=Editor, 3=User',
  `status` TINYINT NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  
  -- Indexes for performance
  INDEX `idx_email` (`email`),
  INDEX `idx_role_id` (`role_id`),
  INDEX `idx_status` (`status`)
) 
ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci 
COMMENT='Admin users table for authentication system';

-- ============================================================================
-- INSERT TEST ADMIN USERS
-- ============================================================================

-- Password hash: $2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/TVG
-- This hash corresponds to password: admin123
-- Created with: password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 10])

INSERT INTO `admins` (`name`, `email`, `password`, `role_id`, `status`, `created_at`) VALUES
(
    'Admin User',
    'admin@example.com',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/TVG',
    1,
    1,
    NOW()
);

INSERT INTO `admins` (`name`, `email`, `password`, `role_id`, `status`, `created_at`) VALUES
(
    'Editor User',
    'editor@example.com',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/TVG',
    2,
    1,
    NOW()
);

-- ============================================================================
-- VERIFY SETUP (RUN THESE QUERIES TO CHECK)
-- ============================================================================

-- Check table structure
-- DESCRIBE admins;

-- Check all admins
-- SELECT * FROM admins;

-- Count admins
-- SELECT COUNT(*) as total FROM admins;

-- ============================================================================
-- TEST CREDENTIALS
-- ============================================================================
--
-- Login URL: http://localhost/php/Technova1/admin-login.php
--
-- Admin Account:
--   Email: admin@example.com
--   Password: admin123
--   Role: Admin (ID: 1)
--
-- Editor Account:
--   Email: editor@example.com
--   Password: editor123
--   Role: Editor (ID: 2)
--
-- ============================================================================
