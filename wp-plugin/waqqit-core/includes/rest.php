<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_rest_routes() {
  add_action('rest_api_init', function () {
    register_rest_route('waqqit/v1', '/health', array(
      'methods' => 'GET',
      'permission_callback' => '__return_true',
      'callback' => function () {
        return new WP_REST_Response(array('ok'=>true,'version'=>WAQQIT_CORE_VERSION,'time'=>gmdate('c')), 200);
      }
    ));

    register_rest_route('waqqit/v1', '/generate', array(
      'methods' => 'POST',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_generate'
    ));

    register_rest_route('waqqit/v1', '/instances', array(
      'methods' => 'GET',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_instances'
    ));

    register_rest_route('waqqit/v1', '/instances/(?P<id>\d+)', array(
      'methods' => 'GET',
      'permission_callback' => fn() => is_user_logged_in(),
      'callback' => 'waqqit_rest_instance_by_id'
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
  $s = get_option(WAQQIT_CORE_OPT_SETTINGS, array());
  if (!is_array($s)) $s = array();
  return array_merge($defaults, $s);
}

function waqqit_rest_generate(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $body = $req->get_json_params();
  if (!is_array($body)) $body = array();

  $date_ymd = sanitize_text_field($body['date_ymd'] ?? gmdate('Y-m-d'));

  $settings = waqqit_get_settings();
  $sleep_start = sanitize_text_field($body['sleep_start'] ?? $settings['sleep_start']);
  $sleep_end = sanitize_text_field($body['sleep_end'] ?? $settings['sleep_end']);

  $tasks = $body['tasks'] ?? array();
  if (!is_array($tasks)) $tasks = array();

  $pr = waqqit_prayer_get_timings($date_ymd, $settings);
  $anchors = waqqit_prayer_timings_to_anchors($pr['timings']);

  $inputs = array(
    'date_ymd' => $date_ymd,
    'sleep_start' => $sleep_start,
    'sleep_end' => $sleep_end,
    'anchors' => $anchors,
    'tasks' => $tasks,
    'prayer_source' => $pr['source'],
  );

  $dayplan = waqqit_build_dayplan($inputs);

  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $now = gmdate('Y-m-d H:i:s');

  $wpdb->query($wpdb->prepare("DELETE FROM `$table` WHERE user_id=%d AND date_ymd=%s", $user_id, $date_ymd));
  $wpdb->insert($table, array(
    'user_id' => $user_id,
    'date_ymd' => $date_ymd,
    'inputs_hash' => $dayplan['inputs_hash'],
    'schedule_json' => wp_json_encode($dayplan),
    'created_at' => $now,
    'updated_at' => $now,
  ), array('%d','%s','%s','%s','%s','%s'));

  $id = $wpdb->insert_id;

  return new WP_REST_Response(array(
    'ok' => true,
    'id' => $id,
    'inputs_hash' => $dayplan['inputs_hash'],
    'prayer_source' => $pr['source'],
    'dayplan' => $dayplan
  ), 200);
}

function waqqit_rest_instances(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $date = sanitize_text_field($req->get_param('date') ?? '');
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);

  if ($date) $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
  else $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE user_id=%d ORDER BY date_ymd DESC LIMIT 10", $user_id);

  $rows = $wpdb->get_results($sql, ARRAY_A);
  foreach ($rows as &$r) {
    $r['schedule'] = json_decode($r['schedule_json'], true);
    unset($r['schedule_json']);
  }
  return new WP_REST_Response(array('ok'=>true,'items'=>$rows), 200);
}

function waqqit_rest_instance_by_id(WP_REST_Request $req) {
  $user_id = get_current_user_id();
  $id = intval($req->get_param('id'));
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $sql = $wpdb->prepare("SELECT * FROM `$table` WHERE id=%d AND user_id=%d LIMIT 1", $id, $user_id);
  $row = $wpdb->get_row($sql, ARRAY_A);
  if (!$row) return new WP_REST_Response(array('ok'=>false,'error'=>'not_found'), 404);

  $row['schedule'] = json_decode($row['schedule_json'], true);
  unset($row['schedule_json']);
  return new WP_REST_Response(array('ok'=>true,'item'=>$row), 200);
}
