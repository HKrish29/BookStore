-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 11:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(500) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image_url` varchar(500) DEFAULT NULL,
  `status` enum('available','out_of_stock','discontinued') DEFAULT 'available',
  `approval_status` enum('pending','approved','rejected') DEFAULT 'approved',
  `bestseller` tinyint(1) DEFAULT 0,
  `rating` decimal(3,2) DEFAULT 0.00,
  `total_reviews` int(11) DEFAULT 0,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category_id`, `description`, `price`, `stock_quantity`, `image_url`, `status`, `approval_status`, `bestseller`, `rating`, `total_reviews`, `added_by`, `created_at`) VALUES
(1, 'The Alchemist', 'Paulo Coelho', '978-0061122415', 1, 'A philosophical novel about following your dreams', 299.00, 50, NULL, 'available', 'approved', 1, 4.50, 2451, 3, '2025-10-09 10:59:02'),
(2, 'Atomic Habits', 'James Clear', '978-0735211292', 2, 'Tiny changes that create remarkable results', 349.00, 30, NULL, 'available', 'approved', 1, 4.80, 3892, 3, '2025-10-09 10:59:02'),
(3, 'Rich Dad Poor Dad', 'Robert Kiyosaki', '978-1612680194', 5, 'Financial education and wealth building', 199.00, 25, NULL, 'available', 'approved', 1, 4.20, 1923, 3, '2025-10-09 10:59:02'),
(4, 'Think and Grow Rich', 'Napoleon Hill', '978-1585424337', 2, 'Classic self-help book on success', 249.00, 40, NULL, 'available', 'approved', 1, 4.60, 4156, 3, '2025-10-09 10:59:02'),
(5, 'The Power of Now', 'Eckhart Tolle', '978-1577314806', 2, 'Spiritual guide to enlightenment', 279.00, 20, NULL, 'available', 'approved', 0, 4.30, 2834, 3, '2025-10-09 10:59:02'),
(6, 'Clean Code', 'Robert Martin', '978-0132350884', 4, 'A handbook of agile software craftsmanship', 599.00, 15, NULL, 'available', 'approved', 0, 4.70, 1567, 3, '2025-10-09 10:59:02'),
(7, 'Harry Potter and the Sorcerer Stone', 'J.K. Rowling', '978-0439708180', 1, 'First book in the Harry Potter series', 399.00, 60, NULL, 'available', 'approved', 1, 4.90, 8542, 3, '2025-10-09 10:59:02'),
(8, 'To Kill a Mockingbird', 'Harper Lee', '978-0061120084', 1, 'Classic American novel', 329.00, 35, NULL, 'available', 'approved', 0, 4.40, 3421, 3, '2025-10-09 10:59:02');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Fiction', 'Novels, short stories, and fictional works', '2025-10-09 10:59:02'),
(2, 'Non-Fiction', 'Biographies, self-help, and factual books', '2025-10-09 10:59:02'),
(3, 'Academic', 'Textbooks and educational materials', '2025-10-09 10:59:02'),
(4, 'Technology', 'Programming, IT, and tech books', '2025-10-09 10:59:02'),
(5, 'Business', 'Management, finance, and entrepreneurship', '2025-10-09 10:59:02'),
(6, 'Children', 'Kids books and educational materials', '2025-10-09 10:59:02'),
(7, 'Romance', 'Love stories and romantic novels', '2025-10-09 10:59:02'),
(8, 'Mystery', 'Crime, thriller, and mystery novels', '2025-10-09 10:59:02'),
(9, 'Science', 'Scientific research and discoveries', '2025-10-09 10:59:02'),
(10, 'History', 'Historical events and biographies', '2025-10-09 10:59:02');

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

CREATE TABLE `deliveries` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(15) NOT NULL,
  `delivery_address` text NOT NULL,
  `pickup_address` text NOT NULL,
  `status` enum('assigned','picked_up','in_transit','delivered','failed') DEFAULT 'assigned',
  `priority` varchar(20) DEFAULT 'medium',
  `delivery_fee` decimal(8,2) DEFAULT 50.00,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `picked_up_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `rating_comment` text DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_agents`
--

CREATE TABLE `delivery_agents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `agent_code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `vehicle_type` enum('bike','car','van','scooter') DEFAULT 'bike',
  `status` enum('available','busy','offline') DEFAULT 'available',
  `total_deliveries` int(11) DEFAULT 0,
  `successful_deliveries` int(11) DEFAULT 0,
  `earnings` decimal(10,2) DEFAULT 0.00,
  `joined_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_agents`
--

INSERT INTO `delivery_agents` (`id`, `user_id`, `agent_code`, `name`, `email`, `phone`, `vehicle_type`, `status`, `total_deliveries`, `successful_deliveries`, `earnings`, `joined_date`) VALUES
(1, 14, 'DA001', 'Raj Kumar', 'raj.delivery@bookstore.com', '9876543210', 'bike', 'available', 0, 0, 0.00, '2025-11-18 10:57:54');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `payment_method` varchar(50) DEFAULT 'COD',
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','author','publisher','user') DEFAULT 'user',
  `position` varchar(100) DEFAULT 'Customer',
  `phone` varchar(20) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_type` enum('customer','admin','delivery_agent') DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `position`, `phone`, `city`, `state`, `status`, `created_at`, `user_type`) VALUES
(1, 'Koshti Hiral', 'admin@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Group Leader', '9876543210', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', 'admin'),
(2, 'Khatri Monil', 'admin2@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Project Coordinator', '9876543211', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', 'admin'),
(3, 'Kumbhare Krishna', 'author@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/Ot1m', 'author', 'Content Developer', '9876543212', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', ''),
(4, 'Makwana Jay', 'publisher@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'publisher', 'Content Manager', '9876543213', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', ''),
(5, 'Mankodia Hitarth', 'user@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'UI/UX Designer', '9876543214', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', 'customer'),
(6, 'More Hanee', 'user2@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Quality Tester', '9876543215', 'Mumbai', 'Maharashtra', 'active', '2025-10-09 10:59:02', 'customer'),
(7, 'Rajesh Kumar', 'customer@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543216', 'Delhi', 'Delhi', 'active', '2025-10-09 10:59:02', 'customer'),
(8, 'Priya Sharma', 'customer2@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543217', 'Bangalore', 'Karnataka', 'active', '2025-10-09 10:59:02', 'customer'),
(9, 'Amit Patel', 'customer3@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543218', 'Pune', 'Maharashtra', 'active', '2025-10-09 10:59:02', 'customer'),
(10, 'Neha Singh', 'customer4@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543219', 'Chennai', 'Tamil Nadu', 'active', '2025-10-09 10:59:02', 'customer'),
(11, 'nir', 'nir@gmail.com', '$2y$10$boXuRZiwWH0JriknRCBHse5bBIQ8YBHgtDtmE1LjhQW83K5Wo2/rK', 'user', 'Customer', '9123456761', 'ahemdabad', 'Gujarat', 'active', '2025-10-09 11:23:19', 'customer'),
(12, 'Jainil', 'jainilpatel@gmail.com', '$2y$10$jvWMZoayVugoEgtARPgxbuU8bqzFDuA2vFbdvXTs6670RVEG7J1my', 'user', 'Customer', '+919426140372', 'ahemdabad', 'Gujarat', 'active', '2025-10-09 14:12:12', 'customer'),
(14, 'Raj Kumar', 'raj.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543210', NULL, NULL, 'active', '2025-10-10 01:34:52', 'delivery_agent'),
(15, 'Priya Singh', 'priya.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543211', NULL, NULL, 'active', '2025-10-10 01:34:52', 'delivery_agent'),
(16, 'Amit Sharma', 'amit.delivery@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Customer', '9876543212', NULL, NULL, 'active', '2025-10-10 01:34:52', 'delivery_agent'),
(19, 'shreya', 'shreya@gmail.com', '$2y$10$qsWic9trLkBP9zvt/l8alepQbBhFj/uzEModwOysXX/PMTqpiuj0C', 'user', 'Customer', '9898989899', 'ahemdabad', 'Gujarat', 'active', '2025-10-10 04:57:50', 'customer'),
(20, 'aaryan', 'aaryan@gmail.com', '$2y$10$Ei8F.1uiKhnAAAiA8ld6uuPi2Xc0W5CVkM...oYoovwRwwP.GKd7C', 'user', 'Customer', NULL, NULL, NULL, 'active', '2025-11-18 11:06:34', 'customer'),
(22, 'jay', 'jaymakwanamakwana52@gmail.com', '$2y$10$HEc0WtoB7lSZqdqJ8btpIuBSCtCzDqV3NtBsvIPvq/U82evtbHF5q', 'user', 'Customer', '9999999999', 'Mumbai', NULL, 'active', '2025-11-21 03:35:45', 'customer');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `book_id`, `added_at`) VALUES
(1, 7, 5, '2025-10-09 10:59:03'),
(2, 7, 6, '2025-10-09 10:59:03'),
(3, 7, 8, '2025-10-09 10:59:03'),
(4, 8, 2, '2025-10-09 10:59:03'),
(5, 8, 4, '2025-10-09 10:59:03'),
(6, 8, 6, '2025-10-09 10:59:03'),
(7, 9, 1, '2025-10-09 10:59:03'),
(8, 9, 7, '2025-10-09 10:59:03'),
(9, 10, 3, '2025-10-09 10:59:03'),
(10, 10, 5, '2025-10-09 10:59:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_book` (`user_id`,`book_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agent_id` (`agent_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `delivery_agents`
--
ALTER TABLE `delivery_agents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `agent_code` (`agent_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_book_review` (`user_id`,`book_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_book` (`user_id`,`book_id`),
  ADD KEY `book_id` (`book_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `deliveries`
--
ALTER TABLE `deliveries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_agents`
--
ALTER TABLE `delivery_agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
