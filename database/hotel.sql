-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 08, 2025 at 09:27 AM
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
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_aboutus`
--

CREATE TABLE `tbl_about_aboutus` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `HIL_TEXT` varchar(100) NOT NULL,
  `PARA1` text NOT NULL,
  `PARA2` text NOT NULL,
  `IMAGE1` varchar(120) NOT NULL,
  `ALT_NAME1` varchar(100) NOT NULL,
  `IMAGE2` varchar(120) NOT NULL,
  `ALT_NAME2` varchar(100) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about_aboutus`
--

INSERT INTO `tbl_about_aboutus` (`ID`, `HIL_TEXT`, `PARA1`, `PARA2`, `IMAGE1`, `ALT_NAME1`, `IMAGE2`, `ALT_NAME2`, `RANDOM_ID`, `CREATED_AT`) VALUES
(7, 'Laid-back places for kindred spirits', 'Welcome to the best five-star resort hotel in New York. The experience elementum sesue the aucan vestibulum alesun usto in sapien rutrum volutan donec fermen.', 'Lorem ipsum quisque sodales miss in the varius drana miss turpis softtiton tellus in the fermen.', '../uploads/aboutus/sT9FBvxjdlDKgrgHLguBimage1about01.jpg', 'img1', '../uploads/aboutus/sT9FBvxjdlDKgrgHLguBimage2about02.jpg', 'img2', 'sT9FBvxjdlDKgrgHLguB', '2025-09-03 06:37:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_hero`
--

CREATE TABLE `tbl_about_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(200) NOT NULL,
  `ALT_NAME` varchar(100) NOT NULL,
  `SHORT_TITLE` varchar(100) NOT NULL,
  `TITLE` varchar(100) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about_hero`
--

INSERT INTO `tbl_about_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(11, '../uploads/aboutus/4Ig3zrxosdpzLfGAkcqsimage20.jpg', 'bannerimg', 'Rixos Luxury Hotel', 'About Hotel', 'b4A0xm7n5BZziLz0p6zM', '2025-09-03 06:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_services`
--

CREATE TABLE `tbl_about_services` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `PARA` text NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about_services`
--

INSERT INTO `tbl_about_services` (`ID`, `TITLE`, `PARA`, `RANDOM_ID`, `CREATED_AT`) VALUES
(1, 'Pick Up &amp; Drop', 'Lorem ipsum is simply dummy fermen.', 'Ttb1tXCxghf6v1WOzTnA', '2025-09-03 07:07:52'),
(2, 'Parking Space', 'Lorem ipsum is simply dummy fermen.', 'T5nXbGh6SsuGwGusQHyB', '2025-09-03 07:08:29'),
(3, 'Room Service', 'Lorem ipsum is simply dummy fermen.', 'hbNT1AV1WHYSkedPUeEh', '2025-09-03 07:08:49'),
(4, 'Swimming Pool', 'Lorem ipsum is simply dummy fermen.', 'oQxzBNZ7i6HqFbGJOGvW', '2025-09-03 07:09:09'),
(5, 'Fibre Internet', 'Lorem ipsum is simply dummy fermen.', 'e167rFpkFh9wUmLjs0yf', '2025-09-03 07:09:27'),
(6, 'Breakfast', 'Lorem ipsum is simply dummy fermen.', 'TlWbyIZbdWn5s8kAhJir', '2025-09-03 07:09:47');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_details`
--

CREATE TABLE `tbl_contact_details` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `ADDRESS_1` varchar(120) NOT NULL,
  `ADDRESS_2` varchar(120) NOT NULL,
  `CONTACT` varchar(12) NOT NULL,
  `MAP` varchar(1000) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_details`
--

INSERT INTO `tbl_contact_details` (`ID`, `ADDRESS_1`, `ADDRESS_2`, `CONTACT`, `MAP`, `RANDOM_ID`, `CREATED_AT`) VALUES
(3, 'Rixos Hotel, USA', '65 Broad st. 01234 NY. USA', '234 567 8910', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1573147.7480448114!2d-74.84628175962355!3d41.04009641088412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25856139b3d33%3A0xb2739f33610a08ee!2s1616%20Broadway%2C%20New%20York%2C%20NY%2010019%2C%20Amerika%20Birle%C5%9Fik%20Devletleri!5e0!3m2!1str!2str!4v1646760525018!5m2!1str!2str', '4IWRQE3nvqby1w81aMj5', '2025-09-03 10:27:22');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_hero`
--

CREATE TABLE `tbl_contact_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `SHORT_TITLE` varchar(120) NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_hero`
--

INSERT INTO `tbl_contact_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(2, '../uploads/contact/UE37sU8fN5MujdcN9CuRimagecontact.jpg', 'img1', 'Get in touch', 'Contact us', 'UE37sU8fN5MujdcN9CuR', '2025-09-03 10:16:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery_hero`
--

CREATE TABLE `tbl_gallery_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `SHORT_TITLE` varchar(120) NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery_hero`
--

INSERT INTO `tbl_gallery_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(3, '../uploads/gallery/ED06R7jaIZRwtPDhbiHgimage18.jpg', 'banner18', 'Luxury Resort Hotel', 'Image Gallery', 'ED06R7jaIZRwtPDhbiHg', '2025-09-03 09:38:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery_images`
--

CREATE TABLE `tbl_gallery_images` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE_1` varchar(120) NOT NULL,
  `ALT_NAME_1` varchar(120) NOT NULL,
  `IMAGE_2` varchar(120) NOT NULL,
  `ALT_NAME_2` varchar(120) NOT NULL,
  `IMAGE_3` varchar(120) NOT NULL,
  `ALT_NAME_3` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery_images`
--

INSERT INTO `tbl_gallery_images` (`ID`, `IMAGE_1`, `ALT_NAME_1`, `IMAGE_2`, `ALT_NAME_2`, `IMAGE_3`, `ALT_NAME_3`, `RANDOM_ID`, `CREATED_AT`) VALUES
(2, '../uploads/gallery/yLGmICoE2ekj6AKxGb2Vimage101.jpg', 'img1', '../uploads/gallery/yLGmICoE2ekj6AKxGb2Vimage202.jpg', 'img2', '../uploads/gallery/yLGmICoE2ekj6AKxGb2Vimage303.jpg', 'img3', 'yLGmICoE2ekj6AKxGb2V', '2025-09-03 09:51:12'),
(3, '../uploads/gallery/8hvu6BbQvn43qOUb0a1zimage104.jpg', 'img4', '../uploads/gallery/8hvu6BbQvn43qOUb0a1zimage205.jpg', 'img5', '../uploads/gallery/8hvu6BbQvn43qOUb0a1zimage306.jpg', 'img6', '8hvu6BbQvn43qOUb0a1z', '2025-09-03 09:51:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_home_hero`
--

CREATE TABLE `tbl_home_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `SHORT_TITLE` varchar(120) NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_home_hero`
--

INSERT INTO `tbl_home_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(2, '../uploads/home/TURLskQG2cCslt7ZNreuimagea.jpg', 'image1', 'Rixos Luxury Hotel', 'Enjoy a luxury experience', 'SSCre546k3cnq6dXGYZv', '2025-09-03 10:52:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_home_offers`
--

CREATE TABLE `tbl_home_offers` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_home_offers`
--

INSERT INTO `tbl_home_offers` (`ID`, `IMAGE`, `ALT_NAME`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(3, '../uploads/home/b6OL0Nt4JvWdXpENUg5kimage01.jpg', 'offers', 'Stay', 'b6OL0Nt4JvWdXpENUg5k', '2025-09-03 11:18:02'),
(4, '../uploads/home/rWAkq5IvbgM2ol0nx13eimage02.jpg', 'offers2', 'Dine', 'rWAkq5IvbgM2ol0nx13e', '2025-09-03 11:18:29'),
(5, '../uploads/home/YDIjqIIdMeqLpKfLvHMXimage03.jpg', 'offers3', 'Relax', 'YDIjqIIdMeqLpKfLvHMX', '2025-09-03 11:18:48'),
(6, '../uploads/home/nLdtDgQmmnE90BinEuQRimage04.jpg', 'offers4', 'Weddings', 'nLdtDgQmmnE90BinEuQR', '2025-09-03 11:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_logins`
--

CREATE TABLE `tbl_logins` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `USERNAME` varchar(50) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_logins`
--

INSERT INTO `tbl_logins` (`ID`, `USERNAME`, `PASSWORD`, `RANDOM_ID`, `CREATED_AT`) VALUES
(1, 'veerababu@spondias.com', '$2y$10$mtqf8LwEpJZ15oZu8HJk6.ohEKQ8z04Uua/LpZY8YA327eAyEiI/O', 'FwOfKf7lT8br6VPZZCGB', '2025-08-28 06:16:42'),
(2, 'deepika@spondias.com', '$2y$10$wirOehSv/vf7BtkO5RKjF.1LMb5GCBNnkvYC7zC3JmpG96Cz7gtFu', 'xjhQH1bS71Ot7ut4m43c', '2025-08-28 06:17:14'),
(3, 'priya@spondias.com', '$2y$10$1pk5VFmXZ/GItasox9busuUrsC7AUMnqv86LsT.5OtRoxKfXN/M7a', 'Q1sRN09ZFb1qkl3OgI0E', '2025-08-28 06:19:12');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rooms_details`
--

CREATE TABLE `tbl_rooms_details` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(100) NOT NULL,
  `COST` varchar(50) NOT NULL,
  `TITLE` varchar(100) NOT NULL,
  `BEDS` varchar(50) NOT NULL,
  `AREA` varchar(50) NOT NULL,
  `BREAKFAST` varchar(55) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rooms_details`
--

INSERT INTO `tbl_rooms_details` (`ID`, `IMAGE`, `ALT_NAME`, `COST`, `TITLE`, `BEDS`, `AREA`, `BREAKFAST`, `RANDOM_ID`, `CREATED_AT`) VALUES
(4, '../uploads/rooms/o7VpjmETj71fUg7Nx9sfimagea.jpg', 'image 1', '$150', 'Deluxe Room', '2 Bed', '15 Sqm', '1 Bathroom', 'o7VpjmETj71fUg7Nx9sf', '2025-09-03 08:44:18'),
(5, '../uploads/rooms/sST3pp96FxGVWWOHDH48imageb.jpg', 'img2', '$200', 'Family Room', '2-4 Bed', '20 Sqm', 'Breakfast', 'sST3pp96FxGVWWOHDH48', '2025-09-03 08:45:24'),
(6, '../uploads/rooms/tQN2afHwDMFkOILcXByUimagec.jpg', 'image3', '$250', 'Double Room', '4 Bed', '25 Sqm', '2 Bathroom', 'tQN2afHwDMFkOILcXByU', '2025-09-03 08:46:45'),
(7, '../uploads/rooms/HkOJHSF5UU0OqoaSvwRQimaged.jpg', 'image4', '$300', 'Superior Room', '3 Bed', '30 Sqm', '1 Bathroom', 'HkOJHSF5UU0OqoaSvwRQ', '2025-09-03 08:47:57'),
(8, '../uploads/rooms/XWRwgsAqwtzfniuzuJ0jimagee.jpg', 'image_5', '$350', 'Wellness Room', '4 Bed', '35 sqm', 'Breakfast', 'XWRwgsAqwtzfniuzuJ0j', '2025-09-03 08:49:09'),
(9, '../uploads/rooms/eNnjiv515Mz1AkidxdQUimagef.jpg', 'image6', '$400', 'King Room', '4 Bed', '40 Sqm', '2 Bathroom', 'eNnjiv515Mz1AkidxdQU', '2025-09-03 08:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rooms_hero`
--

CREATE TABLE `tbl_rooms_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `SHORT_TITLE` varchar(120) NOT NULL,
  `TITLE` varchar(100) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rooms_hero`
--

INSERT INTO `tbl_rooms_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(4, '../uploads/rooms/UG79HOa8mLWsYEDb32iOimage03.jpg', 'image_3', 'Rixos Luxury Hotel', 'Rooms &amp; Suites', 'UG79HOa8mLWsYEDb32iO', '2025-09-03 08:32:53');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rooms_services`
--

CREATE TABLE `tbl_rooms_services` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `PARA` text NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team_hero`
--

CREATE TABLE `tbl_team_hero` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `SHORT_TITLE` varchar(120) NOT NULL,
  `TITLE` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team_hero`
--

INSERT INTO `tbl_team_hero` (`ID`, `IMAGE`, `ALT_NAME`, `SHORT_TITLE`, `TITLE`, `RANDOM_ID`, `CREATED_AT`) VALUES
(2, '../uploads/team/ch5dcs5P22Xuvc8sHEAbimage14.jpg', 'team_banner', 'Seniors', 'Our team', 'ch5dcs5P22Xuvc8sHEAb', '2025-09-03 09:14:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team_members`
--

CREATE TABLE `tbl_team_members` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `IMAGE` varchar(120) NOT NULL,
  `ALT_NAME` varchar(120) NOT NULL,
  `NAME` varchar(120) NOT NULL,
  `DESIG` varchar(120) NOT NULL,
  `RANDOM_ID` varchar(20) NOT NULL,
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team_members`
--

INSERT INTO `tbl_team_members` (`ID`, `IMAGE`, `ALT_NAME`, `NAME`, `DESIG`, `RANDOM_ID`, `CREATED_AT`) VALUES
(2, '../uploads/team/QvmivlDcgrcCA8nmE1TUimageb.jpg', 'imge1', 'Jesica Brown', 'Front Office', 'QvmivlDcgrcCA8nmE1TU', '2025-09-03 07:19:43'),
(3, '../uploads/team/6gSGg7CmCMCxV5Zf5WWtimagec.jpg', 'image_c', 'Eleanor Arya', 'Administrator', '6gSGg7CmCMCxV5Zf5WWt', '2025-09-03 07:20:17'),
(4, '../uploads/team/UpztYlpGMUEaVIiaVbKcimaged.jpg', 'image_c', 'Sophia Mia', 'Receptionist', 'UpztYlpGMUEaVIiaVbKc', '2025-09-03 07:20:52'),
(5, '../uploads/team/cj0E79VFVTbOMRdRI30Eimagee.jpg', 'image_e', 'Jason Lucas', 'Floor Clerk', 'cj0E79VFVTbOMRdRI30E', '2025-09-03 07:21:42'),
(6, '../uploads/team/3W4uhmDnvbdnGq05umOoimagef.jpg', 'image_f', 'Dorothy Nancy', 'Executive Assistant', '3W4uhmDnvbdnGq05umOo', '2025-09-03 07:22:35'),
(7, '../uploads/team/1gRfHzer8r7o7FriO462imagea.jpg', 'image_a', 'Daniel Martin', 'Hotel Manager', '1gRfHzer8r7o7FriO462', '2025-09-03 07:23:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_about_aboutus`
--
ALTER TABLE `tbl_about_aboutus`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_about_hero`
--
ALTER TABLE `tbl_about_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_about_services`
--
ALTER TABLE `tbl_about_services`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_contact_details`
--
ALTER TABLE `tbl_contact_details`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_contact_hero`
--
ALTER TABLE `tbl_contact_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_gallery_hero`
--
ALTER TABLE `tbl_gallery_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_gallery_images`
--
ALTER TABLE `tbl_gallery_images`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_home_hero`
--
ALTER TABLE `tbl_home_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_home_offers`
--
ALTER TABLE `tbl_home_offers`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_logins`
--
ALTER TABLE `tbl_logins`
  ADD UNIQUE KEY `id` (`ID`);

--
-- Indexes for table `tbl_rooms_details`
--
ALTER TABLE `tbl_rooms_details`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_rooms_hero`
--
ALTER TABLE `tbl_rooms_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_rooms_services`
--
ALTER TABLE `tbl_rooms_services`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_team_hero`
--
ALTER TABLE `tbl_team_hero`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- Indexes for table `tbl_team_members`
--
ALTER TABLE `tbl_team_members`
  ADD UNIQUE KEY `ID` (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_about_aboutus`
--
ALTER TABLE `tbl_about_aboutus`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_about_hero`
--
ALTER TABLE `tbl_about_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_about_services`
--
ALTER TABLE `tbl_about_services`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_contact_details`
--
ALTER TABLE `tbl_contact_details`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_contact_hero`
--
ALTER TABLE `tbl_contact_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_gallery_hero`
--
ALTER TABLE `tbl_gallery_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_gallery_images`
--
ALTER TABLE `tbl_gallery_images`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_home_hero`
--
ALTER TABLE `tbl_home_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_home_offers`
--
ALTER TABLE `tbl_home_offers`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_logins`
--
ALTER TABLE `tbl_logins`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_rooms_details`
--
ALTER TABLE `tbl_rooms_details`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_rooms_hero`
--
ALTER TABLE `tbl_rooms_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_rooms_services`
--
ALTER TABLE `tbl_rooms_services`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_team_hero`
--
ALTER TABLE `tbl_team_hero`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_team_members`
--
ALTER TABLE `tbl_team_members`
  MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
