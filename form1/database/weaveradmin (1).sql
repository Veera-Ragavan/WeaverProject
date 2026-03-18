-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2024 at 09:54 AM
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
-- Table structure for table `approved_loans`
--

CREATE TABLE `approved_loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `loan_amount` decimal(10,2) DEFAULT NULL,
  `total_amount` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `response_timestamp` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `approved_loans`
--

INSERT INTO `approved_loans` (`id`, `user_id`, `employee_name`, `loan_amount`, `total_amount`, `reason`, `response_timestamp`) VALUES
(24, 46, 'Rooba', '1000.00', 800, 'for my son education purpose', '2024-03-11'),
(26, 50, 'Usha', '5000.00', 4300, '5000 money need for my children education purpose', '2024-03-12');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `buyer_id` int(255) NOT NULL,
  `pid` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `image` longtext NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `buyer_id`, `pid`, `name`, `price`, `image`, `quantity`) VALUES
(235, 6, '46', 'Mangalagiri cotton', '3000.00', 'cb-0.jpg', 1),
(236, 6, '48', 'white dhoti', '1500.00', 'wg-1.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `committee`
--

CREATE TABLE `committee` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `committee`
--

INSERT INTO `committee` (`id`, `name`, `email`, `password`) VALUES
(3, 'mekala', 'ssmekaladevi@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef'),
(4, 'usha', 'usha@gmail.com', '15d61f73e3ed4eae2f90f50aa3d7bd03c3a11bc8'),
(5, 'arun', 'arun@gmail.com', '9265c009aab3b8bbc91c4decd2db1a660c64ec70');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `quality` varchar(255) DEFAULT NULL,
  `poor_comments` text DEFAULT NULL,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `employee_name`, `quality`, `poor_comments`, `feedback`) VALUES
(1, 'Hema', 'poor', 'Thread is  very poor i have ever seen this worst quality', 'Need imporvment'),
(2, 'Hema', 'poor', 'mndjbvj', 'imporvment'),
(3, 'Nanthu', 'average', '', 'Good'),
(4, 'usha', 'poor', 'your thread 25%% low quality in this month and more wastage', 'need a improvement in a thread quality'),
(5, 'Santhi', 'poor', 'quality was bad', 'need to be improve'),
(6, 'madhan', 'good', '', 'xhsxhhsaxhjs'),
(7, 'prema', 'good', '', 'thread quality is good'),
(8, 'veera', 'good', '', 'your thread is very smoothly and good.'),
(9, 'veera', 'good', '', 'your thread is very smoothly and good.'),
(10, 'ajith', 'good', '', 'good'),
(11, 'ajith', 'excellent', '', 'good your thread'),
(12, 'santhi', 'excellent', '', 'very nice'),
(13, 'santhi', 'excellent', '', 'very much nice thread quality'),
(14, 'santhi', 'good', '', 'all good '),
(15, 'santhi', 'good', '', 'good'),
(16, 'santhi', 'good', '', 'good'),
(17, 'santhi', 'good', '', 'good'),
(18, 'santhi', 'good', '', 'good'),
(19, 'santhi', 'good', '', 'management is good');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `loan_request`
--

CREATE TABLE `loan_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `loan_amount` decimal(10,2) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `response_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_response` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `loan_request`
--

INSERT INTO `loan_request` (`id`, `user_id`, `employee_name`, `loan_amount`, `reason`, `status`, `response_timestamp`, `admin_response`) VALUES
(8, 35, 'AJITH', '5000.00', 'For my children education purpose', 'pending', '2024-01-28 04:32:10', 'reject'),
(9, 35, 'AJITH', '5000.00', 'For my children education purpose', 'pending', '2024-01-28 04:34:14', 'reject'),
(10, 35, 'AJITH', '5000.00', 'For my children education purpose', 'pending', '2024-01-28 04:36:37', 'reject'),
(11, 35, 'AJITH', '5000.00', 'For my children education purpose', 'pending', '2024-01-28 04:37:21', 'reject'),
(12, 35, 'AJITH', '5000.00', 'For my children education purpose', 'pending', '2024-01-28 04:37:44', 'reject'),
(13, 44, 'Nathu', '10000.00', 'For my wife pregnent purpose ', 'pending', '2024-01-28 04:53:45', 'approve'),
(14, 46, 'Rooba', '5500.00', 'For my hospital purpose', 'pending', '2024-01-28 04:58:24', 'approve'),
(15, 43, 'abcd', '2000.00', 'for my personal issue', 'pending', '2024-01-28 04:59:40', 'reject'),
(16, 37, 'Prema', '6000.00', 'For my children education purpose', 'pending', '2024-01-28 13:40:48', 'approve'),
(17, 50, 'Usha', '10000.00', 'For my son college fees ', 'pending', '2024-01-29 04:31:46', 'approve'),
(18, 50, 'Usha', '10000.00', 'For my son college fees ', 'pending', '2024-01-29 04:32:48', 'approve'),
(19, 50, 'Usha', '10000.00', 'For my son college fees', 'pending', '2024-01-29 04:34:00', 'approve'),
(20, 50, 'Usha', '10000.00', 'For my son college fees', 'pending', '2024-01-29 04:34:29', 'approve'),
(21, 46, 'Rooba', '4000.00', 'For my hospital purpose', 'pending', '2024-01-29 11:46:49', 'approve'),
(22, 41, 'santhi', '3000.00', 'for my health issues', 'pending', '2024-01-29 13:12:21', 'approve'),
(23, 41, 'santhi', '5000.00', 'For my children education purpose', 'pending', '2024-01-30 09:50:23', 'approve'),
(24, 60, 'Nandhini', '6000.00', 'For my pregnancy expenses ', 'pending', '2024-02-03 06:08:47', 'approve'),
(25, 41, 'santhi', '84000.00', 'college fees', 'pending', '2024-02-13 06:42:35', 'approve'),
(26, 41, 'santhi', '1500.00', 'for my health issue', 'pending', '2024-03-10 06:09:24', 'approve'),
(27, 41, 'santhi', '1500.00', 'for my health issue', 'pending', '2024-03-10 06:09:35', 'approve'),
(28, 41, 'santhi', '4000.00', 'for my son educcation purpose', 'pending', '2024-03-11 10:41:12', 'approve'),
(29, 46, 'Rooba', '2000.00', 'need for my son education purpose', 'pending', '2024-03-11 16:12:35', 'approve'),
(30, 50, 'Usha', '5000.00', 'for my health issue', 'pending', '2024-03-11 16:53:42', 'approve'),
(31, 50, 'Usha', '5000.00', 'for my son education purpose', 'pending', '2024-03-11 16:58:24', NULL),
(32, 50, 'Usha', '5000.00', 'for my son education purpose', 'pending', '2024-03-11 16:59:36', 'approve'),
(33, 50, 'Usha', '4000.00', 'for my health issue', 'pending', '2024-03-11 17:01:30', 'approve'),
(34, 46, 'Rooba', '1000.00', 'for my son education purpose', 'pending', '2024-03-11 17:08:55', 'approve'),
(35, 50, 'Usha', '5000.00', 'need for my children education purpose', 'pending', '2024-03-12 05:28:18', 'approve'),
(36, 50, 'Usha', '5000.00', '5000 money need for my children education purpose', 'pending', '2024-03-12 05:44:03', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `order_id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `number` int(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `method` varchar(255) NOT NULL,
  `flat` varchar(255) NOT NULL,
  `street` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `pin_code` int(255) NOT NULL,
  `total_products` varchar(255) NOT NULL,
  `total_price` int(255) NOT NULL,
  `orderdate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `order_id`, `name`, `number`, `email`, `method`, `flat`, `street`, `city`, `state`, `country`, `pin_code`, `total_products`, `total_price`, `orderdate`) VALUES
(88, 5, 'Veera', 2147483647, 'ssveera@gmail.com', 'credit_card', '18/92,cmr road', 'chinnakanmai', 'madurai', 'tamilnadu', 'India', 625009, 'cotton.jpg (2) banarash-2.jpg (1) ', 14000, '2024-03-10 13:35:36'),
(89, 16, 'Dhanam', 2147483647, 'dhanam@gmail.com', 'cash_on_delivery', 'sovurastraburam2', 'vandiur', 'madurai', 'Tamilnadu', 'India', 625009, 'cotton.jpg (1) dhoti.jpg (1) cb-0.jpg (3) ', 12000, '2024-03-10 14:15:50'),
(90, 18, 'malar', 2147483647, 'kmalar@gmail.com', 'credit_card', 'sovurastraburam2', 'vandiur', 'madurai', 'Tamilnadu', 'India', 625009, 'silk.jpg.jpg (1) wg-1.jpg (1) ', 6500, '2024-03-10 14:31:41');

-- --------------------------------------------------------

--
-- Table structure for table `order_seller`
--

CREATE TABLE `order_seller` (
  `order_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `OrderDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_seller`
--

INSERT INTO `order_seller` (`order_id`, `seller_id`, `image`, `quantity`, `total_price`, `payment_status`, `OrderDate`) VALUES
(5, 1, 'cotton.jpg', 2, '4000', 'paid', '2024-03-10 13:35:36'),
(5, 4, 'banarash-2.jpg', 1, '10000', 'paid', '2024-03-10 13:35:36'),
(16, 1, 'cotton.jpg', 1, '2000', 'pending', '2024-03-10 14:15:50'),
(16, 1, 'dhoti.jpg', 1, '1000', 'pending', '2024-03-10 14:15:50'),
(16, 4, 'cb-0.jpg', 3, '9000', 'pending', '2024-03-10 14:15:50'),
(18, 1, 'silk.jpg.jpg', 1, '5000', 'paid', '2024-03-10 14:31:41'),
(18, 4, 'wg-1.jpg', 1, '1500', 'paid', '2024-03-10 14:31:41');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_type` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image_01` varchar(255) NOT NULL,
  `image_02` varchar(255) NOT NULL,
  `image_03` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `price`, `product_type`, `category`, `description`, `image_01`, `image_02`, `image_03`) VALUES
(43, 1, 'Cardamom Green ', '2000.00', 'clothing', 'cotton_saree', 'This saree features a traditional Sambalpuri design with intricate threadwork that is unique to this region. The contrasting pallu and border are adorned with geometric patterns and motifs that add to its beauty. The vibrant colours used in the saree are created using natural dyes, which ensure long-lasting colour retention.', 'cotton.jpg', 'cotton1.jpg', 'cotton3.jpg'),
(44, 1, 'Kanjipuram Silk Saree', '5000.00', 'clothing', 'silk_saree', 'This saree features a traditional Sambalpuri design with intricate threadwork that is unique to this region. The contrasting pallu and border are adorned with geometric patterns and motifs that add to its beauty. The vibrant colours used in the saree are created using natural dyes, which ensure long-lasting colour retention.', 'silk.jpg.jpg', 'silk1.jpg.jpg', 'silk2.jpg.jpg'),
(45, 1, 'Gosa is a handloomed cotton dhoti', '1000.00', 'clothing', 'dhoti', 'Gosa is a handloomed cotton dhoti. We love the color intensity of Turquoise on this beautiful textile', 'dhoti.jpg', 'dhoti1.jpg', 'dhoti.jpg'),
(46, 4, 'Mangalagiri cotton', '3000.00', 'clothing', 'cotton_saree', 'This saree features a traditional Sambalpuri design with intricate threadwork that is unique to this region. The contrasting pallu and border are adorned with geometric patterns and motifs that add to its beauty. The vibrant colours used in the saree are created using natural dyes, which ensure long-lasting colour retention.', 'cb-0.jpg', 'cb-1.jpg', 'cb-3.jpg'),
(47, 4, 'Banarasi silk', '10000.00', 'clothing', 'silk_saree', 'This saree features a traditional Sambalpuri design with intricate threadwork that is unique to this region. The contrasting pallu and border are adorned with geometric patterns and motifs that add to its beauty. The vibrant colours used in the saree are created using natural dyes, which ensure long-lasting colour retention.', 'banarash-2.jpg', 'banarash-1.jpg', 'banarash-0.jpg'),
(48, 4, 'white dhoti', '1500.00', 'clothing', 'dhoti', 'white handloomed cotton dhoti. We love the color intensity of Turquoise on this beautiful textile', 'wg-1.jpg', 'wg-2.jpg', 'wg-3.jpg'),
(49, 15, 'Banarasi Saree', '3500.00', 'clothing', 'silk_saree', 'Details :This Saree Features A Traditional Sambalpuri Design With Intricate Threadwork That Is Unique To This Region. The Contrasting Pallu And Border Are Adorned With Geometric Patterns And Motifs That Add To Its Beauty. The Vibrant Colours Used In The Saree Are Created Using Natural Dyes, Which Ensure Long-Lasting Colour Retention.', 'rose-1.jpg', 'rose-2.jpg', 'rose-3.jpg'),
(50, 15, 'Linen Towel', '250.00', 'clothing', 'towel', 'Cotton colors Cotton 200 GSM Bath Towel\r\nSize is 30*60 inches, good size for everyone. 100% Pure Cotton and Color Guarantee. We Assure you, You will be happy to buy again.\r\n', 'clr_tw1.jpg', 'clr_tw2.jpg', 'clr_tw3.jpg'),
(51, 15, 'Patola Saree', '5000.00', 'clothing', 'silk_saree', 'Patola sarees originate from Patan in Gujarat and are known for their double ikat weaving technique, where both the warp and weft threads are dyed before weaving to create intricate geometric patterns and motifs. These sarees are made of luxurious silk fabric and are prized for their rich colors, precision in weaving, and timeless appeal.', 'brown-0.jpg', 'brown-2.jpg', 'browse-1.jpg'),
(52, 19, 'Mysore Silk Saree', '7000.00', 'clothing', 'silk_saree', 'Mysore silk sarees are woven in Karnataka using pure silk yarns and are known for their soft texture and elegant drape. These sarees typically feature traditional motifs like paisleys, floral patterns, and temple designs woven with gold zari borders. Mysore silk sarees are revered for their simplicity, yet they exude timeless grace and sophistication.', 'merun-1.jpg', 'merun-2.jpg', 'merun-3.jpg'),
(53, 19, 'Hemp Towel', '300.00', 'clothing', 'towel', 'Hemp towels are made from fibers derived from the hemp plant, known for their strength, absorbency, and antimicrobial properties. These towels are eco-friendly and biodegradable, making them a sustainable choice. Handloom weavers produce hemp towels using traditional techniques, resulting in high-quality and durable products.', 'btw1.jpg', 'btw2.jpg', 'btw3.jpg'),
(54, 19, 'Jacquard Machine', '1000.00', 'machinery', '', 'The Jacquard machine is a marvel of weaving technology, revolutionizing the handloom industry by allowing weavers to produce intricate designs and patterns with remarkable precision and efficiency. This innovative attachment attaches to traditional handlooms, enhancing their capabilities and expanding the creative possibilities for weavers.\r\n\r\nKey features of the Jacquard machine include:\r\n\r\nVersatile Design Capability: The Jacquard machine enables weavers to create a wide range of intricate designs', 'jacquard1.jpg', 'jacquard2.jpg', 'jacquard3.jpg'),
(56, 9, 'Bamboo Towel', '250.00', 'clothing', 'towel', 'Bamboo towels are made from bamboo fibers, which are known for their softness, antibacterial properties, and sustainability. These towels are gentle on the skin and highly absorbent, making them ideal for daily use. Bamboo towels are often produced using handloom techniques to maintain their quality and eco-friendly attributes.', 'wtw1.jpg', 'wtw2.jpg', 'wtw3.jpg'),
(57, 9, 'Khadi Towel', '300.00', 'clothing', 'towel', 'Khadi towels are made from hand-spun and hand-woven cotton fabric known as khadi. These towels are known for their excellent absorbency and softness. They are often lightweight, eco-friendly, and durable, making them popular among environmentally conscious consumers.', 'tw1.jpg', 'tw2.jpg', '1707363283110.jpeg'),
(58, 9, 'Chettinad Cotton Saree', '2500.00', 'clothing', 'cotton_saree', 'Hailing from the Chettinad region of Tamil Nadu, Chettinad cotton sarees are characterized by their crisp cotton fabric and bold, contrasting borders. These sarees often feature intricate patterns like checks, stripes, and temple motifs, woven with precision by skilled weavers. Chettinad cotton sarees are renowned for their durability, making them suitable for everyday wear.', 'cot3.jpg', 'cot2.jpg', 'cot1.jpg'),
(59, 7, 'Designing carboard', '100.00', 'machinery', '', 'Each piece in our collection is intricately designed using specially crafted designing cardboard, allowing for the creation of intricate patterns, motifs, and designs with unmatched precision and detail. From traditional motifs to contemporary patterns, our fabrics are a testament to the creativity and artistry of our weavers.', '1710139277841.jpg', '1710139277794.jpg', '1710139277748.jpg'),
(60, 7, 'Machinery Product', '400.00', 'machinery', '', 'Embrace the artistry of weaving with our exquisite collection, where every thread tells a story of craftsmanship, dedication, and creativity. Shop now and experience the magic of weaving brought to life through designing cardboard innovation.&#34;\r\n\r\n\r\n\r\n\r\n', '1707363283261.jpg', '1710139277516.jpg', '1710139277422.jpg'),
(61, 7, 'Handloom machinery product', '100.00', 'machinery', '', 'Each piece in our collection is intricately designed using specially crafted designing cardboard, allowing for the creation of intricate patterns, motifs, and designs with unmatched precision and detail. From traditional motifs to contemporary patterns, our fabrics are a testament to the creativity and artistry of our weavers.', '1710139277562.jpg', '1710139277609.jpg', '1710139277656.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `queries`
--

CREATE TABLE `queries` (
  `id` int(255) NOT NULL,
  `weaver_name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `queries` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `queries`
--

INSERT INTO `queries` (`id`, `weaver_name`, `company_name`, `queries`) VALUES
(31, 'usha', 'MR.Textiles', 'the variation in density of adjacent group of warp ends due to non-uniform dent spacing, wrong drawing-in, or count variations.'),
(32, 'santhi', 'Heritage Threads', 'how can we ensure timely and fair payment of wages for handloom weavers, considering the challenges they face in meeting production deadlines'),
(33, 'Prema', 'WeaverCraft Creations', 'What measures can be taken to address instances of withheld wages or unpaid bonuses by owners or middlemen in the handloom industry?'),
(34, 'Prem', 'Artisan Looms  Co.', 'How can the committee help alleviate the financial burden on handloom weavers, especially during periods of low demand or market downturns?'),
(35, 'Malar', 'Handloom Haven', 'What steps can be taken to protect handloom weavers from undue pressure or exploitation by owners or supervisors to meet unrealistic production targets?'),
(36, 'Nandhu', 'Ethical Weavers Collective', 'How can we encourage owners to recognize and appreciate the skill and effort of handloom weavers ,leading to better compensation and working conditions?'),
(37, 'santhi', 'MD textiles', 'need for salary');

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` int(11) NOT NULL,
  `buyer_id` int(255) NOT NULL,
  `seller_id` int(255) NOT NULL,
  `image` varchar(200) NOT NULL,
  `rating` int(11) NOT NULL,
  `feedback` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`id`, `buyer_id`, `seller_id`, `image`, `rating`, `feedback`, `created_at`) VALUES
(214, 5, 4, 'banarash-2.jpg', 4, 'good cloth quality ', '2024-03-10 13:46:59'),
(215, 16, 1, 'cotton.jpg', 3, 'good quality ', '2024-03-10 14:16:11'),
(216, 16, 1, 'dhoti.jpg', 4, 'i appreciate the traditional design and craftsmanship of the dhoti feel comfort.', '2024-03-10 14:23:24'),
(217, 16, 4, 'cb-0.jpg', 4, 'superb color i feel comfort ', '2024-03-10 14:25:19'),
(218, 5, 4, 'banarash-2.jpg', 3, 'this color is so beautiful the cloth quality is 100% original', '2024-03-10 14:27:38'),
(219, 18, 1, 'silk.jpg.jpg', 5, 'so beautiful so Elegant just looking like a wow', '2024-03-10 14:37:20'),
(220, 18, 4, 'wg-1.jpg', 4, 'Traditional look and wearing fit and comfort', '2024-03-10 14:38:11');

-- --------------------------------------------------------

--
-- Table structure for table `rejected_loans`
--

CREATE TABLE `rejected_loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `loan_amount` decimal(10,2) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `response_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rejected_loans`
--

INSERT INTO `rejected_loans` (`id`, `user_id`, `employee_name`, `loan_amount`, `reason`, `response_timestamp`) VALUES
(6, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:10'),
(7, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:12'),
(8, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:15'),
(9, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:17'),
(10, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:19'),
(11, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:25'),
(12, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:31'),
(13, 35, 'AJITH', '5000.00', 'For my children education purpose', '2024-01-28 04:50:35'),
(14, 43, 'abcd', '2000.00', 'for my personal issue', '2024-01-28 05:01:44');

-- --------------------------------------------------------

--
-- Table structure for table `salary_details`
--

CREATE TABLE `salary_details` (
  `user_id` int(200) NOT NULL,
  `name` varchar(255) NOT NULL,
  `month` varchar(255) NOT NULL,
  `wages` varchar(255) NOT NULL,
  `savings` varchar(255) NOT NULL,
  `loan_information` varchar(255) NOT NULL,
  `current_salary` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `salary_details`
--

INSERT INTO `salary_details` (`user_id`, `name`, `month`, `wages`, `savings`, `loan_information`, `current_salary`) VALUES
(33, 'Prem', 'January', '6000', '300', '0', 5700),
(35, 'AJITH', 'January', '6000', '200', '0', 5800),
(35, 'AJITH', 'January', '6000', '200', '0', 5800),
(35, 'AJITH', 'February', '7000', '200', '0', 6800),
(37, 'Prema', 'January', '8500', '500', '0', 8000),
(37, 'Prema', 'February', '6000', '500', '0', 5500),
(37, 'Prema', 'March', '7000', '500', '0', 6500),
(35, 'AJITH', 'March', '7000', '200', '0', 6800),
(38, 'Kamall', 'January', '6000', '400', '0', 5600),
(38, 'Kamall', 'February', '7000', '100', '0', 6900),
(38, 'Kamall', 'March', '7000', '100', '0', 6900),
(40, 'Hemalatha', 'January', '6000', '300', '0', 5700),
(40, 'Hemalatha', 'February', '7000', '300', '0', 6700),
(40, 'Hemalatha', 'March', '7000', '100', '0', 6900),
(41, 'santhi', 'January', '6000', '200', '0', 5800),
(41, 'santhi', 'February', '7000', '200', '0', 6800),
(41, 'santhi', 'March', '8000', '200', '0', 7800),
(40, 'Hemalatha', 'March', '8000', '100', '0', 7900),
(41, 'santhi', 'April', '9000', '200', '0', 8800),
(44, 'Nathu', 'January', '6000', '300', '0', 5700),
(44, 'Nathu', 'February', '7000', '300', '0', 6700),
(44, 'Nathu', 'March', '8000', '100', '0', 7900),
(44, 'Nathu', 'April', '8000', '100', '0', 7900),
(50, 'Usha', 'January', '6000', '500', '0', 5500),
(50, 'Usha', 'February', '7000', '500', '0', 6500),
(50, 'Usha', '', '8000', '500', '0', 7500),
(50, 'Usha', 'March', '8500', '500', '0', 8000),
(50, 'Usha', 'March', '12000', '500', '0', 11500),
(62, 'vasantha', 'January', '6000', '500', '0', 5500),
(62, 'vasantha', 'February', '7000', '500', '0', 6500),
(62, 'vasantha', 'March', '10000', '500', '0', 9500),
(41, 'santhi', 'March', '9000', '500', '500', 8000),
(41, 'santhi', 'May', '10000', '500', '500', 9000),
(41, 'santhi', 'June', '9500', '0', '400', 9100),
(41, 'santhi', 'June', '9500', '0', '400', 9100),
(46, 'Rooba', 'May', '9700', '200', '500', 9000),
(46, 'Rooba', 'February', '9500', '0', '500', 9000),
(50, 'Usha', 'May', '12000', '500', '100', 11400),
(50, 'Usha', 'March', '10000', '500', '1000', 8500),
(46, 'Rooba', 'June', '10000', '0', '500', 9500),
(46, 'Rooba', 'June', '10000', '', '500', 9500),
(50, 'Usha', 'May', '10000', '500', '1000', 8500),
(50, 'Usha', 'June', '10000', '500', '1000', 8500),
(50, 'Usha', 'July', '10000', '0', '6000', 4000),
(50, 'Usha', 'Augest', '10000', '0', '4000', 6000),
(46, 'Rooba', 'July', '10000', '500', '200', 9300),
(50, 'Usha', 'September', '10000', '500', '500', 9000),
(50, 'Usha', 'September', '10000', '500', '500', 9000),
(50, 'Usha', 'October', '10000', '400', '700', 8900);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `role`, `password`) VALUES
(1, 'Mekala', '8925099325', 'ssmekaladevi@gmail.com', 'seller', '$2y$10$EdHa/Z44fEkTjepqJI.vBOuT747g8tKVqWYmKYjDdecvbHokN0.l.'),
(2, 'Megala devi', '8925099325', 'ssmekaladevi@gmail.com', 'seller', '$2y$10$Qp7vsg.onMjdMofv6XySWu4expyqlu8Ze8.Fk6iqnEKiCdsbiaynu'),
(3, 'Megala devi', '8925099325', 'ssmekaladevi06@gmail.com', 'seller', '$2y$10$vsl59MwFK1WjPYOge.kqaer6zZZT5ZNagZoBtqiIPV5NabTtDyvsS'),
(4, 'Veeraragavan ss', '8682959325', 'ssveeraragavan@gmail.com', 'seller', '$2y$10$vCrAVGI1NclJtc7L8mSZO..StWnXpKfbMfyTq3KybP1B8T/CO2c6S'),
(5, 'vishnu', '8682959325', 'ssveera@gmail.com', 'buyer', '$2y$10$OGF5I1Z98fy40Sb9EL5eJ.7pFUBMCnTJG0./GMOvSDVuBWOR3Ui/W'),
(6, 'vishwa ', '8682959325', 'vishwa@gmail.com', 'buyer', '$2y$10$MIxPaRx6UnIttVIsd9//C.bpVAzBdLFKNFNySiOFl7DIY3zdPuLVW'),
(7, 'kothai', '8682959325', 'kothai@gmail.com', 'seller', '$2y$10$gBWKP6lOBXng14aMvaKZ4esdAu29Da87ZsJWcFQD3hXfVylP0su5W'),
(8, 'meena', '0892 509 9325', 'meena@gmail.com', 'buyer', '$2y$10$S6EiKx48jfCPylZfvdGUoODZTMd4zrDDysjjPJBB425i/RuWYAnme'),
(9, 'meena', '08682959325', 'meena01@gmail.com', 'seller', '$2y$10$wm4E8PEL2yB14PwkojmST.rMDzS8cXVzTwv3qHLEo670zZHbt3OL.'),
(15, 'Vimal', '8925099325', 'vimal@gmail.com', 'seller', '$2y$10$XHdQgP3WHqtK5DdWhcLG.ury7EXxfNg7koolW/eaLrPCGQqgk2oSK'),
(16, 'dhanam', '8925099325', 'dhanam01@gmail.com', 'buyer', '$2y$10$ZC3mA0y3urQGje/H2PJ5i.Bn.iOvva8WHv8LU1kQ9yiRpvRfPrUIu'),
(17, 'Ravi', '6474554576', 'ravi@gmail.com', '', '$2y$10$KFNHKoiHK356xKUxwfo9Su0c95RMcTXZI2eTwvzaNh6tK8X9lbXUq'),
(18, 'Malar', '9042223827', 'malar@gmail.com', 'buyer', '$2y$10$6ecF8k1ydFm0AVIIZfvfJea9fRSXqRGcUJr/rmwHyQmwKZ307Nwwi'),
(19, 'Malar', '9042223827', 'malar01@gmail.com', 'seller', '$2y$10$CgLdgS1VbsFGN6Mnc1bia.8cv0L2A9g3b47IIuSgCVcbwhHDKpspi'),
(36, 'nanthu', '6320131244', 'gdnanthu@gmail.com', 'seller', '$2y$10$aA3A46/ipjUED4TM6aV0CeJYo5pSXhIQgSYy6uuEv1B/IAPY2pI9u'),
(37, 'nanthakumar', '6320132144', 'nanthagd@gmail.com', 'buyer', '$2y$10$sQvAs0ILH75lFU5CkpkrzefVzBBFkYJ4EDzHHC8Kk1JQpytlDO1PG'),
(38, 'uthay', '9055845451', 'uthay@gmail.com', 'seller', '$2y$10$KXLUecEDjVbBlVuAi5fye./aDRqsxVckKRfjb6JBFOdAS0Z6LNiwS'),
(39, 'sabari', '8778944554', 'dhoni@gmail.com', 'buyer', '$2y$10$bHh4IsDWMINaFXPwfas3Q.C6GmnlZ5dmgPdkBqTV5xpdrBOWqLdri');

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_notifications`
--

INSERT INTO `user_notifications` (`id`, `user_id`, `message`, `status`, `created_at`) VALUES
(35, 43, 'Your loan request has been reject by the admin.', 'unread', '2024-01-28 05:01:44'),
(65, 46, 'Your loan request has been submitted and is pending approval.', 'pending', '2024-03-11 17:08:55'),
(66, 46, 'Notification :  Your loan request has been approve by the admin.', 'unread', '2024-03-11 17:09:06');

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
(33, 'Prem', 'Kumar', 'Male', '32', '7534657412', 'Munichalai', 'prem@gmail.com', 'prem12345', '', 6000, 300, 0, 'Approved'),
(35, 'AJITH', 'KUMAR', 'Male', '53', '8682959326', 'chennai', 'ak@gmail.com', 'ak123456', 'ajith.jpg', 7000, 200, 0, 'Approved'),
(37, 'Prema', 'R H', 'Male', '30', '8925099325', '18/92, CMR Road, Chinnakanmai, Madurai-9', 'prema@gmail.com', 'prema12345', 'login.jpg', 7000, 500, 0, 'Approved'),
(38, 'Kamall', 'R K', 'Male', '35', '8925099325', 'Chennai', 'kamal@gmail.com', 'kamal12345', '', 7000, 100, 0, 'Approved'),
(40, 'Hemalatha', 'G K', 'Female', '23', '8637614415', 'D2,D2 Road Balarengapuram ', 'hemalatha6348@gmail.com', 'Hemauthay', 'reference-image-1.jpg', 8000, 100, 0, 'Approved'),
(41, 'santhi', 'R K', 'Female', '44', '8925099324', 'Madurai', 'rk@gmail.com', 'rk123456', 'signup1.jpg', 9500, 0, 400, 'Approved'),
(43, 'abcd', 'ef', 'Male', '28', '1243568792', 'vhvbnfm', 'abcd@gmail.com', 'abcd', '', 10000, 1, 0, 'Approved'),
(44, 'Nandhu', 'G D', 'Male', '30', '8682959326', 'Munichalai', 'nandhu@gmail.com', 'nanthu12345', '', 8000, 100, 0, 'Approved'),
(46, 'Rooba', 'R', 'Female', '23', '8682959326', 'Chinnakanmai', 'rooba@gmail.com', '123', 'reference-image-1.jpg', 10000, 500, 200, 'Approved'),
(50, 'Usha', 'S S', 'Female', '40', '08682959325', '18/92, CMR Road, Chinnakanmai, Madurai-9', 'ssveeraragavan@gmail.com', 'ushaa1234', '', 10000, 400, 700, 'Approved'),
(51, 'rajini', 's', 'Male', '34', '08682959325', '18/92, CMR Road, Chinnakanmai, Madurai-9', 'ssveeraragavan@gmail.com', 'rajini123', '', 0, 0, 0, 'Pending'),
(59, 'malar', 'M', 'Female', '25', '5467238954', '18/92, Cmr Road, Chinnakanmai, Madurai-9', 'malar@gmail.com', 'malar123', 'ad_log.jpg', 7000, 500, 0, 'Approved'),
(60, 'Nandhini', 'SS', 'Female', '22', '5436565461', '18/92, Cmr Road, Chinnakanmai, Madurai-9', 'nandhini@gmail.com', 'nandhu123', 'ad_log.jpg', 20000, 500, 300, 'Approved'),
(62, 'vasantha', 'priya', 'Female', '26', '8689395250', '12b,bakiyam street', 'vasanth@gmail.com', 'vasanth1', 'admin.jpg', 10000, 500, 0, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `buyer_id`, `pid`, `name`, `price`, `image`, `quantity`) VALUES
(14, 5, 48, 'white dhoti', '1500.00', 'wg-1.jpg', 1),
(15, 5, 46, 'Mangalagiri cotton', '3000.00', 'cb-0.jpg', 1),
(16, 6, 47, 'Banarasi silk', '10000.00', 'banarash-2.jpg', 1),
(17, 6, 45, 'Gosa is a handloomed cotton dhoti', '1000.00', 'dhoti.jpg', 1),
(18, 16, 47, 'Banarasi silk', '10000.00', 'banarash-2.jpg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approved_loans`
--
ALTER TABLE `approved_loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committee`
--
ALTER TABLE `committee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `loan_request`
--
ALTER TABLE `loan_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `queries`
--
ALTER TABLE `queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rejected_loans`
--
ALTER TABLE `rejected_loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wev_reg`
--
ALTER TABLE `wev_reg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approved_loans`
--
ALTER TABLE `approved_loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=237;

--
-- AUTO_INCREMENT for table `committee`
--
ALTER TABLE `committee`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_request`
--
ALTER TABLE `loan_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `queries`
--
ALTER TABLE `queries`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=221;

--
-- AUTO_INCREMENT for table `rejected_loans`
--
ALTER TABLE `rejected_loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `wev_reg`
--
ALTER TABLE `wev_reg`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `history_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `loan_request`
--
ALTER TABLE `loan_request`
  ADD CONSTRAINT `loan_request_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `wev_reg` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
