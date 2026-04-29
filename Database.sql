-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 02:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `comment`, `created_at`, `username`) VALUES
(1, 1, 'Aryan', '2026-03-31 11:57:31', NULL),
(2, 1, 'by Aryan Pratap Singh', '2026-03-31 11:58:00', NULL),
(3, 1, 'Aryan', '2026-04-05 06:05:45', 'Aryan23');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `username`) VALUES
(1, 7, 'Aryan23');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `likes` int(11) DEFAULT 0,
  `author` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `image`, `category`, `created_at`, `likes`, `author`) VALUES
(1, 'My First Blog', 'This is my first blog project. I am building something amazing.', 'test.jpg', 'Technology', '2026-03-31 10:50:35', 2, 'Aryan23'),
(2, 'Future of AI', 'AI is transforming the world rapidly. it is changing industries and human life.', 'AI.jpg', 'Technology', '2026-04-05 06:48:17', 0, 'Aryan23'),
(4, 'How to Stay Mentally Strong in a World That Tests You Every Day', '🧠 Introduction\r\nLife doesn’t always go the way we expect. There are moments of rejection, loneliness, pressure, and self-doubt that can shake even the strongest individuals. Mental strength is not about never feeling weak—it’s about learning how to stand back up every time life knocks you down.\r\n\r\nBeing mentally strong means staying calm in chaos, believing in yourself when no one else does, and continuing forward even when the path feels uncertain.\r\n\r\n🌧️ Accept That Struggles Are Part of Life\r\n\r\nEveryone faces difficulties. Pain, failure, and rejection are not signs that you are weak—they are signs that you are human.\r\n\r\nInstead of asking “Why is this happening to me?”, try asking:\r\n👉 “What is this teaching me?”\r\n\r\nAcceptance is the first step toward strength.\r\n\r\n💭 Control Your Thoughts\r\nYour mind can be your greatest ally or your worst enemy. Negative thoughts can drain your energy and confidence, while positive thinking can empower you.\r\n\r\nPractice:\r\n\r\nReplacing self-doubt with self-belief\r\n\r\nAvoiding overthinking\r\n\r\nFocusing on solutions instead of problems\r\n\r\nWhat you think repeatedly becomes your reality.\r\n\r\n🧍‍♂️ Learn to Be Comfortable Alone\r\nOne of the strongest traits a person can develop is the ability to be alone without feeling lonely.\r\n\r\nWhen you are comfortable with yourself:\r\n\r\nYou don’t depend on others for happiness\r\n\r\nYou gain clarity in your thoughts\r\n\r\nYou build true self-confidence\r\n\r\nSolitude is not emptiness—it is growth.\r\n', 'Men.jpg', 'Mental', '2026-04-05 07:00:47', 0, 'Aryan23'),
(7, 'The Future of Web Development: How Technology is Changing the Digital World', '🚀 Introduction\r\nWeb development has evolved rapidly over the past decade. What started as simple static web pages has now transformed into highly interactive, dynamic, and intelligent web applications. Today, websites are no longer just platforms for information—they are powerful tools that drive businesses, connect people, and shape digital experiences.\r\n🌐 The Rise of Modern Web Technologies\r\nModern web development is powered by technologies like HTML5, CSS3, JavaScript, and backend frameworks. These tools allow developers to build responsive and user-friendly websites that work seamlessly across devices.\r\nFrameworks such as React, Angular, and Vue have made development faster and more efficient. They help in creating reusable components and managing complex user interfaces with ease.\r\n⚡ Importance of Responsive Design\r\nIn today’s mobile-first world, responsive design is no longer optional—it is essential. A responsive website automatically adjusts its layout based on the screen size of the device being used.\r\nThis ensures:\r\nBetter user experience\r\nHigher engagement\r\nImproved SEO rankings\r\n🔐 Security in Web Development\r\nWith increasing cyber threats, security has become a critical aspect of web development. Developers must ensure that user data is protected from unauthorized access.\r\nSome common practices include:\r\nUsing secure authentication systems\r\nPreventing SQL injection attacks\r\nEncrypting sensitive data\r\n☁️ Role of Cloud Computing\r\nCloud computing has revolutionized how websites are hosted and managed. Instead of relying on local servers, developers now use cloud platforms to store data and run applications.\r\nBenefits include:\r\nScalability\r\nReliability\r\nCost efficiency\r\n🤖 Future Trends in Web Development\r\nThe future of web development is exciting and full of possibilities. Some emerging trends include:\r\nArtificial Intelligence integration\r\nProgressive Web Apps (PWAs)\r\nVoice search optimization\r\nAdvanced UI/UX design\r\nThese innovations will continue to make websites smarter and more interactive.\r\n🎯 Conclusion\r\nWeb development is constantly evolving, and staying updated with the latest technologies is essential for success. Whether you are a beginner or an experienced developer, learning and adapting to new trends will help you build better and more efficient web applications.\r\nThe digital world is growing—and web development is at the heart of it.', 'Web.jpg', 'Technology', '2026-04-05 14:30:02', 3, 'Vivek45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `bio` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `bio`, `image`) VALUES
(1, 'Aryan23', 'Aryan@2005', 'admin', NULL, NULL),
(2, 'Raj44', 'Raj@2005', 'admin', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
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
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
