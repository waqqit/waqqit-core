<?php
/**
 * Plugin Name: Waqqit Core
 * Description: Prayer-aware deterministic day planner (NO AI runtime). Generates DayPlan JSON and renders via shortcode.
 * Version: 1.0.0
 * Author: Waqqit
 * Text Domain: waqqit-core
 */

if (!defined('ABSPATH')) exit;

define('WAQQIT_CORE_VERSION', '1.0.0');
define('WAQQIT_CORE_TEXTDOMAIN', 'waqqit-core');
define('WAQQIT_CORE_PATH', plugin_dir_path(__FILE__));
define('WAQQIT_CORE_URL', plugin_dir_url(__FILE__));

require_once WAQQIT_CORE_PATH . 'includes/constants.php';
require_once WAQQIT_CORE_PATH . 'includes/i18n.php';
require_once WAQQIT_CORE_PATH . 'includes/db.php';
require_once WAQQIT_CORE_PATH . 'includes/prayer.php';
require_once WAQQIT_CORE_PATH . 'includes/scheduler.php';
require_once WAQQIT_CORE_PATH . 'includes/rest.php';
require_once WAQQIT_CORE_PATH . 'includes/admin.php';
require_once WAQQIT_CORE_PATH . 'includes/shortcode.php';

register_activation_hook(__FILE__, 'waqqit_core_activate');
function waqqit_core_activate() {
  waqqit_core_db_install();
}

add_action('plugins_loaded', function () {
  waqqit_core_load_textdomain();
  waqqit_core_db_upgrade_if_needed();
  waqqit_core_register_rest_routes();
  waqqit_core_register_admin();
  waqqit_core_register_shortcodes();
});
