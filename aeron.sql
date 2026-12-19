-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 11:20 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aeron`
--

-- --------------------------------------------------------

--
-- Table structure for table `card_record`
--

CREATE TABLE `card_record` (
  `user_id` int(11) NOT NULL,
  `card_holder` varchar(50) NOT NULL,
  `card_no` varchar(25) NOT NULL,
  `exp_date` varchar(10) NOT NULL,
  `cvv` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card_record`
--

INSERT INTO `card_record` (`user_id`, `card_holder`, `card_no`, `exp_date`, `cvv`) VALUES
(2, 'Saranyaphong', '1234-5678-3172-1257', '07-28', 782),
(2, 'Saranyaphong', '1234-7857-2245-7855', '07/28', 125),
(2, 'Saranyaphong Chittawattana', '1749-1889-4516-4652', '07/29', 841),
(2, 'Saranyaphong Chittawattana', '2134-5235-2344-2342', '07/30', 228),
(2, 'Saranyaphong Chittawattana', '1234-4324-2344-2342', '07/35', 815);

-- --------------------------------------------------------

--
-- Table structure for table `cart_tb`
--

CREATE TABLE `cart_tb` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `cart_qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cate_tb`
--

CREATE TABLE `cate_tb` (
  `cate_id` int(11) NOT NULL,
  `cate` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cate_tb`
--

INSERT INTO `cate_tb` (`cate_id`, `cate`) VALUES
(1, 'Lifestyle'),
(2, 'Sport'),
(3, 'Training'),
(4, 'Running');

-- --------------------------------------------------------

--
-- Table structure for table `nofi_tb`
--

CREATE TABLE `nofi_tb` (
  `nofi_id` int(11) NOT NULL,
  `nofi_type` int(11) NOT NULL,
  `status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nofi_tb`
--

INSERT INTO `nofi_tb` (`nofi_id`, `nofi_type`, `status_id`) VALUES
(2, 2, 3),
(3, 2, 3),
(4, 2, 3),
(9, 2, 3),
(10, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `order_des_tb`
--

CREATE TABLE `order_des_tb` (
  `order_des_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `order_qty` int(11) NOT NULL,
  `order_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_des_tb`
--

INSERT INTO `order_des_tb` (`order_des_id`, `product_id`, `order_qty`, `order_id`) VALUES
(27, 14, 1, 10),
(28, 13, 1, 10),
(29, 17, 1, 10),
(30, 18, 1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `order_tb`
--

CREATE TABLE `order_tb` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_price` int(11) NOT NULL,
  `status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_tb`
--

INSERT INTO `order_tb` (`order_id`, `user_id`, `order_price`, `status_id`) VALUES
(10, 2, 18300, 2);

-- --------------------------------------------------------

--
-- Table structure for table `product_tb`
--

CREATE TABLE `product_tb` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` double NOT NULL,
  `product_qty` int(11) NOT NULL,
  `product_img` varchar(255) NOT NULL,
  `cate_id` int(11) NOT NULL,
  `product_des` text NOT NULL,
  `color` char(10) NOT NULL,
  `schedule_at` varchar(20) NOT NULL,
  `status_id` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_tb`
--

INSERT INTO `product_tb` (`product_id`, `product_name`, `product_price`, `product_qty`, `product_img`, `cate_id`, `product_des`, `color`, `schedule_at`, `status_id`) VALUES
(10, 'AERON LIFESTYLE V.2', 5999, 0, '65f415e22a623806.png', 1, 'LIFESTYLE', 'Black', '', 6),
(13, 'AERON SPORT V.2', 6999, 14, 'e8e970f1b6c3aad9.png', 2, 'Sport', 'White', '', 6),
(14, 'AERON LIFESTYLE V.2', 2999, 4, '4a6916720cd78c67.png', 1, '123', 'White', '2026-12-17T16:40', 6),
(15, 'AERON LIFESTYLE V.2', 2300, 5, '70d32afd2837b1db.png', 1, 'LIFESTYLE', 'White', '2026-12-17T16:41', 6),
(16, 'AERON RUNNING V.2', 8000, 0, '2741141a9d5154d9.png', 4, 'RUNNING', 'White', '2026-12-17T16:50', 6),
(17, 'AERON VIPER V.3', 1599, 4, '791e96418418abad.png', 1, 'LIFESTYLE', 'White', '2026-12-18T10:10', 6),
(18, 'AERON LIFESTYLE V.2', 5999, 19, '67b882e6cd565f82.png', 1, 'LIFESTYLE', 'Black', '2026-12-18T10:12', 6),
(19, 'AERON PRO', 2999, 0, '60603fd15551fcf7.png', 3, 'TRAINNING', 'White', '2026-12-18T11:45', 6);

-- --------------------------------------------------------

--
-- Table structure for table `role_tb`
--

CREATE TABLE `role_tb` (
  `role_id` int(11) NOT NULL,
  `role` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_tb`
--

INSERT INTO `role_tb` (`role_id`, `role`) VALUES
(1, 'Admin'),
(2, 'User');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_des`
--

CREATE TABLE `shipping_des` (
  `shipping_id` int(11) NOT NULL,
  `fullname` varchar(80) NOT NULL,
  `address` varchar(50) NOT NULL,
  `city` varchar(20) NOT NULL,
  `zipcode` int(11) NOT NULL,
  `email` varchar(80) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL DEFAULT 1,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping_des`
--

INSERT INTO `shipping_des` (`shipping_id`, `fullname`, `address`, `city`, `zipcode`, `email`, `phone`, `order_id`, `status_id`, `date`, `qty`) VALUES
(9, 'Saranyaphong Chittawattana', '8/16 Aboukir st.', 'Rockdale', 2116, '69319100120@technicrayong.ac.th', '092-222-2222', 10, 2, '2026-12-18 16:02:56', 4);

-- --------------------------------------------------------

--
-- Table structure for table `status_tb`
--

CREATE TABLE `status_tb` (
  `status_id` int(11) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status_tb`
--

INSERT INTO `status_tb` (`status_id`, `status`) VALUES
(1, 'Pending'),
(2, 'Completed'),
(3, 'Unread'),
(4, 'Read'),
(5, 'Scheduled'),
(6, 'Published');

-- --------------------------------------------------------

--
-- Table structure for table `user_tb`
--

CREATE TABLE `user_tb` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_firstname` varchar(100) NOT NULL,
  `user_lastname` varchar(100) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_phone` char(20) NOT NULL,
  `user_img` varchar(255) NOT NULL DEFAULT 'profile.png',
  `user_dob` char(20) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tb`
--

INSERT INTO `user_tb` (`user_id`, `user_name`, `user_password`, `user_firstname`, `user_lastname`, `user_address`, `user_email`, `user_phone`, `user_img`, `user_dob`, `role_id`) VALUES
(2, 'admin', '$2y$10$Y29yHe5JGoJ6yEhB9zfL1uoLxLb4h7dXNXI/MzdwmAINgRyj.B5em', 'Saranyaphongs', 'Chittawattanas', '8-16 Aboukir st.', 'admin@gmail.com', '092-222-2222', '279a1f2406411db4.jpg', '2026-11-27', 1),
(3, 'user', '$2y$10$bbcm0xXZun0xEIqZgj1cUOgAht3ndjc7J2qiWbxfQ2RuhMjAdVELO', 'user', 'user', 'user', 'user@gmail.com', '093-333-3333', 'profile.png', '0000-00-00', 2),
(8, 'palm432', '$2y$10$Q4rQC8a.uYKRZj6LpmtgmOYjBa27mT9lNu03apaZh8p9PSaNiaunK', 'Saranyaphong', 'Chittawattana', '8-16 Aboukir St.\r\nUnit 30', 'olammmy2020@gmail.com', '092-260-5307', 'profile.png', '2026-12-09', 2),
(9, 'Palm888', '$2y$10$mRshx3q34F0/rEcf39z0YOuqG1oeX6gJcwXDR5pt9jWCojAakLnIq', 'Palm', 'Palm', 'ฟหกฟหกฟหกฟหก', 'Palm888@gmail.com', '093-333-3334', 'profile.png', '2026-12-09', 2),
(10, '<script>alert(\'hack\');</script>', '$2y$10$nPttDJMW6Saslybim9YqweviiGPOyV1HY.ad7Q1PRLcvzZsAjARSe', 'ศรัณยพงศ์', 'จิตตวัฒนะ', 'ฟหกฟหกฟหกฟหก', '69319100120@gmail.com', '093-333-5463', 'profile.png', '2026-12-17', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `card_record`
--
ALTER TABLE `card_record`
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_tb`
--
ALTER TABLE `cart_tb`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cate_tb`
--
ALTER TABLE `cate_tb`
  ADD PRIMARY KEY (`cate_id`);

--
-- Indexes for table `nofi_tb`
--
ALTER TABLE `nofi_tb`
  ADD PRIMARY KEY (`nofi_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `order_des_tb`
--
ALTER TABLE `order_des_tb`
  ADD PRIMARY KEY (`order_des_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_tb`
--
ALTER TABLE `order_tb`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `product_tb`
--
ALTER TABLE `product_tb`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `cate_id` (`cate_id`);

--
-- Indexes for table `role_tb`
--
ALTER TABLE `role_tb`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `shipping_des`
--
ALTER TABLE `shipping_des`
  ADD PRIMARY KEY (`shipping_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `status_tb`
--
ALTER TABLE `status_tb`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `user_tb`
--
ALTER TABLE `user_tb`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `user_email` (`user_email`),
  ADD UNIQUE KEY `user_phone` (`user_phone`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_tb`
--
ALTER TABLE `cart_tb`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `cate_tb`
--
ALTER TABLE `cate_tb`
  MODIFY `cate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_des_tb`
--
ALTER TABLE `order_des_tb`
  MODIFY `order_des_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `order_tb`
--
ALTER TABLE `order_tb`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_tb`
--
ALTER TABLE `product_tb`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `role_tb`
--
ALTER TABLE `role_tb`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shipping_des`
--
ALTER TABLE `shipping_des`
  MODIFY `shipping_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `status_tb`
--
ALTER TABLE `status_tb`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `user_tb`
--
ALTER TABLE `user_tb`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `card_record`
--
ALTER TABLE `card_record`
  ADD CONSTRAINT `card_record_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`user_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `cart_tb`
--
ALTER TABLE `cart_tb`
  ADD CONSTRAINT `cart_tb_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product_tb` (`product_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `cart_tb_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`user_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `nofi_tb`
--
ALTER TABLE `nofi_tb`
  ADD CONSTRAINT `nofi_tb_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `status_tb` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `order_des_tb`
--
ALTER TABLE `order_des_tb`
  ADD CONSTRAINT `order_des_tb_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_tb` (`order_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `order_des_tb_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product_tb` (`product_id`);

--
-- Constraints for table `order_tb`
--
ALTER TABLE `order_tb`
  ADD CONSTRAINT `order_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`user_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `order_tb_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `status_tb` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `product_tb`
--
ALTER TABLE `product_tb`
  ADD CONSTRAINT `product_tb_ibfk_1` FOREIGN KEY (`cate_id`) REFERENCES `cate_tb` (`cate_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `shipping_des`
--
ALTER TABLE `shipping_des`
  ADD CONSTRAINT `shipping_des_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_tb` (`order_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `shipping_des_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `status_tb` (`status_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `user_tb`
--
ALTER TABLE `user_tb`
  ADD CONSTRAINT `user_tb_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role_tb` (`role_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
