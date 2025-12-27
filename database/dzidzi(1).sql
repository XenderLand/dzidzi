-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2023 at 11:20 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dzidzi`
--

-- --------------------------------------------------------

--
-- Table structure for table `billing_info`
--

CREATE TABLE `billing_info` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` int(10) NOT NULL,
  `location` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `message` varchar(51) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `billing_info`
--

INSERT INTO `billing_info` (`id`, `name`, `email`, `number`, `location`, `address`, `message`) VALUES
(1, '', '', 0, '', '', ''),
(2, '', '', 0, '', '', ''),
(3, '', '', 0, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `creditcard`
--

CREATE TABLE `creditcard` (
  `id` int(100) NOT NULL,
  `region` varchar(20) NOT NULL,
  `cardno` int(19) NOT NULL,
  `validtill` int(7) NOT NULL,
  `cvv` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `creditcard`
--

INSERT INTO `creditcard` (`id`, `region`, `cardno`, `validtill`, `cvv`) VALUES
(1, 'Takoradi', 2342, 5, 635);

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `id` int(11) NOT NULL,
  `Food` varchar(50) NOT NULL,
  `Price` varchar(10) NOT NULL,
  `Photo` varchar(100) NOT NULL,
  `Location` varchar(50) NOT NULL,
  `City` varchar(50) NOT NULL,
  `Region` varchar(20) NOT NULL,
  `Delivery` varchar(10) NOT NULL,
  `Payment` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`id`, `Food`, `Price`, `Photo`, `Location`, `City`, `Region`, `Delivery`, `Payment`) VALUES
(3, 'Banku', 'Gh$ 25', 'pexels-rajesh-tp-1624487.jpg', 'Effia', 'Takoradi', 'Accra', 'Gh$5', 'Mobile Money');

-- --------------------------------------------------------

--
-- Table structure for table `mobilemoney`
--

CREATE TABLE `mobilemoney` (
  `id` int(100) NOT NULL,
  `network` varchar(50) NOT NULL,
  `phoneno` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mobilemoney`
--

INSERT INTO `mobilemoney` (`id`, `network`, `phoneno`) VALUES
(1, 'vodafone', 201547846);

-- --------------------------------------------------------

--
-- Table structure for table `order_info`
--

CREATE TABLE `order_info` (
  `id` int(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `number` int(10) NOT NULL,
  `payment` varchar(20) NOT NULL,
  `region` varchar(50) NOT NULL,
  `quantity` int(50) NOT NULL,
  `date` int(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `message` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_info`
--

INSERT INTO `order_info` (`id`, `name`, `number`, `payment`, `region`, `quantity`, `date`, `address`, `message`) VALUES
(2, '0246094635', 0, 'debit card', 'takoradi', 4, 2023, ' TTU new site ', 'qwertyuilkjhgfdb'),
(4, 'jamal', 246094635, 'airtel money', 'kumasi', 4, 2023, 'qwertyuio', 'qwertyui');

-- --------------------------------------------------------

--
-- Table structure for table `restaurantprofile`
--

CREATE TABLE `restaurantprofile` (
  `id` int(11) NOT NULL,
  `Restaurant` varchar(50) NOT NULL,
  `Branches` int(5) NOT NULL,
  `Profile` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `City` varchar(50) NOT NULL,
  `Region` varchar(50) NOT NULL,
  `Available` varchar(50) NOT NULL,
  `Hours` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `restaurantprofile`
--

INSERT INTO `restaurantprofile` (`id`, `Restaurant`, `Branches`, `Profile`, `Address`, `City`, `Region`, `Available`, `Hours`) VALUES
(1, 'God is love', 0, 'beans.jpg', 'dfwefrfedrf', 'ewetfgtdgsdg', 'Takoradi', 'edfewrfwerfwe', 'Mon-Sat'),
(2, 'Waakye Cafe', 0, 'BankuTilapia.png', 'New site', 'Takoradi', 'Takoradi', 'Fufu and banku', 'Everyday'),
(3, 'Acalema Joint', 0, 'jollof-rice.jpg', 'New site', 'obuasi', 'Kumasi', 'jollof', 'Weekends'),
(4, 'rudan', 2, 'fufu2.jpg', 'windy ridge', 'Takoradi', 'Takoradi', 'banku, fufu, waakyi', 'Mon-Sat');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` int(10) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `name`, `email`, `number`, `password`) VALUES
(1, 'jamal X', 'jamalraj0321@outlook.com', 246094635, 'qwerty123456'),
(2, 'kofi', 'kofi@gmail.com', 123456789, '12345'),
(3, 'ben', 'ben@yahoo.com', 245817952, 'qqq777'),
(4, 'efua', 'qwert@gmail.com', 524587921, '1010'),
(5, 'fifi', 'fifi11@mail.com', 241574601, '5555'),
(6, 'monica', 'nica00@gmail.com', 241578541, '1010'),
(7, 'ama', 'amayaa@yahoo/com', 504510204, '0147');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `billing_info`
--
ALTER TABLE `billing_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `creditcard`
--
ALTER TABLE `creditcard`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobilemoney`
--
ALTER TABLE `mobilemoney`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_info`
--
ALTER TABLE `order_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurantprofile`
--
ALTER TABLE `restaurantprofile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `billing_info`
--
ALTER TABLE `billing_info`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `creditcard`
--
ALTER TABLE `creditcard`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mobilemoney`
--
ALTER TABLE `mobilemoney`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_info`
--
ALTER TABLE `order_info`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `restaurantprofile`
--
ALTER TABLE `restaurantprofile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
