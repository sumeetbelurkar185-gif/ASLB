-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2026 at 12:13 PM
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
-- Database: `aslb`
--

-- --------------------------------------------------------

--
-- Table structure for table `birds`
--

CREATE TABLE `birds` (
  `bird_id` varchar(20) NOT NULL,
  `species_name` varchar(100) NOT NULL,
  `bird_type` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `ring_number` varchar(50) DEFAULT NULL,
  `ring_colour` varchar(30) DEFAULT NULL,
  `dna_card_number` varchar(50) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `source` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `bloodline` varchar(100) DEFAULT NULL,
  `origin` enum('Purchased','Hatched') NOT NULL,
  `clutch_id` varchar(20) DEFAULT NULL,
  `egg_id` varchar(20) DEFAULT NULL,
  `status` enum('Alive','Sold','Deceased') DEFAULT 'Alive',
  `registered_at` datetime DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT 'default.png',
  `parent_clutch_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `birds`
--

INSERT INTO `birds` (`bird_id`, `species_name`, `bird_type`, `gender`, `date_of_birth`, `ring_number`, `ring_colour`, `dna_card_number`, `cost`, `source`, `notes`, `bloodline`, `origin`, `clutch_id`, `egg_id`, `status`, `registered_at`, `image`, `parent_clutch_id`) VALUES
('HB001', 'Lovebird', 'Fischer’s Lovebird', 'Male', '0000-00-00', '0005', 'Red', '0005', NULL, '', NULL, NULL, 'Hatched', 'C001', 'E005', 'Alive', '2025-06-24 23:14:57', 'default.png', NULL),
('HB002', 'Lovebird', 'Fischer’s Lovebird', 'Male', '0000-00-00', '0005', 'Red', '0005', NULL, '', NULL, NULL, 'Hatched', 'C001', 'E005', 'Alive', '2025-06-24 23:27:56', 'default.png', NULL),
('HB003', 'Lovebird', 'Fischer’s Lovebird', 'Female', '0000-00-00', '0004', 'Green', '0004', NULL, '', NULL, NULL, 'Hatched', 'C001', 'E004', 'Alive', '2025-06-24 23:34:41', 'default.png', NULL),
('HB004', 'Lovebird', 'Fischer’s Lovebird', 'Female', '2025-06-21', '0003', '0003', '0003', NULL, '', NULL, NULL, 'Hatched', 'C001', 'E003', 'Alive', '2025-06-24 23:52:35', 'default.png', NULL),
('HB005', 'love bird', 'na', 'Male', '2026-02-18', '4321', 'red', 'bna', NULL, '', 'hacthed', NULL, 'Hatched', NULL, NULL, 'Alive', '2026-02-17 14:58:26', 'default.png', NULL),
('PB001', 'Lovebird', 'Fischer’s Lovebird', 'Male', '2023-10-01', '0001', 'Red', '0001', NULL, '', NULL, NULL, 'Purchased', NULL, NULL, 'Sold', '2025-06-24 13:30:28', 'default.png', NULL),
('PB002', 'Lovebird', 'Fischer’s Lovebird', 'Female', '2023-10-01', '0002', 'Blue', '0002', NULL, '', NULL, NULL, 'Purchased', NULL, NULL, 'Alive', '2025-06-24 13:35:00', 'default.png', NULL),
('PB003', 'Lovebird', 'Fischer’s Lovebird', 'Male', '2023-10-01', '0003', 'Blue', '0003', NULL, '', NULL, NULL, 'Purchased', NULL, NULL, 'Alive', '2025-06-24 19:46:11', 'default.png', NULL),
('PB004', 'Lovebird', 'Fischer’s Lovebird', 'Female', '2022-11-01', '0004', 'Red', '0004', 2000.00, '', NULL, NULL, 'Purchased', NULL, NULL, 'Alive', '2025-06-26 09:06:15', 'default.png', NULL),
('PB005', 'Lovebird', 'Peach-faced Lovebird', 'Male', '2026-01-01', '78787', 'blue', '67676', 8000.00, 'nikhil', 'wdfghjkjhgfd', NULL, 'Purchased', NULL, NULL, 'Alive', '2026-02-05 19:01:36', 'default.png', NULL),
('PB006', 'Lovebird', NULL, 'Male', '2026-01-11', '001', 'red', 'fds009', 1000.00, 'farm', 'amit', NULL, 'Purchased', NULL, NULL, 'Alive', '2026-02-12 19:34:33', 'default.png', NULL),
('PB007', 'Amazon Parrot', NULL, 'Male', '2025-12-10', '235', 'red', 'fds008', 1000.00, 'frm', 'fjsjkb', NULL, 'Purchased', NULL, NULL, 'Alive', '2026-02-12 19:42:56', 'default.png', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bird_deceased`
--

CREATE TABLE `bird_deceased` (
  `deceased_id` int(11) NOT NULL,
  `bird_id` int(11) NOT NULL,
  `death_date` date NOT NULL,
  `cause` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bird_reference`
--

CREATE TABLE `bird_reference` (
  `reference_id` int(11) NOT NULL,
  `species_name` varchar(100) NOT NULL,
  `species_type` varchar(100) NOT NULL,
  `color_mutation` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bird_reference`
--

INSERT INTO `bird_reference` (`reference_id`, `species_name`, `species_type`, `color_mutation`) VALUES
(1, 'African Grey Parrot', 'Congo African Grey', 'Grey (Natural), Albino (rare), Red Factor (rare)'),
(2, 'African Grey Parrot', 'Timneh African Grey', 'Dark Grey with Maroon Tail'),
(3, 'Amazon Parrot', 'Blue-fronted Amazon', 'Green, Blue-fronted, Lutino, Blue Mutation'),
(4, 'Amazon Parrot', 'Double Yellow-headed Amazon', 'Green with Yellow Head, Blue Mutation'),
(5, 'Amazon Parrot', 'Yellow-naped Amazon', 'Natural Green, Blue Mutation (rare), Lutino (rare)'),
(6, 'Budgerigar (Budgie)', 'Australian Budgie', 'Green, Blue, Violet, Greywing, Clearwing, Lacewing'),
(7, 'Budgerigar (Budgie)', 'English Budgie', 'Green, Blue, Yellowface, Albino, Lutino, Opaline, Spangle, Pied, Cinnamon'),
(8, 'Caique', 'Black-headed Caique', 'Black Head, Green Body, Yellow Legs'),
(9, 'Caique', 'White-bellied Caique', 'White Belly, Green Wings, Orange/Yellow Head, Yellow Thighs, Blue Body (rare)'),
(10, 'Cockatiel', 'Standard Grey', 'Grey, Lutino, Pearl, Pied, Cinnamon, Whiteface, Fallow, Albino'),
(11, 'Cockatoo', 'Lesser Sulphur-crested Cockatoo', 'White with Light Yellow Crest'),
(12, 'Cockatoo', 'Rose-breasted Cockatoo (Galah)', 'Pink and Grey'),
(13, 'Cockatoo', 'Sulphur-crested Cockatoo', 'White with Yellow Crest'),
(14, 'Cockatoo', 'Umbrella Cockatoo', 'White, Yellow Tinge, Albino (rare)'),
(15, 'Conure', 'Green-cheeked Conure', 'Green, Cinnamon, Pineapple, Yellow-sided, Turquoise, Mint'),
(16, 'Conure', 'Jenday Conure', 'Green and Yellow with Orange Face'),
(17, 'Conure', 'Sun Conure', 'Yellow-Orange, Red Factor, Pineapple'),
(18, 'Eclectus Parrot', 'Red-sided Eclectus', 'Male (Green), Female (Red & Blue), Orange-flanked'),
(19, 'Eclectus Parrot', 'Solomon Island Eclectus', 'Male (Green), Female (Red & Blue), Cinnamon, Lutino, Blue (rare)'),
(20, 'Lovebird', 'Black-cheeked Lovebird', 'Natural Green, Blue'),
(21, 'Lovebird', 'Fischer’s Lovebird', 'Green, Lutino, Albino, Blue, Pied, Violet, Cinnamon, Creamino'),
(22, 'Lovebird', 'Masked Lovebird', 'Green, Blue, Yellow, Violet, Pied, Whiteface'),
(23, 'Lovebird', 'Nyasa Lovebird', 'Natural Green, Yellow Mutation'),
(24, 'Lovebird', 'Peach-faced Lovebird', 'Green, Lutino, Blue, Pied, Turquoise, Violet, Cinnamon, Orangeface'),
(25, 'Lovebird', 'Red-faced Lovebird', 'Natural Green, Lutino, Orangeface'),
(26, 'Macaw', 'Blue and Gold Macaw', 'Blue-Gold, Harlequin, Catalina, Lutino (very rare)'),
(27, 'Macaw', 'Green-winged Macaw', 'Red-Green, Harlequin, Blue Mutation'),
(28, 'Macaw', 'Scarlet Macaw', 'Red, Yellow, Blue (Natural), Lutino (very rare)'),
(29, 'Parrotlet', 'Green-rumped Parrotlet', 'Green, Blue Mutation'),
(30, 'Parrotlet', 'Pacific Parrotlet', 'Green, Blue, Lutino, Albino, Turquoise, Cinnamon'),
(31, 'Quaker Parrot (Monk Parakeet)', 'Monk Parakeet', 'Green, Blue, Pallid, Cinnamon, Lutino, Grey-green'),
(32, 'Senegal Parrot', 'Senegal Parrot', 'Natural Grey-Green, White-bellied Mutation (rare)');

-- --------------------------------------------------------

--
-- Table structure for table `clutch`
--

CREATE TABLE `clutch` (
  `clutch_id` varchar(20) NOT NULL,
  `species_name` varchar(100) NOT NULL,
  `father_bird_id` varchar(20) DEFAULT NULL,
  `mother_bird_id` varchar(20) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `status` enum('Active','Closed') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clutch`
--

INSERT INTO `clutch` (`clutch_id`, `species_name`, `father_bird_id`, `mother_bird_id`, `start_date`, `status`) VALUES
('C001', 'Lovebird', 'PB001', 'PB002', '2025-06-24', 'Active'),
('C002', 'Lovebird', 'HB001', 'PB004', '2026-02-10', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `deceased`
--

CREATE TABLE `deceased` (
  `deceased_id` int(11) NOT NULL,
  `bird_id` varchar(20) DEFAULT NULL,
  `date_of_death` date DEFAULT NULL,
  `reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `egg`
--

CREATE TABLE `egg` (
  `egg_id` varchar(20) NOT NULL,
  `clutch_id` varchar(20) NOT NULL,
  `egg_number` int(11) NOT NULL,
  `laid_date` date NOT NULL,
  `status` enum('Laid','Hatched','Unfertile','Dead in Shell','Broken') DEFAULT 'Laid',
  `hatch_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `egg`
--

INSERT INTO `egg` (`egg_id`, `clutch_id`, `egg_number`, `laid_date`, `status`, `hatch_date`, `created_at`) VALUES
('E001', 'C001', 1, '2025-06-05', 'Broken', '2025-06-25', '2025-06-24 11:20:05'),
('E002', 'C001', 2, '2025-06-07', 'Hatched', '2025-06-24', '2025-06-24 11:28:43'),
('E003', 'C001', 3, '2025-06-09', 'Hatched', '2026-02-17', '2025-06-24 11:28:52'),
('E004', 'C001', 4, '2025-06-11', 'Unfertile', '2025-06-07', '2025-06-24 11:29:04'),
('E005', 'C001', 5, '2025-06-01', 'Hatched', '2025-06-13', '2025-06-24 17:32:23'),
('E006', 'C001', 6, '2025-06-01', 'Hatched', '2025-06-25', '2025-06-24 18:13:09'),
('E007', 'C001', 7, '2025-06-19', 'Hatched', '2025-06-01', '2025-06-24 18:13:19');

-- --------------------------------------------------------

--
-- Table structure for table `feed_stock`
--

CREATE TABLE `feed_stock` (
  `feed_id` int(11) NOT NULL,
  `feed_type` varchar(100) DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `supplier_name` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `bird_id` varchar(20) DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `buyer_name` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `bird_id`, `sale_date`, `sale_price`, `buyer_name`, `notes`) VALUES
(1, 'PB001', '2025-06-24', 2000.00, 'Uddhav', 'Uddhav');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Guest') DEFAULT 'Guest',
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `last_login`) VALUES
(5, 'admin', '$2y$10$kj3yRcPCD4RG6K/bmyG7d.RfQSP5qV34mhWM3bmt0Z2OrSO1en67.', 'Admin', '2026-02-17 16:09:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `birds`
--
ALTER TABLE `birds`
  ADD PRIMARY KEY (`bird_id`);

--
-- Indexes for table `bird_deceased`
--
ALTER TABLE `bird_deceased`
  ADD PRIMARY KEY (`deceased_id`);

--
-- Indexes for table `bird_reference`
--
ALTER TABLE `bird_reference`
  ADD PRIMARY KEY (`reference_id`),
  ADD UNIQUE KEY `unique_entry` (`species_name`,`species_type`,`color_mutation`);

--
-- Indexes for table `clutch`
--
ALTER TABLE `clutch`
  ADD PRIMARY KEY (`clutch_id`),
  ADD KEY `father_bird_id` (`father_bird_id`),
  ADD KEY `mother_bird_id` (`mother_bird_id`);

--
-- Indexes for table `deceased`
--
ALTER TABLE `deceased`
  ADD PRIMARY KEY (`deceased_id`),
  ADD KEY `bird_id` (`bird_id`);

--
-- Indexes for table `egg`
--
ALTER TABLE `egg`
  ADD PRIMARY KEY (`egg_id`),
  ADD KEY `clutch_id` (`clutch_id`);

--
-- Indexes for table `feed_stock`
--
ALTER TABLE `feed_stock`
  ADD PRIMARY KEY (`feed_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `bird_id` (`bird_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bird_deceased`
--
ALTER TABLE `bird_deceased`
  MODIFY `deceased_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bird_reference`
--
ALTER TABLE `bird_reference`
  MODIFY `reference_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `deceased`
--
ALTER TABLE `deceased`
  MODIFY `deceased_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feed_stock`
--
ALTER TABLE `feed_stock`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clutch`
--
ALTER TABLE `clutch`
  ADD CONSTRAINT `clutch_ibfk_1` FOREIGN KEY (`father_bird_id`) REFERENCES `birds` (`bird_id`),
  ADD CONSTRAINT `clutch_ibfk_2` FOREIGN KEY (`mother_bird_id`) REFERENCES `birds` (`bird_id`);

--
-- Constraints for table `deceased`
--
ALTER TABLE `deceased`
  ADD CONSTRAINT `deceased_ibfk_1` FOREIGN KEY (`bird_id`) REFERENCES `birds` (`bird_id`);

--
-- Constraints for table `egg`
--
ALTER TABLE `egg`
  ADD CONSTRAINT `egg_ibfk_1` FOREIGN KEY (`clutch_id`) REFERENCES `clutch` (`clutch_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`bird_id`) REFERENCES `birds` (`bird_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
