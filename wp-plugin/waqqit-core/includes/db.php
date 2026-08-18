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
  $table_prayer_cache = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $table_tasks = waqqit_core_table(WAQQIT_CORE_TABLE_USER_TASKS_SUFFIX);
  $table_completions = waqqit_core_table(WAQQIT_CORE_TABLE_COMPLETIONS_SUFFIX);
  $table_prayer_log = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_LOG_SUFFIX);
  $table_habit_checkins = waqqit_core_table(WAQQIT_CORE_TABLE_HABIT_CHECKINS_SUFFIX);

  $sql_instances = "CREATE TABLE `$table_instances` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    date_ymd CHAR(10) NOT NULL,
    inputs_hash CHAR(64) NOT NULL,
    schedule_json LONGTEXT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY uniq_user_date (user_id, date_ymd),
    KEY idx_user (user_id),
    KEY idx_date (date_ymd)
  ) $charset;";

  $sql_prayer_cache = "CREATE TABLE `$table_prayer_cache` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    date_ymd CHAR(10) NOT NULL,
    city VARCHAR(190) NOT NULL,
    country VARCHAR(190) NOT NULL,
    method_id INT NOT NULL,
    school INT NOT NULL DEFAULT 0,
    timings_json LONGTEXT NOT NULL,
    source VARCHAR(50) NOT NULL,
    fetched_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY uniq_lookup (date_ymd, city, country, method_id, school),
    KEY idx_date (date_ymd),
    KEY idx_city_country (city, country)
  ) $charset;";

  $sql_tasks = "CREATE TABLE `$table_tasks` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(190) NOT NULL,
    period VARCHAR(32) NOT NULL DEFAULT 'morning',
    priority VARCHAR(16) NOT NULL DEFAULT 'medium',
    tags_json LONGTEXT NULL,
    due_date CHAR(10) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(16) NOT NULL DEFAULT 'open',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    KEY idx_user_period (user_id, period),
    KEY idx_user_date (user_id, due_date),
    KEY idx_user_status (user_id, status)
  ) $charset;";

  $sql_completions = "CREATE TABLE `$table_completions` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    task_id BIGINT UNSIGNED NOT NULL,
    date_ymd CHAR(10) NOT NULL,
    completed_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY uniq_completion (user_id, task_id, date_ymd),
    KEY idx_user_date (user_id, date_ymd),
    KEY idx_task (task_id)
  ) $charset;";

  $sql_prayer_log = "CREATE TABLE `$table_prayer_log` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    date_ymd CHAR(10) NOT NULL,
    prayer VARCHAR(16) NOT NULL,
    status VARCHAR(16) NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY uniq_prayer_log (user_id, date_ymd, prayer),
    KEY idx_user_date (user_id, date_ymd)
  ) $charset;";

  $sql_habit_checkins = "CREATE TABLE `$table_habit_checkins` (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    habit_key VARCHAR(100) NOT NULL,
    date_ymd CHAR(10) NOT NULL,
    value TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY  (id),
    UNIQUE KEY uniq_habit_checkin (user_id, habit_key, date_ymd),
    KEY idx_user_date (user_id, date_ymd)
  ) $charset;";

  dbDelta($sql_instances);
  dbDelta($sql_prayer_cache);
  dbDelta($sql_tasks);
  dbDelta($sql_completions);
  dbDelta($sql_prayer_log);
  dbDelta($sql_habit_checkins);

  update_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, WAQQIT_CORE_SCHEMA_VERSION, false);
}

function waqqit_core_db_upgrade_if_needed() {
  $current = intval(get_option(WAQQIT_CORE_OPT_SCHEMA_VERSION, 0));
  if ($current >= WAQQIT_CORE_SCHEMA_VERSION) {
    return;
  }

  waqqit_core_db_install();
}
