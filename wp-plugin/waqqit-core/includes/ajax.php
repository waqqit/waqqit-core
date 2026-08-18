<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_post_value($key, $default = '') {
  return isset($_POST[$key]) ? wp_unslash($_POST[$key]) : $default;
}

function waqqit_core_post_json($key, $default = array()) {
  $value = waqqit_core_post_value($key, '');
  if (is_array($value)) {
    return $value;
  }

  $decoded = json_decode((string) $value, true);
  return is_array($decoded) ? $decoded : $default;
}

function waqqit_core_ajax_success($data, $status = 200) {
  wp_send_json_success($data, $status);
}

function waqqit_core_ajax_failure_from_error($error) {
  wp_send_json_error(array(
    'code' => $error->get_error_code(),
    'message' => $error->get_error_message(),
  ), intval($error->get_error_data()['status'] ?? 400));
}

function waqqit_core_ajax_create_task() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  if (!waqqit_core_rate_limit_allows('create_task', 20)) {
    wp_send_json_error(array('code' => 'rate_limited', 'message' => __('Please wait a moment and try again.', WAQQIT_CORE_TEXTDOMAIN)), 429);
  }

  $task = waqqit_core_create_task_for_user(get_current_user_id(), waqqit_core_post_json('task'));
  if (is_wp_error($task)) {
    waqqit_core_ajax_failure_from_error($task);
  }

  waqqit_core_ajax_success(array('message' => __('Task created.', WAQQIT_CORE_TEXTDOMAIN), 'task' => waqqit_core_to_client_task($task)), 201);
}

function waqqit_core_ajax_update_task() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $task_id = absint(waqqit_core_post_value('task_id'));
  $task = waqqit_core_update_task_for_user($task_id, get_current_user_id(), waqqit_core_post_json('fields'));
  if (is_wp_error($task)) {
    waqqit_core_ajax_failure_from_error($task);
  }

  waqqit_core_ajax_success(array('message' => __('Task updated.', WAQQIT_CORE_TEXTDOMAIN), 'task' => waqqit_core_to_client_task($task)));
}

function waqqit_core_ajax_delete_task() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $result = waqqit_core_delete_task_for_user(absint(waqqit_core_post_value('task_id')), get_current_user_id());
  if (is_wp_error($result)) {
    waqqit_core_ajax_failure_from_error($result);
  }

  waqqit_core_ajax_success(array('message' => __('Task deleted.', WAQQIT_CORE_TEXTDOMAIN)));
}

function waqqit_core_ajax_reorder_tasks() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $order = waqqit_core_post_json('order');
  $result = waqqit_core_reorder_tasks_for_user(get_current_user_id(), $order);
  if (is_wp_error($result)) {
    waqqit_core_ajax_failure_from_error($result);
  }

  waqqit_core_ajax_success(array('message' => __('Task order updated.', WAQQIT_CORE_TEXTDOMAIN)));
}

function waqqit_core_ajax_toggle_task() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $completed = filter_var(waqqit_core_post_value('completed'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
  if ($completed === null) {
    wp_send_json_error(array('code' => 'invalid_completion_state', 'message' => __('Please provide a valid completion state.', WAQQIT_CORE_TEXTDOMAIN)), 400);
  }

  $result = waqqit_core_set_task_completion(
    absint(waqqit_core_post_value('task_id')),
    get_current_user_id(),
    $completed,
    sanitize_text_field(waqqit_core_post_value('date_ymd'))
  );
  if (is_wp_error($result)) {
    waqqit_core_ajax_failure_from_error($result);
  }

  waqqit_core_ajax_success(array('message' => __('Task completion updated.', WAQQIT_CORE_TEXTDOMAIN), 'completion' => $result));
}

function waqqit_core_ajax_mark_prayer() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $result = waqqit_core_set_prayer_status_for_user(
    get_current_user_id(),
    sanitize_key(waqqit_core_post_value('prayer')),
    sanitize_key(waqqit_core_post_value('status')),
    sanitize_text_field(waqqit_core_post_value('date_ymd'))
  );
  if (is_wp_error($result)) {
    waqqit_core_ajax_failure_from_error($result);
  }

  waqqit_core_ajax_success(array('message' => __('Prayer status updated.', WAQQIT_CORE_TEXTDOMAIN), 'prayer' => $result));
}

function waqqit_core_ajax_update_setting() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_SETTINGS_NONCE_ACTION);
  $key = sanitize_key(waqqit_core_post_value('key'));
  if (!in_array($key, waqqit_core_allowed_setting_keys(), true)) {
    wp_send_json_error(array('code' => 'invalid_setting', 'message' => __('This setting is not available.', WAQQIT_CORE_TEXTDOMAIN)), 400);
  }

  $value = waqqit_core_post_value('value');
  if ($key === 'location') {
    $value = waqqit_core_sanitize_location(waqqit_core_post_json('value'));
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
    wp_send_json_error(array('code' => 'invalid_setting_value', 'message' => __('Please provide a valid value for this setting.', WAQQIT_CORE_TEXTDOMAIN)), 400);
  }

  $preferences = waqqit_core_update_user_preference($key, $value, get_current_user_id());
  waqqit_core_ajax_success(array('message' => __('Setting updated.', WAQQIT_CORE_TEXTDOMAIN), 'preferences' => $preferences));
}

function waqqit_core_ajax_onboarding_step() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_ONBOARDING_NONCE_ACTION);
  $step = absint(waqqit_core_post_value('step'));
  $data = waqqit_core_post_json('data');
  if ($step < 1 || $step > 4) {
    wp_send_json_error(array('code' => 'invalid_onboarding_step', 'message' => __('Please provide a valid onboarding step.', WAQQIT_CORE_TEXTDOMAIN)), 400);
  }

  if ($step === 1) {
    $location = waqqit_core_sanitize_location($data);
    if (!$location) {
      wp_send_json_error(array('code' => 'invalid_location', 'message' => __('Please provide a valid location.', WAQQIT_CORE_TEXTDOMAIN)), 400);
    }
    waqqit_core_update_user_preference('location', $location);
  }

  if ($step === 2) {
    $method = absint($data['calc_method'] ?? 0);
    if (!$method) {
      wp_send_json_error(array('code' => 'invalid_calc_method', 'message' => __('Please select a calculation method.', WAQQIT_CORE_TEXTDOMAIN)), 400);
    }
    waqqit_core_update_user_preference('calc_method', $method);
  }

  if ($step === 3) {
    $sleep_start = waqqit_core_sanitize_time($data['sleep_start'] ?? '');
    $sleep_end = waqqit_core_sanitize_time($data['sleep_end'] ?? '');
    if (!$sleep_start || !$sleep_end) {
      wp_send_json_error(array('code' => 'invalid_sleep_window', 'message' => __('Please provide a valid sleep window.', WAQQIT_CORE_TEXTDOMAIN)), 400);
    }
    waqqit_core_update_user_preference('sleep_start', $sleep_start);
    waqqit_core_update_user_preference('sleep_end', $sleep_end);
  }

  if ($step === 4) {
    $template_id = absint($data['template_id'] ?? 0);
    if ($template_id && get_post_type($template_id) !== waqqit_core_get_template_post_type()) {
      wp_send_json_error(array('code' => 'invalid_template', 'message' => __('Please select a valid template.', WAQQIT_CORE_TEXTDOMAIN)), 400);
    }
    if ($template_id) {
      update_user_meta(get_current_user_id(), 'waqqit_active_template', $template_id);
    }
    update_user_meta(get_current_user_id(), 'waqqit_onboarded', 1);
  }

  waqqit_core_ajax_success(array('next_step' => min($step + 1, 4), 'completed' => $step === 4));
}

function waqqit_core_ajax_apply_template() {
  waqqit_core_require_ajax_auth(WAQQIT_CORE_AJAX_NONCE_ACTION);
  $template_id = absint(waqqit_core_post_value('template_id'));
  if (!$template_id || get_post_type($template_id) !== waqqit_core_get_template_post_type()) {
    wp_send_json_error(array('code' => 'invalid_template', 'message' => __('Please select a valid template.', WAQQIT_CORE_TEXTDOMAIN)), 400);
  }

  update_user_meta(get_current_user_id(), 'waqqit_active_template', $template_id);
  waqqit_core_ajax_success(array('message' => __('Template applied.', WAQQIT_CORE_TEXTDOMAIN), 'template_id' => $template_id));
}

function waqqit_core_register_ajax_handlers() {
  add_action('wp_ajax_waqqit_create_task', 'waqqit_core_ajax_create_task');
  add_action('wp_ajax_waqqit_update_task', 'waqqit_core_ajax_update_task');
  add_action('wp_ajax_waqqit_delete_task', 'waqqit_core_ajax_delete_task');
  add_action('wp_ajax_waqqit_reorder_tasks', 'waqqit_core_ajax_reorder_tasks');
  add_action('wp_ajax_waqqit_toggle_task', 'waqqit_core_ajax_toggle_task');
  add_action('wp_ajax_waqqit_mark_prayer', 'waqqit_core_ajax_mark_prayer');
  add_action('wp_ajax_waqqit_update_setting', 'waqqit_core_ajax_update_setting');
  add_action('wp_ajax_waqqit_onboarding_step', 'waqqit_core_ajax_onboarding_step');
  add_action('wp_ajax_waqqit_apply_template', 'waqqit_core_ajax_apply_template');
}
