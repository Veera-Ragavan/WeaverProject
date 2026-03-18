-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2024 at 04:42 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `weaveradmin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `log_wev`
--

CREATE TABLE `log_wev` (
  `id` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `salary_details`
--

CREATE TABLE `salary_details` (
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `wages` varchar(255) NOT NULL,
  `datacreated` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `salary_details`
--

INSERT INTO `salary_details` (`name`, `phone`, `wages`, `datacreated`) VALUES
('uthay', '3609387', '10000', '2024-01-21 20:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_name`, `email`, `password`) VALUES
(1, 'tcs', 'tcss@gmail.com', '$2y$10$zpH5ypDanHrPU2b6fnjvA.RXgQsbjOVN15rIwY1nwMwKjVi6mnb0e'),
(2, 'mega', 'ssmega@gmailcom', '$2y$10$fNwe5x3e4traIp5wMI3axuZT7lhTayUIoQXcSe9m5wAsuzrvOoxgi');

-- --------------------------------------------------------

--
-- Table structure for table `user_reg`
--

CREATE TABLE `user_reg` (
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_reg`
--

INSERT INTO `user_reg` (`fname`, `lname`, `gender`, `age`, `number`, `address`, `email`, `password`, `confirm password`) VALUES
('esfgdd', 'fgfg', 'Male', '12', '43544663', 'fdgfdfdg', 'sss@gmail.com', '$2y$10$DHKJPgGWfXCxqOhF9G5wE.BXmTNTg0CEWSTmaMFAy8khRgZdf5Bhu', ''),
('hfhjf', 'hjfjh', 'female', '64', '6674563317', 'vmmv', 'ssveeraragavan@gmail.com', '$2y$10$czpfHkAqhL176aAkM5aVb.KrkcIB2J7bYe8rnT2MsRgojRt.9m6By', '');

-- --------------------------------------------------------

--
-- Table structure for table `wev_reg`
--

CREATE TABLE `wev_reg` (
  `id` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `upswd1` varchar(255) NOT NULL,
  `image` varchar(200) NOT NULL,
  `wages` int(255) NOT NULL,
  `savings` int(255) NOT NULL,
  `loaninformation` int(255) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `wev_reg`
--

INSERT INTO `wev_reg` (`id`, `fname`, `lname`, `gender`, `age`, `number`, `address`, `email`, `upswd1`, `image`, `wages`, `savings`, `loaninformation`, `status`) VALUES
(4, 'Vasanthi', 'JS', 'Female', '47', '7092046040', 'vandiur', 'js@gmail.com', 'js123456', '1704624655980.jpg', 10000, 500, 1000, ''),
(5, 'veeraragavan', 'ss', 'Male', '22', '0868295932', '18/92, Cmr Road, Chinnakanmai, Madurai-9', 'ssveeraragavan@gmail.com', 'veera12345', 'img/1704624355748.jpg', 30000, 500, 100, ''),
(6, 'Veera', 'Ragavan', 'Male', '22', '8682959325', '18/92, CMR Road,Madurai-09.', 'ssveera@gmail.com', 'veera123', 'img/1635244645873.jpg', 25000, 300, 0, ''),
(9, 'Saravanan ', 'J K', 'Male', '45', '0868295932', 'vandiur', 'jk@gmail.com', 'jk123456', '', 10000, 500, 100, ''),
(10, 'Megam', 'S', 'Female', '20', '0868295932', 'Madurai', 'jk@gmail.com', '12345678', '1704624655980.jpg', 0, 0, 0, ''),
(11, 'Rosi', 'kp', 'Female', '21', '0868295932', 'Chennai', 'kp@gmail.com', 'kp123456', '1704624355748.jpg', 0, 0, 0, ''),
(12, 'prema', 'R H', 'Female', '51', '0868295932', '18/92, CMR Road,', 'prema@gmail.com', 'rh123456', '', 0, 0, 0, ''),
(13, 'Usha', 'S S', 'Female', '47', '4434668798', '18/92, CMR Road, Chinnakanmai, Madurai-9', 'ssveeraragavan@gmail.com', '12345678', '', 10000, 200, 0, ''),
(14, 'vishnu', 'kumar', 'Male', '22', '0868295932', '18/92, Cmr Road, Chinnakanmai, Madurai-9', 'vishnu@gmail.com', 'kumar123', 'ragav.jpg', 0, 0, 0, ''),
(15, 'Jeyanthi', 'G D', 'Female', '51', '8925099325', '44,Deivakkanni street, Munichalai,Madurai', 'gd@gmail.com', 'gd123456', 'home.jpg', 0, 0, 0, ''),
(16, 'Kishore', 'J K', 'Male', '24', '8925099325', 'Vandiur', 'jkk@gmail.com', 'jkk12345', '1704624355748.jpg', 0, 0, 0, ''),
(18, 'cjkvfjkv', 'bcv', 'Male', '34', '892509932', 'vbfvbfjvb', 'bb@gmail.com', 'qazwsxedc', '', 0, 0, 0, ''),
(19, 'maha', 'R', 'Female', '28', '886574667', 'madurai', 'maha@gmail.com', 'maha12345', '', 0, 0, 0, ''),
(21, 'jhcgvfhv', 'cvhv', 'Female', '35', '7655757565', 'cbvvjdbj', 'ddd@gmail.com', 'ddd12345', '', 0, 0, 0, ''),
(22, 'jhcgvfhv', 'cvhv', 'Female', '35', '7655757565', 'cbvvjdbj', 'ddd@gmail', 'ddd12345', '', 0, 0, 0, ''),
(23, 'jjvhfjkg', 'cvbn', 'Female', '45', '6374677975', 'nvbbv', 'qq@gmail.com', 'asdfghjkl', '', 0, 0, 0, ''),
(24, 'megam', 'S', 'Female', '35', '08682959325', 'HousingBoard', 'ss@gmail.com', 'ss123456', '', 0, 0, 0, ''),
(26, 'Kothai', 'RM', 'Female', '22', '9942319105', 'xxx,yyy.', 'kothai@gmail.com', 'kothai11', '1704624885620.jpg', 30000, 500, 500, ''),
(27, 'Veeraragavan', 'ss', 'Female', '56', '08682959325', '44,Deivakkanni street, Anupanadi, Madurai', 'muralitharan232001@gmail.com', 'qwertyuiop', '', 0, 0, 0, ''),
(28, 'malar', 'm', 'Female', '12', '8925099325', 'madurai', 'malar@gmail.com', '12345678', 'login.jpg', 0, 0, 0, ''),
(29, 'Maha', 'S', 'Female', '25', '8925099325', '18/92,CMR Road,Chinnakanmai,Madurai-9.', 'maha@gmail.com', 'maha123456', '', 0, 0, 0, ''),
(30, 'Megna', 'M', 'Female', '23', '6754328912', 'thanjavur', 'megna@gmail.com', 'meg12345', '', 0, 0, 0, ''),
(31, 'saran', 'M', 'Male', '25', '6754328912', 'thanjavur', 'saran@gmail.com', 'saran12345', '', 0, 0, 0, ''),
(32, 'Uthaya', 'R H', 'Male', '30', '6884789857', 'Balarangaburam', 'uthaya@gmail.com', 'uthay12345', '', 0, 0, 0, ''),
(33, 'Prem', 'Kumar', 'Male', '32', '7534657412', 'Munichalai', 'prem@gmail.com', 'prem12345', '', 10000, 0, 0, 'Approved'),
(35, 'AJITH', 'KUMAR', 'Male', '53', '8682959326', 'chennai', 'ak@gmail.com', 'ak123456', 'ajith.jpg', 0, 0, 0, 'Approved'),
(37, 'Prema', 'R H', 'Male', '30', '8925099325', '18/92, CMR Road, Chinnakanmai, Madurai-9', 'prema@gmail.com', 'prema12345', 'login.jpg', 0, 0, 0, 'Approved'),
(38, 'Kamall', 'R K', 'Male', '35', '8925099325', 'Chennai', 'kamal@gmail.com', 'kamal12345', '', 0, 0, 0, 'Approved'),
(39, 'vijaya', 'ragavan', 'Male', '22', '6364357546', '16A,anna nagar,madurai-09.', 'ragavan@gmail.com', 'vijay123', 'reference-image-2.jpg', 0, 0, 0, 'Approved'),
(40, 'Hemalatha', 'G K', 'Female', '23', '8637614415', 'D3,D3 Road Balarengapuram ', 'hemalatha6348@gmail.com', 'Hemauthay', 'reference-image-1.jpg', 0, 0, 0, 'Approved'),
(41, 'santhi', 'R K', 'Female', '45', '8925099325', 'Madurai', 'rk@gmail.com', 'rk123456', '', 0, 0, 0, 'Approved'),
(43, 'abcd', 'ef', 'Male', '28', '1243568792', 'vhvbnfm', 'abcd@gmail.com', 'abcd', '', 0, 0, 0, 'Approved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wev_reg`
--
ALTER TABLE `wev_reg`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wev_reg`
--
ALTER TABLE `wev_reg`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
