<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_task_input($input, $partial = false) {
  $input = is_array($input) ? $input : array();
  $data = array();

  if (!$partial || array_key_exists('title', $input)) {
    $title = sanitize_text_field($input['title'] ?? '');
    if ($title === '') {
      return new WP_Error('waqqit_invalid_title', __('Please provide a task title.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
    }
    $data['title'] = wp_html_excerpt($title, 190, '');
    if ($data['title'] === '') {
      return new WP_Error('waqqit_invalid_title', __('Please provide a task title.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
    }
  }

  if (!$partial || array_key_exists('period', $input)) {
    $period = sanitize_key($input['period'] ?? 'morning');
    if (!waqqit_core_is_valid_task_period($period)) {
      return new WP_Error('waqqit_invalid_period', __('Please select a valid time period.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
    }
    $data['period'] = $period;
  }

  if (!$partial || array_key_exists('priority', $input)) {
    $priority = sanitize_key($input['priority'] ?? 'medium');
    if (!waqqit_core_is_valid_task_priority($priority)) {
      return new WP_Error('waqqit_invalid_priority', __('Please select a valid priority.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
    }
    $data['priority'] = $priority;
  }

  if (array_key_exists('tags', $input)) {
    $data['tags'] = waqqit_core_sanitize_tags($input['tags']);
  }

  if (array_key_exists('due_date', $input)) {
    $due_date = $input['due_date'] === '' ? null : waqqit_core_sanitize_date($input['due_date']);
    if ($due_date === null && $input['due_date'] !== '') {
      return new WP_Error('waqqit_invalid_due_date', __('Please provide a valid date.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
    }
    $data['due_date'] = $due_date;
  }

  return $data;
}

function waqqit_core_get_tasks_for_user($user_id, $args = array()) {
  global $wpdb;
  $user_id = absint($user_id);
  $table = waqqit_core_get_task_table();
  $status = isset($args['status']) ? sanitize_key($args['status']) : '';
  $date_ymd = isset($args['date_ymd']) ? waqqit_core_sanitize_date($args['date_ymd']) : null;
  $limit = isset($args['limit']) ? max(1, min(100, absint($args['limit']))) : 100;

  $sql = "SELECT * FROM `$table` WHERE user_id = %d";
  $values = array($user_id);

  if ($status !== '') {
    $sql .= ' AND status = %s';
    $values[] = $status;
  }

  if ($date_ymd) {
    $sql .= ' AND (due_date IS NULL OR due_date = %s)';
    $values[] = $date_ymd;
  }

  $sql .= ' ORDER BY period ASC, sort_order ASC, id ASC LIMIT %d';
  $values[] = $limit;
  $rows = $wpdb->get_results($wpdb->prepare($sql, $values), ARRAY_A);

  return array_map('waqqit_core_to_client_task', $rows);
}

function waqqit_core_get_owned_task($task_id, $user_id) {
  global $wpdb;
  $table = waqqit_core_get_task_table();
  $task_id = absint($task_id);
  $user_id = absint($user_id);

  if (!$task_id || !$user_id) {
    return null;
  }

  return $wpdb->get_row($wpdb->prepare("SELECT * FROM `$table` WHERE id = %d AND user_id = %d LIMIT 1", $task_id, $user_id), ARRAY_A);
}

function waqqit_core_create_task_for_user($user_id, $input) {
  global $wpdb;
  $user_id = absint($user_id);
  if (!$user_id) {
    return new WP_Error('waqqit_invalid_user', __('A signed-in user is required.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 401));
  }

  $data = waqqit_core_task_input($input);
  if (is_wp_error($data)) {
    return $data;
  }

  $table = waqqit_core_get_task_table();
  $max_sort = intval($wpdb->get_var($wpdb->prepare("SELECT MAX(sort_order) FROM `$table` WHERE user_id = %d AND period = %s", $user_id, $data['period'])));
  $now = waqqit_core_now();
  $inserted = $wpdb->insert($table, array(
    'user_id' => $user_id,
    'title' => $data['title'],
    'period' => $data['period'],
    'priority' => $data['priority'],
    'tags_json' => wp_json_encode($data['tags'] ?? array()),
    'due_date' => $data['due_date'] ?? null,
    'sort_order' => $max_sort + 1,
    'status' => 'open',
    'created_at' => $now,
    'updated_at' => $now,
  ), array('%d', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s'));

  if ($inserted === false) {
    return new WP_Error('waqqit_task_create_failed', __('The task could not be created. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
  }

  waqqit_core_clear_task_cache($user_id);
  return waqqit_core_get_owned_task($wpdb->insert_id, $user_id);
}

function waqqit_core_update_task_for_user($task_id, $user_id, $input) {
  global $wpdb;
  $task = waqqit_core_get_owned_task($task_id, $user_id);
  if (!$task) {
    return new WP_Error('waqqit_task_not_found', __('The requested task could not be found.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 404));
  }

  $data = waqqit_core_task_input($input, true);
  if (is_wp_error($data)) {
    return $data;
  }

  if (empty($data)) {
    return new WP_Error('waqqit_task_empty_update', __('No task fields were supplied.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
  }

  $update = array('updated_at' => waqqit_core_now());
  $formats = array('%s');
  foreach ($data as $key => $value) {
    if ($key === 'tags') {
      $update['tags_json'] = wp_json_encode($value);
      $formats[] = '%s';
    } else {
      $update[$key] = $value;
      $formats[] = '%s';
    }
  }

  $table = waqqit_core_get_task_table();
  $updated = $wpdb->update($table, $update, array('id' => absint($task_id), 'user_id' => absint($user_id)), $formats, array('%d', '%d'));
  if ($updated === false) {
    return new WP_Error('waqqit_task_update_failed', __('The task could not be updated. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
  }

  waqqit_core_clear_task_cache($user_id);
  return waqqit_core_get_owned_task($task_id, $user_id);
}

function waqqit_core_delete_task_for_user($task_id, $user_id) {
  global $wpdb;
  $task = waqqit_core_get_owned_task($task_id, $user_id);
  if (!$task) {
    return new WP_Error('waqqit_task_not_found', __('The requested task could not be found.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 404));
  }

  $tasks_table = waqqit_core_get_task_table();
  $completions_table = waqqit_core_get_completion_table();
  $wpdb->delete($completions_table, array('user_id' => absint($user_id), 'task_id' => absint($task_id)), array('%d', '%d'));
  $deleted = $wpdb->delete($tasks_table, array('id' => absint($task_id), 'user_id' => absint($user_id)), array('%d', '%d'));

  if ($deleted === false) {
    return new WP_Error('waqqit_task_delete_failed', __('The task could not be deleted. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
  }

  waqqit_core_clear_task_cache($user_id);
  return true;
}

function waqqit_core_set_task_completion($task_id, $user_id, $completed, $date_ymd = '') {
  global $wpdb;
  $task = waqqit_core_get_owned_task($task_id, $user_id);
  if (!$task) {
    return new WP_Error('waqqit_task_not_found', __('The requested task could not be found.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 404));
  }

  $date_ymd = $date_ymd ? waqqit_core_sanitize_date($date_ymd) : waqqit_core_current_date();
  if (!$date_ymd) {
    return new WP_Error('waqqit_invalid_date', __('Please provide a valid date.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
  }

  $table = waqqit_core_get_completion_table();
  if ($completed) {
    $result = $wpdb->replace($table, array(
      'user_id' => absint($user_id),
      'task_id' => absint($task_id),
      'date_ymd' => $date_ymd,
      'completed_at' => waqqit_core_now(),
    ), array('%d', '%d', '%s', '%s'));
  } else {
    $result = $wpdb->delete($table, array('user_id' => absint($user_id), 'task_id' => absint($task_id), 'date_ymd' => $date_ymd), array('%d', '%d', '%s'));
  }

  if ($result === false) {
    return new WP_Error('waqqit_completion_update_failed', __('The completion status could not be saved. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
  }

  return array('task_id' => absint($task_id), 'completed' => (bool) $completed, 'date_ymd' => $date_ymd);
}

function waqqit_core_reorder_tasks_for_user($user_id, $task_ids) {
  global $wpdb;
  $task_ids = is_array($task_ids) ? array_values(array_unique(array_filter(array_map('absint', $task_ids)))) : array();
  if (empty($task_ids)) {
    return new WP_Error('waqqit_invalid_order', __('Please provide a valid task order.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
  }

  $owned_tasks = waqqit_core_get_tasks_for_user($user_id, array('limit' => 100));
  $owned_ids = array_map(function ($task) { return intval($task['id']); }, $owned_tasks);
  foreach ($task_ids as $task_id) {
    if (!in_array($task_id, $owned_ids, true)) {
      return new WP_Error('waqqit_task_not_found', __('One or more tasks could not be found.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 404));
    }
  }

  $table = waqqit_core_get_task_table();
  foreach ($task_ids as $index => $task_id) {
    $updated = $wpdb->update($table, array('sort_order' => $index + 1, 'updated_at' => waqqit_core_now()), array('id' => $task_id, 'user_id' => absint($user_id)), array('%d', '%s'), array('%d', '%d'));
    if ($updated === false) {
      return new WP_Error('waqqit_task_reorder_failed', __('The task order could not be saved. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
    }
  }

  waqqit_core_clear_task_cache($user_id);
  return true;
}

function waqqit_core_get_prayer_log_for_user($user_id, $date_ymd = '') {
  global $wpdb;
  $date_ymd = $date_ymd ? waqqit_core_sanitize_date($date_ymd) : waqqit_core_current_date();
  if (!$date_ymd) {
    return array();
  }

  $table = waqqit_core_get_prayer_log_table();
  return $wpdb->get_results($wpdb->prepare("SELECT prayer, status, updated_at FROM `$table` WHERE user_id = %d AND date_ymd = %s ORDER BY id ASC", absint($user_id), $date_ymd), ARRAY_A);
}

function waqqit_core_set_prayer_status_for_user($user_id, $prayer, $status, $date_ymd = '') {
  global $wpdb;
  $prayer = sanitize_key($prayer);
  $status = sanitize_key($status);
  $date_ymd = $date_ymd ? waqqit_core_sanitize_date($date_ymd) : waqqit_core_current_date();

  if (!waqqit_core_is_valid_prayer_name($prayer) || !waqqit_core_is_valid_prayer_status($status) || !$date_ymd) {
    return new WP_Error('waqqit_invalid_prayer_log', __('Please provide a valid prayer, status, and date.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 400));
  }

  $table = waqqit_core_get_prayer_log_table();
  $saved = $wpdb->replace($table, array(
    'user_id' => absint($user_id),
    'date_ymd' => $date_ymd,
    'prayer' => $prayer,
    'status' => $status,
    'updated_at' => waqqit_core_now(),
  ), array('%d', '%s', '%s', '%s', '%s'));

  if ($saved === false) {
    return new WP_Error('waqqit_prayer_log_failed', __('The prayer status could not be saved. Please try again.', WAQQIT_CORE_TEXTDOMAIN), array('status' => 500));
  }

  return array('prayer' => $prayer, 'status' => $status, 'date_ymd' => $date_ymd);
}

function waqqit_core_get_public_templates($args = array()) {
  $query_args = array(
    'post_type' => waqqit_core_get_template_post_type(),
    'post_status' => 'publish',
    'posts_per_page' => isset($args['limit']) ? max(1, min(48, absint($args['limit']))) : 12,
    'no_found_rows' => true,
  );

  if (!empty($args['category'])) {
    $query_args['tax_query'] = array(array(
      'taxonomy' => waqqit_core_get_template_taxonomy(),
      'field' => 'slug',
      'terms' => sanitize_title($args['category']),
    ));
  }

  $query = new WP_Query($query_args);
  $templates = array();
  foreach ($query->posts as $post) {
    $templates[] = array(
      'id' => intval($post->ID),
      'title' => get_the_title($post),
      'slug' => $post->post_name,
      'summary' => get_the_excerpt($post),
      'url' => get_permalink($post),
      'categories' => wp_get_post_terms($post->ID, waqqit_core_get_template_taxonomy(), array('fields' => 'slugs')),
    );
  }

  return $templates;
}
