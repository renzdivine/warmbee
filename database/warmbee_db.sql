SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `tbl_affirmationmessage`
--

CREATE TABLE `tbl_affirmationmessage` (
  `am_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `am_MessageContent` text NOT NULL,
  `am_DisplayDate` date NOT NULL,
  `am_IsRead` tinyint(1) DEFAULT 0,
  `am_DateAdded` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `tbl_comanager`
--

CREATE TABLE `tbl_comanager` (
  `cm_id` int(11) NOT NULL,
  `cm_FirstName` varchar(100) NOT NULL,
  `cm_LastName` varchar(100) NOT NULL,
  `cm_Email` varchar(150) NOT NULL,
  `cm_Password` varchar(255) NOT NULL,
  `cm_PhoneNumber` varchar(20) DEFAULT NULL,
  `cm_PhotoURL` text DEFAULT NULL,
  `cm_2fa_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `cm_2fa_secret` varchar(255) DEFAULT NULL,
  `cm_DateAdded` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `lnk_LinkedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `mdn_DateAdded` datetime DEFAULT current_timestamp()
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
  `user_LastName` varchar(100) NOT NULL,
  `user_PhoneNumber` varchar(20) DEFAULT NULL,
  `user_PIN` varchar(255) DEFAULT NULL,
  `user_PairingCode` varchar(50) DEFAULT NULL,
  `user_BloodType` varchar(10) DEFAULT NULL,
  `user_Allergies` text DEFAULT NULL,
  `user_PhotoURL` text DEFAULT NULL,
  `user_QRCodeURL` text DEFAULT NULL,
  `user_LastAppActivity` datetime DEFAULT NULL,
  `user_DateAdded` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  ADD KEY `cm_id` (`cm_id`);

--
-- Indexes for table `tbl_comanager`
--
ALTER TABLE `tbl_comanager`
  ADD PRIMARY KEY (`cm_id`),
  ADD UNIQUE KEY `cm_Email` (`cm_Email`);

--
-- Indexes for table `tbl_doselog`
--
ALTER TABLE `tbl_doselog`
  ADD PRIMARY KEY (`dl_id`),
  ADD KEY `ms_id` (`ms_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_eldercomanagerlink`
--
ALTER TABLE `tbl_eldercomanagerlink`
  ADD PRIMARY KEY (`lnk_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cm_id` (`cm_id`);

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
  ADD KEY `mdn_id` (`mdn_id`);

--
-- Indexes for table `tbl_misseddosealert`
--
ALTER TABLE `tbl_misseddosealert`
  ADD PRIMARY KEY (`mds_id`),
  ADD KEY `dl_id` (`dl_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_sosalert`
--
ALTER TABLE `tbl_sosalert`
  ADD PRIMARY KEY (`sos_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_PairingCode` (`user_PairingCode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_affirmationmessage`
--
ALTER TABLE `tbl_affirmationmessage`
  MODIFY `am_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_appointment`
--
ALTER TABLE `tbl_appointment`
  MODIFY `apm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_comanager`
--
ALTER TABLE `tbl_comanager`
  MODIFY `cm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_doselog`
--
ALTER TABLE `tbl_doselog`
  MODIFY `dl_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_eldercomanagerlink`
--
ALTER TABLE `tbl_eldercomanagerlink`
  MODIFY `lnk_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_emergencycontact`
--
ALTER TABLE `tbl_emergencycontact`
  MODIFY `ec_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_medication`
--
ALTER TABLE `tbl_medication`
  MODIFY `mdn_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_medicationschedule`
--
ALTER TABLE `tbl_medicationschedule`
  MODIFY `ms_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_misseddosealert`
--
ALTER TABLE `tbl_misseddosealert`
  MODIFY `mds_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sosalert`
--
ALTER TABLE `tbl_sosalert`
  MODIFY `sos_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_affirmationmessage`
--
ALTER TABLE `tbl_affirmationmessage`
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_comanager` (`cm_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_appointment`
--
ALTER TABLE `tbl_appointment`
  ADD CONSTRAINT `tbl_appointment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_appointment_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_comanager` (`cm_id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `tbl_eldercomanagerlink_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_comanager` (`cm_id`) ON DELETE CASCADE;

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

-- --------------------------------------------------------
-- Migration: Add 2FA columns to tbl_comanager
-- Run this on existing databases that were created before this update.
-- --------------------------------------------------------
ALTER TABLE `tbl_comanager`
  ADD COLUMN IF NOT EXISTS `cm_2fa_enabled` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `cm_2fa_secret` varchar(255) DEFAULT NULL;

-- --------------------------------------------------------
-- Migration: Add appointment reminder tracking columns
-- --------------------------------------------------------
ALTER TABLE `tbl_appointment`
  ADD COLUMN IF NOT EXISTS `apm_Reminder1DaySent` tinyint(1) DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `apm_Reminder1HourSent` tinyint(1) DEFAULT 0;
