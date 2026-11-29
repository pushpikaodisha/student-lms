-- Campus Management System Database Schema

CREATE TABLE IF NOT EXISTS `students` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nic` VARCHAR(30) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `telephone` VARCHAR(20) NOT NULL,
  `course` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'student') NOT NULL DEFAULT 'student',
  `fee_status` ENUM('Paid', 'Pending', 'Partial') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_students_nic` (`nic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_nic` VARCHAR(30) NOT NULL,
  `action` VARCHAR(80) NOT NULL,
  `details` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account (NIC/Username: ADMIN123, Password: admin123)
INSERT INTO `students` (`nic`, `name`, `address`, `telephone`, `course`, `password`, `role`, `fee_status`)
SELECT 'ADMIN123', 'System Administrator', 'Campus Administration Office', '0000000000', 'Administration', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'admin', 'Paid'
WHERE NOT EXISTS (SELECT 1 FROM `students` WHERE `nic` = 'ADMIN123');

-- Demo student accounts (Password for all demo students: admin123)
INSERT IGNORE INTO `students` (`nic`, `name`, `address`, `telephone`, `course`, `password`, `role`, `fee_status`) VALUES
  ('200045123456', 'Nadeesha Fernando', '24 Flower Road, Colombo 07', '+1-555-0201', 'BSc Computer Science', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'student', 'Paid'),
  ('200178234567', 'Kasun Jayawardena', '88 Kandy Road, Kadawatha', '+1-555-0202', 'Software Engineering', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'student', 'Paid'),
  ('199965345678', 'Dilani Bandara', '14 Peradeniya Road, Kandy', '+1-555-0203', 'Information Systems', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'student', 'Pending'),
  ('200234456789', 'Pasindu Wickramasinghe', '37 Galle Road, Panadura', '+1-555-0204', 'BSc Computer Science', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'student', 'Partial'),
  ('200089567890', 'Hiruni Senanayake', '51 Negombo Road, Wattala', '+1-555-0205', 'Software Engineering', '$2y$10$5avyp9qSCH8M1N2U72WMF.s3iHGYIhAYPp7Dw3P2I2OBuRxtUC4xq', 'student', 'Paid');

INSERT INTO `activity_logs` (`actor_nic`, `action`, `details`)
SELECT 'ADMIN123', 'SYSTEM_SEED', 'Initialized campus directory with sample student records'
WHERE NOT EXISTS (SELECT 1 FROM `activity_logs` WHERE `action` = 'SYSTEM_SEED');
