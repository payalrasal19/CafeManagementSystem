-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2026 at 04:58 PM
-- Server version: 8.0.44
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manasvi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `admin_id` int NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `admin_email` varchar(100) DEFAULT NULL,
  `admin_password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'Admin', 'admin@cafe.com', '$2y$10$lTvptX8od/iHgayd8akUsOtDAD5OJpJwORXiXC4Vy2GKZrhYD/WLu');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `people` int NOT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `booking_date`, `booking_time`, `people`, `message`, `created_at`, `status`) VALUES
(4, 'pari', 'vaibhavgoswami055@gmail.com', '8799064890', '2025-08-15', '16:36:00', 10, 'hi i am coming at 4 50 pm', '2025-08-07 11:07:09', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `full_name`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'nisha', 'nisha@gmail.com', '980765432', '$2y$10$JnxzCA56nwW3kVuFcWRDzuF3tYT3Le1aJkwC2BfYDkjqw9J3lbuyS', '2025-12-01 17:13:19'),
(2, 'Manasvi', 'manasvik@gmail.com', '09970699647', 'Manasvi123', '2025-12-01 17:18:09'),
(3, 'ankita', 'ankitak@gmail.com', '789065432', '$2y$10$7u8X9uUw82pS73cp8SqRBevjinj0Ph2VY8/Lcc/nV/5/n5.I.3lUq', '2025-12-18 10:54:02'),
(4, 'varsha', 'varshaT@1234', '07688789543', '$2y$10$loqthFh749eY0rgbvcd47.n9B6ASMZkZTChDr3ugu1sz2bzJIzPKO', '2025-12-20 13:10:30'),
(5, 'Manasvi', 'manasvicool@gmail.com', '09970699647', '$2y$10$58nrgLxzNztv0edZuAGuYO31I675AZ6E0HfmxMytd32JH8X5K78Yu', '2025-12-20 13:35:59'),
(6, 'manasi', 'manasi123@1234', '8977654', '$2y$10$yWuqPzP8wtLeUqlWDxRWHu2ugZFLHuHMglV8sJ08OwqtR0tZKqPre', '2025-12-21 12:29:31'),
(7, 'Saloni Palkar', 'saloni@cafe.com', '1234509876', '$2y$10$QSymrtDQXh9hcB4aMXFXtuQWPXftb6oDlPk9Nt34243SXLmTpTA2m', '2025-12-22 12:57:48'),
(8, 'asd', 'asd@gm.com', '12345678', '$2y$10$xmwJU.T6vO2aNB.BowWBI..4B/n6Hb/irAEY2udkTlJIsUuMhMtOO', '2025-12-24 04:56:19');

-- --------------------------------------------------------

--
-- Table structure for table `database.php`
--

CREATE TABLE `database.php` (
  `item_name` int NOT NULL,
  `Description` int NOT NULL,
  `price` int NOT NULL,
  `category` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dbl_category`
--

CREATE TABLE `dbl_category` (
  `id` int NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `feature` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_bookings`
--

CREATE TABLE `event_bookings` (
  `id` int NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `number_of_guests` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_bookings`
--

INSERT INTO `event_bookings` (`id`, `customer_name`, `email`, `phone`, `event_type`, `booking_date`, `number_of_guests`, `created_at`) VALUES
(1, 'Manasvi', 'manasvicool@gmail.com', '09970699647', 'Birthday Party', '2025-12-25', 60, '2025-12-20 19:47:16'),
(2, 'Manasvi', 'manasvicool@gmail.com', '09970699647', 'Live Music', '2026-01-03', 50, '2025-12-20 19:53:07'),
(3, 'Manasvi', 'manasvicool@gmail.com', '066756748', 'Birthday Party', '2026-01-01', 40, '2025-12-21 12:16:07'),
(4, 'Manasvi', 'manasvicool@gmail.com', '1232413556', 'Birthday Party', '2026-01-10', 100, '2025-12-24 09:27:02'),
(5, 'Manasvi', 'manasvicool@gmail.com', '09970699647', 'Food Festival', '2025-12-31', 30, '2025-12-30 12:02:55');

-- --------------------------------------------------------

--
-- Table structure for table `example`
--

CREATE TABLE `example` (
  `id` int DEFAULT NULL,
  `name` varchar(20) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `example`
--

INSERT INTO `example` (`id`, `name`, `email`) VALUES
(1, 'nisha', 'nisha2345@gmail.com'),
(2, 'metta', 'mettak12@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int NOT NULL,
  `feedback_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `feedback_email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `feedback_rating` int DEFAULT NULL,
  `feedback_message` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `feedback_name`, `feedback_email`, `feedback_rating`, `feedback_message`, `created_at`) VALUES
(15, 'jaefini', 'alice.baker@example.com', 5, 'The pasta was cooked perfectly and the service was excellent!', '2025-06-01 17:21:58'),
(16, 'kndnv', 'brian.cook@example.com', 4, 'Great ambiance and tasty burgers, will visit again.', '2025-06-01 17:21:58'),
(17, 'nnn', 'carol.davis@example.com', 3, 'The food was okay, but the wait time was a bit long.', '2025-06-01 17:21:58'),
(18, 'cndnv', 'daniel.evans@example.com', 5, 'Loved the fresh ingredients and friendly staff. Highly recommend!', '2025-06-01 17:21:58'),
(19, 'cjd ', 'emma.foster@example.com', 2, 'The pizza was soggy and lacked flavor. Expected better.', '2025-06-01 17:21:58'),
(20, 'cjdncd', 'frank.garcia@example.com', 4, 'Good portion sizes and delicious desserts.', '2025-06-01 17:21:58'),
(21, 'nkrfnk', 'grace.hill@example.com', 5, 'Amazing experience! The chef really knows how to impress.', '2025-06-01 17:21:58'),
(22, 'djncd', 'henry.ian@example.com', 3, 'Decent food but the seating was uncomfortable.', '2025-06-01 17:21:58'),
(23, 'csnnc', 'isabel.jones@example.com', 1, 'The order was wrong and the staff was rude. Not coming back.', '2025-06-01 17:21:58'),
(24, 'ckcnek', 'jack.kelly@example.com', 4, 'Nice variety on the menu and great drinks selection.', '2025-06-01 17:21:58'),
(25, 'Caesar Salad', 'vaibhavgoswami055@gmail.com', 1, 'jdiejieo', '2025-06-02 20:18:33'),
(26, 'ninide', 'demo@gmail.com', 5, 'jennde', '2025-06-02 22:40:38'),
(27, 'knkscnkn', 'demo@gmail.com', 4, 'csmlslm', '2025-06-05 00:22:54'),
(28, 'Vaibhav', 'demo@gmail.com', 4, 'naixxna', '2025-07-06 19:33:10'),
(29, 'Vaibhav Pari', 'demo@gmail.com', 4, 'wxwiwis', '2025-07-06 20:30:55'),
(30, 'Vaibhav', 'example@gmail.com', 4, 'sksocje', '2025-07-09 13:03:26'),
(31, 'knkwnfwk', 'vaibhavgoswami055@gmail.com', 5, 'good cooking...', '2025-08-07 16:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `feedback2`
--

CREATE TABLE `feedback2` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `rating` int NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback2`
--

INSERT INTO `feedback2` (`id`, `name`, `email`, `rating`, `comment`, `created_at`) VALUES
(1, 'Manasvi', 'manasvi@gmail.com', 3, 'good hospitaliy', '2025-12-04 19:25:14'),
(2, 'Manasvi', 'manasvi@gmail.com', 3, 'good hospitaliy', '2025-12-04 19:26:27'),
(3, 'nikita', 'nikitaswami12@gmail.com', 4, 'good taste and hospitality', '2025-12-05 11:26:13'),
(4, 'Manasvi', 'qwe@hi.com', 5, '1234567890', '2025-12-24 05:01:06'),
(5, 'qwe', 'asd@gm.com', 4, 'AP', '2025-12-24 05:01:55'),
(6, 'Manasvi', 'manasvicool@gmail.com', 3, 'Good Hospitality and Tasty food', '2025-12-24 09:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int NOT NULL,
  `file_upload` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `menu_id` int NOT NULL,
  `menu_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `menu_description` text COLLATE utf8mb4_general_ci NOT NULL,
  `menu_price` int NOT NULL,
  `menu_category` enum('starter','dinner','lunch','breakfast') COLLATE utf8mb4_general_ci NOT NULL,
  `menu_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`menu_id`, `menu_name`, `menu_description`, `menu_price`, `menu_category`, `menu_image`, `created_at`) VALUES
(4, 'Pancake Stackgff', 'Fluffy pancakes served with syrup, butter, and seasonal fruits.', 100, 'dinner', 'assets/img/menu/6.jpeg', '2025-05-27 11:38:48'),
(5, 'Tomato Soup', 'Rich and creamy tomato soup with fresh basil and a breadstick.', 50, 'dinner', 'assets/img/menu/panirtikka.jpeg', '2025-05-27 11:38:48'),
(6, 'Club Sandwich', 'Triple-layered sandwich with turkey, bacon, lettuce, and tomato.', 9, 'lunch', 'assets/img/menu/9.png', '2025-05-27 11:38:48'),
(32, 'khaman', 'mkdwl', 200, 'starter', 'assets/img/menu/menu_683b40b0b1c5f.jpeg', '2025-05-31 17:47:28'),
(49, 'ebbhw', 'cdvdyvcd', 70, 'breakfast', 'assets/img/menu/menu_683c27574d88a.png', '2025-06-01 10:11:35'),
(52, 'Masala Dosa', 'cskncskcis jncikscsn', 150, 'lunch', 'assets/img/menu/menu_683d4b43df29c.png', '2025-06-02 06:57:07'),
(1, 'Chease Veg Sandwitch', 'Special chese sandwitch', 60, 'starter', '', '2025-11-17 10:29:51');

-- --------------------------------------------------------

--
-- Table structure for table `menu1`
--

CREATE TABLE `menu1` (
  `name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `price` int NOT NULL,
  `category` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `item_id` int NOT NULL,
  `file_upload` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu1`
--

INSERT INTO `menu1` (`name`, `description`, `price`, `category`, `item_id`, `file_upload`) VALUES
(' pizza', 'veg cheese corn pizza(medium)', 300, 'Spanchi', 10, 0x313736343630373037395f70697a7a612e6a7067),
('pasta', 'red sauce pasta', 70, 'Pasta', 14, 0x313736343637313937365f),
('sandwich', 'veg cheese sandwitch', 60, 'Sandwich', 18, 0x313736343637323336315f73616e64776963682e6a7067),
('Burger', 'veg extra cheese burger', 70, 'Sandwich', 19, 0x313736343637333337375f62756765722e6a7067),
('donuts ', 'chocalate Donuts', 35, 'Cake', 20, 0x313736343637333434335f67616c6c6172795f332e6a7067),
('Chocalate', 'Dark Chocalate', 30, 'Cake', 21, 0x313736343637333536385f63686f636f6c6174652e6a7067),
('pineapple cake', 'pineapple cherry ice cake', 270, 'Cake', 22, 0x313736343639303536305f63616b652e6a7067),
('black berry ice cake', 'black berry ice cake', 300, 'Cake', 23, 0x313736343639303631395f67616c6c6172795f362e6a7067),
('spanchi ', 'spanchi cake', 50, 'Cake', 24, 0x313736343730353131355f5370616e6368692e6a7067),
('samosa', 'veg Samosa', 30, 'Sandwich', 25, 0x313736343837343230375f73616d6f73612e77656270),
('coffee', 'Coffee', 90, 'Drinks', 26, 0x313736363432363032365f636f666665652e77656270),
('Burger', 'Veg Tikka Cheese Burger', 100, 'Others', 27, 0x313736363331383530325f6275726765722e77656270),
('chinease Noodles', 'Chinease combo (noodles,manchurian,Rice)', 200, 'Others', 28, 0x313736363338313434335f6368696e6573682e706e67),
('vada Pav', 'Masala VadaPav', 30, 'Others', 29, 0x313736363338313538335f766164617061762e706e67),
('pavbhaji ', 'Special Masala Pavbhaji', 80, 'Others', 30, 0x313736363338313833335f7061766268616a692e706e67),
('fried sandwich', 'tasty sandwich', 70, 'Sandwich', 34, 0x313736363536393132315f667265696473616e6477697463682e77656270);

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int NOT NULL,
  `Cust_Name` varchar(255) NOT NULL,
  `customer_id` int NOT NULL,
  `dateTime` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `totalAmount` decimal(10,2) NOT NULL,
  `paymentMethod` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderID`, `Cust_Name`, `customer_id`, `dateTime`, `status`, `totalAmount`, `paymentMethod`) VALUES
(6, 'nisha', 1, '2025-12-18 12:16:33', 'Pending', 1000.00, 'Cash'),
(7, 'nisha', 1, '2025-12-18 12:21:39', 'Pending', 2000.00, 'Cash'),
(8, 'ankita', 3, '2025-12-18 12:39:51', 'Pending', 500.00, 'Cash'),
(9, 'ankita', 3, '2025-12-18 12:47:35', 'Pending', 700.00, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `orders1`
--

CREATE TABLE `orders1` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text,
  `phone` varchar(15) DEFAULT NULL,
  `payment_mode` varchar(20) DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders1`
--

INSERT INTO `orders1` (`id`, `name`, `email`, `address`, `phone`, `payment_mode`, `order_date`) VALUES
(1, 'Manasvi', 'manasvi@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '09970699647', 'COD', '2025-12-20 12:38:03'),
(2, 'Nisha', 'nisha@gmail.com', 'narhegaoh,pune', '980765431', 'COD', '2025-12-20 12:43:55'),
(3, 'Nisha', 'nisha@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '980765431', 'COD', '2025-12-20 12:54:41'),
(4, 'Nisha', 'nisha@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '980765431', 'COD', '2025-12-20 12:54:41'),
(5, 'varsha', 'varshaT@1234', 'parbhani', '07688789543', 'COD', '2025-12-20 13:20:11'),
(6, 'varsha', 'varshaT@1234', 'parbhani', '07688789543', 'COD', '2025-12-20 13:20:11'),
(7, 'nikita', 'nikitaswami12@gmail.com', 'narhegaoh,pune', '980765222', 'COD', '2025-12-20 13:22:50'),
(8, 'nikita', 'nikitaswami12@gmail.com', 'narhegaoh,pune', '980765222', 'COD', '2025-12-20 13:22:50'),
(9, 'nikita', 'nikitaswami12@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '980765222', 'COD', '2025-12-20 13:55:03'),
(10, 'nikita', 'nikitaswami12@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '980765222', 'COD', '2025-12-20 13:55:03'),
(11, 'nikita', 'nikitaswami12@gmail.com', 'narhegaoh,pune', '980765222', 'COD', '2025-12-20 14:12:06'),
(12, 'Manasvi', 'manasvik@gmail.com', 'mdm nad', '09970699647', 'COD', '2025-12-21 03:55:14'),
(13, 'Manasvi', 'manasvik@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '09970699647', 'COD', '2025-12-21 04:04:19'),
(14, 'Manasvi', 'manasvik@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR pune', '657890765432', 'COD', '2025-12-21 11:52:00'),
(15, 'manasvi', 'manasvik@gmail.com', '1735 BEHIND SWIMMING TANK , pune.', '065890765432', 'COD', '2025-12-21 16:49:31'),
(16, 'manasvi', 'manasvicool@gmail.com', 'narhe,pune', '065890765432', 'COD', '2025-12-22 03:59:21'),
(17, 'saloni Palkar', 'saloni@cafe.com', 'narhe', '1234509876', 'COD', '2025-12-22 13:03:57'),
(18, 'ankita', 'ankitak@gmail.com', 'narhegaoh,pune', '980765431', 'COD', '2025-12-23 17:32:14'),
(19, 'qwe', 'zxc@we.com', 'asd', '1234567890', 'COD', '2025-12-24 04:59:34'),
(20, 'Manasvi', 'manasvicool@gmail.com', 'Narhegaon,Pune', '1232413556', 'COD', '2025-12-24 09:23:52'),
(21, 'Manasvi', 'manasvicool@gmail.com', '1735 BEHIND SWIMMING TANK GANESH NAGUR SANGLI.', '1232413556', 'COD', '2025-12-30 12:02:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_items1`
--

CREATE TABLE `order_items1` (
  `id` int NOT NULL,
  `order_id` int DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items1`
--

INSERT INTO `order_items1` (`id`, `order_id`, `item_name`, `price`, `quantity`) VALUES
(1, 11, ' pizza', 300.00, 1),
(2, 11, 'cold drik', 120.00, 1),
(3, 12, 'corn sandwitch', 25.00, 1),
(4, 12, 'pasta', 70.00, 1),
(5, 12, 'donuts ', 35.00, 1),
(6, 13, ' pizza', 300.00, 1),
(7, 13, 'pasta', 70.00, 1),
(8, 13, 'cold drik', 120.00, 1),
(9, 14, 'cold drik', 120.00, 1),
(10, 14, 'pasta', 70.00, 1),
(11, 14, ' pizza', 300.00, 1),
(12, 15, 'sandwich', 60.00, 2),
(13, 15, 'pasta', 70.00, 2),
(14, 15, 'Brownie Ice-Cream Sundae', 156.00, 1),
(15, 15, 'Classic Café Burger', 176.00, 1),
(16, 15, 'Classic Café Burger', 176.00, 1),
(17, 16, 'Brownie Ice-Cream Sundae', 156.00, 1),
(18, 16, 'Brownie Ice-Cream Sundae', 156.00, 1),
(19, 17, 'sandwich', 60.00, 1),
(20, 18, 'pasta', 70.00, 2),
(21, 18, 'sandwich', 60.00, 3),
(22, 18, ' pizza', 300.00, 2),
(23, 19, ' pizza', 300.00, 1),
(24, 19, 'pasta', 70.00, 1),
(25, 19, 'Chocalate', 30.00, 1),
(26, 20, 'pasta', 70.00, 1),
(27, 20, 'sandwich', 60.00, 1),
(28, 20, 'donuts ', 35.00, 1),
(29, 21, 'pasta', 70.00, 1),
(30, 21, 'sandwich', 60.00, 2),
(31, 21, ' pizza', 300.00, 1),
(32, 21, 'Chocalate', 30.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `update_new`
--

CREATE TABLE `update_new` (
  `id` int NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `database.php`
--
ALTER TABLE `database.php`
  ADD PRIMARY KEY (`item_name`),
  ADD UNIQUE KEY `item_name` (`item_name`,`Description`);

--
-- Indexes for table `dbl_category`
--
ALTER TABLE `dbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_bookings`
--
ALTER TABLE `event_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback2`
--
ALTER TABLE `feedback2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu1`
--
ALTER TABLE `menu1`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `orders1`
--
ALTER TABLE `orders1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items1`
--
ALTER TABLE `order_items1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `update_new`
--
ALTER TABLE `update_new`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `admin_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `dbl_category`
--
ALTER TABLE `dbl_category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_bookings`
--
ALTER TABLE `event_bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback2`
--
ALTER TABLE `feedback2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu1`
--
ALTER TABLE `menu1`
  MODIFY `item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders1`
--
ALTER TABLE `orders1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `order_items1`
--
ALTER TABLE `order_items1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `update_new`
--
ALTER TABLE `update_new`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
