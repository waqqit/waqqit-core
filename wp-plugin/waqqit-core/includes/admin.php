<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_admin() {
  add_action('admin_menu', function () {
    add_menu_page(
      __('Waqqit', WAQQIT_CORE_TEXTDOMAIN),
      __('Waqqit', WAQQIT_CORE_TEXTDOMAIN),
      'manage_options',
      'waqqit-core',
      'waqqit_admin_page',
      'dashicons-calendar-alt',
      65
    );
  });
}

function waqqit_admin_page() {
  if (!current_user_can('manage_options')) wp_die(__('You do not have permission.', WAQQIT_CORE_TEXTDOMAIN));

  $settings = waqqit_get_settings();
  $notice = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['waqqit_settings_nonce'])) {
    if (!wp_verify_nonce($_POST['waqqit_settings_nonce'], 'waqqit_save_settings')) {
      $notice = '<div class="notice notice-error"><p>Nonce failed.</p></div>';
    } else {
      $settings['city'] = sanitize_text_field($_POST['city'] ?? $settings['city']);
      $settings['country'] = sanitize_text_field($_POST['country'] ?? $settings['country']);
      $settings['method_id'] = intval($_POST['method_id'] ?? $settings['method_id']);
      $settings['school'] = intval($_POST['school'] ?? $settings['school']);
      $settings['lat'] = floatval($_POST['lat'] ?? $settings['lat']);
      $settings['lng'] = floatval($_POST['lng'] ?? $settings['lng']);
      $settings['tz'] = floatval($_POST['tz'] ?? $settings['tz']);
      $settings['sleep_start'] = sanitize_text_field($_POST['sleep_start'] ?? $settings['sleep_start']);
      $settings['sleep_end'] = sanitize_text_field($_POST['sleep_end'] ?? $settings['sleep_end']);
      update_option(WAQQIT_CORE_OPT_SETTINGS, $settings, false);
      $notice = '<div class="notice notice-success"><p>Saved.</p></div>';
    }
  }

  echo '<div class="wrap"><h1>Waqqit Settings</h1>' . $notice . '<form method="post">';
  echo wp_nonce_field('waqqit_save_settings', 'waqqit_settings_nonce', true, false);
  echo '<table class="form-table" role="presentation">';
  waqqit_admin_row('city', 'City', $settings['city']);
  waqqit_admin_row('country', 'Country', $settings['country']);
  waqqit_admin_row('method_id', 'Method ID (AlAdhan)', strval($settings['method_id']));
  waqqit_admin_row('school', 'School (0 Shafi / 1 Hanafi)', strval($settings['school']));
  waqqit_admin_row('lat', 'Latitude (fallback)', strval($settings['lat']));
  waqqit_admin_row('lng', 'Longitude (fallback)', strval($settings['lng']));
  waqqit_admin_row('tz', 'Timezone offset (e.g. 2.0)', strval($settings['tz']));
  waqqit_admin_row('sleep_start', 'Sleep start (HH:MM)', $settings['sleep_start']);
  waqqit_admin_row('sleep_end', 'Sleep end (HH:MM)', $settings['sleep_end']);
  echo '</table>';
  submit_button('Save Settings');
  echo '</form><hr /><p>Health endpoint: <code>' . esc_html(rest_url('waqqit/v1/health')) . '</code></p></div>';
}

function waqqit_admin_row($name, $label, $value) {
  echo '<tr><th scope="row"><label for="'.esc_attr($name).'">'.esc_html($label).'</label></th>';
  echo '<td><input name="'.esc_attr($name).'" id="'.esc_attr($name).'" type="text" class="regular-text" value="'.esc_attr($value).'"/></td></tr>';
}
