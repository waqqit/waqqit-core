<?php
if (!defined('ABSPATH')) exit;

define('WAQQIT_CORE_SCHEMA_VERSION', 2);
define('WAQQIT_CORE_OPT_SCHEMA_VERSION', 'waqqit_schema_version');
define('WAQQIT_CORE_OPT_SETTINGS', 'waqqit_settings_v1');

define('WAQQIT_CORE_TABLE_INSTANCES_SUFFIX', 'waqqit_schedule_instances');
define('WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX', 'waqqit_prayer_cache');
define('WAQQIT_CORE_TABLE_USER_TASKS_SUFFIX', 'waqqit_user_tasks');
define('WAQQIT_CORE_TABLE_COMPLETIONS_SUFFIX', 'waqqit_completions');
define('WAQQIT_CORE_TABLE_PRAYER_LOG_SUFFIX', 'waqqit_prayer_log');
define('WAQQIT_CORE_TABLE_HABIT_CHECKINS_SUFFIX', 'waqqit_habit_checkins');

define('WAQQIT_CORE_AJAX_NONCE_ACTION', 'waqqit_app');
define('WAQQIT_CORE_SETTINGS_NONCE_ACTION', 'waqqit_settings');
define('WAQQIT_CORE_ONBOARDING_NONCE_ACTION', 'waqqit_onboarding');

define('WAQQIT_CORE_APP_VERSION', '1.0.0');

function waqqit_core_task_periods() {
  return array('before_fajr', 'after_fajr', 'morning', 'before_dhuhr', 'after_dhuhr', 'before_asr', 'after_asr', 'before_maghrib', 'after_maghrib', 'before_isha', 'after_isha', 'evening');
}

function waqqit_core_task_priorities() {
  return array('low', 'medium', 'high');
}

function waqqit_core_prayer_names() {
  return array('fajr', 'dhuhr', 'asr', 'maghrib', 'isha');
}

function waqqit_core_prayer_statuses() {
  return array('completed', 'missed', 'deferred');
}

function waqqit_core_allowed_setting_keys() {
  return array('location', 'calc_method', 'sleep_start', 'sleep_end', 'language', 'privacy_mode');
}

function waqqit_core_current_date() {
  return wp_date('Y-m-d');
}

function waqqit_core_now() {
  return current_time('mysql', true);
}

function waqqit_core_sanitize_date($value) {
  if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
    return null;
  }

  $date = DateTime::createFromFormat('Y-m-d', $value);
  return $date && $date->format('Y-m-d') === $value ? $value : null;
}

function waqqit_core_sanitize_time($value) {
  return is_string($value) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value) ? $value : null;
}

function waqqit_core_sanitize_tags($tags) {
  if (!is_array($tags)) {
    return array();
  }

  $clean = array();
  foreach ($tags as $tag) {
    $tag = sanitize_key($tag);
    if ($tag !== '') {
      $clean[] = $tag;
    }
  }

  return array_values(array_unique(array_slice($clean, 0, 20)));
}

function waqqit_core_user_preferences($user_id = 0) {
  $user_id = $user_id ?: get_current_user_id();
  $defaults = array(
    'location' => array(),
    'calc_method' => '',
    'sleep_start' => '23:00',
    'sleep_end' => '06:00',
    'language' => 'ar',
    'privacy_mode' => false,
  );
  $saved = get_user_meta($user_id, 'waqqit_preferences', true);

  return array_merge($defaults, is_array($saved) ? $saved : array());
}

function waqqit_core_update_user_preference($key, $value, $user_id = 0) {
  $user_id = $user_id ?: get_current_user_id();
  $preferences = waqqit_core_user_preferences($user_id);
  $preferences[$key] = $value;
  update_user_meta($user_id, 'waqqit_preferences', $preferences);
  update_user_meta($user_id, 'waqqit_' . $key, $value);

  return $preferences;
}

function waqqit_core_require_ajax_auth($nonce_action) {
  if (!is_user_logged_in()) {
    wp_send_json_error(array('code' => 'authentication_required', 'message' => __('Please sign in to continue.', WAQQIT_CORE_TEXTDOMAIN)), 401);
  }

  if (!check_ajax_referer($nonce_action, 'nonce', false)) {
    wp_send_json_error(array('code' => 'invalid_request', 'message' => __('The request could not be verified. Please refresh and try again.', WAQQIT_CORE_TEXTDOMAIN)), 403);
  }
}

function waqqit_core_get_task_table() {
  return waqqit_core_table(WAQQIT_CORE_TABLE_USER_TASKS_SUFFIX);
}

function waqqit_core_get_completion_table() {
  return waqqit_core_table(WAQQIT_CORE_TABLE_COMPLETIONS_SUFFIX);
}

function waqqit_core_get_prayer_log_table() {
  return waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_LOG_SUFFIX);
}

function waqqit_core_to_client_task($task) {
  $task = is_array($task) ? $task : array();
  $task['id'] = intval($task['id'] ?? 0);
  $task['user_id'] = intval($task['user_id'] ?? 0);
  $task['sort_order'] = intval($task['sort_order'] ?? 0);
  $task['tags'] = !empty($task['tags_json']) ? json_decode($task['tags_json'], true) : array();
  $task['tags'] = is_array($task['tags']) ? $task['tags'] : array();
  unset($task['tags_json']);

  return $task;
}

function waqqit_core_prepare_client_user() {
  $user = wp_get_current_user();
  if (!$user || !$user->exists()) {
    return null;
  }

  return array('id' => intval($user->ID), 'name' => $user->display_name);
}

function waqqit_core_app_client_config() {
  return array(
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'nonces' => array(
      'app' => wp_create_nonce(WAQQIT_CORE_AJAX_NONCE_ACTION),
      'settings' => wp_create_nonce(WAQQIT_CORE_SETTINGS_NONCE_ACTION),
      'onboarding' => wp_create_nonce(WAQQIT_CORE_ONBOARDING_NONCE_ACTION),
    ),
    'direction' => 'rtl',
    'locale' => get_locale(),
  );
}

function waqqit_core_feature_flags() {
  return array('tasks' => true, 'prayerLog' => true, 'preferences' => true, 'templates' => true, 'trackers' => false, 'goals' => false, 'insights' => false);
}

function waqqit_core_health_payload() {
  return array('ok' => true, 'version' => WAQQIT_CORE_VERSION, 'schema_version' => WAQQIT_CORE_SCHEMA_VERSION, 'time' => gmdate('c'));
}

function waqqit_core_sanitize_location($location) {
  if (!is_array($location)) {
    return null;
  }

  $city = sanitize_text_field($location['city'] ?? '');
  $country = sanitize_text_field($location['country'] ?? '');
  if ($city === '' || $country === '') {
    return null;
  }

  $lat = isset($location['lat']) ? floatval($location['lat']) : null;
  $lng = isset($location['lng']) ? floatval($location['lng']) : null;
  if (($lat !== null && ($lat < -90 || $lat > 90)) || ($lng !== null && ($lng < -180 || $lng > 180))) {
    return null;
  }

  return array('city' => $city, 'country' => $country, 'lat' => $lat, 'lng' => $lng);
}

function waqqit_core_is_valid_task_period($period) {
  return in_array($period, waqqit_core_task_periods(), true);
}

function waqqit_core_is_valid_task_priority($priority) {
  return in_array($priority, waqqit_core_task_priorities(), true);
}

function waqqit_core_is_valid_prayer_name($prayer) {
  return in_array($prayer, waqqit_core_prayer_names(), true);
}

function waqqit_core_is_valid_prayer_status($status) {
  return in_array($status, waqqit_core_prayer_statuses(), true);
}

function waqqit_core_json_response($data, $status = 200) {
  return new WP_REST_Response(array('ok' => true, 'data' => $data), $status);
}

function waqqit_core_rest_error($code, $message, $status) {
  return new WP_Error($code, $message, array('status' => $status));
}

function waqqit_core_current_user_can_access(WP_REST_Request $request) {
  return is_user_logged_in();
}

function waqqit_core_rate_limit_allows($action, $limit = 60, $window = MINUTE_IN_SECONDS) {
  $key = 'waqqit_rate_' . md5(get_current_user_id() . '|' . $action);
  $count = intval(get_transient($key));
  if ($count >= $limit) {
    return false;
  }

  set_transient($key, $count + 1, $window);
  return true;
}

function waqqit_core_no_ai_runtime_notice() {
  return __('Waqqit Core uses deterministic scheduling only.', WAQQIT_CORE_TEXTDOMAIN);
}

function waqqit_core_is_rtl_user_interface() {
  return true;
}

function waqqit_core_asset_version($path) {
  $full_path = WAQQIT_CORE_PATH . ltrim($path, '/');
  return file_exists($full_path) ? (string) filemtime($full_path) : WAQQIT_CORE_VERSION;
}

function waqqit_core_is_app_asset_request() {
  return !is_admin();
}

function waqqit_core_get_app_login_url() {
  return home_url('/login/');
}

function waqqit_core_get_app_home_url() {
  return home_url('/app/today/');
}

function waqqit_core_get_app_views() {
  return array('today', 'tasks', 'templates', 'trackers', 'goals', 'insights', 'settings');
}

function waqqit_core_get_valid_view($view) {
  return in_array($view, waqqit_core_get_app_views(), true) ? $view : 'today';
}

function waqqit_core_get_template_post_type() {
  return 'waqqit_template';
}

function waqqit_core_get_template_taxonomy() {
  return 'waqqit_template_cat';
}

function waqqit_core_get_task_post_type() {
  return 'waqqit_task';
}

function waqqit_core_get_task_taxonomy() {
  return 'waqqit_task_tag';
}

function waqqit_core_get_rollback_note() {
  return 'Revert the batch commit and reactivate the previous plugin release.';
}

function waqqit_core_get_accessibility_target() {
  return 'WCAG 2.1 AA';
}

function waqqit_core_get_geometry_tokens() {
  return array('outer' => 24, 'container' => 12, 'internal' => 0, 'cta' => 8);
}

function waqqit_core_should_render_shadows() {
  return false;
}

function waqqit_core_get_deployment_target() {
  return 'staging';
}

function waqqit_core_is_production_ready() {
  return false;
}

function waqqit_core_has_no_ai_runtime() {
  return true;
}

function waqqit_core_get_design_system_status() {
  return 'constitutional-v1.4';
}

function waqqit_core_get_build_phase() {
  return 'foundation-data-api';
}

function waqqit_core_get_project_policy() {
  return array('source_of_truth' => 'github', 'deployment' => 'staging-first-production-manual', 'design' => 'rtl-native-monastic-grid');
}

function waqqit_core_task_cache_key($user_id) {
  return 'waqqit_tasks_' . absint($user_id);
}

function waqqit_core_clear_task_cache($user_id) {
  delete_transient(waqqit_core_task_cache_key($user_id));
}

function waqqit_core_task_cache_ttl() {
  return 5 * MINUTE_IN_SECONDS;
}

function waqqit_core_get_user_task_limit() {
  return 500;
}

function waqqit_core_is_valid_user_language($language) {
  return in_array($language, array('ar', 'en'), true);
}

function waqqit_core_get_admin_capability() {
  return 'manage_options';
}

function waqqit_core_is_admin_user() {
  return current_user_can(waqqit_core_get_admin_capability());
}

function waqqit_core_get_future_feature_message() {
  return __('This feature is planned for a later release.', WAQQIT_CORE_TEXTDOMAIN);
}

function waqqit_core_get_app_context() {
  return array(
    'user' => waqqit_core_prepare_client_user(),
    'preferences' => waqqit_core_user_preferences(),
    'config' => waqqit_core_app_client_config(),
    'features' => waqqit_core_feature_flags(),
    'date' => waqqit_core_current_date(),
    'direction' => 'rtl',
  );
}

function waqqit_core_is_feature_enabled($feature) {
  $features = waqqit_core_feature_flags();
  return !empty($features[$feature]);
}

function waqqit_core_get_user_task_export_fields() {
  return array('id', 'title', 'period', 'priority', 'tags', 'due_date', 'sort_order', 'status', 'created_at', 'updated_at');
}

function waqqit_core_get_export_filename() {
  return 'waqqit-data-' . gmdate('Y-m-d') . '.json';
}

function waqqit_core_log_debug($message) {
  if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('[Waqqit Core] ' . $message);
  }
}

function waqqit_core_is_bricks_active() {
  return defined('BRICKS_VERSION');
}

function waqqit_core_get_bricks_contract() {
  return array('rendering' => 'shortcodes', 'templates' => 'bricks');
}

function waqqit_core_get_system_status() {
  return array('features' => waqqit_core_feature_flags(), 'build_phase' => waqqit_core_get_build_phase(), 'deployment' => waqqit_core_get_deployment_target());
}

function waqqit_core_end_of_constants() {
  return true;
}
