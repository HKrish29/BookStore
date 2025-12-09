-- COMPLETE BookStore Database Update with Delivery Agent Support
-- This includes everything needed for the delivery system

-- First, update users table to support delivery agents
ALTER TABLE users MODIFY COLUMN user_type ENUM('customer', 'admin', 'delivery_agent') DEFAULT 'customer';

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
    last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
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
    status ENUM('assigned', 'picked_up', 'in_transit', 'delivered', 'failed', 'cancelled') DEFAULT 'assigned',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    delivery_fee DECIMAL(8,2) DEFAULT 50.00,
    distance_km DECIMAL(5,2),
    estimated_time INT, -- in minutes
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    picked_up_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    notes TEXT,
    customer_rating INT DEFAULT 5,
    delivery_proof VARCHAR(255), -- image path
    special_instructions TEXT,
    FOREIGN KEY (agent_id) REFERENCES delivery_agents(id),
    INDEX idx_agent_status (agent_id, status),
    INDEX idx_status (status),
    INDEX idx_order (order_id)
);

-- Create orders table if it doesn't exist
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    total_amount DECIMAL(10,2),
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delivery_address TEXT,
    customer_phone VARCHAR(15),
    customer_name VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert delivery agent users with proper password hashing
-- Note: In production, these passwords should be properly hashed
INSERT IGNORE INTO users (name, email, password, user_type, phone, created_at) VALUES
('Raj Kumar Singh', 'raj.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery_agent', '9876543210', NOW()),
('Priya Singh Patel', 'priya.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery_agent', '9876543211', NOW()),
('Amit Sharma Kumar', 'amit.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery_agent', '9876543212', NOW()),
('Neha Patel Shah', 'neha.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery_agent', '9876543213', NOW());

-- Insert delivery agent profiles
INSERT IGNORE INTO delivery_agents (user_id, agent_code, name, email, phone, address, vehicle_type, license_number, current_location, total_deliveries, successful_deliveries, earnings, status) VALUES
((SELECT id FROM users WHERE email = 'raj.delivery@bookstore.com'), 'DA001', 'Raj Kumar Singh', 'raj.delivery@bookstore.com', '9876543210', 'Andheri East, Mumbai', 'bike', 'MH12AB1234', 'Andheri Station, Mumbai', 145, 140, 7250.00, 'available'),
((SELECT id FROM users WHERE email = 'priya.delivery@bookstore.com'), 'DA002', 'Priya Singh Patel', 'priya.delivery@bookstore.com', '9876543211', 'Bandra West, Mumbai', 'car', 'MH12CD5678', 'Bandra Kurla Complex, Mumbai', 89, 85, 4450.00, 'busy'),
((SELECT id FROM users WHERE email = 'amit.delivery@bookstore.com'), 'DA003', 'Amit Sharma Kumar', 'amit.delivery@bookstore.com', '9876543212', 'Powai, Mumbai', 'scooter', 'MH12EF9012', 'Powai Lake, Mumbai', 67, 63, 3150.00, 'available'),
((SELECT id FROM users WHERE email = 'neha.delivery@bookstore.com'), 'DA004', 'Neha Patel Shah', 'neha.delivery@bookstore.com', '9876543213', 'Thane West, Mumbai', 'van', 'MH12GH3456', 'Thane Station, Mumbai', 23, 21, 1150.00, 'offline');

-- Insert sample orders
INSERT IGNORE INTO orders (order_number, user_id, total_amount, status, delivery_address, customer_phone, customer_name) VALUES
('ORD-2024-1001', 1, 1250.00, 'confirmed', '123 Marine Drive, Nariman Point, Mumbai - 400001', '9988776655', 'Arjun Mehta'),
('ORD-2024-1002', 2, 899.50, 'shipped', '456 Linking Road, Bandra West, Mumbai - 400050', '9988776656', 'Kavya Joshi'),
('ORD-2024-1003', 1, 2150.00, 'confirmed', '789 SV Road, Malad West, Mumbai - 400064', '9988776657', 'Rohit Gupta'),
('ORD-2024-1004', 3, 675.00, 'shipped', '321 Hill Road, Bandra West, Mumbai - 400050', '9988776658', 'Sneha Reddy'),
('ORD-2024-1005', 2, 1890.00, 'delivered', '654 LBS Road, Mulund West, Mumbai - 400080', '9988776659', 'Vikram Shah'),
('ORD-2024-1006', 1, 543.25, 'confirmed', '987 Western Express Highway, Goregaon East, Mumbai - 400063', '9988776660', 'Ananya Iyer'),
('ORD-2024-1007', 4, 3250.00, 'delivered', '147 Ghodbunder Road, Thane West - 400601', '9988776661', 'Karan Singh'),
('ORD-2024-1008', 2, 425.75, 'shipped', '258 Carter Road, Bandra West, Mumbai - 400050', '9988776662', 'Meera Sharma'),
('ORD-2024-1009', 3, 287.50, 'confirmed', '369 Oshiwara Link Road, Andheri West, Mumbai - 400053', '9988776663', 'Rajesh Kumar'),
('ORD-2024-1010', 1, 1125.00, 'shipped', '741 Juhu Beach Road, Juhu, Mumbai - 400049', '9988776664', 'Pooja Agarwal');

-- Insert sample deliveries
INSERT IGNORE INTO deliveries (order_id, agent_id, customer_name, customer_phone, delivery_address, pickup_address, status, priority, delivery_fee, distance_km, estimated_time, notes, special_instructions) VALUES
('ORD-2024-1001', 1, 'Arjun Mehta', '9988776655', '123 Marine Drive, Nariman Point, Mumbai - 400001', 'BookStore Warehouse, Andheri East, Mumbai', 'delivered', 'medium', 60.00, 12.5, 35, 'Delivered successfully to customer at office', 'Call before delivery - working hours only'),
('ORD-2024-1002', 1, 'Kavya Joshi', '9988776656', '456 Linking Road, Bandra West, Mumbai - 400050', 'BookStore Warehouse, Andheri East, Mumbai', 'in_transit', 'high', 45.00, 8.2, 25, 'Customer requested evening delivery after 6 PM', 'Ring doorbell twice'),
('ORD-2024-1003', 2, 'Rohit Gupta', '9988776657', '789 SV Road, Malad West, Mumbai - 400064', 'BookStore Warehouse, Andheri East, Mumbai', 'picked_up', 'medium', 70.00, 15.3, 40, 'Heavy package - multiple books, handle with care', 'Leave with building security if not home'),
('ORD-2024-1004', 1, 'Sneha Reddy', '9988776658', '321 Hill Road, Bandra West, Mumbai - 400050', 'BookStore Warehouse, Andheri East, Mumbai', 'assigned', 'urgent', 80.00, 9.1, 28, 'Same day delivery requested by customer', 'Cash on delivery - collect ₹675'),
('ORD-2024-1005', 3, 'Vikram Shah', '9988776659', '654 LBS Road, Mulund West, Mumbai - 400080', 'BookStore Warehouse, Andheri East, Mumbai', 'delivered', 'low', 90.00, 22.7, 55, 'Customer very satisfied with service', 'Gift wrapping requested'),
('ORD-2024-1006', 2, 'Ananya Iyer', '9988776660', '987 Western Express Highway, Goregaon East, Mumbai - 400063', 'BookStore Warehouse, Andheri East, Mumbai', 'failed', 'medium', 65.00, 11.8, 32, 'Customer not available - rescheduled for tomorrow', 'Try after 7 PM'),
('ORD-2024-1007', 4, 'Karan Singh', '9988776661', '147 Ghodbunder Road, Thane West - 400601', 'BookStore Warehouse, Andheri East, Mumbai', 'delivered', 'high', 120.00, 28.4, 65, 'Large order - multiple textbooks for college', 'Student discount applied'),
('ORD-2024-1008', 1, 'Meera Sharma', '9988776662', '258 Carter Road, Bandra West, Mumbai - 400050', 'BookStore Warehouse, Andheri East, Mumbai', 'assigned', 'medium', 50.00, 7.9, 22, 'Regular customer - VIP service', 'Preferred delivery time: 10 AM - 12 PM'),
('ORD-2024-1009', 3, 'Rajesh Kumar', '9988776663', '369 Oshiwara Link Road, Andheri West, Mumbai - 400053', 'BookStore Warehouse, Andheri East, Mumbai', 'picked_up', 'low', 35.00, 5.2, 18, 'Short distance delivery - nearby location', 'Apartment 2B, 3rd floor'),
('ORD-2024-1010', 2, 'Pooja Agarwal', '9988776664', '741 Juhu Beach Road, Juhu, Mumbai - 400049', 'BookStore Warehouse, Andheri East, Mumbai', 'in_transit', 'high', 55.00, 9.8, 30, 'Beach area delivery - traffic expected', 'Beachside bungalow - white gate');

-- Update delivery timestamps for realistic data
UPDATE deliveries SET 
    picked_up_at = DATE_SUB(NOW(), INTERVAL FLOOR(RAND() * 180) MINUTE),
    delivered_at = DATE_SUB(NOW(), INTERVAL FLOOR(RAND() * 60) MINUTE)
WHERE status = 'delivered';

UPDATE deliveries SET 
    picked_up_at = DATE_SUB(NOW(), INTERVAL FLOOR(RAND() * 120) MINUTE)
WHERE status IN ('picked_up', 'in_transit');

-- Create a view for delivery agent performance analytics
CREATE OR REPLACE VIEW delivery_agent_performance AS
SELECT 
    da.id,
    da.agent_code,
    da.name,
    da.rating,
    da.status,
    da.vehicle_type,
    da.current_location,
    da.total_deliveries,
    da.successful_deliveries,
    ROUND((da.successful_deliveries / NULLIF(da.total_deliveries, 0)) * 100, 2) as success_rate,
    da.earnings,
    COUNT(CASE WHEN d.status = 'assigned' THEN 1 END) as pending_deliveries,
    COUNT(CASE WHEN d.status IN ('picked_up', 'in_transit') THEN 1 END) as active_deliveries,
    COUNT(CASE WHEN d.status = 'delivered' AND DATE(d.delivered_at) = CURDATE() THEN 1 END) as today_deliveries,
    SUM(CASE WHEN d.status = 'delivered' AND DATE(d.delivered_at) = CURDATE() THEN d.delivery_fee ELSE 0 END) as today_earnings,
    AVG(CASE WHEN d.status = 'delivered' THEN d.delivery_fee ELSE NULL END) as avg_delivery_fee,
    MAX(d.assigned_at) as last_delivery_assigned
FROM delivery_agents da
LEFT JOIN deliveries d ON da.id = d.agent_id
GROUP BY da.id;

-- Add some indexes for better performance
CREATE INDEX idx_deliveries_date ON deliveries(assigned_at);
CREATE INDEX idx_deliveries_agent_date ON deliveries(agent_id, assigned_at);
CREATE INDEX idx_orders_date ON orders(order_date);
CREATE INDEX idx_users_type ON users(user_type);

-- Insert a test admin user if it doesn't exist
INSERT IGNORE INTO users (name, email, password, user_type, phone, created_at) VALUES
('Admin User', 'admin@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '9999999999', NOW());

-- Show delivery agent login credentials for testing
SELECT 
    'DELIVERY AGENT LOGIN CREDENTIALS' as info,
    name as agent_name,
    email as login_email,
    'password' as password_hint,
    user_type as role
FROM users 
WHERE user_type = 'delivery_agent'
ORDER BY name;