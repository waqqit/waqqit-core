<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_shortcodes() {
  add_shortcode('waqqit_my_day', 'waqqit_shortcode_my_day');
}

function waqqit_shortcode_my_day($atts) {
  if (!is_user_logged_in()) return '<div class="waqqit-notice">Please log in.</div>';

  $date = isset($_GET['waqqit_date']) ? sanitize_text_field($_GET['waqqit_date']) : gmdate('Y-m-d');

  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_INSTANCES_SUFFIX);
  $user_id = get_current_user_id();
  $sql = $wpdb->prepare("SELECT schedule_json, inputs_hash FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
  $row = $wpdb->get_row($sql, ARRAY_A);

  $out = '<div class="waqqit-my-day">';
  $out .= '<div class="waqqit-header"><strong>My Day</strong> <span style="opacity:.7">(' . esc_html($date) . ')</span></div>';

  $out .= '<form method="post" style="margin:12px 0;">';
  $out .= wp_nonce_field('waqqit_generate_from_shortcode', 'waqqit_generate_nonce', true, false);
  $out .= '<input type="hidden" name="waqqit_generate" value="1"/>';
  $out .= '<input type="hidden" name="date_ymd" value="'.esc_attr($date).'"/>';
  $out .= '<button type="submit">Generate</button>';
  $out .= '</form>';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['waqqit_generate']) && isset($_POST['waqqit_generate_nonce'])) {
    if (wp_verify_nonce($_POST['waqqit_generate_nonce'], 'waqqit_generate_from_shortcode')) {
      $payload = array('date_ymd' => sanitize_text_field($_POST['date_ymd'] ?? $date), 'tasks' => array());
      $req = new WP_REST_Request('POST', '/waqqit/v1/generate');
      $req->set_json_params($payload);
      $resp = waqqit_rest_generate($req);
      if ($resp instanceof WP_REST_Response) {
        $data = $resp->get_data();
        $out .= '<div style="padding:8px;background:#e8f5e9;margin:8px 0;">Generated. Source: ' . esc_html($data['prayer_source'] ?? '') . '</div>';
        $sql = $wpdb->prepare("SELECT schedule_json, inputs_hash FROM `$table` WHERE user_id=%d AND date_ymd=%s LIMIT 1", $user_id, $date);
        $row = $wpdb->get_row($sql, ARRAY_A);
      }
    } else {
      $out .= '<div style="padding:8px;background:#ffebee;margin:8px 0;">Nonce failed.</div>';
    }
  }

  if (!$row) return $out . '<div class="waqqit-empty">No plan yet. Click Generate.</div></div>';

  $plan = json_decode($row['schedule_json'], true);
  $out .= '<div style="font-size:12px;opacity:.75;">inputs_hash: <code>'.esc_html($row['inputs_hash']).'</code></div>';

  $blocks = $plan['blocks'] ?? array();
  $out .= '<div style="margin-top:12px;">';
  foreach ($blocks as $b) {
    $type = esc_html($b['type'] ?? '');
    $title = esc_html($b['title'] ?? ($b['name'] ?? $type));
    $start = esc_html($b['start'] ?? '--:--');
    $end = esc_html($b['end'] ?? '--:--');
    $out .= '<div style="border:1px solid #ddd;padding:10px;border-radius:10px;margin-bottom:8px;">';
    $out .= '<div style="font-weight:600;">'.$title.' <span style="opacity:.6;font-weight:400;">('.$type.')</span></div>';
    $out .= '<div style="opacity:.8;">'.$start.' → '.$end.'</div>';
    if (($b['status'] ?? '') === 'unscheduled') $out .= '<div style="color:#b71c1c;">Unscheduled</div>';
    $out .= '</div>';
  }
  $out .= '</div></div>';
  return $out;
}
