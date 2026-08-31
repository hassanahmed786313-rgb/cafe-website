-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2026 at 06:51 AM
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
-- Database: `cafe_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2b$12$XZce8OctqtkVrRHrQb/w5u/HOvm13EMfNOPblThLMLVvMEZr/Ad8u', '2026-08-18 10:16:22');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(3, 'Drinks', '2026-08-19 05:41:17'),
(4, 'Breakfast', '2026-08-19 05:56:13'),
(5, 'Dessert', '2026-08-19 05:56:27'),
(6, 'Hot Tea', '2026-08-19 06:43:23');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `image`, `status`, `created_at`) VALUES
(3, 3, 'Espresso', 'Rich, concentrated shot of pure coffee', 250.00, 'Espresso_c38d3275104cb125.webp', 'available', '2026-08-19 06:04:24'),
(4, 3, 'Americano', 'Espresso diluted with hot water for a smooth, light taste', 300.00, 'americano_3ce7e0d658a5de8f.webp', 'available', '2026-08-19 06:13:11'),
(5, 3, 'Cappuccino', 'Espresso topped with steamed milk and thick foam', 350.00, 'Cappuccino_b6f15b08abeb162d.webp', 'available', '2026-08-19 06:14:03'),
(6, 3, 'Café Latte', 'Espresso with steamed milk and a light layer of foam', 380.00, 'Caf-Latte_cdfd12a55cb7f22d.jpg', 'available', '2026-08-19 06:14:45'),
(7, 3, 'Caffè Mocha', 'Espresso blended with chocolate and steamed milk', 420.00, 'Caff-Mocha_bfd5e8db0f9bfc95.jpg', 'available', '2026-08-19 06:15:42'),
(8, 3, 'Macchiato', 'Espresso \"stained\" with a dash of foamed milk', 320.00, 'Macchiato_e764323f7cc25915.jpg', 'available', '2026-08-19 06:16:22'),
(9, 3, 'Flat White', 'Espresso with velvety micro-foamed milk', 400.00, 'Flat-White_f312a3202c1a011d.jpg', 'available', '2026-08-19 06:19:42'),
(10, 3, 'Cold Brew', 'Slow-steeped coffee served chilled over ice', 380.00, 'Cold-Brew_8f2df30b54c886e8.jpg', 'available', '2026-08-20 03:08:20'),
(11, 3, 'Iced Latte', 'Chilled espresso and milk over ice', 400.00, 'Iced-Latte_d2f5cb6881809f64.webp', 'available', '2026-08-19 06:20:55'),
(12, 3, 'Caramel Frappé', 'Blended iced coffee with caramel drizzle and whipped cream', 480.00, 'Caramel-Frapp_9f64586efe5ed108.jpg', 'available', '2026-08-19 06:21:41'),
(13, 3, 'Hot Chocolate', 'Creamy steamed milk with rich chocolate', 350.00, 'Hot-Chocolate_759331619365c4c5.webp', 'available', '2026-08-19 06:22:17'),
(14, 3, 'Chai Latte', 'Spiced black tea with steamed milk', 300.00, 'Chai-Latte_8fd88e304c4de752.webp', 'available', '2026-08-19 06:22:49'),
(15, 6, 'Classic Black Tea', 'Freshly brewed black tea, served hot with milk on the side', 180.00, 'Classic-Black-Tea_56f492a3547b977c.webp', 'available', '2026-08-19 06:55:15'),
(16, 6, 'Green Tea', 'Light, antioxidant-rich green tea leaves steeped to perfection', 200.00, 'Green-Tea_46ee492de3732847.jpg', 'available', '2026-08-19 06:55:50'),
(17, 6, 'Kashmiri Chai', 'Traditional pink tea with a hint of cardamom and crushed pistachios', 280.00, 'Kashmiri-Chai_ee27ce7cd3fede5a.jpg', 'available', '2026-08-19 06:56:23'),
(18, 6, 'Peppermint Tea', 'Refreshing herbal infusion of pure peppermint leaves', 220.00, 'Peppermint-Tea_bb0517740cdcb657.jpg', 'available', '2026-08-19 06:56:50'),
(19, 6, 'Lemon Ginger Tea', 'Soothing blend of fresh ginger, lemon, and honey', 240.00, 'Lemon-Ginger-Tea_a9a7bc1d7941d8c4.jpg', 'available', '2026-08-19 06:57:20'),
(20, 4, 'Avocado Toast', 'Toasted sourdough topped with mashed avocado, chili flakes, and a poached egg', 550.00, 'Avocado-Toast_ecc84e8a47c92af0.jpg', 'available', '2026-08-19 07:52:55'),
(21, 4, 'Pancake Stack', 'Fluffy pancakes served with maple syrup and butter', 450.00, 'Pancake-Stack.jpg', 'available', '2026-08-20 03:08:26'),
(22, 4, 'Classic Omelette', 'Three-egg omelette with cheese, onions, and bell peppers', 400.00, 'Classic-Omelette_e5fa1243f6ec0a8d.jpg', 'available', '2026-08-19 08:32:15'),
(23, 4, 'French Toast', 'Golden brioche toast with cinnamon, honey, and fresh berries', 480.00, 'French-Toast_6fb3be7f8b04627c.jpg', 'available', '2026-08-19 08:33:00'),
(24, 4, 'Breakfast Burrito', 'Scrambled eggs, cheese, and sautéed veggies wrapped in a soft tortilla', 500.00, 'Breakfast-Burrito_dfe23a612c323249.jpg', 'available', '2026-08-19 08:33:27'),
(25, 5, 'Chocolate Brownie', 'Warm, fudgy brownie with a dusting of cocoa', 350.00, 'Chocolate-Brownie_4eec68140e6e24c7.jpg', 'available', '2026-08-19 08:34:19'),
(26, 5, 'New York Cheesecake', 'Creamy baked cheesecake with a graham cracker crust', 450.00, 'New-York-Cheesecake_1c4e0aaaedf27c31.jpg', 'available', '2026-08-19 08:35:01'),
(27, 5, 'Tiramisu', 'Layers of coffee-soaked sponge and mascarpone cream', 480.00, 'Tiramisu_a42e50cbba115b75.jpg', 'available', '2026-08-19 08:35:38'),
(28, 5, 'Blueberry Muffin', 'Soft muffin loaded with fresh blueberries', 300.00, 'Blueberry-Muffin_54a25d3fae942c1f.jpg', 'available', '2026-08-19 08:36:04'),
(29, 5, 'Butter Croissant', 'Flaky, buttery classic French pastry', 280.00, 'Butter-Croissant_fb9bbed6b47a5355.jpg', 'available', '2026-08-19 08:39:03');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `items_wanted` text NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
