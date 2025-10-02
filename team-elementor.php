<?php
/*
Plugin Name: Team Elementor
Description: Manage Team Members with backend and Elementor frontend widget.
Version: 1.0.0
Author: Saleem Khan
License: GPLv2 or later
Text Domain: team-elementor
*/

if (!defined('ABSPATH')) exit;

/*--------------------------------------------------------------
CONSTANTS
--------------------------------------------------------------*/
define( 'TE_PLUGIN_FILE', __FILE__ );
define( 'TE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/*--------------------------------------------------------------
LOAD CPT, ROLES, REST, SCRIPTS EARLY
--------------------------------------------------------------*/
function te_autoload_core() {
    require_once TE_PLUGIN_DIR . 'inc/cpt.php';
    require_once TE_PLUGIN_DIR . 'inc/roles.php';
    require_once TE_PLUGIN_DIR . 'inc/rest.php';
    require_once TE_PLUGIN_DIR . 'inc/enqueue.php';
}
te_autoload_core();

/*--------------------------------------------------------------
REGISTER CPT, TAXONOMY, METABOX, RESTRICTIONS, IMAGE SIZES
--------------------------------------------------------------*/
add_action('init', '\Team_Elementor\te_register_cpt');
add_action('add_meta_boxes', '\Team_Elementor\te_add_meta_boxes');
add_action('save_post', '\Team_Elementor\te_save_member_details');
add_action('init', '\Team_Elementor\te_register_skills_taxonomy');
add_action('admin_menu', '\Team_Elementor\te_extra_restrictions');
add_action('init', '\Team_Elementor\te_register_image_sizes');

/*--------------------------------------------------------------
LOAD ELEMENTOR WIDGET
--------------------------------------------------------------*/
function te_register_widget( $widgets_manager ) {
    require_once TE_PLUGIN_DIR . 'inc/elementor-widget.php';
    if ( defined( 'ELEMENTOR_VERSION' ) ) {
        $widgets_manager->register( new \Team_Elementor\TE_Widget() );
    }
}
add_action( 'elementor/widgets/register', 'te_register_widget' );

/*--------------------------------------------------------------
ACTIVATION AND DEACTIVATION HOOKS
--------------------------------------------------------------*/
register_activation_hook( TE_PLUGIN_FILE, '\Team_Elementor\te_activate_plugin' );
register_deactivation_hook( TE_PLUGIN_FILE, '\Team_Elementor\te_deactivate_plugin' );
