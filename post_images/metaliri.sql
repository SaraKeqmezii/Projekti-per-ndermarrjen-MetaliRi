-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 26, 2025 at 12:45 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bc10_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'JavaScript'),
(2, 'PHP'),
(4, 'Design patterns'),
(5, 'Soft Skill');

-- --------------------------------------------------------

--
-- Table structure for table `category_post`
--

CREATE TABLE `category_post` (
  `category_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_post`
--

INSERT INTO `category_post` (`category_id`, `post_id`) VALUES
(1, 45),
(5, 46);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `post_id` int(11) DEFAULT NULL,
  `content` varchar(255) NOT NULL,
  `created_at` timestamp(6) NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `post_id`, `content`, `created_at`) VALUES
(1, 12, 38, 'test comment', '2025-11-24 12:35:37.000000'),
(3, 12, 38, 'hjbgkbjhbkj', '2025-11-24 14:16:34.054995');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `type` enum('photo','video') DEFAULT 'photo',
  `name` varchar(100) NOT NULL,
  `created_at` timestamp(6) NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `post_id`, `type`, `name`, `created_at`) VALUES
(35, 38, 'photo', '1763021901_slider3.jpeg', '2025-11-13 08:18:21.369584'),
(36, 39, 'photo', '1763044119_1763021901_slider3.jpeg', '2025-11-13 14:28:39.317495'),
(38, 41, 'photo', '1763989965_avatar-icon-square.png', '2025-11-24 13:12:45.579676'),
(39, 42, 'photo', '1763990004_flw.jpeg', '2025-11-24 13:13:24.317646'),
(40, 43, 'photo', '1764071883_squareprofile.png', '2025-11-25 11:58:03.955488'),
(41, 44, 'photo', '1764072490_nature.jpeg', '2025-11-25 12:08:10.610042'),
(42, 45, 'photo', '1764155503_metaliri5.jpg', '2025-11-26 11:11:43.630568'),
(43, 46, 'photo', '1764157201_metaliri1.jpg', '2025-11-26 11:40:01.256274'),
(44, 47, 'photo', '1764157300_metaliri2.jpg', '2025-11-26 11:41:40.673142');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `content`, `views`, `created_at`) VALUES
(38, 12, 'kjo eshte nje foto e slider2', '<p>kjo eshte nje foto e slider1 gfjf</p>', 10, '2025-11-13 08:18:21.366652'),
(39, 12, 'slider2', '<p>slider 2 per testim</p>', 0, '2025-11-13 14:28:39.308906'),
(41, 12, 'testi i ri', '', 0, '2025-11-24 13:12:45.577342'),
(42, 12, 'testiii', '<p>hgbvgghgggg</p>', 0, '2025-11-24 13:13:24.314921'),
(43, 12, 'foto me square profile', '<p>kjo eshte nje testim duke perdorur foto profile square</p>', 0, '2025-11-25 11:58:03.950972'),
(44, 12, 'kkkkk123123', '<p>klklklklklklkl</p>', 0, '2025-11-25 12:08:10.605287'),
(45, 13, 'postim i ri', '<p>ky eshte nje postim i ri per karrika</p>', 0, '2025-11-26 11:11:43.617883'),
(46, 13, 'tavoline', '<p>tavolinenennenee</p>', 0, '2025-11-26 11:40:01.252809'),
(47, 13, 'klklkl', '<p>hjgkugkjbiugbjnk</p>', 0, '2025-11-26 11:41:40.671008');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(50) DEFAULT 'avatar.png',
  `role` enum('admin','guest') NOT NULL DEFAULT 'guest'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `bio`, `profile_image`, `role`) VALUES
(8, 'Sara Keqmezi', 'sarekeqmezi@gmail.com', '$2y$10$alyRyph.WC3zLPxrfZu/w.BUX56OgtVHZmi4xZXnarR9PY0vnjdgW', NULL, 'avatar.png', 'guest'),
(9, 'Sara Sara', 'saresare@gmail.com', '$2y$10$5IsswnfgHO2nc9Jx2Yl.T.xCqOPlW7O0RSsOfIdatXfl.n3wp5Fee', '123', '1762337342_image.png', 'guest'),
(10, 'test', 'test@test.com', '$2y$10$hkZhp9BUk4IAlHgj1DcEveye2aiAvSOGwEWbWwhPZKNzePtypT0Ea', NULL, 'avatar.png', 'guest'),
(11, 'test', 'test@example.com', '$2y$10$UAHEGjh83FZrg6E.7CXjOuS24wGVv0CS6gaR2DVc22qvN/UJ8b9Tm', 'saratest', '1762350761_1762340168_123.png', 'guest'),
(12, 'Sara Sara16', 'sara16@16.com', '$2y$10$8nUXf4hUC.OgvH0N4ScZ0.2qAaaPq9MFk6QlH30GmNxtAU353d046', 'testi testi per updatr te profile ', '1764071741_squareprofile.png', 'guest'),
(13, 'test', 'test1612@gmail.com', '$2y$10$PR9cOkw391/w/B2Zcv05deqC/YAOxLLLjFuHrD2otUTAiUox8.vAu', NULL, 'avatar.png', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_post`
--
ALTER TABLE `category_post`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `category_post_post_id_posts_idx` (`post_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_users_idx` (`user_id`),
  ADD KEY `comments_post_id_posts_idx` (`post_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_post_id_posts_idx` (`post_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `title_index` (`title`),
  ADD KEY `posts_user_id_users_idx` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `category_post`
--
ALTER TABLE `category_post`
  ADD CONSTRAINT `category_post_category_id_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `category_post_post_id_posts` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_post_id_posts` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `comments_user_id_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_post_id_posts` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_user_id_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
