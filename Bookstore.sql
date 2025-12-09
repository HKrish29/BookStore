-- COMPLETE DATABASE WITH ALL USER TYPES
-- Run this in phpMyAdmin

-- Update users table to support all roles
ALTER TABLE users ADD COLUMN IF NOT EXISTS user_type ENUM('customer', 'admin', 'delivery_agent', 'author', 'publisher') DEFAULT 'customer';
ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(15);
ALTER TABLE users ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Create delivery agents table
CREATE TABLE IF NOT EXISTS delivery_agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    agent_code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    vehicle_type ENUM('bike', 'car', 'van', 'scooter') DEFAULT 'bike',
    license_number VARCHAR(50),
    status ENUM('available', 'busy', 'offline') DEFAULT 'available',
    current_location VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 4.5,
    total_deliveries INT DEFAULT 0,
    successful_deliveries INT DEFAULT 0,
    earnings DECIMAL(10,2) DEFAULT 0.00,
    joined_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create deliveries table
CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) NOT NULL,
    agent_id INT,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    delivery_address TEXT NOT NULL,
    pickup_address TEXT NOT NULL,
    status ENUM('assigned', 'picked_up', 'in_transit', 'delivered', 'failed') DEFAULT 'assigned',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    delivery_fee DECIMAL(8,2) DEFAULT 50.00,
    distance_km DECIMAL(5,2),
    estimated_time INT,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    picked_up_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    notes TEXT,
    customer_rating INT DEFAULT 5
);

-- Create authors table
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    author_code VARCHAR(20) UNIQUE NOT NULL,
    pen_name VARCHAR(100),
    bio TEXT,
    genres VARCHAR(255),
    books_published INT DEFAULT 0,
    total_sales DECIMAL(12,2) DEFAULT 0.00,
    royalty_rate DECIMAL(5,2) DEFAULT 10.00,
    joined_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create publishers table  
CREATE TABLE IF NOT EXISTS publishers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    publisher_code VARCHAR(20) UNIQUE NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    address TEXT,
    website VARCHAR(255),
    established_year INT,
    books_published INT DEFAULT 0,
    total_revenue DECIMAL(12,2) DEFAULT 0.00,
    joined_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert all user types
INSERT IGNORE INTO users (name, email, password, user_type, phone) VALUES
('Admin User', 'admin@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '9999999999'),
('Raj Kumar', 'raj.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery_agent', '9876543210'),
('Krishna Author', 'author@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', '9876543220'),
('Mahesh Publisher', 'publisher@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'publisher', '9876543230'),
('Customer One', 'customer@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '9876543240'),
('Customer Two', 'customer2@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '9876543250');

-- Insert delivery agent profile
INSERT IGNORE INTO delivery_agents (user_id, agent_code, name, email, phone, vehicle_type, current_location, total_deliveries, successful_deliveries, earnings, status) 
SELECT u.id, 'DA001', 'Raj Kumar', 'raj.delivery@bookstore.com', '9876543210', 'bike', 'Andheri, Mumbai', 145, 140, 7250.00, 'available'
FROM users u WHERE u.email = 'raj.delivery@bookstore.com' AND NOT EXISTS (
    SELECT 1 FROM delivery_agents da WHERE da.user_id = u.id
);

-- Insert author profile
INSERT IGNORE INTO authors (user_id, author_code, pen_name, bio, genres, books_published, total_sales, royalty_rate)
SELECT u.id, 'AU001', 'Krishna Writer', 'Passionate storyteller with a love for fiction and fantasy', 'Fiction, Fantasy, Romance', 12, 125000.00, 12.50
FROM users u WHERE u.email = 'author@bookstore.com' AND NOT EXISTS (
    SELECT 1 FROM authors a WHERE a.user_id = u.id
);

-- Insert publisher profile  
INSERT IGNORE INTO publishers (user_id, publisher_code, company_name, address, website, established_year, books_published, total_revenue)
SELECT u.id, 'PUB001', 'Mahesh Publishing House', 'Mumbai, Maharashtra, India', 'www.maheshpublishing.com', 2015, 89, 2500000.00
FROM users u WHERE u.email = 'publisher@bookstore.com' AND NOT EXISTS (
    SELECT 1 FROM publishers p WHERE p.user_id = u.id
);

-- Insert sample deliveries
INSERT IGNORE INTO deliveries (order_id, agent_id, customer_name, customer_phone, delivery_address, pickup_address, status, priority, delivery_fee, distance_km, estimated_time, notes) VALUES
('ORD-1001', 1, 'Customer One', '9988776655', '123 Marine Drive, Mumbai', 'BookStore Warehouse', 'delivered', 'medium', 60.00, 12.5, 35, 'Delivered successfully'),
('ORD-1002', 1, 'Customer Two', '9988776656', '456 Linking Road, Bandra', 'BookStore Warehouse', 'in_transit', 'high', 45.00, 8.2, 25, 'Evening delivery'),
('ORD-1003', 1, 'Regular Customer', '9988776657', '789 SV Road, Malad', 'BookStore Warehouse', 'assigned', 'urgent', 80.00, 9.1, 28, 'Same day delivery');

-- Show login credentials
SELECT 'SYSTEM SETUP COMPLETE! 🔥' as SUCCESS_MESSAGE;
SELECT 'LOGIN CREDENTIALS:' as INFO;
SELECT user_type as ROLE, email as EMAIL, '"password" or "123"' as PASSWORD FROM users WHERE user_type != 'customer';
SELECT 'Customer emails: customer@bookstore.com, customer2@bookstore.com' as CUSTOMER_INFO;