-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 30, 2026 at 05:17 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u536627044_warmbee_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_affirmationmessage`
--

CREATE TABLE `tbl_affirmationmessage` (
  `am_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `apm_id` int(11) DEFAULT NULL,
  `am_MessageContent` text NOT NULL,
  `am_DisplayDate` date NOT NULL,
  `am_IsRead` tinyint(1) DEFAULT 0,
  `am_DateAdded` datetime DEFAULT current_timestamp(),
  `am_ReadAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_affirmationmessage`
--

INSERT INTO `tbl_affirmationmessage` (`am_id`, `user_id`, `cm_id`, `apm_id`, `am_MessageContent`, `am_DisplayDate`, `am_IsRead`, `am_DateAdded`, `am_ReadAt`) VALUES
(4, 14, 13, NULL, 'Hi', '2026-05-30', 0, '2026-05-30 11:33:23', NULL),
(5, 14, 13, NULL, 'HIII', '2026-05-30', 0, '2026-05-30 11:58:52', NULL),
(6, 14, 13, NULL, 'hi', '2026-05-30', 0, '2026-05-30 11:59:29', NULL),
(8, 16, 11, NULL, 'Hello', '2026-05-30', 1, '2026-05-30 12:11:52', '2026-05-30 12:12:12'),
(9, 14, 13, NULL, 'hi', '2026-05-30', 1, '2026-05-30 12:19:14', '2026-05-30 12:21:25'),
(10, 14, 13, NULL, 'hi', '2026-05-30', 1, '2026-05-30 12:23:45', '2026-05-30 12:23:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appointment`
--

CREATE TABLE `tbl_appointment` (
  `apm_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `apm_DoctorName` varchar(200) NOT NULL,
  `apm_Location` varchar(255) NOT NULL,
  `apm_DateTime` datetime NOT NULL,
  `apm_ClinicalNotes` text DEFAULT NULL,
  `apm_Reminder1DaySent` tinyint(1) DEFAULT 0,
  `apm_Reminder1HourSent` tinyint(1) DEFAULT 0,
  `apm_DateAdded` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_caregiver`
--

CREATE TABLE `tbl_caregiver` (
  `cm_id` int(11) NOT NULL,
  `cm_FirstName` varchar(100) NOT NULL,
  `cm_MiddleName` varchar(100) DEFAULT NULL,
  `cm_LastName` varchar(100) NOT NULL,
  `cm_Email` varchar(150) NOT NULL,
  `cm_Password` varchar(255) NOT NULL,
  `cm_PhoneNumber` varchar(20) DEFAULT NULL,
  `cm_PhotoURL` text DEFAULT NULL,
  `cm_2fa_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `cm_2fa_secret` varchar(255) DEFAULT NULL,
  `cm_DateAdded` datetime DEFAULT current_timestamp(),
  `cm_DarkMode` tinyint(1) NOT NULL DEFAULT 0,
  `cm_Settings` text DEFAULT NULL,
  `cm_FailedAttempts` int(11) DEFAULT 0,
  `cm_LockedUntil` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_caregiver`
--

INSERT INTO `tbl_caregiver` (`cm_id`, `cm_FirstName`, `cm_LastName`, `cm_Email`, `cm_Password`, `cm_PhoneNumber`, `cm_PhotoURL`, `cm_2fa_enabled`, `cm_2fa_secret`, `cm_DateAdded`, `cm_DarkMode`, `cm_Settings`, `cm_FailedAttempts`, `cm_LockedUntil`) VALUES
(11, 'Cham', 'Cham', 'jhonerichdelacruz@gmail.com', '$2y$10$FQLPxL9146REb0NrsJJJ4.d1C.O/UEuzoZpLb37zkscrnuiPWlV7a', '', NULL, 0, NULL, '2026-05-28 18:31:27', 1, '{\"dark\":1,\"contrast\":1,\"font_scale\":2,\"med_sound\":\"medicine_warm_chime\",\"med_vol\":70,\"sos_sound\":\"sos_sos\",\"sos_vol\":90,\"loc_enabled\":1}', 0, NULL),
(13, 'Ia Kassandra', 'Bañares', 'iakassandrapb@gmail.com', '$2y$10$MrgwjJrS7NxraaEmQNYtOOSaQGtsEVZRKv2qJkbgvQpFcGO1cJMQS', '', NULL, 0, NULL, '2026-05-29 22:03:09', 0, '{\"dark\":0,\"contrast\":0,\"font_scale\":2,\"med_sound\":\"medicine_warm_chime\",\"med_vol\":70,\"sos_sound\":\"sos_sos\",\"sos_vol\":35,\"loc_enabled\":1}', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_doselog`
--

CREATE TABLE `tbl_doselog` (
  `dl_id` int(11) NOT NULL,
  `ms_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dl_ScheduledDate` date NOT NULL,
  `dl_Status` enum('taken','missed','pending','snoozed') NOT NULL DEFAULT 'pending',
  `dl_ActionTimestamp` datetime DEFAULT NULL,
  `dl_MissReason` varchar(255) DEFAULT NULL,
  `dl_SnoozeUntil` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_eldercomanagerlink`
--

CREATE TABLE `tbl_eldercomanagerlink` (
  `lnk_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `lnk_Status` enum('active','pending','denied') NOT NULL DEFAULT 'active',
  `lnk_LinkedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_eldercomanagerlink`
--

INSERT INTO `tbl_eldercomanagerlink` (`lnk_id`, `user_id`, `cm_id`, `lnk_LinkedAt`) VALUES
(12, 16, 11, '2026-05-30 11:59:22'),
(13, 14, 13, '2026-05-30 12:19:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_email_tokens`
--

CREATE TABLE `tbl_email_tokens` (
  `et_id` int(11) NOT NULL,
  `et_Email` varchar(255) NOT NULL,
  `et_Token` varchar(64) NOT NULL,
  `et_Purpose` enum('register','forgot') NOT NULL DEFAULT 'forgot',
  `et_Status` enum('pending','confirmed','denied','expired') NOT NULL DEFAULT 'pending',
  `et_CreatedAt` datetime DEFAULT current_timestamp(),
  `et_ExpiresAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_email_tokens`
--

INSERT INTO `tbl_email_tokens` (`et_id`, `et_Email`, `et_Token`, `et_Purpose`, `et_Status`, `et_CreatedAt`, `et_ExpiresAt`) VALUES
(7, 'cboy32595@gmail.com', '070d2b8079476676f9b1509ccef3cae70bd9e1a572e8371ac41b9a271eec2e19', 'register', 'confirmed', '2026-05-28 20:00:23', '2026-05-28 20:15:23'),
(8, 'cboy32595@gmail.com', 'fbfb53f66479498216f43caf4a7a938136e78c4aa5ecafd484f7991539a93f03', 'register', 'confirmed', '2026-05-28 20:17:52', '2026-05-28 20:32:52'),
(9, 'cboy32595@gmail.com', 'df68f30cd473a6a19bbc4830581d01426813155e9284355670299e934f943aa8', 'register', 'confirmed', '2026-05-28 22:00:13', '2026-05-28 22:15:13'),
(10, 'jhonerichdelacruz@gmail.com', '2761269c08528a6580a1bd2fbe316b0abe9da0c7134854d0fe4807dc913da61a', 'forgot', 'pending', '2026-05-29 08:00:19', '2026-05-29 08:15:19'),
(11, 'iakassandrapb@gmail.com', '1950219e51254880b1d61ac9b58d36b911870f2859ee27c9187a1f871bebefe1', 'register', 'confirmed', '2026-05-29 09:22:36', '2026-05-29 09:37:36'),
(12, 'banares.iakassandra@gmail.com', '558caf4317860d43f66549702e59165ce3908700ced133da12b88ead988a66b4', 'register', 'pending', '2026-05-29 12:18:24', '2026-05-29 12:33:24'),
(13, 'banares.iakassandra@gmail.com', '47274bf7c6fd7f23ac94f6f6cedc4542c0e3506e91bb360b88c0e44fa37caf0b', 'register', 'pending', '2026-05-29 12:18:27', '2026-05-29 12:33:27'),
(14, 'banares.iakassandra@gmail.com', 'f294dfc0713a3697f3ea0295f60ce3d4f9be30f918793b115fbb174c1d79721a', 'register', 'pending', '2026-05-29 12:18:32', '2026-05-29 12:33:32'),
(15, 'banares.iakassandra@gmail.com', '5f0c4ecd6f2d6a57dd8964f359bd3e987ba8a3797198974448a03911e00494f5', 'register', 'pending', '2026-05-29 12:19:24', '2026-05-29 12:34:24'),
(16, 'bogartAlberto@gmail.com', '4afe3589c8a164fbed47c0a852c4f9c1d882a58473aa6c8eb65e37607aa274b7', 'register', 'pending', '2026-05-29 20:24:17', '2026-05-29 20:39:17'),
(17, 'iakassandrapb@gmail.com', '2519126cf30646fccfed034af65f50ddf61c0d66e063b6da00c1a401aed76474', 'register', 'confirmed', '2026-05-29 22:02:09', '2026-05-29 22:17:09'),
(18, 'banares.iakassandra@gmail.com', '8094483576a6a06b23e4c3beabebbfe3817e8cb41f44427e4b289cc4c172339d', 'register', 'confirmed', '2026-05-29 22:09:20', '2026-05-29 22:24:20'),
(19, 'cboy32595@gmail.com', '496b85f35596143f069a06b984bb803f5b909cb9a2045ac0baef73a25132ba69', 'register', 'confirmed', '2026-05-30 11:10:28', '2026-05-30 11:25:28'),
(20, 'cboy32595@gmail.com', 'fc8618572b45d4cfc5c05508851d775cdd5f218d325802b48d8f37c16bcfdcb4', 'forgot', 'confirmed', '2026-05-30 11:11:52', '2026-05-30 11:26:52'),
(21, 'banares.iakassandra@gmail.com', 'd6bcb80b2be94a12da172c13621911947e3cd80e206149106f8b0001d19a50ac', 'register', 'confirmed', '2026-05-30 11:15:23', '2026-05-30 11:30:23'),
(22, 'iakassandrapb@gmail.com', '43bb2823c7d66efeda79e435e386fc18bf1ed035787480181e74871df83ffb7e', 'forgot', 'expired', '2026-05-30 11:34:37', '2026-05-30 11:49:37'),
(23, 'iakassandrapb@gmail.com', '0969684087772e95eec65dd0d75cc3ccdc0424c272a5fbcfc1cfc81311e45e8e', 'forgot', 'pending', '2026-05-30 11:47:12', '2026-05-30 12:02:12'),
(24, 'cbooy32595@gmail.com', '937712f0383fadbc5681d140e0f9a6ed7d4df7e545ed6c0e4d8b417358d8c84d', 'register', 'pending', '2026-05-30 11:48:31', '2026-05-30 12:03:31'),
(25, 'cboy32595@gmail.com', 'b57850868f8352fdc18bbcc659198801d69e112ed727294429c510a863c81df0', 'register', 'confirmed', '2026-05-30 11:49:30', '2026-05-30 12:04:30'),
(26, 'cboy32595@gmail.com', '4feb3bc02b0ed8cf22ea863ca103c865e298a1f44ce47c66f772ad03c32883af', 'register', 'confirmed', '2026-05-30 11:51:23', '2026-05-30 12:06:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_emergencycontact`
--

CREATE TABLE `tbl_emergencycontact` (
  `ec_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ec_ContactName` varchar(150) NOT NULL,
  `ec_Relationship` varchar(100) NOT NULL,
  `ec_PhoneNumber` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medication`
--

CREATE TABLE `tbl_medication` (
  `mdn_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mdn_Name` varchar(200) NOT NULL,
  `mdn_Dosage` varchar(100) NOT NULL,
  `mdn_PhotoURL` text DEFAULT NULL,
  `mdn_StockCount` int(11) DEFAULT 0,
  `mdn_Notes` varchar(500) DEFAULT NULL,
  `mdn_DateAdded` datetime DEFAULT current_timestamp(),
  `mdn_UpdatedAt` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicationschedule`
--

CREATE TABLE `tbl_medicationschedule` (
  `ms_id` int(11) NOT NULL,
  `mdn_id` int(11) NOT NULL,
  `ms_ScheduledTime` time NOT NULL,
  `ms_DaysOfWeek` varchar(100) NOT NULL,
  `ms_IsActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_misseddosealert`
--

CREATE TABLE `tbl_misseddosealert` (
  `mds_id` int(11) NOT NULL,
  `dl_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mds_AlertSentAt` datetime DEFAULT current_timestamp(),
  `mds_Acknowledged` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sosalert`
--

CREATE TABLE `tbl_sosalert` (
  `sos_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sos_GpsLongitude` decimal(11,8) DEFAULT NULL,
  `sos_GpsLatitude` decimal(10,8) DEFAULT NULL,
  `sos_TriggeredAt` datetime DEFAULT current_timestamp(),
  `sos_CancelledAt` datetime DEFAULT NULL,
  `sos_EmergencyServicesCalled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_FirstName` varchar(100) NOT NULL,
  `user_MiddleName` varchar(100) DEFAULT NULL,
  `user_LastName` varchar(100) NOT NULL,
  `user_Email` varchar(150) DEFAULT NULL,
  `user_Password` varchar(255) DEFAULT NULL,
  `user_PhoneNumber` varchar(20) DEFAULT NULL,
  `user_PIN` varchar(255) DEFAULT NULL,
  `user_PairingCode` varchar(50) DEFAULT NULL,
  `user_BloodType` varchar(10) DEFAULT NULL,
  `user_Allergies` text DEFAULT NULL,
  `user_DateOfBirth` date DEFAULT NULL,
  `user_MedicalNotes` text DEFAULT NULL,
  `user_PhotoURL` text DEFAULT NULL,
  `user_QRCodeURL` text DEFAULT NULL,
  `user_HoneyDrops` int(11) DEFAULT 0,
  `user_LastAppActivity` datetime DEFAULT NULL,
  `user_DateAdded` datetime DEFAULT current_timestamp(),
  `user_DarkMode` tinyint(1) NOT NULL DEFAULT 0,
  `user_Settings` text DEFAULT NULL,
  `user_FailedAttempts` int(11) DEFAULT 0,
  `user_LockedUntil` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_FirstName`, `user_LastName`, `user_Email`, `user_Password`, `user_PhoneNumber`, `user_PIN`, `user_PairingCode`, `user_BloodType`, `user_Allergies`, `user_DateOfBirth`, `user_MedicalNotes`, `user_PhotoURL`, `user_QRCodeURL`, `user_HoneyDrops`, `user_LastAppActivity`, `user_DateAdded`, `user_DarkMode`, `user_Settings`, `user_FailedAttempts`, `user_LockedUntil`) VALUES
(14, 'Iang', 'Kassandra', 'banares.iakassandra@gmail.com', '$2y$10$0XQ4xm0OEcDQYY7Bav.lwupZuliNUnJNisenKpOHWxvIzYEzOwgBe', '', NULL, 'WB-A27D3E', '', NULL, NULL, NULL, NULL, NULL, 0, '2026-05-30 12:51:46', '2026-05-30 11:15:40', 0, NULL, 0, NULL),
(16, 'Cham', 'Cham', 'cboy32595@gmail.com', '$2y$10$nzX6pxqPKJ2jbRIYW.xo8OZloGmecFKTR9qUsKgGoJCUb9FOewwpq', '', NULL, 'WB-B4DFBD', '', NULL, NULL, NULL, NULL, NULL, 0, '2026-05-30 12:11:55', '2026-05-30 11:51:50', 0, NULL, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_affirmationmessage`
--
ALTER TABLE `tbl_affirmationmessage`
  ADD PRIMARY KEY (`am_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cm_id` (`cm_id`);

--
-- Indexes for table `tbl_appointment`
--
ALTER TABLE `tbl_appointment`
  ADD PRIMARY KEY (`apm_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cm_id` (`cm_id`),
  ADD KEY `idx_appointment_datetime` (`user_id`,`apm_DateTime`);

--
-- Indexes for table `tbl_caregiver`
--
ALTER TABLE `tbl_caregiver`
  ADD PRIMARY KEY (`cm_id`),
  ADD UNIQUE KEY `cm_Email` (`cm_Email`);

--
-- Indexes for table `tbl_doselog`
--
ALTER TABLE `tbl_doselog`
  ADD PRIMARY KEY (`dl_id`),
  ADD KEY `ms_id` (`ms_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_doselog_user_date` (`user_id`,`dl_ScheduledDate`),
  ADD KEY `idx_doselog_status` (`dl_Status`);

--
-- Indexes for table `tbl_eldercomanagerlink`
--
ALTER TABLE `tbl_eldercomanagerlink`
  ADD PRIMARY KEY (`lnk_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cm_id` (`cm_id`);

--
-- Indexes for table `tbl_email_tokens`
--
ALTER TABLE `tbl_email_tokens`
  ADD PRIMARY KEY (`et_id`),
  ADD UNIQUE KEY `et_Token` (`et_Token`),
  ADD KEY `et_Email` (`et_Email`);

--
-- Indexes for table `tbl_emergencycontact`
--
ALTER TABLE `tbl_emergencycontact`
  ADD PRIMARY KEY (`ec_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_medication`
--
ALTER TABLE `tbl_medication`
  ADD PRIMARY KEY (`mdn_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_medicationschedule`
--
ALTER TABLE `tbl_medicationschedule`
  ADD PRIMARY KEY (`ms_id`),
  ADD KEY `mdn_id` (`mdn_id`),
  ADD KEY `idx_medschedule_active` (`mdn_id`,`ms_IsActive`);

--
-- Indexes for table `tbl_misseddosealert`
--
ALTER TABLE `tbl_misseddosealert`
  ADD PRIMARY KEY (`mds_id`),
  ADD KEY `dl_id` (`dl_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_misseddose_user_ack` (`user_id`,`mds_Acknowledged`);

--
-- Indexes for table `tbl_sosalert`
--
ALTER TABLE `tbl_sosalert`
  ADD PRIMARY KEY (`sos_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_sosalert_user_triggered` (`user_id`,`sos_TriggeredAt`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_PairingCode` (`user_PairingCode`),
  ADD UNIQUE KEY `user_Email` (`user_Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_affirmationmessage`
--
ALTER TABLE `tbl_affirmationmessage`
  MODIFY `am_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_appointment`
--
ALTER TABLE `tbl_appointment`
  MODIFY `apm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_caregiver`
--
ALTER TABLE `tbl_caregiver`
  MODIFY `cm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_doselog`
--
ALTER TABLE `tbl_doselog`
  MODIFY `dl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_eldercomanagerlink`
--
ALTER TABLE `tbl_eldercomanagerlink`
  MODIFY `lnk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_email_tokens`
--
ALTER TABLE `tbl_email_tokens`
  MODIFY `et_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_emergencycontact`
--
ALTER TABLE `tbl_emergencycontact`
  MODIFY `ec_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_medication`
--
ALTER TABLE `tbl_medication`
  MODIFY `mdn_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_medicationschedule`
--
ALTER TABLE `tbl_medicationschedule`
  MODIFY `ms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_misseddosealert`
--
ALTER TABLE `tbl_misseddosealert`
  MODIFY `mds_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_sosalert`
--
ALTER TABLE `tbl_sosalert`
  MODIFY `sos_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_affirmationmessage`
--
ALTER TABLE `tbl_affirmationmessage`
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_appointment`
--
ALTER TABLE `tbl_appointment`
  ADD CONSTRAINT `tbl_appointment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_appointment_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_doselog`
--
ALTER TABLE `tbl_doselog`
  ADD CONSTRAINT `tbl_doselog_ibfk_1` FOREIGN KEY (`ms_id`) REFERENCES `tbl_medicationschedule` (`ms_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_doselog_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_eldercomanagerlink`
--
ALTER TABLE `tbl_eldercomanagerlink`
  ADD CONSTRAINT `tbl_eldercomanagerlink_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_eldercomanagerlink_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_emergencycontact`
--
ALTER TABLE `tbl_emergencycontact`
  ADD CONSTRAINT `tbl_emergencycontact_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_medication`
--
ALTER TABLE `tbl_medication`
  ADD CONSTRAINT `tbl_medication_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_medicationschedule`
--
ALTER TABLE `tbl_medicationschedule`
  ADD CONSTRAINT `tbl_medicationschedule_ibfk_1` FOREIGN KEY (`mdn_id`) REFERENCES `tbl_medication` (`mdn_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_misseddosealert`
--
ALTER TABLE `tbl_misseddosealert`
  ADD CONSTRAINT `tbl_misseddosealert_ibfk_1` FOREIGN KEY (`dl_id`) REFERENCES `tbl_doselog` (`dl_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_misseddosealert_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_sosalert`
--
ALTER TABLE `tbl_sosalert`
  ADD CONSTRAINT `tbl_sosalert_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
