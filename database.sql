-- ============================================================
-- Aspire Solution — Database Schema
-- ============================================================
CREATE DATABASE IF NOT EXISTS aspire_solution CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aspire_solution;

-- --------------------------------------------------------
-- Table: leads (contact form submissions)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leads` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(150) NOT NULL,
  `email`      VARCHAR(200) NOT NULL,
  `phone`      VARCHAR(30)  NOT NULL,
  `service`    VARCHAR(100) NOT NULL,
  `message`    TEXT         NOT NULL,
  `status`     ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  `ip_address` VARCHAR(45)  DEFAULT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: admin_users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(80)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Seed: default admin  (username: admin | password: Admin@1234)
-- --------------------------------------------------------
INSERT INTO `admin_users` (`username`, `password`) VALUES
('admin', '$2y$10$r3QsVhDVw6ZmPOG7BQ1LXuK.5E0hm7d.KcWXCqH5W.vp8dXsVfWLa');
-- NOTE: regenerate this hash with password_hash('Admin@1234', PASSWORD_BCRYPT)

-- --------------------------------------------------------
-- Sample leads (for demo)
-- --------------------------------------------------------
INSERT INTO `leads` (`name`,`email`,`phone`,`service`,`message`,`status`) VALUES
('Ahmed Khan',  'ahmed@example.com', '0300-1234567', 'Web Development',         'Need a business website',        'new'),
('Sara Malik',  'sara@example.com',  '0321-9876543', 'SEO Services',            'Want to rank on Google page 1',  'contacted'),
('Ali Raza',    'ali@example.com',   '0333-5556677', 'Social Media Marketing',  'Instagram and Facebook ads',     'closed');
