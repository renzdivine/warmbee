SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE TABLE `tbl_caregiver` (
  `cm_id` int(11) NOT NULL AUTO_INCREMENT,
  `cm_FirstName` varchar(100) NOT NULL,
  `cm_LastName` varchar(100) NOT NULL,
  `cm_Email` varchar(150) NOT NULL,
  `cm_Password` varchar(255) NOT NULL,
  `cm_PhoneNumber` varchar(20) DEFAULT NULL,
  `cm_PhotoURL` text DEFAULT NULL,
  `cm_2fa_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `cm_2fa_secret` varchar(255) DEFAULT NULL,
  `cm_DateAdded` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`cm_id`),
  UNIQUE KEY `cm_Email` (`cm_Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_FirstName` varchar(100) NOT NULL,
  `user_LastName` varchar(100) NOT NULL,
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
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_PairingCode` (`user_PairingCode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_eldercomanagerlink` (
  `lnk_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `lnk_LinkedAt` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`lnk_id`),
  KEY `user_id` (`user_id`),
  KEY `cm_id` (`cm_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_emergencycontact` (
  `ec_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `ec_ContactName` varchar(150) NOT NULL,
  `ec_Relationship` varchar(100) NOT NULL,
  `ec_PhoneNumber` varchar(20) NOT NULL,
  PRIMARY KEY (`ec_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_medication` (
  `mdn_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `mdn_Name` varchar(200) NOT NULL,
  `mdn_Dosage` varchar(100) NOT NULL,
  `mdn_PhotoURL` text DEFAULT NULL,
  `mdn_StockCount` int(11) DEFAULT 0,
  `mdn_Notes` varchar(500) DEFAULT NULL,
  `mdn_DateAdded` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`mdn_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_medicationschedule` (
  `ms_id` int(11) NOT NULL AUTO_INCREMENT,
  `mdn_id` int(11) NOT NULL,
  `ms_ScheduledTime` time NOT NULL,
  `ms_DaysOfWeek` varchar(100) NOT NULL,
  `ms_IsActive` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`ms_id`),
  KEY `mdn_id` (`mdn_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_doselog` (
  `dl_id` int(11) NOT NULL AUTO_INCREMENT,
  `ms_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dl_ScheduledDate` date NOT NULL,
  `dl_Status` enum('taken','missed','pending','snoozed') NOT NULL DEFAULT 'pending',
  `dl_ActionTimestamp` datetime DEFAULT NULL,
  `dl_MissReason` varchar(255) DEFAULT NULL,
  `dl_SnoozeUntil` datetime DEFAULT NULL,
  PRIMARY KEY (`dl_id`),
  KEY `ms_id` (`ms_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_misseddosealert` (
  `mds_id` int(11) NOT NULL AUTO_INCREMENT,
  `dl_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mds_AlertSentAt` datetime DEFAULT current_timestamp(),
  `mds_Acknowledged` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`mds_id`),
  KEY `dl_id` (`dl_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_appointment` (
  `apm_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `apm_DoctorName` varchar(200) NOT NULL,
  `apm_Location` varchar(255) NOT NULL,
  `apm_DateTime` datetime NOT NULL,
  `apm_ClinicalNotes` text DEFAULT NULL,
  `apm_Reminder1DaySent` tinyint(1) DEFAULT 0,
  `apm_Reminder1HourSent` tinyint(1) DEFAULT 0,
  `apm_DateAdded` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`apm_id`),
  KEY `user_id` (`user_id`),
  KEY `cm_id` (`cm_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_affirmationmessage` (
  `am_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `cm_id` int(11) NOT NULL,
  `apm_id` int(11) DEFAULT NULL,
  `am_MessageContent` text NOT NULL,
  `am_DisplayDate` date NOT NULL,
  `am_IsRead` tinyint(1) DEFAULT 0,
  `am_DateAdded` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`am_id`),
  KEY `user_id` (`user_id`),
  KEY `cm_id` (`cm_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_sosalert` (
  `sos_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `sos_GpsLongitude` decimal(11,8) DEFAULT NULL,
  `sos_GpsLatitude` decimal(10,8) DEFAULT NULL,
  `sos_TriggeredAt` datetime DEFAULT current_timestamp(),
  `sos_CancelledAt` datetime DEFAULT NULL,
  `sos_EmergencyServicesCalled` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`sos_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `tbl_eldercomanagerlink`
  ADD CONSTRAINT `tbl_eldercomanagerlink_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_eldercomanagerlink_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_emergencycontact`
  ADD CONSTRAINT `tbl_emergencycontact_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_medication`
  ADD CONSTRAINT `tbl_medication_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_medicationschedule`
  ADD CONSTRAINT `tbl_medicationschedule_ibfk_1` FOREIGN KEY (`mdn_id`) REFERENCES `tbl_medication` (`mdn_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_doselog`
  ADD CONSTRAINT `tbl_doselog_ibfk_1` FOREIGN KEY (`ms_id`) REFERENCES `tbl_medicationschedule` (`ms_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_doselog_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_misseddosealert`
  ADD CONSTRAINT `tbl_misseddosealert_ibfk_1` FOREIGN KEY (`dl_id`) REFERENCES `tbl_doselog` (`dl_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_misseddosealert_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_appointment`
  ADD CONSTRAINT `tbl_appointment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_appointment_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_affirmationmessage`
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_affirmationmessage_ibfk_2` FOREIGN KEY (`cm_id`) REFERENCES `tbl_caregiver` (`cm_id`) ON DELETE CASCADE;

ALTER TABLE `tbl_sosalert`
  ADD CONSTRAINT `tbl_sosalert_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

-- ── Performance Indexes ──
-- Composite index for dose log queries (user + date lookups)
CREATE INDEX idx_doselog_user_date ON tbl_doselog (user_id, dl_ScheduledDate);
-- Index for dose log status filtering
CREATE INDEX idx_doselog_status ON tbl_doselog (dl_Status);
-- Composite index for missed dose alerts (unacknowledged lookups)
CREATE INDEX idx_misseddose_user_ack ON tbl_misseddosealert (user_id, mds_Acknowledged);
-- Index for appointment date lookups
CREATE INDEX idx_appointment_datetime ON tbl_appointment (user_id, apm_DateTime);
-- Index for SOS alert lookups (latest active)
CREATE INDEX idx_sosalert_user_triggered ON tbl_sosalert (user_id, sos_TriggeredAt);
-- Index for medication schedule active status
CREATE INDEX idx_medschedule_active ON tbl_medicationschedule (mdn_id, ms_IsActive);
