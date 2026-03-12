-- Waqqit reference schema
-- Runtime source of truth remains dbDelta inside the plugin.
-- This SQL file exists for review, onboarding, and staging verification.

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

-- Post-MVP reference tables (not active runtime yet)
-- They are intentionally documented here instead of shipping dbDelta migrations.
-- Future candidates:
-- wp_waqqit_tasks
-- wp_waqqit_templates
-- wp_waqqit_trackers
-- wp_waqqit_goals
