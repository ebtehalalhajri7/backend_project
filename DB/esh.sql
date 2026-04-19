-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 06 فبراير 2025 الساعة 05:29
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `esh`
--

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `categories_name` varchar(250) NOT NULL,
  `categories_id` int(11) NOT NULL,
  `categories_img` varchar(255) NOT NULL,
  `categories_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`categories_name`, `categories_id`, `categories_img`, `categories_active`) VALUES
('القرآن الكريم', 41, '5.png', 1),
('محمد متولي الشعراوي', 42, 'p22.png', 1),
('أدعية', 43, 'p3.png', 1);

-- --------------------------------------------------------

--
-- بنية الجدول `describe_categories`
--

CREATE TABLE `describe_categories` (
  `describe_categories_img` text NOT NULL,
  `describe_categories_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `describe_categories_name` varchar(255) NOT NULL,
  `describe_categories_file` text NOT NULL,
  `categories_id` int(11) NOT NULL,
  `describe_categories_id` int(11) NOT NULL,
  `describe_categories_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `describe_categories`
--

INSERT INTO `describe_categories` (`describe_categories_img`, `describe_categories_date`, `describe_categories_name`, `describe_categories_file`, `categories_id`, `describe_categories_id`, `describe_categories_active`) VALUES
('1.jpg', '2025-02-05 21:00:00', 'المنشاوي', '1.jpg', 41, 13, 1),
('2.jpg', '2025-02-05 21:00:00', 'عبد الباسط عبد الصمد', '2.jpg', 41, 14, 1),
('3.jpg', '2025-02-05 21:00:00', 'الحصري', '3.jpg', 41, 15, 1),
('4.jpg', '2025-02-05 21:00:00', 'العفاسي', '4.jpg', 41, 16, 1),
('p22.png', '2025-02-05 21:00:00', 'قصص الأنبياء', 'p22.png', 42, 17, 1),
('p22.png', '2025-02-05 21:00:00', 'الدين و الحياة', 'p22.png', 42, 18, 1),
('p22.png', '2025-02-05 21:00:00', 'أركان الإسلام', 'p22.png', 42, 19, 1),
('p22.png', '2025-02-05 21:00:00', 'قصص القرآن', 'p22.png', 42, 20, 1),
('p22.png', '2025-02-05 21:00:00', 'السيرة النبوية', 'p22.png', 42, 21, 1),
('p22.png', '2025-02-05 21:00:00', 'محاضرات و خطب', 'p22.png', 42, 22, 1),
('p22.png', '2025-02-05 21:00:00', 'كتب الشعراوي', 'p22.png', 42, 23, 1),
('12.jpg', '2025-02-05 21:00:00', 'علي جابر', '12.jpg', 41, 24, 1),
('8.jpg', '2025-02-05 21:00:00', 'محمد أيوب', '8.jpg', 41, 25, 1),
('13.jpg', '2025-02-05 21:00:00', 'فارس عباد', '13.jpg', 41, 26, 1),
('11.jpg', '2025-02-05 21:00:00', 'ياسر الدوسري', '11.jpg', 41, 27, 1),
('14.jpg', '2025-02-05 21:00:00', 'القريطي', '14.jpg', 41, 28, 1),
('16.jpg', '2025-02-05 21:00:00', 'محمد حسين عامر', '16.jpg', 41, 30, 1),
('15.jpg', '2025-02-05 21:00:00', 'الحذيفي', '15.jpg', 41, 31, 1),
('10.jpg', '2025-02-05 21:00:00', 'السديس', '10.jpg', 41, 32, 1),
('7.jpg', '2025-02-05 21:00:00', 'سعود الشريم', '7.jpg', 41, 33, 1),
('9.jpg', '2025-02-05 21:00:00', 'خالد الجليل', '9.jpg', 41, 34, 1),
('5.jpg', '2025-02-05 21:00:00', 'أحمد العجمي', '5.jpg', 41, 35, 1),
('6.jpg', '2025-02-05 21:00:00', 'أبو بكر الشاطري', '6.jpg', 41, 36, 1);

-- --------------------------------------------------------

--
-- بنية الجدول `describe_page`
--

CREATE TABLE `describe_page` (
  `describe_page_id` int(11) NOT NULL,
  `describe_page_name` varchar(255) NOT NULL,
  `describe_page_description` text NOT NULL,
  `describe_page_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `describe_page`
--

INSERT INTO `describe_page` (`describe_page_id`, `describe_page_name`, `describe_page_description`, `describe_page_active`) VALUES
(6, 'اسلام كوم', 'موقع لتحميل القرآن الكريم بأصوات مختلفة مع العديد من محاضرات الشيخ محمد متولي الشعراوي', 1),
(8, 'من نحن', 'موقع لتحميل العديد من قراءات القرآن الكريم للعديد من القراء على هيئة ملفات مضغوطة', 1);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_name` varchar(250) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_email` text NOT NULL,
  `user_password` varchar(250) NOT NULL,
  `user_birthday` date NOT NULL,
  `user_profile` text NOT NULL,
  `user_active` tinyint(4) NOT NULL DEFAULT 1,
  `user_privilege` tinyint(4) NOT NULL,
  `user_gender` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_name`, `user_id`, `user_email`, `user_password`, `user_birthday`, `user_profile`, `user_active`, `user_privilege`, `user_gender`) VALUES
('esh123', 29, 'esh123@gmail.com', '$2y$10$St3A2HrzQNDoGSHLskcASO.CHg.qw42erfdNR8q.YPJTo12ebELHK', '2025-02-13', '../uploads/67a42e79b5db7.png', 1, 1, 'f'),
('zahrah', 32, 'zahrah123@gmail.com', '$2y$10$yMPEq4FjIZK6U7oSL028dOTre6B9wqkck8ndFMAc/6KzZJG/gKi96', '2025-02-12', '', 1, 0, 'f');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categories_id`);

--
-- Indexes for table `describe_categories`
--
ALTER TABLE `describe_categories`
  ADD PRIMARY KEY (`describe_categories_id`),
  ADD KEY `categories_id` (`categories_id`);

--
-- Indexes for table `describe_page`
--
ALTER TABLE `describe_page`
  ADD PRIMARY KEY (`describe_page_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `login_email` (`user_email`) USING HASH;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `describe_categories`
--
ALTER TABLE `describe_categories`
  MODIFY `describe_categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `describe_page`
--
ALTER TABLE `describe_page`
  MODIFY `describe_page_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `describe_categories`
--
ALTER TABLE `describe_categories`
  ADD CONSTRAINT `describe_categories_ibfk_1` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`categories_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
