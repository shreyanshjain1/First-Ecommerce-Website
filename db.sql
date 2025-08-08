-- Database: simple_ecommerce
CREATE DATABASE IF NOT EXISTS simple_ecommerce DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE simple_ecommerce;

-- products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(50),
  address TEXT,
  status ENUM('Pending','Shipped','Delivered') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- order_items table
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- admin_users table (simple)
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Sample data: products
INSERT INTO products (name, description, price, image) VALUES
('Eco Water Bottle', 'Stainless steel 500ml bottle — keeps drinks cold/hot.', 499.00, 'no-image.png'),
('Comfy Pillow', 'Soft hypoallergenic pillow with neck support.', 1200.00, 'no-image.png'),
('Wireless Headphones', 'Bluetooth over-ear headphones with noise cancellation.', 2599.00, 'no-image.png'),
('Coffee Mug', 'Ceramic 350ml coffee mug.', 249.00, 'no-image.png');

-- Sample admin user
-- NOTE: password is stored in plain text here for simplicity. Change to hashed passwords for production.
INSERT INTO admin_users (username, password) VALUES ('admin', 'admin123');
