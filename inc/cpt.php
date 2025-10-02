<?php
namespace Team_Elementor;

if (!defined('ABSPATH')) exit;

/*--------------------------------------------------------------
CUSTOM POST TYPE
--------------------------------------------------------------*/

function te_register_cpt() {
    $labels = [
        'name' => 'Team Members',
        'singular_name' => 'Team Member',
        'menu_name' => 'Team Members',
        'add_new_item' => 'Add New Member',
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
        'capability_type' => ['team_member', 'team_members'],
        'map_meta_cap' => true,
        'capabilities' => [
            'edit_post' => 'edit_team_member',
            'read_post' => 'read_team_member',
            'delete_post' => 'delete_team_member',
            'edit_posts' => 'edit_team_members',
            'edit_others_posts' => 'edit_others_team_members',
            'publish_posts' => 'publish_team_members',
            'read_private_posts' => 'read_private_team_members',
            'delete_posts' => 'delete_team_members',
            'delete_private_posts' => 'delete_private_team_members',
            'delete_published_posts' => 'delete_published_team_members',
            'delete_others_posts' => 'delete_others_team_members',
            'edit_private_posts' => 'edit_private_team_members',
            'edit_published_posts' => 'edit_published_team_members',
        ],
    ];

    register_post_type('team-member', $args);
}

/*--------------------------------------------------------------
META BOXES
--------------------------------------------------------------*/


function te_add_meta_boxes() {
    add_meta_box('te_member_details', 'Member Details', '\Team_Elementor\te_member_details_callback', 'team-member', 'normal', 'high');
}

function te_member_details_callback($post) {
    $email = get_post_meta($post->ID, '_te_email', true);
    $role = get_post_meta($post->ID, '_te_role', true);

    $terms = wp_get_post_terms($post->ID, 'skills');
    $selected_ids = wp_list_pluck($terms, 'term_id');

    ?>
    <p>
        <label>Email:</label>
        <input type="email" name="te_email" value="<?php echo esc_attr($email); ?>" style="width:100%">
    </p>
    <p>
        <label>Role/Designation:</label>
        <input type="text" name="te_role" value="<?php echo esc_attr($role); ?>" style="width:100%">
    </p>
    <p>
        <label>Skills:</label>
        <select id="te-skills" name="te_skills[]" multiple="multiple" style="width:100%">
            <?php
            $all_terms = get_terms(['taxonomy'=>'skills','hide_empty'=>false]);
            foreach($all_terms as $term){
                $selected = in_array($term->term_id, $selected_ids) ? 'selected' : '';
                echo '<option value="'.esc_attr($term->term_id).'" '.$selected.'>'.esc_html($term->name).'</option>';
            }
            ?>
        </select>
    </p>
    <?php
}

/*--------------------------------------------------------------
SAVE META BOX DATA
--------------------------------------------------------------*/

function te_save_member_details($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['te_email'])) {
        update_post_meta($post_id, '_te_email', sanitize_email($_POST['te_email']));
    }
    if (isset($_POST['te_role'])) {
        update_post_meta($post_id, '_te_role', sanitize_text_field($_POST['te_role']));
    }

    // Save Skills
    if (current_user_can('assign_team_skills')) {
        
        $skills = [];
        foreach ($_POST['te_skills'] as $skill) {
            if (is_numeric($skill)) {
                $skills[] = intval($skill); // existing term ID
            } else {
                // new term name, create it
                $term = term_exists($skill, 'skills');
                if (!$term) {
                    $term = wp_insert_term($skill, 'skills');
                }
                if (!is_wp_error($term)) {
                    $skills[] = intval($term['term_id']);
                }
            }
        }

        wp_set_post_terms($post_id, $skills, 'skills', false);
    }
}


/*--------------------------------------------------------------
CUSTOM TAXONOMY: SKILLS
--------------------------------------------------------------*/

function te_register_skills_taxonomy() {
    $labels = [
        'name' => 'Skills',
        'singular_name' => 'Skill',
        'search_items' => 'Search Skills',
        'all_items' => 'All Skills',
        'edit_item' => 'Edit Skill',
        'update_item' => 'Update Skill',
        'add_new_item' => 'Add New Skill',
        'new_item_name' => 'New Skill Name',
        'menu_name' => 'Skills',
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'show_admin_column' => true,
        'capabilities' => [
            'manage_terms' => 'manage_team_skills',
            'edit_terms'   => 'edit_team_skills',
            'delete_terms' => 'delete_team_skills',
            'assign_terms' => 'assign_team_skills', // for saving terms
        ],
    ];

    register_taxonomy('skills', ['team-member'], $args);
}

/*--------------------------------------------------------------
IMAGE SIZES: REGISTER IMAGE SIZES FOR TEAM MEMBERS
--------------------------------------------------------------*/

function te_register_image_sizes() {
    add_image_size('team_circle', 150, 150, true);  // square
    add_image_size('team_box', 300, 200, true);     // rectangle
}
