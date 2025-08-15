-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2025 at 10:32 AM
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
-- Database: `internetbanking`
--

-- --------------------------------------------------------

--
-- Table structure for table `ib_acc_types`
--

CREATE TABLE `ib_acc_types` (
  `acctype_id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` longtext NOT NULL,
  `rate` varchar(200) NOT NULL,
  `code` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_acc_types`
--

INSERT INTO `ib_acc_types` (`acctype_id`, `name`, `description`, `rate`, `code`) VALUES
(7, 'Current account', '<p><strong>Current account</strong> is mainly for business persons, firms, companies, public enterprises etc and are never used for the purpose of investment or savings.These deposits are the most liquid deposits and there are no limits for number of transactions or the amount of transactions in a day. While, there is no interest paid on amount held in the account, banks charges certain &nbsp;service charges, on such accounts. The current accounts do not have any fixed maturity as these are on continuous basis accounts.</p>', '20', 'ACC-CAT-4O8QW'),
(11, 'Saving', '<p>c</p>', '90', 'ACC-CAT-VUEPW');

-- --------------------------------------------------------

--
-- Table structure for table `ib_admin`
--

CREATE TABLE `ib_admin` (
  `admin_id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `number` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `profile_pic` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_admin`
--

INSERT INTO `ib_admin` (`admin_id`, `name`, `email`, `number`, `password`, `profile_pic`) VALUES
(2, 'System Administrator', 'admin@mail.com', 'iBank-ADM-0516', '90b9aa7e25f80cf4f64e990b78a9fc5ebd6cecad', 'admin-icn.png');

-- --------------------------------------------------------

--
-- Table structure for table `ib_bankaccounts`
--

CREATE TABLE `ib_bankaccounts` (
  `account_id` int(20) NOT NULL,
  `acc_name` varchar(200) NOT NULL,
  `account_number` varchar(200) NOT NULL,
  `acc_type` varchar(200) NOT NULL,
  `acc_rates` varchar(200) NOT NULL,
  `acc_status` varchar(200) NOT NULL,
  `acc_amount` varchar(200) NOT NULL,
  `client_id` varchar(200) NOT NULL,
  `client_name` varchar(200) NOT NULL,
  `client_national_id` varchar(200) NOT NULL,
  `client_phone` varchar(200) NOT NULL,
  `client_number` varchar(200) NOT NULL,
  `client_email` varchar(200) NOT NULL,
  `client_adr` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `adhar_number` varchar(255) NOT NULL,
  `pancard_number` varchar(255) NOT NULL,
  `adhar_image` varchar(100) NOT NULL,
  `pancard_image` varchar(100) NOT NULL,
  `gallery_image` varchar(100) NOT NULL,
  `other_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_bankaccounts`
--

INSERT INTO `ib_bankaccounts` (`account_id`, `acc_name`, `account_number`, `acc_type`, `acc_rates`, `acc_status`, `acc_amount`, `client_id`, `client_name`, `client_national_id`, `client_phone`, `client_number`, `client_email`, `client_adr`, `created_at`, `adhar_number`, `pancard_number`, `adhar_image`, `pancard_image`, `gallery_image`, `other_image`) VALUES
(21, 'Abhay Jagodana', '471809256', 'Current account ', '20', 'Active', '0', '10', 'Abhay Jagodana', '', '6353772828', 'iBank-CLIENT-8163', 'abhayjagodana@gmail.com', 'Surat', '2025-03-13 04:57:32.255813', '635377282890', 'AAAAA1235C', '../uploads/aadhaar-card-7579588_1280.png', '../uploads/pancard.webp', '../uploads/dummy-client.jpg', '../uploads/lightbill.webp'),
(29, 'Abhay Jagodana', '741692083', 'Current account ', '20', 'Active', '0', '10', 'Abhay Jagodana', '', '6353772828', 'iBank-CLIENT-8163', 'abhayjagodana@gmail.com', 'Surat', '2025-04-03 08:22:47.085889', '924412587121', 'AAAAA1234B', '../uploads/aadhaar-card-7579588_1280.png', '../uploads/pancard.jpg', '../uploads/dummy-client.jpg', '../uploads/lightbill.webp'),
(30, 'Abhay Jagodana', '064789213', 'Saving ', '90', 'Active', '0', '10', 'Abhay Jagodana', '', '6353772828', 'iBank-CLIENT-8163', 'abhayjagodana@gmail.com', 'Surat', '2025-04-03 09:14:43.941757', '635377282888', 'ABBAA1234F', '../uploads/aadhaar-card-7579588_1280.png', '../uploads/pancard.jpg', '../uploads/dummy-client.jpg', '../uploads/lightbill.webp');

-- --------------------------------------------------------

--
-- Table structure for table `ib_clients`
--

CREATE TABLE `ib_clients` (
  `client_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `national_id` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `address` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `profile_pic` varchar(200) NOT NULL,
  `client_number` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_clients`
--

INSERT INTO `ib_clients` (`client_id`, `name`, `national_id`, `phone`, `address`, `email`, `password`, `profile_pic`, `client_number`) VALUES
(3, 'John Doe', '36756481', '9897890089', '127007 Localhost', 'johndoe@gmail.com', 'a69681bcf334ae130217fea4505fd3c994f5683f', '', 'iBank-CLIENT-8127'),
(4, 'Christine Moore', '478545445812', '7785452210', '445 Bleck Street', 'christine@mail.com', '55c3b5386c486feb662a0785f340938f518d547f', 'defaultimg.jpg', 'iBank-CLIENT-9501'),
(5, 'Harry Den', '', '7412560000', '114 Allace Avenue', 'harryden@mail.com', '55c3b5386c486feb662a0785f340938f518d547f', 'dummy-client.jpg', 'iBank-CLIENT-7014'),
(6, 'Johnnie J. Reyes', '147455554', '7412545454', '23 Hinkle Deegan Lake Road', 'reyes@mail.com', '55c3b5386c486feb662a0785f340938f518d547f', 'user-profile-min.png', 'iBank-CLIENT-1698'),
(8, 'Amanda Stiefel', '478000001', '7850000014', '92 Maple Street', 'amanda@mail.com', '55c3b5386c486feb662a0785f340938f518d547f', 'user-profile-min.png', 'iBank-CLIENT-0423'),
(9, 'Liam Moore', '170014695', '7014569696', '46 Timberbrook Lane', 'liamoore@mail.com', '55c3b5386c486feb662a0785f340938f518d547f', 'user-profile-min.png', 'iBank-CLIENT-4716'),
(10, 'Abhay Jagodana', '', '6353772828', 'Surat', 'abhayjagodana@gmail.com', 'cdf7564636abdc70fba128747bbf8fa905c745e2', '', 'iBank-CLIENT-8163'),
(11, 'Abhay Jagodana', '', '6353772828', 'Surat', 'abhayjagodana@gmail.com', 'cdf7564636abdc70fba128747bbf8fa905c745e2', '', 'iBank-CLIENT-9281');

-- --------------------------------------------------------

--
-- Table structure for table `ib_notifications`
--

CREATE TABLE `ib_notifications` (
  `notification_id` int(20) NOT NULL,
  `notification_details` text NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_notifications`
--

INSERT INTO `ib_notifications` (`notification_id`, `notification_details`, `created_at`) VALUES
(20, 'Amanda Stiefel Has Deposited $ 2658 To Bank Account 287359614', '2023-02-16 16:17:22.592127'),
(21, 'Liam Moore Has Deposited $ 5650 To Bank Account 719360482', '2023-02-16 16:29:14.930350'),
(22, 'Liam Moore Has Withdrawn $ 777 From Bank Account 719360482', '2023-02-16 16:29:38.233567'),
(23, 'Liam Moore Has Transfered $ 1256 From Bank Account 719360482 To Bank Account 287359614', '2023-02-16 16:30:15.575946'),
(24, 'John Doe Has Deposited $ 8550 To Bank Account 724310586', '2023-02-16 16:40:49.513943'),
(25, 'Liam Moore Has Deposited $ 600 To Bank Account 719360482', '2023-02-16 16:40:57.385035'),
(26, 'Liam Moore Has Withdrawn $ 120 From Bank Account 719360482', '2023-02-16 16:41:14.885825'),
(27, 'John Doe Has Transfered $ 100 From Bank Account 724310586 To Bank Account 719360482', '2023-02-16 16:41:38.821974'),
(28, 'Harry Den Has Deposited $ 6800 To Bank Account 357146928', '2023-02-16 16:44:09.250277'),
(29, 'Abhay Jagodana has deposited Rs.9000 into bank account 290456183', '2025-03-11 05:09:31.657854'),
(30, 'Abhay Jagodana Has Withdrawn Rs. 9000 From Bank Account 290456183', '2025-03-11 05:25:14.696583'),
(31, 'Abhay Jagodana Has Transferred Rs.5000 From Bank Account 290456183 To Bank Account 290456183', '2025-03-11 05:25:26.424551'),
(32, 'Abhay Jagodana has deposited Rs.10000 into bank account 471809256', '2025-03-13 05:06:36.310996'),
(33, 'Abhay Jagodana has deposited Rs.10000 into bank account 493617582', '2025-03-13 05:10:14.473812'),
(34, 'Abhay Jagodana has deposited Rs.30000 into bank account 493617582', '2025-03-13 05:16:43.808433'),
(35, 'Abhay Jagodana has deposited Rs.30000000 into bank account 493617582', '2025-03-13 05:25:22.182220'),
(36, 'Abhay Jagodana has deposited Rs.30000 into bank account 493617582', '2025-03-13 05:26:27.156618'),
(37, 'Abhay Jagodana has deposited Rs.30000 into bank account 493617582', '2025-03-13 05:26:55.145734'),
(38, 'Abhay Jagodana has deposited Rs.20000 into bank account 471809256', '2025-03-19 05:39:30.633305'),
(39, 'Abhay Jagodana has deposited Rs.8998989 into bank account 493617582', '2025-03-19 05:40:26.479227'),
(40, 'Abhay Jagodana has deposited Rs.12345 into bank account 471809256', '2025-03-19 05:41:21.754904'),
(41, 'Abhay Jagodana Has Withdrawn Rs. 12345 From Bank Account 471809256', '2025-03-19 05:42:51.623435'),
(42, 'Abhay Jagodana has deposited Rs.10000 into bank account 064789213', '2025-04-16 06:19:04.470226'),
(43, 'Abhay Jagodana Has Withdrawn Rs. 9000 From Bank Account 064789213', '2025-04-16 06:19:51.067375');

-- --------------------------------------------------------

--
-- Table structure for table `ib_staff`
--

CREATE TABLE `ib_staff` (
  `staff_id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `staff_number` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `sex` varchar(200) NOT NULL,
  `profile_pic` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_staff`
--

INSERT INTO `ib_staff` (`staff_id`, `name`, `staff_number`, `phone`, `email`, `password`, `sex`, `profile_pic`) VALUES
(5, 'staff', 'bank123', '6353772828', 'staff@mail.com', '903b21879b4a60fc9103c3334e4f6f62cf6c3a2d', 'male', 'user-profile-min.png'),
(10, 'abhi jagodana', 'iBank-STAFF-8793', '6353772929', 'staff123@mail.com', '6a91eb6ae9cc8e3a67d32b286c56c3431c1dc980', 'Male', 'dummy-client.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ib_systemsettings`
--

CREATE TABLE `ib_systemsettings` (
  `id` int(20) NOT NULL,
  `sys_name` longtext NOT NULL,
  `sys_tagline` longtext NOT NULL,
  `sys_logo` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_systemsettings`
--

INSERT INTO `ib_systemsettings` (`id`, `sys_name`, `sys_tagline`, `sys_logo`) VALUES
(1, 'Internet Banking', 'Financial success at every service we offer.', 'ibankinglg.png');

-- --------------------------------------------------------

--
-- Table structure for table `ib_transactions`
--

CREATE TABLE `ib_transactions` (
  `tr_id` int(20) NOT NULL,
  `tr_code` varchar(200) NOT NULL,
  `account_id` varchar(200) NOT NULL,
  `acc_name` varchar(200) NOT NULL,
  `account_number` varchar(200) NOT NULL,
  `acc_type` varchar(200) NOT NULL,
  `acc_amount` varchar(200) NOT NULL,
  `tr_type` varchar(200) NOT NULL,
  `tr_status` varchar(200) NOT NULL,
  `client_id` varchar(200) NOT NULL,
  `client_name` varchar(200) NOT NULL,
  `client_national_id` varchar(200) NOT NULL,
  `transaction_amt` varchar(200) NOT NULL,
  `client_phone` varchar(200) NOT NULL,
  `receiving_acc_no` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `receiving_acc_name` varchar(200) NOT NULL,
  `receiving_acc_holder` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_transactions`
--

INSERT INTO `ib_transactions` (`tr_id`, `tr_code`, `account_id`, `acc_name`, `account_number`, `acc_type`, `acc_amount`, `tr_type`, `tr_status`, `client_id`, `client_name`, `client_national_id`, `transaction_amt`, `client_phone`, `receiving_acc_no`, `created_at`, `receiving_acc_name`, `receiving_acc_holder`) VALUES
(38, '2XsYuvHwMmlEfiTRgD97', '13', 'Christine Moore', '421873905', 'Current account ', '', 'Deposit', 'Success ', '4', 'Christine Moore', '478545445812', '2350', '7785452210', '', '2022-08-30 17:45:33.972970', '', ''),
(39, 'Q6zFbdlINi3Reyu8UPMD', '13', 'Christine Moore', '421873905', 'Current account ', '', 'Deposit', 'Success ', '4', 'Christine Moore', '478545445812', '660', '7785452210', '', '2022-08-30 17:46:45.034964', '', ''),
(40, 'pl1QXD8CgeKon6TRf3Fk', '13', 'Christine Moore', '421873905', 'Current account ', '', 'Withdrawal', 'Success ', '4', 'Christine Moore', '478545445812', '200', '7785452210', '', '2022-08-30 17:46:59.566360', '', ''),
(41, 'RGl1EohqrgS3K4MUAHaf', '14', 'Harry M Den', '357146928', 'Savings ', '', 'Deposit', 'Success ', '5', 'Harry Den', '100014001000', '2660', '7412560000', '', '2023-01-10 15:47:21.233304', '', ''),
(42, 'FfYSvxkq7T1iHs06p2Qa', '13', 'Christine Moore', '421873905', 'Current account ', '', 'Transfer', 'Success ', '4', 'Christine Moore', '478545445812', '665', '7785452210', '357146928', '2023-02-15 16:49:45.731760', 'Harry M Den', 'Harry Den'),
(43, 'wXOyVgizubsp6UnTNfL4', '15', 'Amanda Stiefel', '287359614', 'Savings ', '', 'Deposit', 'Success ', '8', 'Amanda Stiefel', '478000001', '2658', '7850000014', '', '2023-02-16 16:17:22.506549', '', ''),
(44, '1S6wRtU3zP0igpCYyTGF', '17', 'Liam M. Moore', '719360482', 'Savings ', '', 'Deposit', 'Success ', '9', 'Liam Moore', '170014695', '5650', '7014569696', '', '2023-02-16 16:29:14.851707', '', ''),
(45, 'GCNrZ7n3oJyM62SzpKWs', '17', 'Liam M. Moore', '719360482', 'Savings ', '', 'Withdrawal', 'Success ', '9', 'Liam Moore', '170014695', '777', '7014569696', '', '2023-02-16 16:29:38.175952', '', ''),
(46, 'J7cWlTO4hPofHFaAIvx1', '17', 'Liam M. Moore', '719360482', 'Savings ', '', 'Transfer', 'Success ', '9', 'Liam Moore', '170014695', '1256', '7014569696', '287359614', '2023-02-16 16:30:15.509360', 'Amanda Stiefel', 'Amanda Stiefel'),
(47, 'm2OlYZgkQwTPp5VHS9WN', '18', 'Johnny M. Doen', '724310586', 'Fixed Deposit Account ', '', 'Deposit', 'Success ', '3', 'John Doe', '36756481', '8550', '9897890089', '', '2023-02-16 16:40:49.466257', '', ''),
(48, 'P5urU12mcnOBbG0NMVHX', '17', 'Liam M. Moore', '719360482', 'Savings ', '', 'Deposit', 'Success ', '9', 'Liam Moore', '170014695', '600', '7014569696', '', '2023-02-16 16:40:57.306089', '', ''),
(49, 'kQBMaoO42sAeqZtS9lFz', '17', 'Liam M. Moore', '719360482', 'Savings ', '', 'Withdrawal', 'Success ', '9', 'Liam Moore', '170014695', '120', '7014569696', '', '2023-02-16 16:41:14.817821', '', ''),
(50, '9jQsTd0YV6tfqCZzckGW', '18', 'Johnny M. Doen', '724310586', 'Fixed Deposit Account ', '', 'Transfer', 'Success ', '3', 'John Doe', '36756481', '100', '9897890089', '719360482', '2023-02-16 16:41:38.758246', 'Liam M. Moore', 'Liam Moore'),
(51, 'FMyw7YGtnpQPaZXTuWmR', '14', 'Harry M Den', '357146928', 'Savings ', '', 'Deposit', 'Success ', '5', 'Harry Den', '100014001000', '6800', '7412560000', '', '2023-02-16 16:44:09.179146', '', ''),
(53, 'nr23M1f0LRvB94bEHzPS', '19', 'Abhay Jagodana', '290456183', 'Savings ', '', 'Withdrawal', 'Success ', '10', 'Abhay Jagodana', '', '9000', '6353772828', '', '2025-03-11 05:25:14.685370', '', ''),
(54, 'zXbYB25r9mTajEOK6W3I', '19', 'Abhay Jagodana', '290456183', 'Savings ', '', 'Transfer', 'Success ', '10', 'Abhay Jagodana', '', '5000', '6353772828', '290456183', '2025-03-11 05:25:26.423747', 'Abhay Jagodana', 'Abhay Jagodana'),
(55, 'pky50eSO3frQswdihqDB', '21', 'Abhay Jagodana', '471809256', 'Current account ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '10000', '6353772828', '', '2025-03-13 05:06:36.308702', '', ''),
(56, '5ZMRms3FQAHT6KDJSa1w', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '10000', '6353772828', '', '2025-03-13 05:10:14.465359', '', ''),
(57, 'LNvVpyk97deW8P3cJMDt', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '30000', '6353772828', '', '2025-03-13 05:16:43.800573', '', ''),
(58, 'wG4ty5gZQrmPD9SKbLd1', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '30000000', '6353772828', '', '2025-03-13 05:25:22.173410', '', ''),
(59, 'lBJGcW3FX1CQ7aAEjovN', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '30000', '6353772828', '', '2025-03-13 05:26:27.146707', '', ''),
(60, 'lBJGcW3FX1CQ7aAEjovN', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '30000', '6353772828', '', '2025-03-13 05:26:55.139924', '', ''),
(61, 'WgQzEaryTm9jUZ7CD8vM', '21', 'Abhay Jagodana', '471809256', 'Current account ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '20000', '6353772828', '', '2025-03-19 05:39:30.626867', '', ''),
(62, '1NCB0dmycKAI28XEteuV', '22', 'Abhay Jagodana', '493617582', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '8998989', '6353772828', '', '2025-03-19 05:40:26.469284', '', ''),
(63, '0K5IwTuaovyVrXOpgUD1', '21', 'Abhay Jagodana', '471809256', 'Current account ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '12345', '6353772828', '', '2025-03-19 05:41:21.737922', '', ''),
(64, 'pD6HxjRFYIus5zgQn3Xe', '21', 'Abhay Jagodana', '471809256', 'Current account ', '', 'Withdrawal', 'Success ', '10', 'Abhay Jagodana', '', '12345', '6353772828', '', '2025-03-19 05:42:51.614638', '', ''),
(65, 'XKDackBQlEANzUC2h6wr', '30', 'Abhay Jagodana', '064789213', 'Saving ', '', 'Deposit', 'Success', '10', 'Abhay Jagodana', '', '10000', '6353772828', '', '2025-04-16 06:19:04.460000', '', ''),
(66, '9WUMthz4TgEf85PuIoSB', '30', 'Abhay Jagodana', '064789213', 'Saving ', '', 'Withdrawal', 'Success ', '10', 'Abhay Jagodana', '', '9000', '6353772828', '', '2025-04-16 06:19:51.060256', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ib_acc_types`
--
ALTER TABLE `ib_acc_types`
  ADD PRIMARY KEY (`acctype_id`);

--
-- Indexes for table `ib_admin`
--
ALTER TABLE `ib_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `ib_bankaccounts`
--
ALTER TABLE `ib_bankaccounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `ib_clients`
--
ALTER TABLE `ib_clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `ib_notifications`
--
ALTER TABLE `ib_notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `ib_staff`
--
ALTER TABLE `ib_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `ib_systemsettings`
--
ALTER TABLE `ib_systemsettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ib_transactions`
--
ALTER TABLE `ib_transactions`
  ADD PRIMARY KEY (`tr_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ib_acc_types`
--
ALTER TABLE `ib_acc_types`
  MODIFY `acctype_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ib_admin`
--
ALTER TABLE `ib_admin`
  MODIFY `admin_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ib_bankaccounts`
--
ALTER TABLE `ib_bankaccounts`
  MODIFY `account_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `ib_clients`
--
ALTER TABLE `ib_clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `ib_notifications`
--
ALTER TABLE `ib_notifications`
  MODIFY `notification_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `ib_staff`
--
ALTER TABLE `ib_staff`
  MODIFY `staff_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ib_systemsettings`
--
ALTER TABLE `ib_systemsettings`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ib_transactions`
--
ALTER TABLE `ib_transactions`
  MODIFY `tr_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
