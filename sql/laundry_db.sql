-- Drop old tables if they exist, to start fresh (optional, for development)
-- This script sets up a fresh database.
-- It's recommended to run these commands in an empty database.

-- 1. Clients Table (replaces the old signup_form)
-- Stores records for your customers.
CREATE TABLE `clients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20),
  `address` TEXT,
  `security_question` VARCHAR(255),
  `security_answer` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Admins Table (replaces the old admin_form)
-- Stores login information for system administrators.
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
);

-- 3. Services Table (replaces hardcoded dropdown options)
-- Stores the types of laundry services you offer.
CREATE TABLE `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT 'default.jpg'
);

-- Insert your services
INSERT INTO `services` (`name`) VALUES
('Cleaning'),
('Dry Clean'),
('Stain Removal'),
('Ironing'),
('Fabric Care'),
('Bleaching');

-- 4. Pricing Table
-- Defines the price for each item type under each service.
CREATE TABLE `pricing` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `service_id` INT NOT NULL,
  `item_type` VARCHAR(100) NOT NULL, -- e.g., 'Top Wear', 'Bottom Wear', 'Woolen'
  `price` DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
);

-- Insert sample pricing
INSERT INTO `pricing` (`service_id`, `item_type`, `price`) VALUES
(1, 'Top Wear', 100.00), (1, 'Bottom Wear', 120.00), (1, 'Woolen', 150.00),
(2, 'Top Wear', 120.00), (2, 'Bottom Wear', 200.00), (2, 'Woolen', 300.00),
(4, 'Top Wear', 50.00),  (4, 'Bottom Wear', 60.00),  (4, 'Woolen', 80.00);


-- 5. Orders Table (replaces book_form)
-- Stores the main details of each order.
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `service_id` INT NOT NULL,
  `pickup_date` DATE NOT NULL,
  `total_amount` DECIMAL(10, 2) DEFAULT 0.00,
  `status` VARCHAR(50) DEFAULT 'Order Received',
  `payment_status` ENUM('Pending', 'Paid', 'Failed') NOT NULL DEFAULT 'Pending',
  `description` TEXT,
  `admin_notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
);

-- 6. Order Items Table
-- A crucial new table to store the quantity of each item in an order.
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `item_type` VARCHAR(100) NOT NULL,
  `quantity` INT NOT NULL,
  `price_per_item` DECIMAL(10, 2) NOT NULL, -- The price at the time of order
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
);

-- 7. Payments Table
-- Tracks payment transactions for each order.
CREATE TABLE `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `payment_method` VARCHAR(50), -- e.g., 'Stripe', 'PayPal', 'Cash'
  `transaction_id` VARCHAR(255),
  `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
);

-- Insert admin with hashed password (password is 'admin123')
INSERT INTO `admins` (`name`, `email`, `password`) VALUES ('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


ALTER TABLE clients ADD COLUMN username VARCHAR(50) NULL;
ALTER TABLE clients ADD COLUMN profile_picture VARCHAR(255) NULL;

UPDATE admins SET password = 'admin123' WHERE email = 'admin@example.com';

