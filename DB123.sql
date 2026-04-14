-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2025 at 06:29 PM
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
-- Database: `DB123`
--
CREATE DATABASE IF NOT EXISTS `DB123` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `DB123`;

-- --------------------------------------------------------

--
-- Table structure for table `animal`
--

CREATE TABLE `animal` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `species` varchar(255) NOT NULL,
  `size` enum('small','large') NOT NULL,
  `age` int(11) NOT NULL,
  `adopted` enum('Available','Adopted') NOT NULL DEFAULT 'Available',
  `pic` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `vaccinated` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `animal`
--

INSERT INTO `animal` (`id`, `name`, `species`, `size`, `age`, `adopted`, `pic`, `location`, `description`, `vaccinated`) VALUES
(1, 'Bella', 'Dog', 'large', 3, '', 'https://cdn.pixabay.com/photo/2024/02/26/19/39/monochrome-image-8598798_640.jpg', 'Praterstrasse 23', 'A friendly and energetic dog who loves long walks.', 1),
(2, 'Charlie', 'Cat', 'small', 2, '', 'https://cdn.pixabay.com/photo/2024/03/07/10/38/simba-8618301_640.jpg', 'Lerchenfelderstrasse 45', 'Curious and independent cat, good with kids.', 1),
(3, 'Max', 'Rabbit', 'small', 1, '', 'https://cdn.pixabay.com/photo/2014/06/21/08/43/rabbit-373691_1280.jpg', 'Kaiserstrasse 11', 'Small rabbit with a playful nature.', 1),
(4, 'Lucy', 'Dog', 'large', 9, '', 'https://cdn.pixabay.com/photo/2016/01/05/17/51/maltese-1123016_640.jpg', 'Neubaugasse 88', 'Senior dog, calm and affectionate.', 0),
(5, 'Daisy', 'Cat', 'small', 10, '', 'https://cdn.pixabay.com/photo/2024/10/16/16/14/cat-9125207_640.jpg', 'Gumpendorferstrasse 17', 'Quiet cat who enjoys sunbathing.', 1),
(6, 'Buddy', 'Dog', 'large', 4, '', 'https://cdn.pixabay.com/photo/2021/07/05/14/07/dog-6389277_640.jpg', 'Mariahilferstrasse 71', 'Lively and loyal dog, perfect for families.', 1),
(7, 'Milo', 'Guinea Pig', 'small', 8, '', 'https://cdn.pixabay.com/photo/2022/07/12/20/15/cavia-7318119_640.jpg', 'Schönbrunnerstrasse 29', 'Gentle guinea pig who loves veggies.', 0),
(8, 'Oscar', 'Turtle', 'small', 12, '', 'https://cdn.pixabay.com/photo/2019/08/22/10/35/mini-4423154_1280.jpg', 'Landstrasser Hauptstrasse 64', 'Calm turtle who enjoys basking.', 1),
(9, 'Rocky', 'Dog', 'large', 11, '', 'https://cdn.pixabay.com/photo/2015/05/24/22/33/german-longhaired-pointer-782498_640.jpg', 'Operngasse 22', 'Strong and protective dog, well-trained.', 1),
(10, 'Luna', 'Hamster', 'small', 2, '', 'https://cdn.pixabay.com/photo/2016/10/26/22/00/hamster-1772742_1280.jpg', 'Währingerstrasse 3', 'Adorable hamster, very active at night.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pet_adoption`
--

CREATE TABLE `pet_adoption` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `adoption_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `adress` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` enum('admin','user') NOT NULL DEFAULT 'user',
  `picture` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `animal`
--
ALTER TABLE `animal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pet_adoption`
--
ALTER TABLE `pet_adoption`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `animal_id` (`animal_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `animal`
--
ALTER TABLE `animal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pet_adoption`
--
ALTER TABLE `pet_adoption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pet_adoption`
--
ALTER TABLE `pet_adoption`
  ADD CONSTRAINT `pet_adoption_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `pet_adoption_ibfk_2` FOREIGN KEY (`animal_id`) REFERENCES `animal` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
