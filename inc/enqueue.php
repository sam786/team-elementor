<?php
if (!defined('ABSPATH')) exit;

/*--------------------------------------------------------------
ADMIN SCRIPTS: ENQUEUE REQUIRED ASSETS
--------------------------------------------------------------*/
add_action('admin_enqueue_scripts', 'te_enqueue_admin_scripts');
function te_enqueue_admin_scripts($hook) {
    global $post_type;
    if ($post_type !== 'team-member') return;

    // Select2 assets
    wp_enqueue_style(
        'select2-css',
        'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css'
    );
    wp_enqueue_script(
        'select2-js',
        'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
        ['jquery'],
        '4.1.0',
        true
    );

    // Admin JS
    wp_enqueue_script(
        'te-admin',
        plugin_dir_url(__FILE__) . '../assets/js/admin.js',
        ['jquery', 'select2-js'],
        '1.0',
        true
    );
}

/*--------------------------------------------------------------
FRONTEND & EDITOR SCRIPTS
--------------------------------------------------------------*/
add_action('wp_enqueue_scripts', 'te_enqueue_widget_scripts');
add_action('elementor/frontend/after_enqueue_scripts', 'te_enqueue_widget_scripts');
add_action('elementor/editor/after_enqueue_scripts', 'te_enqueue_widget_scripts');

function te_enqueue_widget_scripts() {
    // Frontend CSS
    wp_enqueue_style(
        'te-elementor-css',
        plugin_dir_url(__FILE__) . '../assets/css/team-elementor.css',
        [],
        '1.0'
    );

    // Frontend JS
    wp_enqueue_script(
        'te-widget-js',
        plugin_dir_url(__FILE__) . '../assets/js/team-elementor.js',
        ['jquery'],
        '1.0',
        true
    );

    // Detect Elementor editor mode
    $is_editor = ( did_action('elementor/loaded') && \Elementor\Plugin::$instance->editor->is_edit_mode() );

    wp_localize_script('te-widget-js', 'te_widget_vars', [
        'rest_url'  => esc_url(rest_url('team/v1/members')),
        'is_editor' => $is_editor,
    ]);
}
