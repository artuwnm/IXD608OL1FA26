-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2026 at 12:17 AM
-- Server version: 10.11.19-MariaDB-cll-lve
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gemwhiz_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `quantity`, `image`) VALUES
(1, 'Moss Agate - Forest Whisper', 'Handcrafted Moss Agate Handcrafted Gemstone Bracelet featuring natural earthy tones.', 60.00, 'Bracelet', 1, 'MossAgate_GemWhiz.jpg'),
(2, 'Labradorite - Midnight Awakening', 'Natural Labradorite Handcrafted Gemstone Pendant.', 75.00, 'Pendant', 1, 'Labradorite_GemWhiz.jpg'),
(3, 'Carnelian — Emberheart', 'Natural Carnelian Handcrafted Gemstone Bracelet', 65.00, 'Bracelet', 1, 'Carnelian1_GemWhiz.jpg'),
(4, 'Smoky Quartz - Smoldering Earth', 'Handcrafted Smoky Quartz Gemstone Pendant with rich, grounding tones.', 50.00, 'Pendant', 1, 'SmokyQuartz_GemWhiz.jpg'),
(5, 'Smoky Quartz & Moss Agate - Earthbound Alchemy.', 'Handcrafted Gemstone Bracelet combining Smoky Quartz and Moss Agate.', 75.00, 'Bracelet', 1, 'SmokyQuartz_MossAgate_GemWhiz.jpg'),
(6, 'Black Tourmaline - SHADOWGUARD', 'Natural Black Tourmaline - Handcrafted Gemstone Bracelet.', 55.00, 'Bracelet', 1, 'BlackTourmaline_GemWhiz.jpg'),
(7, 'Spessartine/Rhodonite - Heart of Earth', 'Handcrafted Spessartine Rhodonite Gemstone Bracelet.', 75.00, 'Bracelet', 1, 'Spessartine_Rhodonite_GemWhiz.jpg'),
(8, 'Carnelian Pendant - The Phoenix Ember', 'A Natural Carnelian Handcrafted Gemstone Pendant. Carnelian piece featuring warm orange gemstone tones.', 65.00, 'Pendant', 1, 'Carnelian2_GemWhiz.jpg'),
(9, 'Carnelian - The Copperforge', 'A Natural Carnelian Handcrafted Gemstone Pendant from the Fall Alchemy Collection.', 45.00, 'Pendant', 1, 'Carnelian3_GemWhiz.jpg'),
(10, 'Blue Apatite - The Azure', 'Natural Blue Apatite Handcrafted Gemstone Pendant.', 75.00, 'Pendant', 1, 'BlueApatite_GemWhiz.jpg'),
(11, 'Indigo Gabbro - Midnight Relic', 'Indigo Gabbro - Handcrafted Gemstone Pendant.', 45.00, 'Pendant', 1, 'Indigo_Gabbro_GemWhiz.jpg'),
(12, 'Garnet/Labradorite -The Veilkeeper.', 'Handcrafted Gemstone Pendant combining Garnet and Labradorite.', 85.00, 'Bracelet.', 1, 'Garnet_Labradorite_GemWhiz.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
