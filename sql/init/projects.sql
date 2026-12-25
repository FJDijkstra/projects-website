-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Aug 15, 2022 at 05:57 PM
-- Server version: 5.7.39
-- PHP Version: 8.0.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projects`
--

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `points` int NOT NULL,
  `buzzer_session` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `buzzer_sessions`
--

CREATE TABLE `buzzer_sessions` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `buzzer`
--

CREATE TABLE `buzz` (
  `id` int(11) NOT NULL,
  `team` int(11) NOT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT '0',
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `counters`
--

CREATE TABLE `counters` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `value` int(11) NOT NULL DEFAULT '0',
  `visibility` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role`int(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `maze_data`
--
CREATE TABLE `maze_data` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `highscore` int(11) NOT NULL,
  `completions` int(11) NOT NULL,
  `biggest` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Table structure for table `memory_data`
--
CREATE TABLE `memory_data` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `highscore` int(11) NOT NULL,
  `completions` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buzzer_sessions`
--
ALTER TABLE `buzzer_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buzz`
--
ALTER TABLE `buzz`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buzz_team` (`team`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counters`
--
ALTER TABLE `counters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maze_data`
--
ALTER TABLE `maze_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memory_data`
--
ALTER TABLE `memory_data`
  ADD PRIMARY KEY (`id`);

--
-- Unique constraint for table `users`
--
ALTER TABLE `users`
  ADD UNIQUE (username);

--
-- Unique constraint for table `counters`
--
 ALTER TABLE `counters`
  ADD UNIQUE (name);
  
--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buzzer_sessions`
--
ALTER TABLE `buzzer_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buzz`
--
ALTER TABLE `buzz`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `counters`
--
ALTER TABLE `counters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maze_data`
--
ALTER TABLE `maze_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `memory_data`
--
ALTER TABLE `memory_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for table `buzz`
--
ALTER TABLE `buzz`
  ADD CONSTRAINT `buzz_team` FOREIGN KEY (`team`) REFERENCES `teams` (`id`);

--
-- Constraints for table `buzzer_sessions`
--
ALTER TABLE `buzzer_sessions`
  ADD CONSTRAINT `buzzer_sessions_user` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_buzzer_session` FOREIGN KEY (`buzzer_session`) REFERENCES `buzzer_sessions` (`id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_user` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

--
-- Constraints for table `counters`
--
ALTER TABLE `counters`
  ADD CONSTRAINT `counters_user` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

--
-- Constraints for table `maze_data`
--
ALTER TABLE `maze_data`
  ADD CONSTRAINT `maze_data_user` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

--
-- Constraints for table `memory_data`
--
ALTER TABLE `memory_data`
  ADD CONSTRAINT `memory_data_user` FOREIGN KEY (`user`) REFERENCES `users` (`id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
