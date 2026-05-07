-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 10:54 PM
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
-- Database: `movie_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `show_id` int(11) DEFAULT NULL,
  `seats` text DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `status` enum('booked','cancelled') DEFAULT 'booked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `show_id`, `seats`, `total_price`, `class`, `status`) VALUES
(1, 2, 1, 'A1,A2', 400.00, 'gold', 'booked'),
(2, 2, 1, 'a1', 200.00, 'gold', 'booked'),
(3, 2, 1, 'r', 200.00, 'gold', 'booked'),
(4, 4, 2, 'a1', 300.00, 'platinum', 'booked'),
(5, 4, 2, 'a2', 300.00, 'box', 'booked'),
(6, 4, 2, 'a1', 200.00, 'gold', 'booked'),
(7, 6, 2, 'a1', 100.00, 'gold', 'booked'),
(8, 7, 1, 'B1', 100.00, 'gold', 'booked'),
(10, 9, 1, 'B2', 100.00, 'gold', 'booked'),
(11, 10, 5, 'a1', 200.00, 'gold', 'booked'),
(12, 11, 9, 'r', 200.00, 'gold', 'booked'),
(13, 12, 1, 'a2', 200.00, 'gold', 'booked'),
(14, 10, 4, 'a2', 300.00, 'gold', 'booked'),
(15, 9, 4, 'A11', 150.00, 'gold', 'booked'),
(16, 9, 3, 'Z1', 200.00, 'gold', 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `trailer_url` varchar(500) DEFAULT NULL,
  `poster` varchar(500) DEFAULT NULL,
  `rating` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `trailer_url`, `poster`, `rating`) VALUES
(1, 'Avengers', 'Superheroes save the world!', 'https://www.youtube.com/embed/TcMBFSGVi1c', 'assets/images/avengers.jpg', 4.5),
(2, 'Inception', 'Dreams and reality', 'https://www.youtube.com/embed/hstBN0Qkqhc', 'assets/images/inception.jpg', 4.8),
(5, 'The Crown', 'The life of Queen Elizabeth II', 'https://www.youtube.com/embed/JWtnJjn6ng0', 'assets/images/crown.jpg', 4.9),
(6, 'The Princess', 'The story of Princess Diana', 'https://www.youtube.com/embed/0FnhMRPbqy0', 'assets/images/princess.jpg', 5),
(7, 'Titanic', 'Romantic adventure film', 'https://www.youtube.com/embed/LuPB43YSgCs', 'assets/images/titanic.jpg', 4.9),
(8, 'Interstellar', 'Love transcends time and place', 'https://www.youtube.com/embed/zSWdZVtXT7E', 'assets/images/interstellar.jpg', 3),
(9, 'Harry Potter and the Sorcerer\'s Stone', 'The most loyal film adaptation of a book', 'https://www.youtube.com/embed/VyHV0BRtdxo', 'assets/images/harrypotter.jpg', 3.8),
(10, 'Lost in Love', 'Contemporary romance, overcoming anxieties, and finding love', 'https://www.youtube.com/embed/CqTGjC4RExk', 'assets/images/lostinlove.jpg', 3.5),
(11, 'Destined At Christmas', 'Black Friday meet cute', 'https://www.youtube.com/embed/pFfKNRwTAi4', 'assets/images/destinedatchristmas.jpg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `movie_id`, `user_id`, `review_text`, `rating`) VALUES
(1, 1, 2, 'Amazing movie!', 5),
(2, 2, 2, 'Mind-blowing!', 4),
(3, 5, 2, 'Acting at its finest', 5),
(4, 2, 9, 'Nice movie.', 4),
(5, 11, 7, 'Superb!!!', 4);

-- --------------------------------------------------------

--
-- Table structure for table `seat_availability`
--

CREATE TABLE `seat_availability` (
  `id` int(11) NOT NULL,
  `show_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat_availability`
--

INSERT INTO `seat_availability` (`id`, `show_id`, `seat_number`, `status`) VALUES
(1, 2, 'a1', 'booked'),
(2, 1, 'B1', 'booked'),
(3, 1, 'B2', 'booked'),
(4, 5, 'a1', 'booked'),
(5, 9, 'r', 'booked'),
(6, 1, 'a2', 'booked'),
(7, 4, 'a2', 'booked'),
(8, 4, 'A11', 'booked'),
(9, 3, 'Z1', 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) DEFAULT NULL,
  `theater_id` int(11) DEFAULT NULL,
  `show_date` date DEFAULT NULL,
  `show_time` time DEFAULT NULL,
  `gold_price` decimal(10,2) DEFAULT NULL,
  `platinum_price` decimal(10,2) DEFAULT NULL,
  `box_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`id`, `movie_id`, `theater_id`, `show_date`, `show_time`, `gold_price`, `platinum_price`, `box_price`) VALUES
(1, 1, 1, '2026-01-12', '18:00:00', 200.00, 300.00, 500.00),
(2, 2, 2, '2026-01-12', '20:00:00', 250.00, 350.00, 600.00),
(3, 5, 3, '2026-01-14', '17:00:00', 400.00, 500.00, 600.00),
(4, 6, 4, '2026-01-16', '21:00:00', 300.00, 400.00, 500.00),
(5, 7, 5, '2026-01-20', '19:00:00', 200.00, 350.00, 600.00),
(6, 8, 6, '2026-01-21', '18:00:00', 500.00, 600.00, 700.00),
(7, 8, 7, '2026-01-25', '16:00:00', 180.00, 240.00, 300.00),
(8, 9, 8, '2026-01-25', '17:00:00', 400.00, 600.00, 900.00),
(9, 10, 9, '2026-01-30', '20:00:00', 200.00, 260.00, 360.00),
(10, 11, 10, '2026-01-30', '22:00:00', 500.00, 580.00, 700.00),
(11, 11, 10, '2026-01-12', '18:00:00', 200.00, 300.00, 500.00),
(12, 1, 1, '2026-01-15', '14:00:00', 200.00, 300.00, 500.00),
(14, 1, 2, '2026-01-12', '19:00:00', 600.00, 500.00, 550.00),
(15, 2, 4, '2026-01-12', '17:30:00', 600.00, 680.00, 700.00),
(16, 5, 5, '2026-01-14', '21:30:00', 400.00, 500.00, 600.00),
(17, 6, 8, '2026-01-16', '20:30:00', 700.00, 780.00, 800.00),
(18, 7, 7, '2026-01-20', '00:30:00', 700.00, 800.00, 750.00);

-- --------------------------------------------------------

--
-- Table structure for table `theaters`
--

CREATE TABLE `theaters` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theaters`
--

INSERT INTO `theaters` (`id`, `name`, `location`, `capacity`) VALUES
(1, 'IMAX ', 'New Jersey', 500),
(2, 'Bantam Cinema', 'Bantam', 400),
(3, 'Apollo Theatre', 'Shaftesbury Avenue', 1000),
(4, 'CMX CineBistro', 'Tampa,Florida\r\n', 1500),
(5, 'TCL Chinese', 'Los Angeles', 600),
(6, 'Branson\'s IMAX', 'Branson,US', 500),
(7, 'Charleston Music Hall', 'South Carolina', 1200),
(8, 'Coolidge Corner', 'Harvard St,Bookline', 400),
(9, 'IPIC Boca Raton', 'Florida', 700),
(10, 'AMC Disney', 'Florida', 900),
(11, 'Fox Theater', 'Arizona', 300),
(12, 'Park Plaza', 'South Carolina', 400);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `age`, `role`) VALUES
(2, 'Admin User', 'admin@example.com', '$2y$10$tnK7g61P1mc1W7EoS0VCG.iSu9ub3N5rD0vHSptbXwJbU2naIrI1K', 30, 'admin'),
(3, 'merry', 'user@example.com', '$2y$10$zWp2Opn1.VJqqodPJ8tfQOOQYp1nin588uUuBhRfX6/0D12JTHR3C', 25, 'user'),
(4, 'sana', 'sana@gmail.com', '$2y$10$WwTMz0jCZuMIKYH4KoORlueXAwAmYeONqsmfP8IjEIG691I/cAxlG', 12, 'user'),
(6, 'rose', 'rose@gmail.com', '$2y$10$07ZsJbmnl4zwf2.znjKRR.xYX6uEH7Wf3lCYxcphlO5RuLtsYkE8W', 5, 'user'),
(7, 'lucy', 'lucy@gmail.com', '$2y$10$LNu2IdNjEyLpy8kXie3VWu1BzyWiKV9GkuOj2fVC7dWg83bmjLd3m', 6, 'user'),
(9, 'lucygrace', 'lucygrace@gmail.com', '$2y$10$PM/xh/.ukh4KzPgbFgJl4e22Vx5FCTXjOhiBfXMojQsF02Zq489lm', 7, 'user'),
(10, 'rosemerry', 'rosemerry@gmail.com', '$2y$10$ar24Pz4smJtT4dADiJemAenx.pQL2ByyFC9W1tdGzCPJM58uNmDli', 15, 'user'),
(11, 'alexandar', 'alexandar@gmail.com', '$2y$10$X7Hcf0NzNA0ATeeozn5GtebqDtR5hG57LqkI9fTmArYiKAD5KSh7a', 55, 'user'),
(12, 'aina', 'aina@gmail.com', '$2y$10$MY8o0AKy8RlhhcHEPaYHTeLeM5X.XO.p4t1YYtA1.KcDK3vUmIUn6', 22, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `show_id` (`show_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `seat_availability`
--
ALTER TABLE `seat_availability`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `theater_id` (`theater_id`);

--
-- Indexes for table `theaters`
--
ALTER TABLE `theaters`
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `seat_availability`
--
ALTER TABLE `seat_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `theaters`
--
ALTER TABLE `theaters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`show_id`) REFERENCES `shows` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `shows`
--
ALTER TABLE `shows`
  ADD CONSTRAINT `shows_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`),
  ADD CONSTRAINT `shows_ibfk_2` FOREIGN KEY (`theater_id`) REFERENCES `theaters` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
