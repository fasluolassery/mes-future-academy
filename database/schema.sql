-- MES Future Academy Database Schema
-- Run this file to initialize the database

CREATE DATABASE IF NOT EXISTS `mes_future_academy`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `mes_future_academy`;

-- Users table (Google OAuth)
CREATE TABLE IF NOT EXISTS `users` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `google_id`   VARCHAR(255) NOT NULL UNIQUE,
    `email`       VARCHAR(255) NOT NULL UNIQUE,
    `name`        VARCHAR(255) NOT NULL,
    `picture`     TEXT,
    `is_admin`    TINYINT(1) NOT NULL DEFAULT 0,
    `last_login`  DATETIME,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blog posts
CREATE TABLE IF NOT EXISTS `blogs` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title`           VARCHAR(500) NOT NULL,
    `slug`            VARCHAR(500) NOT NULL UNIQUE,
    `excerpt`         TEXT,
    `content`         LONGTEXT NOT NULL,
    `featured_image`  VARCHAR(500),
    `author_id`       INT UNSIGNED,
    `ai_generated`    TINYINT(1) NOT NULL DEFAULT 0,
    `status`          ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    `published_at`    DATETIME,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_status` (`status`),
    INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB;

-- Admission inquiries
CREATE TABLE IF NOT EXISTS `admissions` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_name`    VARCHAR(255) NOT NULL,
    `parent_name`     VARCHAR(255) NOT NULL,
    `email`           VARCHAR(255) NOT NULL,
    `phone`           VARCHAR(20) NOT NULL,
    `class_applying`  VARCHAR(50) NOT NULL,
    `message`         TEXT,
    `status`          ENUM('new', 'contacted', 'enrolled', 'rejected') NOT NULL DEFAULT 'new',
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB;

-- Demo session bookings
CREATE TABLE IF NOT EXISTS `demo_sessions` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`             VARCHAR(255) NOT NULL,
    `email`            VARCHAR(255) NOT NULL,
    `phone`            VARCHAR(20) NOT NULL,
    `class_grade`      VARCHAR(50) NOT NULL,
    `preferred_date`   DATE,
    `status`           ENUM('pending', 'scheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contact messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(255) NOT NULL,
    `email`      VARCHAR(255) NOT NULL,
    `subject`    VARCHAR(255),
    `message`    TEXT NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Site settings
CREATE TABLE IF NOT EXISTS `settings` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key`         VARCHAR(100) NOT NULL UNIQUE,
    `value`       TEXT,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default settings
INSERT INTO `settings` (`key`, `value`) VALUES
    ('site_name', 'MES Future Academy'),
    ('site_tagline', 'Strong foundation today, better future tomorrow.'),
    ('contact_phone', '+91 XXXXX XXXXX'),
    ('contact_email', 'info@mesfutureacademy.com'),
    ('admission_open', '1')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
