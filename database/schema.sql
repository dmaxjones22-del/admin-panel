-- Fusion Admin — MySQL schema (run via scripts/install-db.php or mysql client)
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `fusion_admin` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fusion_admin`;

DROP TABLE IF EXISTS `project_module_rows`;
DROP TABLE IF EXISTS `project_module_options`;
DROP TABLE IF EXISTS `room_types`;
DROP TABLE IF EXISTS `polls`;
DROP TABLE IF EXISTS `training_videos`;
DROP TABLE IF EXISTS `allowed_ips`;
DROP TABLE IF EXISTS `channels`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `dorms`;
DROP TABLE IF EXISTS `accommodations`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `clients`;
DROP TABLE IF EXISTS `dashboard_quick_stats`;
DROP TABLE IF EXISTS `dashboard_recent_activity`;
DROP TABLE IF EXISTS `dashboard_stat_cards`;

CREATE TABLE `dashboard_stat_cards` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `href` VARCHAR(512) NOT NULL,
  `icon` VARCHAR(32) NOT NULL,
  `value` INT NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dashboard_recent_activity` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `user_name` VARCHAR(255) NOT NULL,
  `action` VARCHAR(255) NOT NULL,
  `module` VARCHAR(128) NOT NULL,
  `badge` VARCHAR(64) NOT NULL,
  `time_label` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dashboard_quick_stats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `label` VARCHAR(255) NOT NULL,
  `value` INT NOT NULL,
  `href` VARCHAR(512) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `clients` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` VARCHAR(255) NOT NULL,
  `contact_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(64) NOT NULL,
  `address` TEXT NOT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `client_name` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `status` VARCHAR(32) NOT NULL,
  `status_badge` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `list_index` INT NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(64) NOT NULL,
  `role_name` VARCHAR(128) NOT NULL,
  `app_active` TINYINT(1) NOT NULL DEFAULT 1,
  `total_rooms` INT NOT NULL DEFAULT 0,
  `projects_json` JSON NULL,
  `accommodations_json` JSON NULL,
  `assigned_rooms_json` JSON NULL,
  PRIMARY KEY (`id`),
  KEY `idx_list_index` (`list_index`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `accommodations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(512) NOT NULL,
  `project_name` VARCHAR(255) NOT NULL,
  `reservation_managers` TEXT NOT NULL,
  `executive_dorms_html` MEDIUMTEXT NOT NULL,
  `sr_exec_dorms_html` MEDIUMTEXT NOT NULL,
  `wellsites_html` MEDIUMTEXT NOT NULL,
  `status_label` VARCHAR(64) NOT NULL,
  `status_badge` VARCHAR(64) NOT NULL,
  `assigned_rooms` INT NOT NULL DEFAULT 0,
  `unassigned_rooms` INT NOT NULL DEFAULT 0,
  `show_dashboard_icon` TINYINT(1) NOT NULL DEFAULT 1,
  `show_frontend_icon` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dorms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `list_index` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `type_name` VARCHAR(64) NOT NULL,
  `capacity` INT NOT NULL,
  `floor` VARCHAR(32) NOT NULL,
  `accommodation_name` VARCHAR(255) NOT NULL,
  `added_label` VARCHAR(64) NOT NULL,
  `schematic` VARCHAR(16) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `list_index` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `created_label` VARCHAR(255) NOT NULL,
  `perm_rows` INT UNSIGNED NOT NULL DEFAULT 3,
  `perm_pills_per_row` INT UNSIGNED NOT NULL DEFAULT 5,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `channels` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `list_index` INT NOT NULL,
  `thumb_initials` VARCHAR(8) NOT NULL,
  `display_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(255) NOT NULL,
  `channel_code` VARCHAR(32) NOT NULL,
  `channel_num` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `allowed_ips` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `camp` VARCHAR(255) NOT NULL,
  `ips_json` JSON NOT NULL,
  `timing` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `training_videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `title` VARCHAR(512) NOT NULL,
  `category` VARCHAR(255) NOT NULL,
  `assign_to` VARCHAR(255) NOT NULL,
  `added_label` VARCHAR(255) NOT NULL,
  `version` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `polls` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `question` TEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `room_types` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `type_name` VARCHAR(128) NOT NULL,
  `rooms_per_dorm` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `project_module_options` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `label` VARCHAR(512) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `project_module_rows` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort_order` INT NOT NULL DEFAULT 0,
  `project_name` VARCHAR(255) NOT NULL,
  `user_type` VARCHAR(255) NOT NULL,
  `module_option_id` INT UNSIGNED NOT NULL,
  `scheduling_active` TINYINT(1) NOT NULL DEFAULT 1,
  `reservation_active` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_module_option` (`module_option_id`),
  CONSTRAINT `fk_pm_module_option` FOREIGN KEY (`module_option_id`) REFERENCES `project_module_options` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
