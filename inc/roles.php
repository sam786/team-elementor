<?php
namespace Team_Elementor;

if (!defined('ABSPATH')) exit;

/*--------------------------------------------------------------
PLUGIN ACTIVATION / DEACTIVATION
--------------------------------------------------------------*/

function te_activate_plugin() {
    // Register CPT & Taxonomy first
    te_register_cpt();
    te_register_skills_taxonomy();
    flush_rewrite_rules();

    $cpt_caps = [
        'edit_team_member',
        'read_team_member',
        'delete_team_member',
        'edit_team_members',
        'edit_others_team_members',
        'publish_team_members',
        'read_private_team_members',
        'delete_team_members',
        'delete_private_team_members',
        'delete_published_team_members',
        'delete_others_team_members',
        'edit_private_team_members',
        'edit_published_team_members',
    ];

    $general_caps = [
        'read',
        'edit_published_posts',
        'edit_published_pages',
        'edit_others_posts',
        'publish_posts',
        'upload_files',
        'delete_posts',
        'edit_post_meta',
        'delete_post_meta',
        'add_post_meta',
        'custom_fields'
    ];

    // Elementor template caps (deny for HR)
    $elementor_caps = [
        'edit_elementor_library',
        'read_elementor_library',
        'delete_elementor_library',
        'edit_elementor_libraries',
        'edit_others_elementor_libraries',
        'publish_elementor_libraries',
        'read_private_elementor_libraries',
        'delete_elementor_libraries',
        'delete_private_elementor_libraries',
        'delete_published_elementor_libraries',
        'delete_others_elementor_libraries',
        'edit_private_elementor_libraries',
        'edit_published_elementor_libraries',
    ];

    // Skills taxonomy caps
    $skills_caps = [
        'manage_team_skills',
        'edit_team_skills',
        'delete_team_skills',
        'assign_team_skills',
    ];

    // Create or update HR role
    $role = get_role('hr');
    if (!$role) {
        $role = add_role('hr', 'HR', ['read' => true]);
    }

    // Assign allowed caps to HR
    if ($role) {
        foreach (array_merge($cpt_caps, $general_caps, $skills_caps) as $cap) {
            $role->add_cap($cap);
        }

        // Remove Elementor template caps from HR
        foreach ($elementor_caps as $cap) {
            $role->remove_cap($cap);
        }
    }

    // Admin: give all caps
    $admin = get_role('administrator');
    if ($admin) {
        foreach (array_merge($cpt_caps, $general_caps, $elementor_caps, $skills_caps) as $cap) {
            $admin->add_cap($cap);
        }
    }
}


function te_deactivate_plugin() {
    remove_role('hr');

    $admin = get_role('administrator');
    if ($admin) {
        $caps = [
            'edit_team_member',
            'read_team_member',
            'delete_team_member',
            'edit_team_members',
            'edit_others_team_members',
            'publish_team_members',
            'read_private_team_members',
            'delete_team_members',
            'delete_private_team_members',
            'delete_published_team_members',
            'delete_others_team_members',
            'edit_private_team_members',
            'edit_published_team_members',
        ];
        foreach ($caps as $cap) $admin->remove_cap($cap);
    }

    flush_rewrite_rules();
}

function te_extra_restrictions(){

    if (!current_user_can('hr')) return; // only for HR users

    remove_menu_page('edit.php?post_type=elementor_library'); // Elementor Templates
}