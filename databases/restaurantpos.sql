-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2026 at 11:41 AM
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
-- Database: `restaurantpos`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `Status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`CategoryID`, `CategoryName`, `Image`, `Status`) VALUES
(2, 'Food', NULL, 'Active'),
(3, 'Drink', NULL, 'Active'),
(4, 'Dessert', NULL, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `CustomerID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `PasswordHash` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `CustomerType` enum('Regular','VIP') DEFAULT 'Regular',
  `Points` int(11) DEFAULT 0,
  `RegisterDate` datetime DEFAULT current_timestamp(),
  `Role` enum('Customer') NOT NULL DEFAULT 'Customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`CustomerID`, `FullName`, `Phone`, `Email`, `PasswordHash`, `Address`, `CustomerType`, `Points`, `RegisterDate`, `Role`) VALUES
(13, 'Test', '0123456789', 'test@gmail.com', '$2y$10$KnlpwpI2na8suPBytOB18O8Q2cnFRNr8IILtTst.5WRKz325SO6de', 'Phnom Penh', 'Regular', 0, '2026-06-08 00:29:10', 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `EmployeeID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Gender` enum('Male','Female','Other') DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Username` varchar(50) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL,
  `RoleID` int(11) DEFAULT NULL,
  `HireDate` date DEFAULT NULL,
  `Status` enum('Active','Inactive') DEFAULT 'Active',
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`EmployeeID`, `FullName`, `Gender`, `Phone`, `Email`, `Address`, `Username`, `PasswordHash`, `Photo`, `Salary`, `RoleID`, `HireDate`, `Status`, `CreatedAt`) VALUES
(32, 'Administrator', 'Other', '0123456789', 'admin@gmail.com', 'SR', 'Admin', '$2y$10$OEU4jVyTeVzPsszdH.Ew..U2mRFCIzvYZbjtEPslXn3Lb4L.4kT7a', 'uploads/employees/1780537842_contact-icon-illustration-isolated_23-2151903337.avif', 1000.00, 1, '2026-06-01', 'Active', '2026-06-04 08:50:42'),
(33, 'Manager', 'Other', '0123123123', 'magaer@gmail.com', 'SR', 'Manager', '$2y$10$e5Ol/DKLG4U04WolPiptK.gtja9hg4zrk1aXHUkaNU3mY5Tm16Ehq', 'uploads/employees/1780537904_contact-icon-illustration-isolated_23-2151903337.avif', 700.00, 2, '2026-06-02', 'Active', '2026-06-04 08:51:44'),
(34, 'Cashier', 'Other', '0987654321', 'cashier@gmail.com', 'SR', 'Cashier', '$2y$10$UNNyef9zBK4JB/Hm0ACCq.YQCRJqgahKo1cBvM9R3Ndd0LUnrsjxW', 'uploads/employees/1780537975_contact-icon-illustration-isolated_23-2151903337.avif', 400.00, 3, '2026-06-03', 'Active', '2026-06-04 08:52:55'),
(35, 'Chef', 'Other', '01122334455', 'chef@gmail.com', 'SR', 'Chef', '$2y$10$2sLM0TMHurivqb/X6aNU5e0.rYuG5271MSRKEDx.8Hh69FGhJfMfC', 'uploads/employees/1780538154_contact-icon-illustration-isolated_23-2151903337.avif', 400.00, 4, '2026-06-05', 'Active', '2026-06-04 08:55:54');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `ExpenseID` int(11) NOT NULL,
  `ExpenseName` varchar(100) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `ExpenseDate` date NOT NULL,
  `Note` text DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FeedbackID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `Rating` int(11) DEFAULT NULL CHECK (`Rating` >= 1 and `Rating` <= 5),
  `Comment` text DEFAULT NULL,
  `FeedbackDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_orders`
--

CREATE TABLE `history_orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `customer_name` varchar(50) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `persons` varchar(50) NOT NULL,
  `EmployeeID` int(11) DEFAULT NULL,
  `TableID` int(11) DEFAULT NULL,
  `tableType` varchar(50) NOT NULL,
  `OrderDate` datetime DEFAULT current_timestamp(),
  `OrderType` enum('Dine In','Take Away','Delivery') NOT NULL,
  `OrderStatus` enum('Pending','Accept','Reject') DEFAULT 'Pending',
  `PaymentStatus` enum('Unpaid','Paid') DEFAULT 'Unpaid',
  `SubTotal` decimal(10,2) DEFAULT 0.00,
  `DiscountAmount` decimal(10,2) DEFAULT 0.00,
  `TaxAmount` decimal(10,2) DEFAULT 0.00,
  `GrandTotal` decimal(10,2) DEFAULT 0.00,
  `DeliveryAddress` varchar(255) DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `message` varchar(100) NOT NULL,
  `reject_message` varchar(100) NOT NULL,
  `ArchivedDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_orders`
--

INSERT INTO `history_orders` (`OrderID`, `CustomerID`, `customer_name`, `customer_phone`, `date`, `time`, `persons`, `EmployeeID`, `TableID`, `tableType`, `OrderDate`, `OrderType`, `OrderStatus`, `PaymentStatus`, `SubTotal`, `DiscountAmount`, `TaxAmount`, `GrandTotal`, `DeliveryAddress`, `Note`, `message`, `reject_message`, `ArchivedDate`) VALUES
(22, 0, 'Lay', '0987654321', '2026-06-05', '23:33:00', '2 នាក់', 0, 0, 'Indoor', '2026-06-05 11:33:52', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 11:35:28'),
(23, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 11:35:42', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 11:35:49'),
(24, 0, 'Sokneang', '0123456789', '2026-06-05', '00:51:00', '3 នាក់ឡើង', 0, 0, 'Indoor', '2026-06-05 12:51:38', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', 'AAAAAAAAAA', '', '2026-06-05 12:51:54'),
(25, 0, 'Leapmey', '01122334455', '2026-06-06', '00:58:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 12:58:57', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 13:19:54'),
(26, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 13:20:33', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 13:24:53'),
(27, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 13:30:20', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 13:43:12'),
(28, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 13:43:21', 'Dine In', '', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 13:49:15'),
(29, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 13:50:12', 'Dine In', '', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 13:50:21'),
(30, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 13:51:39', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:02:05'),
(31, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:02:54', 'Dine In', '', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:06:03'),
(32, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:02:57', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:05:09'),
(33, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:02:59', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:03:37'),
(34, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:06:24', 'Dine In', '', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:06:31'),
(35, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:10:42', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:10:59'),
(36, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:10:44', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:11:09'),
(37, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:32:29', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:32:39'),
(38, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:32:31', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:32:42'),
(39, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:42:24', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:42:33'),
(40, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:42:27', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:42:43'),
(41, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:46:32', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:46:45'),
(42, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:46:34', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:46:41'),
(43, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:49:02', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:49:09'),
(44, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:52:27', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:52:33'),
(45, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 14:59:04', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 14:59:15'),
(46, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:10:50', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:10:57'),
(47, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:11:38', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:11:44'),
(48, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:13:42', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:13:51'),
(49, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:27:39', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:27:45'),
(50, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:27:51', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:27:59'),
(51, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:28:49', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:28:56'),
(52, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:51:56', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:52:03'),
(53, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:53:44', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:53:54'),
(54, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 15:57:34', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 15:57:40'),
(55, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:00:52', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:00:58'),
(56, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:07:31', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:07:47'),
(57, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:20:36', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:20:55'),
(58, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:20:39', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:20:59'),
(59, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:21:24', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:21:30'),
(60, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:22:04', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:22:10'),
(61, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:22:29', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:22:35'),
(62, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:23:27', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:23:44'),
(63, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:23:29', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:27:24'),
(64, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:23:32', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:27:54'),
(65, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:23:35', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:28:04'),
(66, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:23:38', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:28:53'),
(67, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:38:20', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:38:37'),
(68, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-05 16:38:24', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-05 16:38:40'),
(69, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-06 11:39:36', 'Dine In', 'Accept', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-06 14:04:07'),
(70, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-06 11:40:20', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-06 14:04:10'),
(72, 0, '', '', '0000-00-00', '00:00:00', '1 នាក់', 0, 0, 'Indoor', '2026-06-09 18:49:16', 'Dine In', 'Reject', 'Unpaid', 0.00, 0.00, 0.00, 0.00, '', '', '', '', '2026-06-09 18:49:59');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `InventoryID` int(11) NOT NULL,
  `IngredientName` varchar(100) NOT NULL,
  `Quantity` decimal(10,2) DEFAULT NULL,
  `Unit` varchar(20) DEFAULT NULL,
  `MinimumStock` decimal(10,2) DEFAULT NULL,
  `LastUpdated` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menuitems`
--

CREATE TABLE `menuitems` (
  `MenuItemID` int(11) NOT NULL,
  `ItemName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Discount` decimal(10,2) DEFAULT 0.00,
  `Image` varchar(255) DEFAULT NULL,
  `StockQty` int(11) DEFAULT 0,
  `PrepTime` int(11) DEFAULT NULL COMMENT 'Minutes',
  `CategoryID` int(11) DEFAULT NULL,
  `Status` enum('Available','Unavailable') DEFAULT 'Available',
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuitems`
--

INSERT INTO `menuitems` (`MenuItemID`, `ItemName`, `Description`, `Price`, `Discount`, `Image`, `StockQty`, `PrepTime`, `CategoryID`, `Status`, `CreatedAt`) VALUES
(70, 'អាមុកខ្មែរ', NULL, 3.00, 0.00, '2026_06_09_09_32_00_36_Amok.webp', 1, NULL, 2, 'Available', '2026-06-09 14:32:00'),
(71, 'តុងយាំសាច់មាន់', NULL, 3.00, 0.00, '2026_06_09_09_38_54_96_Chicken-Tom-Yum.jpg', 15, NULL, 2, 'Available', '2026-06-09 14:38:54'),
(72, 'ប្រហុក', NULL, 3.00, 0.00, '2026_06_09_09_39_05_54_Prahok.webp', 50, NULL, 2, 'Available', '2026-06-09 14:39:05'),
(73, 'គុយទាវ', NULL, 3.00, 0.00, '2026_06_09_09_39_20_21_rice-noodles.jpg', 25, NULL, 2, 'Available', '2026-06-09 14:39:20'),
(74, 'ប្រហុកខ្ទិះ', NULL, 2.00, 0.00, '2026_06_09_09_39_53_92_PrahokKtiss.webp', 15, NULL, 2, 'Available', '2026-06-09 14:39:53'),
(79, 'នំឡឺត', NULL, 1.00, 0.00, '2026_06_09_10_20_07_63_NomLort.jpg', 50, NULL, 4, 'Available', '2026-06-09 15:20:07'),
(80, 'គ្រាប់ទទឹម', NULL, 1.00, 0.00, '2026_06_09_10_20_26_51_Tub_Tim_Grob.jpg', 50, NULL, 4, 'Available', '2026-06-09 15:20:26'),
(82, 'ទឹកសុទ្ធកម្ពុជា', NULL, 1.00, 0.00, '2026_06_09_11_19_29_52_Cambodia-Water.png', 100, NULL, 3, 'Available', '2026-06-09 16:19:29'),
(84, 'Vigor', NULL, 2.00, 0.00, '2026_06_09_11_21_22_46_vigor-cambodia.jpg', 100, NULL, 3, 'Available', '2026-06-09 16:21:22'),
(85, 'ទឺកអំពៅ', NULL, 1.00, 0.00, '2026_06_09_11_21_48_80_ទឹកអំពៅ.jpg', 50, NULL, 3, 'Available', '2026-06-09 16:21:48'),
(86, 'ចាហួយដូង', NULL, 1.00, 0.00, '2026_06_09_11_23_33_32_ចាហួយដូង.webp', 50, NULL, 4, 'Available', '2026-06-09 16:23:33'),
(87, 'ទឹកគ្រឿង', NULL, 4.00, 0.00, '2026_06_10_11_30_47_49_Tik-Kroeung.jpg', 50, NULL, 2, 'Available', '2026-06-10 16:30:47'),
(88, 'ម្ជូរគ្រឿង', NULL, 3.00, 0.00, '2026_06_10_11_31_26_75_Mju-Kroeung.jpg', 50, NULL, 2, 'Available', '2026-06-10 16:31:26'),
(89, 'ចេកខ្ទិះ', NULL, 1.00, 0.00, '2026_06_10_11_32_15_76_Khmer-Banana-Dessert.jpg', 50, NULL, 4, 'Available', '2026-06-10 16:32:15'),
(90, 'បាយដំណើបសង់ខ្យា', NULL, 1.00, 0.00, '2026_06_10_11_32_48_59_Bay-Domnerb-Song-Chja.jpg', 50, NULL, 4, 'Available', '2026-06-10 16:32:48'),
(91, 'បបរត្នោត', NULL, 1.00, 0.00, '2026_06_10_11_33_21_36_BorBor-Thnort.jpg', 10, NULL, 4, 'Available', '2026-06-10 16:33:21'),
(92, 'Red Sting', NULL, 1.00, 0.00, '2026_06_10_11_34_39_64_red-sting.jpg', 15, NULL, 3, 'Available', '2026-06-10 16:34:39'),
(93, 'Blue Sting', NULL, 1.00, 0.00, '2026_06_10_11_35_05_50_blue-sting.webp', 10, NULL, 3, 'Available', '2026-06-10 16:35:05'),
(94, 'Yellow Sting', NULL, 1.00, 0.00, '2026_06_10_11_35_30_82_yellow-sting.jpg', 50, NULL, 3, 'Available', '2026-06-10 16:35:30'),
(95, 'ទឹកសុទ្ធប្រូវីដា', NULL, 1.00, 0.00, '2026_06_10_11_35_55_26_provida-water.png', 50, NULL, 3, 'Available', '2026-06-10 16:35:55'),
(96, 'Champion', NULL, 1.00, 0.00, '2026_06_10_11_36_18_100_champion-drink.jpg', 50, NULL, 3, 'Available', '2026-06-10 16:36:18'),
(97, 'បបរគ្រឿង', NULL, 3.00, 0.00, '2026_06_10_11_37_45_61_BawBaw.webp', 50, NULL, 2, 'Available', '2026-06-10 16:37:45'),
(98, 'បាយឆាសាច់គោ', NULL, 3.00, 0.00, '2026_06_10_11_38_23_46_Bay-Cha-sach-ko.jpg', 50, NULL, 2, 'Available', '2026-06-10 16:38:23'),
(99, 'នំអន្សមចេក', NULL, 1.00, 0.00, '2026_06_10_11_39_17_89_Num_Ansom_Chek.jpg', 50, NULL, 4, 'Available', '2026-06-10 16:39:17'),
(100, 'សង់ខ្យាល្ពៅ', NULL, 1.00, 0.00, '2026_06_10_11_39_43_25_Sankhya_Lapov.jpg', 50, NULL, 4, 'Available', '2026-06-10 16:39:43');

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `OrderDetailID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `MenuItemID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `UnitPrice` decimal(10,2) NOT NULL,
  `Discount` decimal(10,2) DEFAULT 0.00,
  `SubTotal` decimal(10,2) NOT NULL,
  `ItemNote` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `customer_name` varchar(50) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `persons` varchar(50) NOT NULL,
  `EmployeeID` int(11) DEFAULT NULL,
  `TableID` int(11) DEFAULT NULL,
  `tableType` varchar(50) NOT NULL,
  `OrderDate` datetime DEFAULT current_timestamp(),
  `OrderType` enum('Dine In','Take Away','Delivery') NOT NULL,
  `OrderStatus` enum('Pending','Accept','Reject') DEFAULT 'Pending',
  `PaymentStatus` enum('Unpaid','Paid') DEFAULT 'Unpaid',
  `SubTotal` decimal(10,2) DEFAULT 0.00,
  `DiscountAmount` decimal(10,2) DEFAULT 0.00,
  `TaxAmount` decimal(10,2) DEFAULT 0.00,
  `GrandTotal` decimal(10,2) DEFAULT 0.00,
  `DeliveryAddress` varchar(255) DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `message` varchar(100) NOT NULL,
  `reject_message` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `CustomerID`, `customer_name`, `customer_phone`, `date`, `time`, `persons`, `EmployeeID`, `TableID`, `tableType`, `OrderDate`, `OrderType`, `OrderStatus`, `PaymentStatus`, `SubTotal`, `DiscountAmount`, `TaxAmount`, `GrandTotal`, `DeliveryAddress`, `Note`, `message`, `reject_message`) VALUES
(71, NULL, '', '', '0000-00-00', '00:00:00', '1 នាក់', NULL, NULL, 'Indoor', '2026-06-06 14:05:36', 'Dine In', 'Pending', 'Unpaid', 0.00, 0.00, 0.00, 0.00, NULL, NULL, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `PaymentID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `PaymentDate` datetime DEFAULT current_timestamp(),
  `PaymentMethod` enum('Cash','ABA','Card') NOT NULL,
  `AmountPaid` decimal(10,2) NOT NULL,
  `ChangeAmount` decimal(10,2) DEFAULT 0.00,
  `TransactionCode` varchar(100) DEFAULT NULL,
  `PaymentStatus` enum('Paid','Pending','Refund') DEFAULT 'Paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restauranttables`
--

CREATE TABLE `restauranttables` (
  `TableID` int(11) NOT NULL,
  `TableName` varchar(50) NOT NULL,
  `Capacity` int(11) NOT NULL,
  `Location` varchar(50) DEFAULT NULL,
  `Status` enum('Available','Reserved','Occupied','Cleaning') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `RoleID` int(11) NOT NULL,
  `RoleName` varchar(50) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`RoleID`, `RoleName`, `Description`) VALUES
(1, 'Admin', 'System Administrator'),
(2, 'Manager', 'Restaurant Manager'),
(3, 'Cashier', 'Cashier Staff'),
(4, 'Chef', 'Kitchen Staff'),
(5, 'Waiter', 'Service Staff');

-- --------------------------------------------------------

--
-- Table structure for table `tablebookings`
--

CREATE TABLE `tablebookings` (
  `BookingID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `TableID` int(11) NOT NULL,
  `BookingDate` date NOT NULL,
  `BookingTime` time NOT NULL,
  `NumberOfGuests` int(11) DEFAULT NULL,
  `ContactPhone` varchar(20) DEFAULT NULL,
  `BookingStatus` enum('Pending','Confirmed','Cancelled','Completed') DEFAULT 'Pending',
  `Note` text DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `Phone` (`Phone`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`EmployeeID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Phone` (`Phone`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `RoleID` (`RoleID`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`ExpenseID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FeedbackID`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `history_orders`
--
ALTER TABLE `history_orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`InventoryID`);

--
-- Indexes for table `menuitems`
--
ALTER TABLE `menuitems`
  ADD PRIMARY KEY (`MenuItemID`),
  ADD KEY `idx_menu_category` (`CategoryID`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`OrderDetailID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `MenuItemID` (`MenuItemID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `EmployeeID` (`EmployeeID`),
  ADD KEY `TableID` (`TableID`),
  ADD KEY `idx_orders_date` (`OrderDate`),
  ADD KEY `idx_orders_status` (`OrderStatus`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `idx_payment_date` (`PaymentDate`);

--
-- Indexes for table `restauranttables`
--
ALTER TABLE `restauranttables`
  ADD PRIMARY KEY (`TableID`),
  ADD UNIQUE KEY `TableName` (`TableName`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`RoleID`),
  ADD UNIQUE KEY `RoleName` (`RoleName`);

--
-- Indexes for table `tablebookings`
--
ALTER TABLE `tablebookings`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `TableID` (`TableID`),
  ADD KEY `idx_booking_date` (`BookingDate`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `EmployeeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `ExpenseID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `InventoryID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menuitems`
--
ALTER TABLE `menuitems`
  MODIFY `MenuItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `OrderDetailID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restauranttables`
--
ALTER TABLE `restauranttables`
  MODIFY `TableID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `RoleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tablebookings`
--
ALTER TABLE `tablebookings`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`RoleID`) REFERENCES `roles` (`RoleID`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`);

--
-- Constraints for table `menuitems`
--
ALTER TABLE `menuitems`
  ADD CONSTRAINT `menuitems_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`);

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`),
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`MenuItemID`) REFERENCES `menuitems` (`MenuItemID`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`EmployeeID`) REFERENCES `employees` (`EmployeeID`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`TableID`) REFERENCES `restauranttables` (`TableID`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`);

--
-- Constraints for table `tablebookings`
--
ALTER TABLE `tablebookings`
  ADD CONSTRAINT `tablebookings_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`),
  ADD CONSTRAINT `tablebookings_ibfk_2` FOREIGN KEY (`TableID`) REFERENCES `restauranttables` (`TableID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
