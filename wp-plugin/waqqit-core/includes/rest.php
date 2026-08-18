<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_rest_routes() {
  add_action('rest_api_init', function () {
    register_rest_route('waqqit/v1', '/health', array(
      'methods' => 'GET',
      'permission_callback' => '__return_true',
      'callback' => function () {
        return new WP_REST_Response(waqqit_core_health_payload(), 200);
      },
    ));

    register_rest_route('waqqit/v1', '/generate', array(
      'methods' => 'POST',
      'permission_callback' => 'waqqit_core_current_user_can_access',
      'callback' => 'waqqit_rest_generate',
    ));

    register_rest_route('waqqit/v1', '/instances', array(
      'methods' => 'GET',
      'permission_callback' => 'waqqit_core_current_user_can_access',
      'callback' => 'waqqit_rest_instances',
    ));

    register_rest_route('waqqit/v1', '/instances/(?P<id>\d+)', array(
      'methods' => 'GET',
      'permission_callback' => 'waqqit_core_current_user_can_access',
      'callback' => 'waqqit_rest_instance_by_id',
    ));

    register_rest_route('waqqit/v1', '/app', array(
      'methods' => 'GET',
      'permission_callback' => 'waqqit_core_current_user_can_access',
      'callback' => 'waqqit_rest_app_context',
    ));

    register_rest_route('waqqit/v1', '/tasks', array(
      array(
        'methods' => 'GET',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_tasks',
      ),
      array(
        'methods' => 'POST',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_create_task',
      ),
    ));

    register_rest_route('waqqit/v1', '/tasks/(?P<id>\d+)', array(
      array(
        'methods' => 'PATCH',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_update_task',
      ),
      array(
        'methods' => 'DELETE',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_delete_task',
      ),
    ));

    register_rest_route('waqqit/v1', '/tasks/(?P<id>\d+)/completion', array(
      'methods' => 'POST',
      'permission_callback' => 'waqqit_core_current_user_can_access',
      'callback' => 'waqqit_rest_toggle_task_completion',
    ));

    register_rest_route('waqqit/v1', '/prayer-log', array(
      array(
        'methods' => 'GET',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_prayer_log',
      ),
      array(
        'methods' => 'PUT',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_update_prayer_log',
      ),
    ));

    register_rest_route('waqqit/v1', '/preferences', array(
      array(
        'methods' => 'GET',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_preferences',
      ),
      array(
        'methods' => 'PUT',
        'permission_callback' => 'waqqit_core_current_user_can_access',
        'callback' => 'waqqit_rest_update_preferences',
      ),
    ));

    register_rest_route('waqqit/v1', '/templates', array(
      'methods' => 'GET',
      'permission_callback' => '__return_true',
      'callback' => 'waqqit_rest_templates',
    ));
  });
}

function waqqit_get_settings() {
  $defaults = array(
    'city' => 'Cairo',
    'country' => 'Egypt',
    'method_id' => 5,
    'school' => 0,
    'lat' => 30.0444,
    'lng' => 31.2357,
    'tz' => 2.0,
    'sleep_start' => '23:00',
    'sleep_end' => '06:00',
  );
  $settings = get_option(WAQQIT_CORE_OPT_SETTINGS, array());
  return array_merge($defaults, is_array($settings) ? $settings : array());
}

function waqqit_rest_generate(WP_REST_Request $request) {
  if (!waqqit_core_rate_limit_allows('generate', 20)) {
    return waqqit_core_rest_error('waqqit_rate_limited', __('Please wait a moment and try again.', WAQQIT_CORE_TEXTDOMAIN), 429);
  }

  $user_id = get_current_user_id();
  $body = $request->get_json_params();
  $body = is_array($body) ? $body : array();
  $date_ymd = waqqit_core_sanitize_date($body['date_ymd'] ?? '') ?: waqqit_core_current_date();
  $settings = waqqit_get_settings();
  $sleep_start = waqqit_core_sanitize_time($body['sleep_start'] ?? $settings['sleep_start']) ?: $settings['sleep_start'];
  $sleep_end = waqqit_core_sanitize_time($body['sleep_end'] ?? $settings['sleep_end']) ?: $settings['sleep_end'];
  $tasks = isset($body['tasks']) && is_array($body['tasks']) ? $body['tasks'] : array();

  $prayer = waqqit_prayer_get_timings($date_ymd, $settings);
  $inputs = array(
    'date_ymd' => $date_ymd,
    'sleep_start' => $sleep_start,
    'sleep_end' => $sleep_end,
    'anchors' => waqqit_prayer_timings_to_anchors($prayer['timings']),
    'tasks' => $tasks,
    'prayer_source' => $prayer['source'],
  );
  $dayplan = waqqit_build_dayplan($inputs);

  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $now = waqqit_core_now();
  $wpdb->query($wpdb->prepare("DELETE FROM `$table` WHERE user_id = %d AND date_ymd = %s", $user_id, $date_ymd));
  $saved = $wpdb->insert($table, array(
    'user_id' => $user_id,
    'date_ymd' => $date_ymd,
    'inputs_hash' => $dayplan['inputs_hash'],
    'schedule_json' => wp_json_encode($dayplan),
    'created_at' => $now,
    'updated_at' => $now,
  ), array('%d', '%s', '%s', '%s', '%s', '%s'));

  if ($saved === false) {
    return waqqit_core_rest_error('waqqit_schedule_save_failed', __('The schedule could not be saved. Please try again.', WAQQIT_CORE_TEXTDOMAIN), 500);
  }

  return waqqit_core_json_response(array(
    'id' => intval($wpdb->insert_id),
    'inputs_hash' => $dayplan['inputs_hash'],
    'prayer_source' => $prayer['source'],
    'dayplan' => $dayplan,
  ));
}

function waqqit_rest_instances(WP_REST_Request $request) {
  global $wpdb;
  $user_id = get_current_user_id();
  $date = waqqit_core_sanitize_date($request->get_param('date'));
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $sql = $date
    ? $wpdb->prepare("SELECT * FROM `$table` WHERE user_id = %d AND date_ymd = %s LIMIT 1", $user_id, $date)
    : $wpdb->prepare("SELECT * FROM `$table` WHERE user_id = %d ORDER BY date_ymd DESC LIMIT 10", $user_id);
  $rows = $wpdb->get_results($sql, ARRAY_A);

  foreach ($rows as &$row) {
    $row['schedule'] = json_decode($row['schedule_json'], true);
    unset($row['schedule_json']);
  }

  return waqqit_core_json_response(array('items' => $rows));
}

function waqqit_rest_instance_by_id(WP_REST_Request $request) {
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM `$table` WHERE id = %d AND user_id = %d LIMIT 1", absint($request->get_param('id')), get_current_user_id()), ARRAY_A);
  if (!$row) {
    return waqqit_core_rest_error('waqqit_instance_not_found', __('The requested schedule could not be found.', WAQQIT_CORE_TEXTDOMAIN), 404);
  }

  $row['schedule'] = json_decode($row['schedule_json'], true);
  unset($row['schedule_json']);
  return waqqit_core_json_response(array('item' => $row));
}

function waqqit_rest_app_context(WP_REST_Request $request) {
  $user_id = get_current_user_id();
  $date = waqqit_core_sanitize_date($request->get_param('date')) ?: waqqit_core_current_date();

  return waqqit_core_json_response(array(
    'app' => waqqit_core_get_app_context(),
    'tasks' => waqqit_core_get_tasks_for_user($user_id, array('date_ymd' => $date)),
    'prayer_log' => waqqit_core_get_prayer_log_for_user($user_id, $date),
  ));
}

function waqqit_rest_tasks(WP_REST_Request $request) {
  $args = array(
    'status' => sanitize_key($request->get_param('status')),
    'date_ymd' => waqqit_core_sanitize_date($request->get_param('date')),
    'limit' => absint($request->get_param('limit')) ?: 100,
  );

  return waqqit_core_json_response(array('items' => waqqit_core_get_tasks_for_user(get_current_user_id(), $args)));
}

function waqqit_rest_create_task(WP_REST_Request $request) {
  if (!waqqit_core_rate_limit_allows('create_task', 20)) {
    return waqqit_core_rest_error('waqqit_rate_limited', __('Please wait a moment and try again.', WAQQIT_CORE_TEXTDOMAIN), 429);
  }

  $task = waqqit_core_create_task_for_user(get_current_user_id(), $request->get_json_params());
  if (is_wp_error($task)) {
    return $task;
  }

  return waqqit_core_json_response(array('task' => waqqit_core_to_client_task($task)), 201);
}

function waqqit_rest_update_task(WP_REST_Request $request) {
  $task = waqqit_core_update_task_for_user(absint($request->get_param('id')), get_current_user_id(), $request->get_json_params());
  if (is_wp_error($task)) {
    return $task;
  }

  return waqqit_core_json_response(array('task' => waqqit_core_to_client_task($task)));
}

function waqqit_rest_delete_task(WP_REST_Request $request) {
  $result = waqqit_core_delete_task_for_user(absint($request->get_param('id')), get_current_user_id());
  if (is_wp_error($result)) {
    return $result;
  }

  return waqqit_core_json_response(array('deleted' => true));
}

function waqqit_rest_toggle_task_completion(WP_REST_Request $request) {
  $body = $request->get_json_params();
  $body = is_array($body) ? $body : array();
  $completed = filter_var($body['completed'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
  if ($completed === null) {
    return waqqit_core_rest_error('waqqit_invalid_completion_state', __('Please provide a valid completion state.', WAQQIT_CORE_TEXTDOMAIN), 400);
  }

  $result = waqqit_core_set_task_completion(absint($request->get_param('id')), get_current_user_id(), $completed, $body['date_ymd'] ?? '');
  return is_wp_error($result) ? $result : waqqit_core_json_response(array('completion' => $result));
}

function waqqit_rest_prayer_log(WP_REST_Request $request) {
  $date = waqqit_core_sanitize_date($request->get_param('date')) ?: waqqit_core_current_date();
  return waqqit_core_json_response(array('date_ymd' => $date, 'items' => waqqit_core_get_prayer_log_for_user(get_current_user_id(), $date)));
}

function waqqit_rest_update_prayer_log(WP_REST_Request $request) {
  $body = $request->get_json_params();
  $body = is_array($body) ? $body : array();
  $result = waqqit_core_set_prayer_status_for_user(get_current_user_id(), $body['prayer'] ?? '', $body['status'] ?? '', $body['date_ymd'] ?? '');
  return is_wp_error($result) ? $result : waqqit_core_json_response(array('item' => $result));
}

function waqqit_rest_preferences(WP_REST_Request $request) {
  return waqqit_core_json_response(array('preferences' => waqqit_core_user_preferences()));
}

function waqqit_rest_update_preferences(WP_REST_Request $request) {
  $body = $request->get_json_params();
  $body = is_array($body) ? $body : array();
  $key = sanitize_key($body['key'] ?? '');
  if (!in_array($key, waqqit_core_allowed_setting_keys(), true)) {
    return waqqit_core_rest_error('waqqit_invalid_setting', __('This setting is not available.', WAQQIT_CORE_TEXTDOMAIN), 400);
  }

  $value = $body['value'] ?? null;
  if ($key === 'location') {
    $value = waqqit_core_sanitize_location($value);
  } elseif ($key === 'calc_method') {
    $value = absint($value);
  } elseif ($key === 'sleep_start' || $key === 'sleep_end') {
    $value = waqqit_core_sanitize_time($value);
  } elseif ($key === 'language') {
    $value = sanitize_key($value);
    $value = in_array($value, array('ar', 'en'), true) ? $value : null;
  } elseif ($key === 'privacy_mode') {
    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
  }

  if ($value === null || $value === '') {
    return waqqit_core_rest_error('waqqit_invalid_setting_value', __('Please provide a valid value for this setting.', WAQQIT_CORE_TEXTDOMAIN), 400);
  }

  return waqqit_core_json_response(array('preferences' => waqqit_core_update_user_preference($key, $value)));
}

function waqqit_rest_templates(WP_REST_Request $request) {
  return waqqit_core_json_response(array('items' => waqqit_core_get_public_templates(array(
    'category' => sanitize_title($request->get_param('category')),
    'limit' => absint($request->get_param('limit')) ?: 12,
  ))));
}
