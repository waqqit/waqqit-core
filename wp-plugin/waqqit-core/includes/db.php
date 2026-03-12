<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_table($suffix) {
  global $wpdb;
  return $wpdb->prefix . $suffix;
}

function waqqit_core_db_install() {
  global $wpdb;
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';

  $charset = $wpdb->get_charset_collate();

  $table_instances = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $sql_instances = "CREATE TABLE IF NOT EXISTS `$table_instances` (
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
  ) $charset;";

  $table_prayer = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $sql_prayer = "CREATE TABLE IF NOT EXISTS `$table_prayer` (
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
  ) $charset;";

  dbDelta($sql_instances);
  dbDelta($sql_prayer);

  update_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, WAQQIT_CORE_SCHEMA_VERSION, false);
}

function waqqit_core_db_upgrade_if_needed() {
  $current = intval(get_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, 0));
  if ($current >= WAQQIT_CORE_SCHEMA_VERSION) return;
  waqqit_core_db_install();
}
