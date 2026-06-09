-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 13, 2026 at 12:27 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cmu_2025_IS440_pc`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

DROP TABLE IF EXISTS `tbl_brand`;
CREATE TABLE IF NOT EXISTS `tbl_brand` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `logo` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`id`, `name`, `logo`) VALUES
(1, 'Apple', ''),
(2, 'Dell', ''),
(3, 'Microsoft', ''),
(4, 'Asus', ''),
(5, 'Lenovo', ''),
(6, 'HP', ''),
(7, 'Acer', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

DROP TABLE IF EXISTS `tbl_product`;
CREATE TABLE IF NOT EXISTS `tbl_product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `price` int(11) NOT NULL,
  `cpu` varchar(50) NOT NULL,
  `ram` varchar(50) NOT NULL,
  `hdd` varchar(50) NOT NULL,
  `gpu` varchar(50) NOT NULL,
  `image` varchar(200) DEFAULT NULL,
  `brand` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`id`, `name`, `price`, `cpu`, `ram`, `hdd`, `gpu`, `image`, `brand`, `type`, `create_at`, `updated_at`, `user_id`) VALUES
(3, 'Lenovo Yoga BOOK 9i s', 14492, 'Intel® AI Boost Core™ Ultra 7-155Us', '16GB LPDDR5Xs', '1TB PCIes', ' Integrated Intel® Graphicss', '2026_01_09_13_40_54_58_ASUS-P1.jpg', 5, 1, '2026-01-09 12:40:54', '2026-01-09 13:40:54', NULL),
(6, 'HP OMEN MAX 16 GAMING', 3319, 'Intel® Core™ Ultra 9 275HX (24C/24T)', '16GB DDR5', '1TB M.2 PCIe 4.0', 'NVIDIA RTX™ 5090 24GB', '2025_12_26_13_12_41_42_OmenMAX-2.jpg', 6, 1, '2025-12-26 12:12:41', NULL, NULL),
(7, 'HP ENVY TE01-4147 MT', 749, 'Intel® Core™ i7-13700 Processors', '16GB DDR4 = 32GB = $130', '512GB PCIe + 1TB SATA 3.5', 'Intel® UHD Graphics 770', '2026_01_09_12_28_39_31_ET01-1.jpg', 6, 2, '2026-01-23 13:23:29', NULL, 1),
(10, 'Macbook Air 13 M2 Chip', 695, 'Apple M2 Chip (8C / 8GPU)', '16GB', '256GB', '(2560*1664) Liquid Retina 500 nits', '2026_02_06_13_07_23_87_MC7W4ZP.jpg', 1, 1, '2026-02-06 12:07:23', NULL, 1),
(11, 'Alienware Aurora 16 Gaming', 1269, 'Intel Core 7 240H (10C/16T)', '16GB', '512GB M.2 PCIe 4.0', 'NVIDIA GeForce RTX 5060 GDDR7', '2026_02_06_13_08_55_11_AL-Aurora16 (1).jpg', 4, 1, '2026-02-06 12:08:55', NULL, 2),
(12, 'ASUS Vivobook Go 14 E1404TA', 339, 'Intel® Core™ N150 Processor(4C/4T)', 'LPDDR5X 8GB', '256GB UFS', 'Intel® Graphics', '2026_02_06_13_28_29_40_E1504TA-B.jpg', 4, 1, '2026-02-06 12:28:29', NULL, 2),
(13, 'ASUS Vivobook X1504VA-BQ3622W', 579, 'Intel® Core™ 5 Processor 120U (10C/12T)', 'DDR4 16GB', '256GB PCIe', 'Intel® Graphics', '2026_02_06_13_29_56_44_X1504VA-BQ3622W.jpg', 4, 1, '2026-02-06 12:29:56', NULL, 2),
(14, 'ASUS Vivobook X1504VA-BQ4563W', 639, 'Intel® Core™ 5 Processor 120U (10C/12T)', 'DDR5 16GB ', '512GB PCIe', 'Intel® Graphics', '2026_02_06_13_31_18_46_BQ4563W.jpg', 4, 1, '2026-02-06 12:31:18', NULL, 2),
(15, 'VivoBook Flip 14 TP3402VA', 769, '13Th Gen Intel® Core™ i5-13420H', '16GB', '1TB M.2 PCIe', 'Intel Iris Xᵉ Graphics', '2026_02_06_13_32_20_83_TP3402VA-1 (1).jpg', 4, 1, '2026-02-06 12:32:20', NULL, 2),
(16, 'Asus Gaming V16 | V3607VM-RP045W', 1149, 'Intel Core™ Core 7 240H 10C/16T', '16GB DDR5', '512GB M.2 PCIe', 'NVIDIA RTX 5060 8GB GDDR7', '2026_02_06_13_33_34_70_V3607VM (1).jpg', 4, 1, '2026-02-06 12:33:34', NULL, 2),
(17, 'Dell Vostro 15 | 3530', 469, '13th Gen Intel i5-1334U Processors', '8GB DDR4', '256GB M.2 PCIe NVMe', 'Intel® UHD Graphics', '2026_02_06_13_34_50_71_V-3530.jpg', 2, 1, '2026-02-06 12:34:50', NULL, 2),
(18, 'Dell 15 Laptop DC15250', 489, '13th Gen Intel i5-1334U Processors', '8GB DDR4', '256GB M.2 PCIe NVMe', 'Intel® UHD Graphics', '2026_02_06_13_35_41_88_DC15250.jpg', 2, 1, '2026-02-06 12:35:41', NULL, 2),
(19, 'Dell Inspiron 16 | 5630 CPO', 509, '13th Gen Intel i5-1335U Processors', '8GB LPDDR5 4800 MT/s', '256GB M.2 PCIe', 'Intel® UHD Graphics', '2026_02_06_13_36_32_66_I-5630.jpg', 2, 1, '2026-02-06 12:36:32', NULL, 2),
(20, 'Dell Pro 14 Laptop | PC14250', 739, 'Intel Core Ultra 5 225U (12C/14T)', '16GB DDR5 5200 MT/s', '256GB M.2 PCIe', ' Integrated Intel® graphics', '2026_02_06_13_37_27_69_Dell-PC14250.jpg', 2, 1, '2026-02-06 12:37:27', NULL, 2),
(21, 'Dell Pro 14 Plus 2-in-1', 1149, 'Intel® Core™ Ultra 7 265U vPro®', '16GB DDR5 5600 MT/s', '512GB M.2 PCIe', 'Integrated Intel® graphics', '2026_02_06_13_38_23_50_Dell-14P.jpg', 2, 1, '2026-02-06 12:38:23', NULL, 2),
(22, 'DELL XPS 16 | 9640', 1299, 'Intel® Core™ Ultra 7 155H Processor', '16 GB LPDDR5X', '512GB PCIe 4', 'Intel® Arc™ graphics', '2026_02_06_13_39_16_12_XPS9640.jpg', 2, 1, '2026-02-06 12:39:16', NULL, 2),
(23, 'Alienware Aurora 16 Gaming', 1269, 'Intel Core 7 240H (10C/16T)', '16GB DDR5 ', '512GB M.2 PCIe 4.0', 'NVIDIA GeForce RTX 5060 GDDR7', '2026_02_06_13_40_17_92_AL-Aurora16 (1).jpg', 2, 1, '2026-02-06 12:40:17', NULL, 2),
(24, 'Apple MacBook Pro 16\" M2 Pro', 1499, 'Apple M2 Pro Chip 12-Core 19 Core GPU', '16GB', 'SSD 512GB', '16-inch Liquid Retina XDR display²', '2026_02_06_13_41_15_25_16-M2-S.jpg', 1, 1, '2026-02-06 12:41:15', NULL, 2),
(25, 'Apple MacBook Pro 14\" M5 2026', 1499, 'Apple M5 Chip 10-Core 10 Core GPU', '16GB', 'SSD 512GB', '14-inch Liquid Retina XDR display²', '2026_02_06_13_42_12_45_ProM5B.jpg', 1, 1, '2026-02-06 12:42:12', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_type`
--

DROP TABLE IF EXISTS `tbl_type`;
CREATE TABLE IF NOT EXISTS `tbl_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_type`
--

INSERT INTO `tbl_type` (`id`, `name`) VALUES
(1, 'Laptop'),
(2, 'PC');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE IF NOT EXISTS `tbl_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `display_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `name`, `email`, `password`, `display_name`) VALUES
(1, 'dara', 'dara@mekong.edu.kh', 'e10adc3949ba59abbe56e057f20f883e', 'Chan Dara'),
(2, 'kimsor', 'kimsor@mekong.edu.kh', 'e10adc3949ba59abbe56e057f20f883e', 'Chhay Kimsor');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_new`
--

DROP TABLE IF EXISTS `tbl_user_new`;
CREATE TABLE IF NOT EXISTS `tbl_user_new` (
  `id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `display_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user_new`
--

INSERT INTO `tbl_user_new` (`id`, `name`, `email`, `password`, `display_name`) VALUES
(1, 'dara', 'dara@mekong.edu.kh', '$2y$10$QaZRWfyTlQKwHbx6HecHf.q0osCnf9akcmI8kmz.PGELl7xkiLBOS', 'Chan Dara'),
(2, 'kimsor', 'kimsor@mekong.edu.kh', '$2y$10$B6m/nGpsP67RMPSmyKQofutVsYnSqbQU7BrcOR9NsbK2wRg/FqMhS', 'Chhay Kimsor');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
