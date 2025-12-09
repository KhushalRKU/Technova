-- Schema for users and admins for Technova
-- Run in MySQL (phpMyAdmin or CLI)

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(100) DEFAULT NULL,
  `last_name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` TINYINT NOT NULL DEFAULT 3 COMMENT '1=Admin,2=Editor,3=User',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` TINYINT NOT NULL DEFAULT 2 COMMENT '1=Admin,2=Editor',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Example inserts (replace hashed passwords with output from password_hash())
-- Generate a bcrypt hash for the password with PHP:
-- php -r "echo password_hash('admin123', PASSWORD_BCRYPT).PHP_EOL;"

-- Example admin (role_id = 1 is Admin)
-- INSERT INTO `admins` (name,email,password,role_id) VALUES ('Site Admin','admin@example.com','$2y$10$REPLACE_WITH_HASH_HERE',1);

-- Example editor (role_id = 2 is Editor)
-- INSERT INTO `admins` (name,email,password,role_id) VALUES ('Editor User','editor@example.com','$2y$10$REPLACE_WITH_HASH_HERE',2);
