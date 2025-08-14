-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2025 at 05:37 AM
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
-- Database: `timely`
--

-- --------------------------------------------------------

--
-- Table structure for table `mycart`
--

CREATE TABLE `mycart` (
  `cartid` int(11) NOT NULL,
  `uid` varchar(50) NOT NULL,
  `pid` int(11) NOT NULL,
  `productName` varchar(50) NOT NULL,
  `productPrice` varchar(50) NOT NULL,
  `productColor` varchar(50) NOT NULL,
  `productBrand` varchar(50) NOT NULL,
  `productImage` varchar(255) NOT NULL,
  `paymentid` int(11) NOT NULL,
  `payment` tinyint(1) NOT NULL DEFAULT 0,
  `paymentDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mycart`
--

INSERT INTO `mycart` (`cartid`, `uid`, `pid`, `productName`, `productPrice`, `productColor`, `productBrand`, `productImage`, `paymentid`, `payment`, `paymentDate`) VALUES
(17, '4', 29, 'Ultima/Steel', '180', 'brown', 'Ultima', 'myimg.jpeg', 277543, 1, '2024-09-09 07:12:23'),
(20, '4', 29, 'Ultima/Steel', '180', 'brown', 'Ultima', 'myimg.jpeg', 0, 1, '2024-12-05 20:41:52'),
(21, '4', 37, 'Fossil Nate / Gold Stainless S', '500', 'pink', 'Fossil', 'mp9.jpg', 962783, 1, '2024-12-05 20:56:23'),
(22, '4', 37, 'Fossil Nate / Gold Stainless S', '500', 'pink', 'Fossil', 'mp9.jpg', 149239, 0, NULL),
(23, '4', 38, 'Geneva / Golden Steel', '400', 'pink', 'Geneva', 'mp9.jpg', 441111, 0, NULL),
(24, '4', 29, 'Ultima/Steel', '180', 'white', 'Ultima', 'myimg.jpeg', 444688, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `pid` int(11) NOT NULL,
  `productName` varchar(30) NOT NULL,
  `productPrice` varchar(30) NOT NULL,
  `productBrand` varchar(30) NOT NULL,
  `productImages` varchar(255) NOT NULL,
  `productInfo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`pid`, `productName`, `productPrice`, `productBrand`, `productImages`, `productInfo`) VALUES
(29, 'Ultima/Steel', '180', 'Ultima', '[\"myimg.jpeg\",\"myimg3.png\",\"pic.jpg\",\"pic2.jpg\"]', 'The history of watches dates back to the 16th century when they were worn as pendants. The invention of the mainspring in the 15th century paved the way for the development of portable timekeeping devices. This transition from public clocks to personal wa'),
(31, 'Rolex / Diamond', '600', 'Rolex', '[\"mp5.jpg\",\"mp6.jpg\",\"mp9.jpg\",\"mp10.jpg\"]', 'Any day can leave a lasting mark on our lives and set the stage for new aspirations. Since its creation in 1945, the Datejust has continued to reinvent itself while symbolizing Rolex’s definition of classic elegance. A milestone in watchmaking history, it'),
(32, 'Apple / Touch', '430', 'Apple', '[\"pic2.jpg\",\"pic3.jpg\",\"pic4.jpg\",\"sl1.png\"]', 'Apple Watch can do what your other devices can’t because it’s on your wrist. When you wear it, you get a fitness partner that measures all the ways you move, meaningful health insights, innovative safety features, and a connection to the people you care a'),
(37, 'Fossil Nate / Gold Stainless S', '500', 'Fossil', '[\"mp9.jpg\",\"mp10.jpg\",\"sl2.png\",\"sl3.png\"]', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ipsam laborum fugit dicta. Animi vitae dolor, quis assumenda ex officiis ratione suscipit rerum earum laborum cum. Alias in nulla ipsam repellat perferendis quos!'),
(38, 'Geneva / Golden Steel', '400', 'Geneva', '[\"mp9.jpg\",\"mp10.jpg\",\"sl2.png\",\"sl3.png\"]', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ipsam laborum fugit dicta. Animi vitae dolor, quis assumenda ex officiis ratione suscipit rerum earum laborum cum. Alias in nulla ipsam repellat perferendis quos!');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'User'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`) VALUES
(3, 'gauravkarki0927@gmail.com', '$2y$10$6nQm707h4YO3uxa7AsEB6.hfdmjSaz4gpKYQxm3gRHF2F/gqF0SDK', 'Admin'),
(4, 'cemonjungkarki121@gmail.com', '$2y$10$3m2RQZpvb2Iki2gQCT7jvOIfFrvquQuRuVZlTEHnUmDwrl.P0nUCe', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mycart`
--
ALTER TABLE `mycart`
  ADD PRIMARY KEY (`cartid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mycart`
--
ALTER TABLE `mycart`
  MODIFY `cartid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
