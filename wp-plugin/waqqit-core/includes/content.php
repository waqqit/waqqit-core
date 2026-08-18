<?php
if (!defined('ABSPATH')) exit;

function waqqit_core_register_content_types() {
  $template_labels = array(
    'name' => __('Waqqit Templates', WAQQIT_CORE_TEXTDOMAIN),
    'singular_name' => __('Waqqit Template', WAQQIT_CORE_TEXTDOMAIN),
    'add_new_item' => __('Add Template', WAQQIT_CORE_TEXTDOMAIN),
    'edit_item' => __('Edit Template', WAQQIT_CORE_TEXTDOMAIN),
    'new_item' => __('New Template', WAQQIT_CORE_TEXTDOMAIN),
    'view_item' => __('View Template', WAQQIT_CORE_TEXTDOMAIN),
    'search_items' => __('Search Templates', WAQQIT_CORE_TEXTDOMAIN),
    'not_found' => __('No templates found.', WAQQIT_CORE_TEXTDOMAIN),
    'menu_name' => __('Templates', WAQQIT_CORE_TEXTDOMAIN),
  );

  register_post_type(waqqit_core_get_template_post_type(), array(
    'labels' => $template_labels,
    'public' => true,
    'has_archive' => 'templates',
    'rewrite' => array('slug' => 'templates', 'with_front' => false),
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
    'menu_icon' => 'dashicons-calendar-alt',
  ));

  register_taxonomy(waqqit_core_get_template_taxonomy(), array(waqqit_core_get_template_post_type()), array(
    'labels' => array(
      'name' => __('Template Categories', WAQQIT_CORE_TEXTDOMAIN),
      'singular_name' => __('Template Category', WAQQIT_CORE_TEXTDOMAIN),
    ),
    'public' => true,
    'show_in_rest' => true,
    'hierarchical' => true,
    'rewrite' => array('slug' => 'template-category', 'with_front' => false),
  ));

  register_post_type(waqqit_core_get_task_post_type(), array(
    'labels' => array(
      'name' => __('Task Library', WAQQIT_CORE_TEXTDOMAIN),
      'singular_name' => __('Task Library Item', WAQQIT_CORE_TEXTDOMAIN),
      'add_new_item' => __('Add Task Library Item', WAQQIT_CORE_TEXTDOMAIN),
      'edit_item' => __('Edit Task Library Item', WAQQIT_CORE_TEXTDOMAIN),
      'menu_name' => __('Task Library', WAQQIT_CORE_TEXTDOMAIN),
    ),
    'public' => false,
    'show_ui' => true,
    'show_in_menu' => 'waqqit',
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'excerpt'),
    'capability_type' => 'post',
  ));

  register_taxonomy(waqqit_core_get_task_taxonomy(), array(waqqit_core_get_task_post_type()), array(
    'labels' => array(
      'name' => __('Task Tags', WAQQIT_CORE_TEXTDOMAIN),
      'singular_name' => __('Task Tag', WAQQIT_CORE_TEXTDOMAIN),
    ),
    'public' => false,
    'show_ui' => true,
    'show_in_rest' => true,
    'hierarchical' => false,
  ));
}

function waqqit_core_activate_content_types() {
  waqqit_core_register_content_types();
  flush_rewrite_rules();
}

function waqqit_core_deactivate_content_types() {
  flush_rewrite_rules();
}
