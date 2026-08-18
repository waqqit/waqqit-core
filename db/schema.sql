-- Waqqit Core: reference schema for local and staging review.
-- The WordPress plugin owns migrations through dbDelta in wp-plugin/waqqit-core/includes/db.php.
-- Replace wp_ with the configured WordPress table prefix when reviewing manually.

CREATE TABLE IF NOT EXISTS `wp_waqqit_schedule_instances` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `date_ymd` CHAR(10) NOT NULL,
  `inputs_hash` CHAR(64) NOT NULL,
  `schedule_json` LONGTEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_date` (`user_id`, `date_ymd`),
  KEY `idx_user` (`user_id`),
  KEY `idx_date` (`date_ymd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_prayer_cache` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date_ymd` CHAR(10) NOT NULL,
  `city` VARCHAR(190) NOT NULL,
  `country` VARCHAR(190) NOT NULL,
  `method_id` INT NOT NULL,
  `school` INT NOT NULL DEFAULT 0,
  `timings_json` LONGTEXT NOT NULL,
  `source` VARCHAR(50) NOT NULL,
  `fetched_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_lookup` (`date_ymd`, `city`, `country`, `method_id`, `school`),
  KEY `idx_date` (`date_ymd`),
  KEY `idx_city_country` (`city`, `country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_user_tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(190) NOT NULL,
  `period` VARCHAR(32) NOT NULL DEFAULT 'morning',
  `priority` VARCHAR(16) NOT NULL DEFAULT 'medium',
  `tags_json` LONGTEXT NULL,
  `due_date` CHAR(10) NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` VARCHAR(16) NOT NULL DEFAULT 'open',
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_period` (`user_id`, `period`),
  KEY `idx_user_date` (`user_id`, `due_date`),
  KEY `idx_user_status` (`user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_completions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `task_id` BIGINT UNSIGNED NOT NULL,
  `date_ymd` CHAR(10) NOT NULL,
  `completed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_completion` (`user_id`, `task_id`, `date_ymd`),
  KEY `idx_user_date` (`user_id`, `date_ymd`),
  KEY `idx_task` (`task_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_prayer_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `date_ymd` CHAR(10) NOT NULL,
  `prayer` VARCHAR(16) NOT NULL,
  `status` VARCHAR(16) NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_prayer_log` (`user_id`, `date_ymd`, `prayer`),
  KEY `idx_user_date` (`user_id`, `date_ymd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `wp_waqqit_habit_checkins` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `habit_key` VARCHAR(100) NOT NULL,
  `date_ymd` CHAR(10) NOT NULL,
  `value` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_habit_checkin` (`user_id`, `habit_key`, `date_ymd`),
  KEY `idx_user_date` (`user_id`, `date_ymd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
