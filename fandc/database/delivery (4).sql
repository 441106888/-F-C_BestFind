-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 23, 2024 at 08:15 AM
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
-- Database: `delivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `apps`
--

CREATE TABLE `apps` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `apps`
--

INSERT INTO `apps` (`id`, `name`) VALUES
(1, 'Hungerstation'),
(2, 'Noon Food');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`id`, `name`) VALUES
(1, 'Riyadh'),
(2, 'Jeddah'),
(3, 'Dammam'),
(4, 'Al Khobar'),
(5, 'Al Hofuf'),
(6, 'Mecca'),
(7, 'Yanbu'),
(8, 'Al Madinah Al Munawwarah'),
(9, 'Al Baha'),
(10, 'Ras Tannurah'),
(11, 'Abha'),
(12, 'Al Kharj'),
(13, 'Khamis Mushayt'),
(14, 'Buraydah'),
(15, 'Jazan'),
(16, 'Hail'),
(17, 'Najran'),
(18, 'Al Qatif'),
(19, 'At Taif'),
(20, 'Al Jubail'),
(21, 'Hafar Al Batin'),
(22, 'Sayhat'),
(23, 'Tabuk'),
(24, 'Al Khafji'),
(25, 'Buqayq'),
(26, 'Sakakah'),
(27, 'Nariyah'),
(28, 'Safwa'),
(29, 'Ar Rass'),
(30, 'Al Majmaah'),
(31, 'Shaqra'),
(32, 'Rabigh'),
(33, 'Ad Duwadimi'),
(34, 'Unayzah'),
(35, 'Al Mubarraz'),
(36, 'Abu Arish'),
(37, 'Dhahran'),
(38, 'Zulfi'),
(39, 'Taurif'),
(40, 'Qurayat'),
(41, 'Rafha'),
(42, 'Bishah'),
(43, 'Al Qunfudhah'),
(44, 'Tarout'),
(45, 'Arar'),
(46, 'Al Namas'),
(47, 'Riyadh Al Khabra'),
(48, 'Ahad Rafidah'),
(49, 'Al Bukayriyah'),
(50, 'Al Mithnab'),
(51, 'Afif'),
(52, 'Al Muzahimiyah'),
(53, 'Al Uwayqilah'),
(54, 'Al qaisumah'),
(55, 'Qaryat al ulya'),
(56, 'Al Oyun'),
(57, 'Howtat Bani Tamim'),
(58, 'Al Quwaiiyah'),
(59, 'Al-Theebiyah'),
(60, 'Ad Dilam'),
(61, 'Al Badayea'),
(62, 'Salwa'),
(63, 'Muhayil Aseer'),
(64, 'King Abdullah Economic City'),
(65, 'Khulais'),
(66, 'Sharorah'),
(67, 'Thebea'),
(68, 'Ahsa'),
(69, 'Anak'),
(70, 'Dumah Al Jandal'),
(71, 'Baljurashi'),
(72, 'Tubarjal'),
(73, 'Al Ula'),
(74, 'Umluj'),
(75, 'Wadi Adawasir'),
(76, 'Hautat Sudair'),
(77, 'Al Wadeen'),
(78, 'Dba'),
(79, 'Rumah'),
(80, 'Sabya'),
(81, 'Al Wajh'),
(82, 'Khaybar'),
(83, 'Bariq'),
(84, 'Hanukkah'),
(85, 'Sarat Abidah'),
(86, 'Tanomah'),
(87, 'Samta'),
(88, 'Uhed Masarha'),
(89, 'Damad'),
(90, 'Addayer'),
(91, 'Ad Darb'),
(92, 'Almajaridah'),
(93, 'Al Moazam'),
(94, 'Al Ais'),
(95, 'Wadi Al Foraa'),
(96, 'Badr'),
(97, 'Baish'),
(98, 'Al Gamri'),
(99, 'Dhurma'),
(100, 'Rijal Almaʽa'),
(101, 'Almandaq'),
(102, 'Sabt Al Alayah'),
(103, 'Al Aqiq'),
(104, 'Al Hijf'),
(105, 'Al Lith'),
(106, 'Wadi Ibn Hashbal'),
(107, 'Ar Rayn'),
(108, 'Hubuna'),
(109, 'Tayma'),
(110, 'Al Gharith'),
(111, 'Al Edabi'),
(112, 'Al Jarf'),
(113, 'Haql'),
(114, 'Khubayb Al Reem'),
(115, 'Sajir');

-- --------------------------------------------------------

--
-- Table structure for table `hoods`
--

CREATE TABLE `hoods` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `cityid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hoods`
--

INSERT INTO `hoods` (`id`, `name`, `cityid`) VALUES
(1, 'Imam Muhammad Ibn Saud Islamic University', 1),
(2, 'Dubiyah', 1),
(3, 'Winter Wonderland', 1),
(4, 'Narjis', 1),
(5, 'Al Mishal', 1),
(6, 'Aqiq', 1),
(7, 'As Suwaidi Al Gharabi', 1),
(8, 'Mansoriah', 1),
(9, 'Al Amaaria', 1),
(10, 'Qirawan', 1),
(11, 'Alawali', 1),
(12, 'Qadisiayh', 1),
(13, 'Namar', 1),
(14, 'Munsiyah', 1),
(15, 'Rahmaniyah', 1),
(16, 'Saadah', 1),
(17, 'Al Mathar Ash Shamali', 1),
(18, 'Hamra', 1),
(19, 'Taybah', 1),
(20, 'Al Mansourah', 1),
(21, 'Siyah', 1),
(22, 'Sinaiyah', 1),
(23, 'Salhiyah', 1),
(24, 'Al Amal', 1),
(25, 'Umm Al Hamam Ash Sharqi', 1),
(26, 'Khaldiyah', 1),
(27, 'Umm Al Hamam Algarbi', 1),
(28, 'Ad Difa', 1),
(29, 'Ad Diriyah', 1),
(30, 'Al Azizyah', 1),
(31, 'Al Rawdah', 1),
(32, 'King Abdllah Neighborhood', 1),
(33, 'Al Khaleej', 1),
(34, 'Al Fakhiriyah', 1),
(35, 'Uhud', 1),
(36, 'Tuwaiq', 1),
(37, 'Al Wurud', 1),
(38, 'Al Butaiha', 1),
(39, 'Jabrah', 1),
(40, 'Yamamah', 1),
(41, 'Al Muruj', 1),
(42, 'Utaiqah', 1),
(43, 'Uraija Al Wusta', 1),
(44, 'Al Badiah', 1),
(45, 'Al Wusaita', 1),
(46, 'Rafiah', 1),
(47, 'Al Morabaa', 1),
(48, 'Dar Al Baida', 1),
(49, 'Al Bariah', 1),
(50, 'Al Futha', 1),
(51, 'King AbdulAziz Neighborhood', 1),
(52, 'Al Rabwah', 1),
(53, 'Al Haeer', 1),
(54, 'Al Hazm', 1),
(55, 'Thulaim', 1),
(56, 'Ulaishah', 1),
(57, 'Hateen', 1),
(58, 'Al Wisham', 1),
(59, 'Boulevard', 1),
(60, 'Jazirah', 1),
(61, 'Al Iskan', 1),
(62, 'Al Marwah', 1),
(63, 'Hada', 1),
(64, 'Al Wizarat', 1),
(65, 'Alqura', 1),
(66, 'Al Safarat', 1),
(67, 'Ar Rihab', 1),
(68, 'Zahrah', 1),
(69, 'Malqa', 1),
(70, 'Alsharq', 1),
(71, 'Dirah', 1),
(72, 'An Nasim Al Gharbi', 1),
(73, 'Al Suwaidi', 1),
(74, 'Al Taawun', 1),
(75, 'Al Wadi', 1),
(76, 'Ash Shuhada', 1),
(77, 'Al Uraija', 1),
(78, 'Al Falah', 1),
(79, 'An Nadhim', 1),
(80, 'An Nasiriyah', 1),
(81, 'Assulay', 1),
(82, 'Nur', 1),
(83, 'Ishbiliyah', 1),
(84, 'Al Isdihar', 1),
(85, 'Ghirnatah', 1),
(86, 'Oud', 1),
(87, 'Umm Salim', 1),
(88, 'New Industrial Area', 1),
(89, 'Marqab', 1),
(90, 'Princess Nora Bint Abdul Rahman University', 1),
(91, 'Al Nada', 1),
(92, 'Al Morsalat', 1),
(93, 'An Nakhil', 1),
(94, 'Al Nafal', 1),
(95, 'Ghadir', 1),
(96, 'Qurtubah', 1),
(97, 'Faiha', 1),
(98, 'Sahafah', 1),
(99, 'Masiaf', 1),
(100, 'Misfat', 1),
(101, 'Yasmin', 1),
(102, 'Shubra', 1),
(103, 'Al Ghnamiah', 1),
(104, 'Al Uyaynah', 1),
(105, 'Al Maather', 1),
(106, 'Al Sulaymanaya', 1),
(107, 'Al Jubaylah', 1),
(108, 'Al Zahra', 1),
(109, 'Skirinah', 1),
(110, 'Al Yarmok', 1),
(111, 'Al Andalus', 1),
(112, 'Rimayah', 1),
(113, 'Al Olaya', 1),
(114, 'Al Nuzhah', 1),
(115, 'Al Waha', 1),
(116, 'King Fahd Neighborhood', 1),
(117, 'Salah Ad Din', 1),
(118, 'Khashm Al An', 1),
(119, 'Uraija Al Gharbiyah', 1),
(120, 'Al Arid', 1),
(121, 'Ar Rayyan', 1),
(122, 'Mutamarat', 1),
(123, 'Manar', 1),
(124, 'Rabie', 1),
(125, 'Safa', 1),
(126, 'Arid', 1),
(127, 'Ad Dhubbat', 1),
(128, 'Badr', 1),
(129, 'Dahiat Namar', 1),
(130, 'Dhahrat Al Badiah', 1),
(131, 'Dhahrat Laban', 1),
(132, 'Faisaliyah', 1),
(133, 'Ghubairuh', 1),
(134, 'Janadriyah', 1),
(135, 'Hyt', 1),
(136, 'Laban', 1),
(137, 'East An Nasim', 1),
(138, 'Namudhajiyah', 1),
(139, 'Sharafiyah', 1),
(140, 'Malaz', 1),
(141, 'okaz', 1),
(142, 'Al Quds', 1),
(143, 'Al Mahdiyah', 1),
(144, 'Manakh', 1),
(145, 'Al Mohammadiyah', 1),
(146, 'Maizlh', 1),
(147, 'Sultanah', 1),
(148, 'Al Mughrizat', 1),
(149, 'Khuzama', 1),
(150, 'Manfouhah Al Jadidah', 1),
(151, 'Al Jaradiyah', 1),
(152, 'Irqah', 1),
(153, 'Manfuhah', 1),
(154, 'al massani', 1),
(155, 'King Saud University', 1),
(156, 'Assalam', 1),
(157, 'King Faisal Neighborhood', 1),
(158, 'Mikal', 1),
(159, 'King Khalid Airport', 1),
(160, 'Ash Shifa', 1),
(161, 'Rimal', 1),
(162, 'Al Nahda', 1),
(163, 'Duraihmiyah', 1),
(164, 'Jarir', 1),
(165, 'Faruq', 1),
(166, 'Dirab', 1),
(167, 'Al Shomaisi', 1),
(168, 'Raid', 1),
(169, 'Al Rawabi', 1),
(170, 'Banban', 1),
(171, 'Al Moqbel Palaces', 1);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `restaurant_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `category`, `name`, `price`, `restaurant_id`) VALUES
(1, 'Beverages', 'Magic Mojito', 14.00, 1),
(2, 'Bestselling 🔥', 'Mini Pancake - 10 Pcs', 19.00, 3),
(3, 'Bestselling 🔥', 'Iced Spanish Latte', 20.00, 3),
(4, 'Bestselling 🔥', 'Espresso', 11.00, 3),
(5, 'Bestselling 🔥', 'Americano', 14.00, 3),
(6, 'Bestselling 🔥', 'Iced Americano', 16.00, 3),
(7, 'Bestselling 🔥', 'Mini Pancake - 5 Pcs', 12.00, 3),
(8, 'Hot Drinks', 'Coffee Of The Day', 8.00, 3),
(9, 'Hot Drinks', 'Americano', 11.00, 3),
(10, 'Hot Drinks', 'Latte', 14.00, 3),
(11, 'Hot Drinks', 'Flat White', 15.00, 3),
(12, 'Hot Drinks', 'Cappuccino', 15.00, 3),
(13, 'Hot Drinks', 'Mocha', 16.00, 3),
(14, 'Hot Drinks', 'Arabic Coffee', 8.00, 3),
(15, 'Hot Drinks', 'English Tea', 6.00, 3),
(16, 'Hot Drinks', 'Macchiato', 15.00, 3),
(17, 'Cold Drinks', 'Iced Spanish Latte', 19.00, 3),
(18, 'Cold Drinks', 'Iced Caramel Latte', 23.00, 3),
(19, 'Cold Drinks', 'Iced Mocha', 19.00, 3),
(20, 'Cold Drinks', 'Iced Americano', 19.00, 3),
(21, 'Cold Drinks', 'Iced Pistachio Latte', 21.00, 3),
(22, 'Cold Drinks', 'Mojito Blueberry', 26.00, 3),
(23, 'Cold Drinks', 'Mojito Watermelon', 21.00, 3),
(24, 'Cold Drinks', 'Mojito Mix Strwaberry', 19.00, 3),
(25, 'Cold Drinks', 'Iced Black Coffee', 1.00, 3),
(26, 'Cold Drinks', 'Mojito Strawberry', 100.00, 3),
(27, 'Cold Drinks', 'Iced Latte', 110.00, 3),
(28, 'Cold Drinks', 'Iced Peach Mojito Box', 100.00, 3),
(29, 'Desserts', 'Mini Pancake - 5 Pcs', 12.00, 3),
(30, 'Desserts', 'Mini Pancake - 10 Pcs', 14.00, 3),
(31, 'Desserts', 'Crepe Roll', 19.00, 3),
(32, 'Desserts', 'Mini Pancake Pistachio - 5 Pcs', 18.00, 3),
(33, 'Desserts', 'Mini Pancake Pistachio - 20 Pcs', 18.00, 3),
(34, 'Desserts', 'Mini Pancake White Chocolate & Belgium Chocolate Mix - 5 Pcs', 24.00, 3),
(35, 'Desserts', 'Mini Pancake White Chocolate & Belgium Chocolate Mix - 10 Pcs', 31.00, 3),
(36, 'Desserts', 'Mini Pancake White Chocolate & Belgium Chocolate Mix - 20 Pcs', 57.00, 3),
(37, 'Desserts', 'Classic Pancake', 18.00, 3),
(38, 'Desserts', 'Crepe', 18.00, 3),
(39, 'Desserts', 'Cookies', 33.00, 3),
(40, 'Donuts', 'Nutella Zatar Donut', 8.00, 3),
(41, 'Donuts', 'Pisatchio Dounut', 8.00, 3),
(42, 'Donuts', 'Kinder Donut', 8.00, 3),
(43, 'Coffee', 'Four Twins Coffee', 20.00, 3),
(44, 'Cake & Pie', 'Pecan Pie', 20.00, 3),
(45, 'Gathering Boxes', 'Gathering Box Black', 99.00, 3),
(46, 'Gathering Boxes', 'Gathering Box Mojito', 119.00, 3),
(47, 'Bestselling ', '10 Pcs Chicken Nuggets Meal', 22.00, 2),
(48, 'Bestselling ', 'Albaik 4 Pcs Chicken Meal', 22.00, 2),
(49, 'Bestselling ', '7 Pcs Chicken Nuggets Meal', 20.00, 2),
(50, 'Bestselling ', 'Albaik Bbq', 11.00, 2),
(51, 'Bestselling ', 'Baikeez Breast', 15.50, 2),
(52, 'Bestselling ', 'Baikeez Thighs', 15.50, 2),
(53, 'Breakfast Menu', 'Egg Sandwich With Grilled Chicken Fillet & 2 Cheese Slices', 8.00, 2),
(54, 'Chicken', '10 Pcs Chicken Nuggets Meal', 22.00, 2),
(55, 'Chicken', '7 Pcs Chicken Nuggets Meal', 20.00, 2),
(56, 'Chicken', 'Albaik 4 Pcs Chicken Meal', 22.00, 2),
(57, 'Chicken', 'Albaik Bbq', 11.00, 2),
(58, 'Chicken', 'Baikeez Breast', 15.50, 2),
(59, 'Chicken', 'Baikeez Thighs', 15.50, 2),
(60, 'Chicken', 'Big Baik', 15.00, 2),
(61, 'Chicken', 'Big Baik With Cheese', 17.00, 2),
(62, 'Chicken', 'Chicken Fillet Burger', 6.50, 2),
(63, 'Chicken', 'Chicken Fillet Burger With Cheese', 7.00, 2),
(64, 'Chicken', 'Chicken Fillet Sandwich', 9.50, 2),
(65, 'Chicken', 'Double Baik Burger', 10.00, 2),
(66, 'Fish', 'Fish Fillet Burger', 7.50, 2),
(67, 'Fish', 'Fish Fillet Meal', 28.50, 2),
(68, 'Fish', 'Fish Fillet Sandwich', 11.00, 2),
(69, 'Fish', 'Spicy Fish Fillet Meal', 25.50, 2),
(70, 'Shrimp', '10 Pcs Jumbo Shrimp Meal', 36.50, 2),
(71, 'Shrimp', '12 Pcs Jumbo Shrimp Meal', 49.50, 2),
(72, 'Shrimp', 'Shrimp Sandwich', 15.00, 2),
(73, 'Shrimp', 'Value Shrimp Meal', 27.50, 2),
(74, 'Shrimp', 'Super Baik Shrimp', 24.50, 2),
(75, 'Vegetarian', 'Falafel Albaik Meal', 9.00, 2),
(76, 'Vegetarian', 'Falafel Albaik Snack', 4.00, 2),
(77, 'Vegetarian', 'Falafel Nuggets Albaik', 6.50, 2),
(78, 'Side Orders', 'Albaik Chips', 6.00, 2),
(79, 'Side Orders', 'Buns', 2.00, 2),
(80, 'Side Orders', 'Cocktail Sauce', 2.00, 2),
(81, 'Side Orders', 'Coleslaw Salad', 6.00, 2),
(82, 'Side Orders', 'Corn Cup', 7.00, 2),
(83, 'Side Orders', 'Corn On The Cob', 7.00, 2),
(84, 'Side Orders', 'French Fries', 6.00, 2),
(85, 'Side Orders', 'French Fries With Garlic Sauce', 7.00, 2),
(86, 'Side Orders', 'Garlic Sauce', 1.50, 2),
(87, 'Side Orders', 'Hummus', 6.00, 2),
(88, 'Side Orders', 'Nugget Sauce', 1.50, 2),
(89, 'Sandwiches', 'Plain Egg Sandwich', 5.50, 2),
(90, 'Sandwiches', 'Falafel Albaik Sandwich', 6.00, 2),
(91, 'Desserts', 'Maamoul', 1.50, 2),
(92, 'Drinks', 'Pepsi', 4.00, 2),
(93, 'Drinks', 'Diet Pepsi', 4.00, 2),
(94, 'Drinks', '7up', 4.00, 2),
(95, 'Drinks', '7 Up Diet', 4.00, 2),
(96, 'Drinks', 'Lipton Ice Tea Lemon', 5.00, 2),
(97, 'Drinks', 'Lipton Ice Tea Peach', 5.00, 2),
(98, 'Drinks', 'Mirinda Citrus', 4.00, 2),
(99, 'Drinks', 'Mirinda Orange', 4.00, 2),
(100, 'Drinks', 'Shani', 4.00, 2),
(101, 'Drinks', 'Large Juice', 4.50, 2),
(102, 'Drinks', 'Small Juice', 3.00, 2),
(103, 'Drinks', 'Water', 2.00, 2),
(104, 'Bestselling', 'Super Dinner Meal', 37.00, 1),
(105, 'Bestselling', 'Chicken Epic Meal Plus', 17.00, 1),
(106, 'Bestselling', 'Dinner Meal', 33.00, 1),
(107, 'Bestselling', 'Hot Lime Wings Box', 35.00, 1),
(108, 'Bestselling', 'Cruncher Epic Meal Plus', 17.00, 1),
(109, 'Bestselling', 'Super Dinner Meal', 37.00, 1),
(110, 'Epic Meals', 'Chicken Epic Meal Plus', 17.00, 1),
(111, 'Epic Meals', 'Cruncher Epic Meal Plus', 17.00, 1),
(112, 'Epic Meals', 'Rizo Epic Meal Plus', 17.00, 1),
(113, 'Epic Meals', 'Strips Epic Meal Plus', 17.00, 1),
(114, 'Epic Meals', 'Veggie Epic Meal Plus', 17.00, 1),
(115, 'Deals', 'Super Dinner Meal', 37.00, 1),
(116, 'Deals', 'Mighty Zinger Box', 45.00, 1),
(117, 'For One', 'Hot Lime Wings Box', 35.00, 1),
(118, 'For One', 'Super Dinner Meal', 37.00, 1),
(119, 'For One', 'Mighty Zinger Box', 45.00, 1),
(120, 'For One', 'Mighty Zinger Meal', 37.00, 1),
(121, 'For One', 'Dinner Meal', 20.00, 1),
(122, 'For One', 'Supreme Meal', 31.00, 1),
(123, 'For One', 'Dinner Crispy Strips Meal', 33.00, 1),
(124, 'For One', 'Veggie Zinger Combo', 32.00, 1),
(125, 'For One', 'Box Master Combo', 33.00, 1),
(126, 'For One', 'Box Master Box', 41.00, 1),
(127, 'For One', 'Zinger Meal', 31.00, 1),
(128, 'For Sharing', '15 Pcs Hot Lime Wings', 95.00, 1),
(129, 'For Sharing', 'Duo Bucket', 42.00, 1),
(130, 'For Sharing', '8 Pcs Bucket', 69.00, 1),
(131, 'For Sharing', '12 Pcs Bucket', 129.00, 1),
(132, 'For Sharing', '18 Pcs Bucket', 55.00, 1),
(133, 'For Sharing', '24 Pcs Bucket', 160.00, 1),
(134, 'For Sharing', '8 Pcs Super Bucket', 79.00, 1),
(135, 'For Sharing', '12 Pcs Super Bucket', 104.00, 1),
(136, 'For Sharing', '18 Pcs Super Bucket', 139.00, 1),
(137, 'For Sharing', '24 Pcs Super Bucket', 170.00, 1),
(138, 'Sandwiches', 'Mighty Zinger', 9.00, 1),
(139, 'Sandwiches', 'Fillet Supreme', 24.00, 1),
(140, 'Sandwiches', 'Zinger Sandwich', 18.00, 1),
(141, 'Sandwiches', 'Veggie Zinger', 20.00, 1),
(142, 'Sandwiches', 'Zinger Supreme', 20.00, 1),
(143, 'Sandwiches', 'Twister Spicy', 10.00, 1),
(144, 'Sandwiches', 'Twister Original', 10.00, 1),
(145, 'Sandwiches', 'Dynamite Cruncher', 9.00, 1),
(146, 'Sandwiches', 'Pepper Mayo Spicy Cruncher', 9.00, 1),
(147, 'Sandwiches', 'Pepper Mayo Original Cruncher', 9.00, 1),
(148, 'Sides & Desserts', 'Spicy Pop Corn', 11.50, 1),
(149, 'Sides & Desserts', 'Loaded Fries Family', 20.00, 1),
(150, 'Sides & Desserts', '3 Pcs Hot Wings', 1.00, 1),
(151, 'Sides & Desserts', 'Pop Corn Chicken', 10.50, 1),
(152, 'Sides & Desserts', 'Coleslaw', 9.00, 1),
(153, 'Sides & Desserts', 'Fries', 10.00, 1),
(154, 'Sides & Desserts', 'Spicy Fries', 9.00, 1),
(155, 'Sides & Desserts', 'Bun', 11.00, 1),
(156, 'Dips', 'Cheetos Sauce', 3.00, 1),
(157, 'Dips', 'Kfc Sauce', 1.50, 1),
(158, 'Dips', 'Tomia Sauce', 2.00, 1),
(159, 'Dips', 'Hot Cheddar Cheese', 4.00, 1),
(160, 'Dips', 'Gravy', 1.50, 1),
(161, 'Dips', 'Cheddar Sauce', 2.00, 1),
(162, 'Dips', 'Garlic Buttermilk Mayonnaise Sauce', 2.00, 1),
(163, 'Dips', 'Dynamite Sauce', 2.00, 1),
(164, 'Dips', 'Colonels Signature Sauce', 2.00, 1),
(165, 'Dips', 'Sweet Chilli Sauce', 2.00, 1),
(166, 'Dips', 'Bbq Sauce', 2.00, 1),
(167, 'Beverages', 'Pepsi', 11.00, 1),
(168, 'Beverages', 'Pepsi Zero', 11.00, 1),
(169, 'Beverages', 'Mountain Dew', 11.00, 1),
(170, 'Beverages', 'Mirinda', 11.00, 1),
(171, 'Beverages', '7 Up', 11.00, 1),
(172, 'Mini Pancakes', 'Mini Pancakes (5 Pcs)', 12.00, 3),
(173, 'Mini Pancakes', 'Mini Pancakes (10 Pcs)', 19.00, 3),
(174, 'Mini Pancakes', 'Mini Pancakes (20 Pcs)', 33.00, 3),
(175, 'Mini Pancakes', 'Mini Pancakes Mix Sauces (20 Pcs)', 40.00, 3),
(176, 'Mini Pancakes', 'Takya Box (Black Coffee)', 99.00, 3),
(177, 'Mini Pancakes', 'Takya Box (Spanish Latte)', 119.00, 3),
(178, 'Mini Pancakes', 'Takya Box (Mojito)', 119.00, 3),
(179, 'Mini Pancakes', 'Classic Pancake', 18.00, 3),
(180, 'Cookies', 'Cookies', 14.00, 3),
(181, 'Cookies', 'Cookies Box (5 Pcs)', 60.00, 3),
(182, 'Cookies', 'Saganonez (10 Pcs)', 24.00, 3),
(183, 'Cookies', 'Saganonez (20 Pcs)', 40.00, 3),
(184, 'Cookies', 'Takya Box Saganonez', 99.00, 3),
(185, 'Cookies', 'Chookies', 24.00, 3),
(186, 'Cookies', 'Mix Chookies', 25.00, 3),
(187, 'Sweets', 'Pecan Tart', 20.00, 3),
(188, 'Sweets', 'Choco Strawberry', 36.00, 3),
(189, 'Hot Drinks', 'Double Espresso', 11.00, 3),
(190, 'Hot Drinks', 'Karak - Size 12', 12.00, 3),
(191, 'Hot Drinks', 'Flat White', 15.00, 3),
(192, 'Hot Drinks', 'Cortado', 15.00, 3),
(193, 'Hot Drinks', 'Saudi Coffee - Size 12', 9.00, 3),
(194, 'Hot Drinks', 'Macchiato', 15.00, 3),
(195, 'Hot Drinks', 'Nirvana - Size 12', 20.00, 3),
(196, 'Hot Drinks', 'V60', 16.00, 3),
(197, 'Hot Drinks', 'Hotella - Size 12', 19.00, 3),
(198, 'Hot Drinks', 'Spanish Latte - Size 12', 18.00, 3),
(199, 'Hot Drinks', 'Latte - Size 12', 17.00, 3),
(200, 'Hot Drinks', 'Coffee Of The Day - Size 12', 9.00, 3),
(201, 'Hot Drinks', 'Cappuccino - Size 12', 17.00, 3),
(202, 'Hot Drinks', 'Americano - Size 12', 16.00, 3),
(203, 'Hot Drinks', '1.5 L Coffee Box', 41.00, 3),
(204, 'Hot Drinks', 'Coffee Of The Day - Size 8', 8.00, 3),
(205, 'Hot Drinks', 'Saudi Coffee - Size 8', 8.00, 3),
(206, 'Hot Drinks', 'Karak - Size 8', 9.00, 3),
(207, 'Hot Drinks', 'Americano - Size 8', 14.00, 3),
(208, 'Hot Drinks', 'Cappuccino - Size 8', 15.00, 3),
(209, 'Hot Drinks', 'Spanish Latte - Size 8', 16.00, 3),
(210, 'Hot Drinks', 'Hotella - Size 8', 18.00, 3),
(211, 'Cold Drinks', 'Iced V60', 18.00, 3),
(212, 'Cold Drinks', 'Iced Latte - Size 16', 18.00, 3),
(213, 'Cold Drinks', 'Iced Spanish Latte - Size 16', 22.00, 3),
(214, 'Cold Drinks', 'Iced Caramel Latte - Size 16', 21.00, 3),
(215, 'Cold Drinks', 'Iced Pistachio Latte - Size 16', 23.00, 3),
(216, 'Cold Drinks', 'Iced Shaken White Mocha - Size 16', 23.00, 3),
(217, 'Cold Drinks', 'Iced Black Coffee - Size 16', 13.00, 3),
(218, 'Cold Drinks', 'Iced Americano - Size 16', 19.00, 3),
(219, 'Cold Drinks', 'Iced Matcha - Size 16', 19.00, 3),
(220, 'Cold Drinks', 'Iced Roselle - Size 16', 17.00, 3),
(221, 'Cold Drinks', 'Iced Strawberry Roselle - Size 16', 21.00, 3),
(222, 'Cold Drinks', '1.5 L Roselle Box', 44.00, 3),
(223, 'Cold Drinks', 'Naqi Water', 1.00, 3),
(224, 'Cold Drinks', 'Evian Water', 6.00, 3),
(225, 'Cold Drinks', 'Iced Black Coffee - Size 12', 11.00, 3),
(226, 'Cold Drinks', 'Iced Americano - Size 12', 16.00, 3),
(227, 'Cold Drinks', 'Iced Latte - Size 12', 16.00, 3),
(228, 'Cold Drinks', 'Iced Roselle - Size 12', 16.00, 3),
(229, 'Cold Drinks', 'Iced Matcha - Size 12', 18.00, 3),
(230, 'Cold Drinks', 'Iced Caramel Latte - Size 12', 19.00, 3),
(231, 'Cold Drinks', 'Iced Spanish Latte - Size 12', 20.00, 3),
(232, 'Cold Drinks', 'Iced Pistachio Latte - Size 12', 21.00, 3),
(233, 'Mojito', 'Strawberry Mojito', 19.00, 3),
(234, 'Mojito', 'Mix Strawberry Mojito', 26.00, 3),
(235, 'Mojito', 'Peach Mojito', 19.00, 3),
(236, 'Mojito', 'Blueberry Mojito', 19.00, 3),
(237, 'Mojito', 'Passion Fruit Mojito', 19.00, 3),
(238, 'Mojito', 'Signature Mojito', 26.00, 3),
(239, 'Mojito', 'Watermelon Mojito', 19.00, 3),
(240, 'Ice Box', 'Iced Mixed Coffee Box', 100.00, 3),
(241, 'Ice Box', 'Iced Original Roselle Box', 100.00, 3),
(242, 'Ice Box', 'Iced Strawberry Roselle Box', 130.00, 3),
(243, 'Ice Box', 'Iced Peach Mojito Box', 100.00, 3),
(244, 'Ice Box', 'Iced Mixed Mojito Box', 110.00, 3),
(245, 'Ice Box', 'Iced Spanish Latte Box', 100.00, 3),
(246, 'Ice Box', 'Iced Black Coffee Box', 70.00, 3),
(247, 'Our Coffee', 'Coffee Pouch', 20.00, 3),
(248, 'Our Coffee', 'Costa Rica 250gm', 44.00, 3),
(249, 'Donuts', 'Kinder Donut', 8.00, 3),
(250, 'Donuts', 'Ferrero Rocher Donut', 8.00, 3),
(251, 'Donuts', 'Pistachio Donut', 8.00, 3),
(252, 'Donuts', 'Lotus Donut', 9.00, 3),
(253, 'Donuts', 'Donuts Box (6 Pcs)', 48.00, 3),
(254, 'Donuts', 'Donuts Box (12 Pcs)', 89.00, 3),
(255, 'Donuts', 'Nutella & Zaatar Donut', 9.00, 3),
(256, 'Donuts', 'Nutella Donut', 8.00, 3),
(257, 'Bestsellers', '10 Piece Chicken Nuggets Meal - Regular', 22.00, 2),
(258, 'Bestsellers', '10 Piece Chicken Nuggets Meal - Spicy', 22.00, 2),
(259, 'Bestsellers', '7 Piece Chicken Nuggets Meal - Regular', 20.00, 2),
(260, 'Bestsellers', 'Coleslaw Salad', 6.50, 2),
(261, 'New', 'Super Baik Shrimp - Regular', 24.50, 2),
(262, 'New', 'Super Baik Shrimp - Spicy', 24.50, 2),
(263, 'Breakfast', 'Egg Sandwich With Chicken And Cheese - Regular', 8.50, 2),
(264, 'Breakfast', 'Egg Sandwich With Chicken And Cheese - Spicy', 8.50, 2),
(265, 'Breakfast', 'Egg Sandwich With Cheese - Regular', 7.00, 2),
(266, 'Breakfast', 'Egg Sandwich With Cheese - Spicy', 7.00, 2),
(267, 'Breakfast', 'Egg Sandwich - Regular', 6.00, 2),
(268, 'Breakfast', 'Egg Sandwich - Spicy', 6.00, 2),
(269, 'Combos', 'Combo 27', 27.00, 2),
(270, 'Combos', 'Combo 33', 33.00, 2),
(271, 'Combos', 'Combo 64', 64.00, 2),
(272, 'Combos', 'Combo 31', 31.00, 2),
(273, 'Combos', 'Combo 23.5', 23.50, 2),
(274, 'Combos', 'Combo 30', 30.00, 2),
(275, 'Chicken', 'Albaik 8 Piece Chicken Meal - Regular', 42.00, 2),
(276, 'Chicken', 'Albaik 8 Piece Chicken Meal - Spicy', 42.00, 2),
(277, 'Chicken', 'Albaik 4 Piece Chicken Meal - Regular', 22.00, 2),
(278, 'Chicken', 'Albaik 4 Piece Chicken Meal - Spicy', 22.00, 2),
(279, 'Chicken', '10 Piece Chicken Nuggets Meal - Regular', 22.00, 2),
(280, 'Chicken', '10 Piece Chicken Nuggets Meal - Spicy', 22.00, 2),
(281, 'Chicken', '7 Piece Chicken Nuggets Meal - Regular', 20.00, 2),
(282, 'Chicken', 'Bbq Baik', 11.50, 2),
(283, 'Chicken', '7 Piece Chicken Nuggets Meal - Spicy', 20.00, 2),
(284, 'Chicken', 'Baikeez Chicken Thighs', 16.50, 2),
(285, 'Chicken', 'Baikeez Chicken Breasts - Spicy', 16.50, 2),
(286, 'Chicken', 'Baikeez Chicken Breasts - Regular', 16.50, 2),
(287, 'Chicken', 'Fillet Nugget Snacks', 7.00, 2),
(288, 'Chicken', 'Big Baik With Cheese - Regular', 18.50, 2),
(289, 'Chicken', 'Big Baik With Cheese - Spicy', 18.50, 2),
(290, 'Seafood', 'Fish Fillet Burger', 8.50, 2),
(291, 'Seafood', 'Fish Fillet Meal - Regular', 30.50, 2),
(292, 'Seafood', 'Fish Fillet Meal - Spicy', 27.50, 2),
(293, 'Seafood', '12 Piece Jumbo Shrimp Meal', 50.50, 2),
(294, 'Seafood', '10 Piece Jumbo Shrimp Meal', 37.50, 2),
(295, 'Seafood', 'Value Shrimp Meal - Regular', 28.50, 2),
(296, 'Seafood', 'Value Shrimp Meal - Spicy', 28.50, 2),
(297, 'Seafood', 'Fish Fillet Sandwich - Regular', 13.00, 2),
(298, 'Seafood', 'Fish Fillet Sandwich - Spicy', 13.00, 2),
(299, 'Seafood', 'Shrimp Sandwich - Regular', 16.00, 2),
(300, 'Seafood', 'Shrimp Sandwich - Spicy', 16.00, 2),
(301, 'Vegetarian', 'Falafel Meal - Regular', 10.00, 2),
(302, 'Vegetarian', 'Falafel Meal - Spicy', 10.00, 2),
(303, 'Vegetarian', 'Falafel Nuggets - Regular', 7.00, 2),
(304, 'Vegetarian', 'Falafel Nuggets - Spicy', 7.00, 2),
(305, 'Vegetarian', 'Falafel Sandwich - Regular', 6.50, 2),
(306, 'Vegetarian', 'Falafel Sandwich - Spicy', 6.50, 2),
(307, 'Vegetarian', 'Falafel Snacks - Regular', 4.00, 2),
(308, 'Vegetarian', 'Falafel Snacks - Spicy', 4.00, 2),
(309, 'Side', 'Albaik Chips', 6.50, 2),
(310, 'Side', 'Fries With Garlic Sauce', 7.50, 2),
(311, 'Side', 'French Fries', 6.50, 2),
(312, 'Side', 'Coleslaw Salad', 6.50, 2),
(313, 'Side', 'Hummus', 6.50, 2),
(314, 'Side', 'Bread Buns', 2.00, 2),
(315, 'Side', 'Corn In A Cup', 7.50, 2),
(316, 'Side', 'Corn On The Cob', 7.50, 2),
(317, 'Side', 'Garlic Sauce', 2.00, 2),
(318, 'Side', 'Cocktail Sauce', 2.50, 2),
(319, 'Side', 'Nugget Sauce', 2.00, 2),
(320, 'Desserts', 'Albaik Maamoul', 1.50, 2),
(321, 'Beverages', 'Pepsi', 4.50, 2),
(322, 'Beverages', 'Pepsi Diet', 4.50, 2),
(323, 'Beverages', 'Seven Up', 4.50, 2),
(324, 'Beverages', 'Mirinda', 4.50, 2),
(325, 'Beverages', 'Mirinda Citrus', 4.50, 2),
(326, 'Beverages', 'Water', 2.00, 2),
(327, 'Beverages', 'Lipton Ice Tea Lemon', 5.50, 2),
(328, 'Beverages', 'Lipton Ice Tea Peach', 5.50, 2),
(329, 'Beverages', 'Orange Juice - Large', 5.00, 2),
(330, 'Beverages', 'Orange Juice - Small', 3.50, 2),
(331, 'Beverages', 'Apple Juice - Large', 5.00, 2),
(332, 'Beverages', 'Apple Juice - Small', 3.50, 2),
(333, 'Beverages', 'Mango & Grape Juice - Large', 5.00, 2),
(334, 'Beverages', 'Mango & Grape Juice - Small', 3.50, 2),
(335, 'Beverages', 'Mixed Fruit Juice - Large', 5.00, 2),
(336, 'Bestsellers', 'Twister Combo', 28.00, 1),
(337, 'Bestsellers', 'Mighty Zinger Combo', 39.00, 1),
(338, 'Bestsellers', 'Zinger Combo', 34.00, 1),
(339, 'Bestsellers', 'Family Fries', 21.00, 1),
(340, 'Epic Meals', 'Strips Epic Meal', 15.00, 1),
(341, 'Epic Meals', 'Dynamite Cruncher Epic Meal', 15.00, 1),
(342, 'Epic Meals', 'Rizo Epic Meal', 15.00, 1),
(343, 'Epic Meals', 'Chicken Epic Meal', 15.00, 1),
(344, 'Epic Meals', 'Pepper Mayo Cruncher Epic Meal', 15.00, 1),
(345, 'Deals', 'My Bucket', 26.00, 1),
(346, 'Deals', 'My Bucket Plus', 29.00, 1),
(347, 'Sandwiches', 'Zinger Sandwich', 24.00, 1),
(348, 'Sandwiches', 'Twister Sandwitch   Spicy', 18.00, 1),
(349, 'Sandwiches', 'Mighty Zinger Sandwich', 29.00, 1),
(350, 'Sandwiches', 'Twister Sandwich', 18.00, 1),
(351, 'Sandwiches', 'Twister Max Sandwich   Orginal', 28.00, 1),
(352, 'Sandwiches', 'Twister Max Sandwich   Spicy', 28.00, 1),
(353, 'Sandwiches', 'Dynamite Cruncher Sandwich', 9.00, 1),
(354, 'Sandwiches', 'Pepper Mayo Spicy Cruncher', 9.00, 1),
(355, 'Sandwiches', 'Pepper Mayo Original Cruncher', 9.00, 1),
(356, 'Combos & Boxes', 'Mighty Zinger Combo', 39.00, 1),
(357, 'Combos & Boxes', 'Zinger Combo', 34.00, 1),
(358, 'Combos & Boxes', 'Twister Combo', 28.00, 1),
(359, 'Combos & Boxes', 'Spicy Twister Combo', 28.00, 1),
(360, 'Combos & Boxes', 'Mighty Zinger Box', 47.00, 1),
(361, 'Combos & Boxes', 'Twister Box Chicken', 36.00, 1),
(362, 'Combos & Boxes', 'Twister Box Strips', 36.00, 1),
(363, 'Combos & Boxes', 'Twister Max Combo Spicy', 38.00, 1),
(364, 'Combos & Boxes', 'Twister Max Box', 46.00, 1),
(365, 'Chicken For One', 'Super Dinner   Mix', 40.00, 1),
(366, 'Chicken For One', 'Hot Wings Combo', 42.00, 1),
(367, 'Chicken For One', 'Dinner Strips Meal', 36.00, 1),
(368, 'Chicken For One', 'Dinner Meal   Mix', 36.00, 1),
(369, 'Chicken For Sharing', '18 Pcs Bucket', 119.00, 1),
(370, 'Chicken For Sharing', '24 Pcs Bucket', 145.00, 1),
(371, 'Chicken For Sharing', '8 Pcs Bucket', 57.00, 1),
(372, 'Chicken For Sharing', '12 Pcs Bucket', 83.00, 1),
(373, 'Chicken For Sharing', '8 Pcs Kentucky Bucket', 83.00, 1),
(374, 'Chicken For Sharing', '12 Pcs Kentucky Bucket', 105.00, 1),
(375, 'Chicken For Sharing', '18 Pcs Kentucky Bucket', 140.00, 1),
(376, 'Chicken For Sharing', '24 Pcs Kentucky Bucket', 170.00, 1),
(377, 'Side & Desserts', 'Large French Fries', 15.00, 1),
(378, 'Side & Desserts', 'Medium French Fries', 13.00, 1),
(379, 'Side & Desserts', 'Small Coleslaw', 7.00, 1),
(380, 'Side & Desserts', 'Large Coleslaw', 18.00, 1),
(381, 'Side & Desserts', 'Family Fries', 21.00, 1),
(382, 'Side & Desserts', 'Large Pop Corn', 22.00, 1),
(383, 'Side & Desserts', 'Small Pop Corn', 10.00, 1),
(384, 'Side & Desserts', 'Rizo Arabiata', 10.00, 1),
(385, 'Side & Desserts', '3 P Cs Wings', 9.00, 1),
(386, 'Dips & Sauces', 'Colonels Signature Sauce', 3.00, 1),
(387, 'Dips & Sauces', 'Garlic Buttermilk Mayonnaise', 3.00, 1),
(388, 'Dips & Sauces', 'Cheddar Sauce', 4.00, 1),
(389, 'Dips & Sauces', 'Dynamite Sauce', 3.00, 1),
(390, 'Dips & Sauces', 'Spicy Bbq Sauce', 3.00, 1),
(391, 'Dips & Sauces', 'Sweet Chili Sauce', 3.00, 1),
(392, 'Dips & Sauces', 'Garlic Sauce', 4.00, 1),
(393, 'Beverages', 'Diet Pepsi', 9.00, 1),
(394, 'Beverages', 'Fresh Orange', 10.00, 1),
(395, 'Beverages', 'Pepsi', 9.00, 1),
(396, 'Beverages', '7up', 9.00, 1),
(397, 'Beverages', 'Mirinda', 9.00, 1),
(398, 'Beverages', 'Mountain Dew', 9.00, 1),
(399, 'Beverages', 'Large Water', 3.00, 1),
(400, 'Beverages', 'Mojito', 14.00, 1),
(401, 'Beverages', 'Magic Mojito', 14.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `message` text DEFAULT NULL,
  `seen` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `hoodsid` int(11) DEFAULT NULL,
  `restaurantid` int(11) DEFAULT NULL,
  `delivery_price` decimal(10,0) NOT NULL,
  `estimated_time` int(11) NOT NULL,
  `app_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `orderid` int(11) DEFAULT NULL,
  `itemsid` int(11) DEFAULT NULL,
  `count` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`id`, `name`, `type`, `description`) VALUES
(1, 'KFC', 'Fast Food', 'Delivering on the distinctive urban flair'),
(2, 'AlBaik', 'Fast Food', 'Delivering on the distinctive urban flair'),
(3, '4Twinz', 'Coffee & Desserts', 'Delivering on the distinctive urban flair'),
(4, 'Kentuky', 'Fast Food', 'Delivering on the distinctive urban flair'),
(5, 'mackdonald', 'Fast Food', 'Delivering on the distinctive urban flair'),
(6, 'Alswhawaiyah', 'Fast Food', 'Delivering on the distinctive urban flair'),
(7, 'mama Nourah', 'Fast Food', 'Delivering on the distinctive urban flair'),
(8, 'DD', 'Coffe and Dessert', 'Delivering on the distinctive urban flair');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_hood`
--

CREATE TABLE `restaurant_hood` (
  `id` int(11) DEFAULT NULL,
  `restaurantid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `search`
--

CREATE TABLE `search` (
  `id` int(11) NOT NULL,
  `orderid` int(11) DEFAULT NULL,
  `totalprice` decimal(10,2) DEFAULT NULL,
  `deliverytime` time DEFAULT NULL,
  `appsid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `Firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `phonenumber` varchar(20) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `Firstname`, `lastname`, `phonenumber`, `role`, `email`, `password`) VALUES
(5, 'ahmed', 'omer', '050954547', 'user', 'gafarbashir1@hotmail.com', 'fdbd3499109174c03bec2b96a17269dc'),
(6, 'hassan', 'ammar', '05095454', 'user', 'gafarbashir@hotmail.com', '8277e0910d750195b448797616e091ad'),
(8, 'tamer', 'ammar', '23', 'user', 'gafarbashir12@hotmail.com', 'b2174a34b2b1a761fa38177f8251e295'),
(9, 'tamer', 'Mena', '05', 'user', 'gasfarbashir@hotmail.com', 'b2174a34b2b1a761fa38177f8251e295'),
(10, 'tamer', 'Mena', '05', 'user', 'gabrielsle34@example.com', '515c1d46a5ebb877fac4a9932408d201');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apps`
--
ALTER TABLE `apps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hoods`
--
ALTER TABLE `hoods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `search`
--
ALTER TABLE `search`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apps`
--
ALTER TABLE `apps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `hoods`
--
ALTER TABLE `hoods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=402;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `search`
--
ALTER TABLE `search`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
