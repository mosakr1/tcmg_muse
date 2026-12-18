-- TCMG: MySQL/MariaDB schema + default role permissions (no users inside; see README).
-- Import with phpMyAdmin (Import tab) or: mysql -u root -p < schema.sql
CREATE DATABASE IF NOT EXISTS `tcmg` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tcmg`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(50) NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `branch_country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `records_created_by_foreign` (`created_by`),
  KEY `records_module_created_at_index` (`module`,`created_at`),
  KEY `records_module_index` (`module`),
  KEY `records_branch_country_index` (`branch_country`),
  CONSTRAINT `records_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permissions_role_module_unique` (`role`,`module`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `user_permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `module` varchar(50) NOT NULL,
  `allowed` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_permissions_user_id_module_unique` (`user_id`,`module`),
  CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `user_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_settings_user_id_unique` (`user_id`),
  CONSTRAINT `user_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'lawyer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `role_permissions` VALUES
(1,'lawyer','dashboard',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(2,'lawyer','contact',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(3,'lawyer','clients',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(4,'lawyer','cases',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(5,'lawyer','courts',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(6,'lawyer','tasks',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(7,'lawyer','hr',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(8,'lawyer','leaves',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(9,'lawyer','permissions',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(10,'lawyer','consultations',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(11,'lawyer','system',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(12,'lawyer','leaves_request',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(13,'lawyer','leaves_management',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(14,'legal_consultant','dashboard',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(15,'legal_consultant','contact',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(16,'legal_consultant','clients',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(17,'legal_consultant','cases',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(18,'legal_consultant','courts',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(19,'legal_consultant','tasks',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(20,'legal_consultant','hr',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(21,'legal_consultant','leaves',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(22,'legal_consultant','permissions',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(23,'legal_consultant','consultations',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(24,'legal_consultant','system',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(25,'legal_consultant','leaves_request',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(26,'legal_consultant','leaves_management',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(27,'admin_staff','dashboard',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(28,'admin_staff','contact',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(29,'admin_staff','clients',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(30,'admin_staff','cases',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(31,'admin_staff','courts',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(32,'admin_staff','tasks',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(33,'admin_staff','hr',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(34,'admin_staff','leaves',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(35,'admin_staff','permissions',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(36,'admin_staff','consultations',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(37,'admin_staff','system',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(38,'admin_staff','leaves_request',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(39,'admin_staff','leaves_management',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(40,'accountant','dashboard',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(41,'accountant','contact',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(42,'accountant','clients',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(43,'accountant','cases',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(44,'accountant','courts',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(45,'accountant','tasks',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(46,'accountant','hr',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(47,'accountant','leaves',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(48,'accountant','permissions',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(49,'accountant','consultations',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(50,'accountant','system',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(51,'accountant','leaves_request',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(52,'accountant','leaves_management',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(53,'secretary','dashboard',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(54,'secretary','contact',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(55,'secretary','clients',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(56,'secretary','cases',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(57,'secretary','courts',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(58,'secretary','tasks',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(59,'secretary','hr',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(60,'secretary','leaves',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(61,'secretary','permissions',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(62,'secretary','consultations',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(63,'secretary','system',0,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(64,'secretary','leaves_request',1,'2026-12-03 17:52:51','2026-12-03 17:52:51'),
(65,'secretary','leaves_management',0,'2026-12-03 17:52:51','2026-12-03 17:52:51');

INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_02_000001_extend_users_and_create_access_control',1),
(5,'2026_12_02_000002_create_user_settings',1),
(6,'2026_12_02_000003_split_leave_permissions',1),
(7,'2026_12_03_000001_add_branch_country_to_records',1);


SET FOREIGN_KEY_CHECKS = 1;
