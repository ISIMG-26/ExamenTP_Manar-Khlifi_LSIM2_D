-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 06:38 PM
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
-- Database: `mypetsie`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `pet_id`, `created_at`) VALUES
(5, 4, 2, '2026-04-24 21:14:52'),
(7, 5, 6, '2026-04-30 11:42:09');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `species` varchar(50) NOT NULL,
  `breed` varchar(100) NOT NULL,
  `gender` enum('female','male','unknown','') NOT NULL DEFAULT 'unknown',
  `age` int(11) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `status` enum('available','adopted') NOT NULL DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `name`, `species`, `breed`, `gender`, `age`, `description`, `image_url`, `status`, `created_at`) VALUES
(2, 'Minouch', 'cat', 'Siamese', 'male', 3, 'Minouch is a cute 3 year old cat. He\'s quiet and soft. His favorite food is sardines', 'https://i.pinimg.com/1200x/62/35/5f/62355f32662be8713b3690f92cb4f39b.jpg', 'available', '2026-04-18 10:17:35'),
(3, 'César', 'cat', 'Tabi', 'male', 3, 'My baby', 'https://i.pinimg.com/1200x/c8/1c/59/c81c59343da2d38124ccc64c08590636.jpg', 'available', '2026-04-18 10:47:00'),
(4, 'Ninja', 'other', 'Turtle', 'male', 1, 'Just a chilling little guy searching for a bestie', 'https://i.pinimg.com/736x/bc/0b/86/bc0b865626b6dba93310e0979311cb08.jpg', 'available', '2026-04-18 10:48:22'),
(5, 'Goldie', 'fish', 'Golden Fish', 'unknown', 0, '', 'https://i.pinimg.com/1200x/df/68/ae/df68ae53d20008c50cf5574de09e2415.jpg', 'available', '2026-04-18 10:49:36'),
(6, 'Mattheo', 'dog', 'Golden Retriever', 'male', 0, 'This is Mattheo, a 3-4-month-old male golden retriever. He walks great on a leash. Housebroken, potty like clockwork. He’s crate trained and sleeps 8-9 hours overnight with no problem. He knows a number of commands and is really good with kids and the neighbors\' cat, but as he’s a puppy, he still requires some patience.', 'https://i.pinimg.com/736x/4f/46/d0/4f46d0b9a9d50bef1696de84f1da9353.jpg', 'available', '2026-04-18 10:50:53'),
(7, 'Pipo', 'other', 'rabbit', 'female', 0, '', 'https://i.pinimg.com/736x/19/14/90/19149057ecb18df487e496ee97d765ac.jpg', 'adopted', '2026-04-18 10:52:41'),
(8, 'Mei-Mei', 'other', 'Chicken', 'female', 0, '', 'https://i.pinimg.com/736x/b6/f5/a9/b6f5a9d0e28d20234eb63859e31afe32.jpg', 'available', '2026-04-18 11:00:48'),
(9, 'Manga', 'bird', 'Parrot', 'female', 0, 'Manga is a parrot. We believe she is female. She has always been by herself and does well with that. She is an indoor bird.', 'https://i.pinimg.com/736x/a2/6d/33/a26d332243124704834dd30c3a6e06e1.jpg', 'available', '2026-04-18 11:06:38'),
(10, 'Billy', 'other', 'Guinea Pig', 'female', 2, 'A cute little Guinea who needs a loving home.', 'https://i.pinimg.com/736x/c6/5b/72/c65b7224f1bc41fa9a8dbb4ed7058e6d.jpg', 'available', '2026-04-20 12:54:55'),
(11, 'Lady Mila', 'cat', 'Orange', 'female', 3, 'Lady Mila is a gentle, affectionate, loving, curious cat. She is home-trained and neutered and vaccinated. ', 'https://i.pinimg.com/736x/71/71/82/717182a34aa766a2aa24c0c251dbe30c.jpg', 'available', '2026-04-30 17:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `created_at`, `is_admin`) VALUES
(2, 'Manar', 'Khelifi', 'manarkhelifi0@gmail.com', '50036509', '$2y$10$DPUnUhhkE1VwodREbCO1netH/1DcGeWlks7VqC/jw0nEwspMMjHeu', '2026-04-17 14:38:27', 1),
(4, 'Mouna', 'Khelifi', 'mounakhelifi@gmail.com', '56464664', '$2y$10$6dQAK9DGvy32y2.e/ZIGUecadAwfoTXCk9QiBDECEKfJqn9/XSTSm', '2026-04-24 21:14:23', 0),
(5, 'Helen', 'Blythe', 'HelenBlythe@gmail.com', '50036509', '$2y$10$4I6GTldgRj.ooz.8.x8rd.2d6fxebKa52u08TCdOwdTroKC4wzAaO', '2026-04-27 21:50:00', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`pet_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
