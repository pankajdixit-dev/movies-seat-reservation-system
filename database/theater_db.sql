-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2020 at 09:57 AM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.2.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `theater_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(30) NOT NULL,
  `movie_id` int(30) NOT NULL,
  `ts_id` int(30) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `qty` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `movie_id`, `ts_id`, `lastname`, `firstname`, `contact_no`, `qty`, `date`, `time`) VALUES
(1, 1, 4, 'Sharma', 'Rahul', '+91 98765 43210', 2, '2026-11-30', '18:30:00'),
(2, 8, 2, 'Verma', 'Pooja', '+91 98112 34567', 3, '2026-11-30', '21:00:00'),
(3, 7, 3, 'Kapoor', 'Aditya', '+91 99201 88321', 1, '2026-12-01', '15:15:00'),
(4, 4, 5, 'Patel', 'Ananya', '+91 97234 11223', 4, '2026-12-01', '19:45:00'),
(5, 5, 1, 'Singh', 'Vikram', '+91 98300 77654', 2, '2026-12-02', '12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(30) NOT NULL,
  `title` text NOT NULL,
  `cover_img` text NOT NULL,
  `description` text NOT NULL,
  `duration` float NOT NULL,
  `date_showing` date NOT NULL,
  `end_date` date NOT NULL,
  `trailer_yt_link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `cover_img`, `description`, `duration`, `date_showing`, `end_date`, `trailer_yt_link`) VALUES
(1, 'The Matrix', '1600221180_matrix.jpg', 'A computer hacker learns from mysterious rebels about the true nature of his reality.', 2.5, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=vKQi3bBA1y8'),
(4, 'The Wolf of Wall Street', '1600221240_img 2.jpg', 'Based on the true story of Jordan Belfort, from his rise to a wealthy stock-broker to his fall.', 3.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=iszwuX1AK6A'),
(5, 'Greatest Showman', '1600221900_images.jpg', 'Celebrates the birth of show business and tells of a visionary who created a spectacle.', 3, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=AXCTMGYUg9A'),
(6, 'Jaws', '1600221900_download.jpg', 'When a killer shark unleashes chaos on a beach community, heroes embark on an epic hunt.', 2.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=U1Fu_sZ744A'),
(7, 'Extractions', '1600222080_extraction-20200423134825-19294.jpg', 'Tyler Rake, a fearless mercenary, embarks on a deadly extraction in Dhaka.', 3, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=L6P3nI6VnlY'),
(8, 'Avengers End Game', '1600222200_avengersendgame-20190417122917-18221.jpg', 'The universe is in ruins. The remaining Avengers assemble once more to reverse Thanos actions.', 3, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=TcMBFSGVi1c'),
(9, 'White House Down', '1600237980_download (1).jpg', 'A Capitol police officer springs into action to save his daughter and protect the president.', 3, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=4AXbiCPhXTo');

-- --------------------------------------------------------

--
-- Table structure for table `theater`
--

CREATE TABLE `theater` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `theater`
--

INSERT INTO `theater` (`id`, `name`) VALUES
(1, 'Audi 1 - IMAX 3D Laser'),
(2, 'Audi 2 - Dolby Atmos 7.1'),
(3, 'Audi 3 - 4DX Dynamic VIP'),
(4, 'Audi 4 - Director\'s Cut');

-- --------------------------------------------------------

--
-- Table structure for table `theater_settings`
--

CREATE TABLE `theater_settings` (
  `id` int(30) NOT NULL,
  `theater_id` int(30) NOT NULL,
  `seat_group` varchar(250) NOT NULL,
  `seat_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `theater_settings`
--

INSERT INTO `theater_settings` (`id`, `theater_id`, `seat_group`, `seat_count`) VALUES
(1, 1, 'VIP Lounge', 25),
(2, 2, 'Box 1', 20),
(3, 2, 'Box 2', 30),
(4, 1, 'Box 1', 30),
(5, 1, 'Box 2', 30),
(6, 3, 'Motion Pods A', 24),
(7, 3, 'Motion Pods B', 24),
(8, 4, 'Royal Suites', 16);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`) VALUES
(1, 'Administrator', 'admin', 'admin123'),
(2, 'Rajesh Verma (Cinema Manager)', 'manager', 'manager123'),
(3, 'Priya Sharma (Ticketing Staff)', 'staff', 'staff123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theater`
--
ALTER TABLE `theater`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theater_settings`
--
ALTER TABLE `theater_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `theater`
--
ALTER TABLE `theater`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `theater_settings`
--
ALTER TABLE `theater_settings`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
