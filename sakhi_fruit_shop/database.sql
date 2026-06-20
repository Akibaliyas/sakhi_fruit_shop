-- File: database.sql
-- Database: sakhi_fruit_shop

CREATE DATABASE IF NOT EXISTS `sakhi_fruit_shop`;
USE `sakhi_fruit_shop`;

-- Table: users
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `phone`, `address`, `city`, `role`, `status`) VALUES
('admin', 'admin@sakhifruit.pk', '0192023a7bbd73250516f069df18b500', 'Admin', '0300-1234567', 'Admin Office', 'Karachi', 'admin', 'active');

-- Table: categories
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample categories
INSERT INTO `categories` (`name`, `description`, `status`) VALUES
('Summer Fruits', 'Fresh seasonal summer fruits', 'active'),
('Winter Fruits', 'Fresh seasonal winter fruits', 'active'),
('Dry Fruits', 'Premium quality dry fruits', 'active'),
('Exotic Fruits', 'Imported and exotic fruits', 'active'),
('Organic', 'Certified organic fruits', 'active');

-- Table: products
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample products
INSERT INTO `products` (`category_id`, `name`, `description`, `price`, `stock_quantity`, `image_path`, `status`) VALUES
(1, 'Mango - Sindhri', 'Premium quality Sindhri mangoes from Sindh, sweet and juicy', 350.00, 100, 'mango.jpg', 'active'),
(1, 'Watermelon', 'Fresh and juicy watermelon, perfect for summer', 180.00, 50, 'watermelon.jpg', 'active'),
(1, 'Guava', 'Fresh Pakistani guava, rich in vitamin C', 250.00, 75, 'guava.jpg', 'active'),
(2, 'Kinnow', 'Famous Pakistani Kinnow (Mandarin), sweet and tangy', 300.00, 80, 'kinnow.jpg', 'active'),
(2, 'Apple - Kashmiri', 'Fresh Kashmiri apples, crisp and sweet', 400.00, 60, 'apple.jpg', 'active'),
(2, 'Pomegranate', 'Fresh pomegranates from Balochistan', 500.00, 40, 'pomegranate.jpg', 'active'),
(3, 'Almonds', 'Premium quality almonds from Gilgit-Baltistan', 1200.00, 30, 'almonds.jpg', 'active'),
(3, 'Walnuts', 'Fresh walnuts from Swat Valley', 1500.00, 25, 'walnuts.jpg', 'active'),
(3, 'Pistachios', 'Premium pistachios from Iran imported', 1800.00, 20, 'pistachios.jpg', 'active'),
(4, 'Dragon Fruit', 'Exotic dragon fruit imported', 800.00, 15, 'dragonfruit.jpg', 'active'),
(4, 'Kiwi', 'Fresh kiwi fruit imported', 600.00, 20, 'kiwi.jpg', 'active'),
(5, 'Organic Dates', 'Certified organic dates from Khairpur', 900.00, 35, 'dates.jpg', 'active');

-- Table: orders
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_phone` varchar(20) DEFAULT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: order_items
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: cities (Pakistani cities)
CREATE TABLE `cities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `delivery_charge` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Pakistani cities
INSERT INTO `cities` (`name`, `province`, `delivery_charge`) VALUES
('Karachi', 'Sindh', 150.00),
('Lahore', 'Punjab', 200.00),
('Islamabad', 'Islamabad', 250.00),
('Rawalpindi', 'Punjab', 250.00),
('Faisalabad', 'Punjab', 200.00),
('Multan', 'Punjab', 200.00),
('Hyderabad', 'Sindh', 150.00),
('Peshawar', 'Khyber Pakhtunkhwa', 300.00),
('Quetta', 'Balochistan', 350.00),
('Gujranwala', 'Punjab', 200.00),
('Sialkot', 'Punjab', 200.00),
('Sukkur', 'Sindh', 180.00),
('Mardan', 'Khyber Pakhtunkhwa', 300.00),
('Bahawalpur', 'Punjab', 220.00),
('Mirpur', 'Azad Kashmir', 400.00),
('Muzaffarabad', 'Azad Kashmir', 400.00),
('Gilgit', 'Gilgit-Baltistan', 500.00),
('Skardu', 'Gilgit-Baltistan', 500.00),
('Swat', 'Khyber Pakhtunkhwa', 350.00),
('Abbottabad', 'Khyber Pakhtunkhwa', 300.00);