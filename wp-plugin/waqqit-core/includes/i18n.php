<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_load_textdomain() {
  load_plugin_textdomain(
    WAQQIT_CORE_TEXTDOMAIN,
    false,
    dirname(plugin_basename(WAQQIT_CORE_PATH . 'waqqit-core.php')) . '/languages'
  );
}
