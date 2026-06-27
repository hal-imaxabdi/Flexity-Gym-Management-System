CREATE DATABASE IF NOT EXISTS `my-gym` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `my-gym`;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table: trainers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `trainers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `specialization` VARCHAR(150),
  `phone` VARCHAR(30),
  `email` VARCHAR(150)
);

-- ------------------------------------------------------------
-- Table: classes
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `classes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_name` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `date` DATE NOT NULL,
  `time` TIME NOT NULL,
  `trainer_id` INT,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Table: class_bookings
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `class_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `booked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: membership_types
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `membership_types` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `duration_months` INT NOT NULL,
  `benefits` TEXT
);

-- ------------------------------------------------------------
-- Table: memberships
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `memberships` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `membership_type_id` INT NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `status` ENUM('active','expired') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`membership_type_id`) REFERENCES `membership_types`(`id`) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: payments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('paid','pending','failed') NOT NULL DEFAULT 'pending',
  `description` VARCHAR(255),
  `date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: notifications
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: health_stats
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `health_stats` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `weight` DECIMAL(5,2) NOT NULL,
  `bmi` DECIMAL(5,2) NOT NULL,
  `heart_rate` INT NOT NULL,
  `recorded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- ============================================================
-- Seed data (optional but recommended so the site isn't empty)
-- ============================================================

-- Sample membership plans (referenced on the Payments page)
INSERT INTO `membership_types` (`name`, `price`, `duration_months`, `benefits`) VALUES
('Basic', 19.99, 1, 'Access to gym floor and cardio equipment'),
('Standard', 39.99, 1, 'Gym floor, cardio, group classes'),
('Premium', 59.99, 1, 'Gym floor, cardio, group classes, 1 personal training session/month'),
('Annual', 499.99, 12, 'Full access all year, includes 2 personal training sessions/month');

-- Sample trainer
INSERT INTO `trainers` (`name`, `specialization`, `phone`, `email`) VALUES
('Alex Carter', 'Strength & Conditioning', '555-0101', 'alex.carter@flexitygym.com');

-- Default admin account
-- Email: admin@flexitygym.com | Password: Admin123!
-- (Hash below was generated with PHP password_hash() using PASSWORD_DEFAULT)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin', 'admin@flexitygym.com', '$2y$10$IBQZ2oJip0YNSS3tIjYjVOCrnPS8oyit3Lbr4XqtNn5mxcZ.MdvEK', 'admin');
