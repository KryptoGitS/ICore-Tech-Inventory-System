-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2026 at 04:28 PM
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
-- Database: `icore_tech_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sales` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `product_name`, `category`, `supplier`, `price`, `sales`) VALUES
(6, 'Speaker', 'Computer Parts', 'JB Enterprises', 500.00, 0),
(7, 'WIFI Modem', 'Networking', 'Azi and Aj 2k MMR', 950.00, 0),
(8, 'Intel Core i9-14900K', 'Processors', 'TechSource Inc.', 35500.00, 0),
(9, 'AMD Ryzen 7 7800X3D', 'Processors', 'JB Enterprises', 24800.00, 0),
(10, 'NVIDIA RTX 4070 Ti', 'Graphics Cards', 'TechSource Inc.', 52000.00, 0),
(11, 'ASUS ROG Strix RTX 4090', 'Graphics Cards', 'TechSource Inc.', 125000.00, 0),
(12, 'G.Skill Trident Z5 32GB DDR5', 'Memory (RAM)', 'AJ Enterprises', 11200.00, 0),
(13, 'Corsair Vengeance 16GB DDR4', 'Memory (RAM)', 'AJ Enterprises', 4500.00, 0),
(14, 'Samsung 990 Pro 2TB NVMe', 'Storage', 'JB Enterprises', 10800.00, 0),
(15, 'Seagate IronWolf 8TB HDD', 'Storage', 'JB Enterprises', 12500.00, 0),
(16, 'MSI MAG B650 Tomahawk', 'Motherboards', 'TechSource Inc.', 13400.00, 0),
(17, 'Logitech G Pro X Superlight', 'Peripherals', 'AJ Enterprises', 7200.00, 0),
(18, 'Keychron Q1 Custom Keyboard', 'Peripherals', 'AJ Enterprises', 9800.00, 0),
(19, 'LG UltraGear 27\" 1440p', 'Displays', 'JB Enterprises', 18500.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `id` int(11) NOT NULL,
  `stock_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`id`, `stock_name`, `category`, `supplier`, `quantity`, `status`) VALUES
(6, 'Speaker', 'Computer Parts', 'JB Enterprises', 25, 'On Stock'),
(7, 'WIFI Modem', 'Networking', 'Azi and Aj 2k MMR', 5, 'Low Stock'),
(8, 'Intel Core i9-14900K', 'Processors', 'TechSource Inc.', 12, 'On Stock'),
(9, 'AMD Ryzen 7 7800X3D', 'Processors', 'JB Enterprises', 2, 'Low Stock'),
(10, 'NVIDIA RTX 4070 Ti', 'Graphics Cards', 'TechSource Inc.', 8, 'On Stock'),
(11, 'ASUS ROG Strix RTX 4090', 'Graphics Cards', 'TechSource Inc.', 1, 'Low Stock'),
(12, 'G.Skill Trident Z5 32GB DDR5', 'Memory (RAM)', 'AJ Enterprises', 15, 'On Stock'),
(13, 'Corsair Vengeance 16GB DDR4', 'Memory (RAM)', 'AJ Enterprises', 4, 'Low Stock'),
(14, 'Samsung 990 Pro 2TB NVMe', 'Storage', 'JB Enterprises', 20, 'On Stock'),
(15, 'Seagate IronWolf 8TB HDD', 'Storage', 'JB Enterprises', 0, 'Out of Stock'),
(16, 'MSI MAG B650 Tomahawk', 'Motherboards', 'TechSource Inc.', 6, 'On Stock'),
(17, 'Logitech G Pro X Superlight', 'Peripherals', 'AJ Enterprises', 3, 'Low Stock'),
(18, 'Keychron Q1 Custom Keyboard', 'Peripherals', 'AJ Enterprises', 10, 'On Stock'),
(19, 'LG UltraGear 27\" 1440p', 'Displays', 'JB Enterprises', 5, 'Low Stock');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `status` varchar(50) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_name`, `email`, `address`, `status`) VALUES
(6, 'JB Enterprises', 'Jax ', 'jaxandco@gmail.com', 'Dira sa Digital Cirvc', 'Active'),
(7, 'Azi and Aj 2k MMR', 'Sofia Alameda Castro', 'kangkang69@gmail.com', 'PUROK LIKO LIKO, BUILDING DILI MAKITA, SAAG STREET 124231231', 'Active'),
(8, 'TechSource Inc.', 'Marcus Chen', 'sales@techsource.com.ph', '123 Cyberzone, SM North EDSA, Quezon City', 'Active'),
(9, 'JB Enterprises', 'Joy Bautista', 'orders@jbent.ph', 'Unit 402, Gaisano Mall of Tagum, Davao del Norte', 'Active'),
(10, 'AJ Enterprises', 'Aaron Jison', 'aaron.jison@ajdistro.com', '77 Silicon Alley, Panabo City, Davao del Norte', 'Active'),
(11, 'Core Components', 'Sarah Lee', 'wholesale@corecomp.com', 'Building B, IT Park, Lahug, Cebu City', 'Active'),
(12, 'Pixel Partners', 'Roberto Gomez', 'contact@pixelpartners.ph', '15th Flr, Tech Hub Tower, Makati City', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('Admin','Staff') DEFAULT 'Staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'Zera Victoria', 'vicky@gmail.com', '$2y$10$jQf3duia91XSa.ucZ4m04udwzA19Hd1Nc85kAeufWEUyZQ6I6AJbG', '2026-03-31 15:11:12', 'Admin'),
(2, 'John Aj', 'castrojohnaj@gmail.com', '$2y$10$QBq2ZPrn/ed9ChaR2dycRub1iG1E.M5.NT.gyhcwMTsh1yH08RV8.', '2026-03-31 15:22:20', 'Staff'),
(3, 'Eren Yeager', 'freedom@gmail.com', '$2y$10$LKkKgsqOzgNE/ZPw1YkTben/191dCbGbNTO/mQRTH8.zEfDpGnEsC', '2026-04-15 14:28:20', 'Admin'),
(4, 'Mikasa Ackerman', 'eren@gmail.com', '$2y$10$eiZLLy6lgxq6.nuLpyowv.XW5fr47p7o8.h2Oe7OVkJ6X5QRQj2U.', '2026-04-15 15:02:47', 'Staff'),
(5, 'Ajcas', 'dojuko69@gmail.com', '$2y$10$mleAEDXqoKFjJB1gvKKl2OOwClhHAJYHnwb/tiMiP12BOCfuvScBa', '2026-04-16 04:06:44', 'Staff'),
(6, 'Kangkang', 'sofiacastro@gmail.com', '$2y$10$2hAY2U0g7wvbny3JH83QbeWqwIYFSZ1QnoQi2damlBR1obnjX3kLG', '2026-04-22 05:02:06', 'Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
