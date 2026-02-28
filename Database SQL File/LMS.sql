-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2024 at 05:04 PM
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
-- Database: `LMS`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `address`, `phone`) VALUES
(2, 'jibon', '$2y$10$E0lVyIUGhTn7dW6/VvbdZ.1CcBOcMtFiE07dquKsR.48NZtAUvU2.', 'wallah@gmail.com', '13 Wallah Street', '0428574855'),
(3, 'we', '$2y$10$5YBJOSYcWnjIcCbRMy9fau77i2JdPS1.U2HzAdKX85Oq0/bYhoTN6', 'we@gmail.com', 'we', '111'),
(4, 'den', '$2y$10$k0dN5kPkrc6FcKc5yv0CxuOTPWIqMR36Me0RfbFt7DJLJ8obkZZMS', 'den@gmail.com', 'den1', '222'),
(5, 'Rabgay', '$2y$10$Vsu3eLQP04xEJS2Ur2HZruAZ9abZ4AdeeKhx77H7fJBCGo4GRBdQO', 'rab@gmail.com', 'RA', '333');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(255) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `availability` int(255) NOT NULL,
  `author` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `book_name`, `details`, `image`, `year`, `availability`, `author`) VALUES
(2, 'Software Engineering', 'XYZ', 'images/1725718784.png', '2000', 4, 'Jibon'),
(3, 'Cloud Computing', 'XYZ', '', '2001', 0, 'Tenzin'),
(5, 'Database Systems', 'XYZ', '1726541306.jpg', '2004', 2, 'Rabgay'),
(6, 'Big Data', 'XYZ', '1726667710.jpg', '2001', 5, 'Tenzin');

--
-- Triggers `book`
--
DELIMITER $$
CREATE TRIGGER `update_availability` AFTER UPDATE ON `book` FOR EACH ROW BEGIN
UPDATE reservation
    SET quantity = (
        SELECT availability
        FROM book
        WHERE book_name = reservation.reserved_for
    )
    WHERE reserved_for = reservation.reserved_for;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `issued_books`
--

CREATE TABLE `issued_books` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issued_to` varchar(255) NOT NULL,
  `issued_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issued_books`
--

INSERT INTO `issued_books` (`id`, `book_id`, `issued_to`, `issued_date`, `return_date`, `status`) VALUES
(3, 6, '111', '2024-09-19', '2024-10-03', '1'),
(4, 2, '123', '2024-09-19', '2024-10-03', '1');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `id` int(255) NOT NULL,
  `reserved_by` varchar(255) NOT NULL,
  `reserved_for` varchar(255) NOT NULL,
  `quantity` int(255) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`id`, `reserved_by`, `reserved_for`, `quantity`, `status`) VALUES
(11, '111', 'Big Data', 5, 2),
(12, '123', 'Software Engineering', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `address`, `email`, `phone`, `student_id`, `password`) VALUES
(2, 'Jibon Deb', '70/39 Benjamin way, ACT', 'debjibon827@gmail.com', '0426232855', 'CIHE23238', '$2y$10$IvCMAQMIDhq.PW6.oQ2g8.3WVz8/e4dIGcORB9E6ilUnuFqbQr.C.'),
(3, 'Admin', '13 Wallah Street', 'wallah@gmail.com', '0428574855', 'CIHE23237', '$2y$10$Qswd1TSqHz4MYE6i.Pcwl.vfyF6TNqK1vqZDeM5n.trcwTglIaAsO'),
(4, 'Admin', '13 Wallah Street', 'wallah@gmail.com', '0428574855', 'CIHE23236', '$2y$10$g7eVqEq/EWM9k27LMfYsBe3vuQ.Ih3EgxejB.tYRbmRsIxNEjRa0u'),
(7, 'ben', 'ben10', 'ben@gmail.com', '123', '123', '$2y$10$FKwHmtus/NzdKWqvtuH6DeK7ovlQRjE6ezPK4Bb6kk5qiEbZYtfzq'),
(8, 'Ten', 'ten1', 'ten@gmail.com', '1234', '1234', '$2y$10$jilGgIYUDiRnckCt/xqr0eHgL9sG1WbRbMRidVJmBFOCSTqTpTrja'),
(9, 'Tenzin', '5A', 'tenr@gmail.com', '122', '111', '$2y$10$2/A6R9YNgUKFhXXme8M0POg/8D9zPKOUGB5RboEbM8LFEwpyOaG3G');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `book_name` (`book_name`);

--
-- Indexes for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `res` (`reserved_for`),
  ADD KEY `res2` (`reserved_by`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `issued_books`
--
ALTER TABLE `issued_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `issued_books`
--
ALTER TABLE `issued_books`
  ADD CONSTRAINT `issued_books_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `book` (`id`);

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `res` FOREIGN KEY (`reserved_for`) REFERENCES `book` (`book_name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `res2` FOREIGN KEY (`reserved_by`) REFERENCES `user` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
