CREATE DATABASE IF NOT EXISTS pawcare_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pawcare_hub;
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  status ENUM('pending','approved','disabled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
INSERT IGNORE INTO products(product_name,description,price,stock) VALUES
('Everyday Dog Leash','Lightweight leash for daily walks.',349.00,18),
('Soft Pet Bed','A comfortable resting spot.',899.00,9),
('Training Treats','Small rewards for training practice.',199.00,25),
('Playtime Ball','A durable toy for supervised play.',149.00,32);
