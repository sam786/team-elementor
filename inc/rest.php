<?php
if (!defined('ABSPATH')) exit;

/*--------------------------------------------------------------
REST API: TEAM MEMBERS
--------------------------------------------------------------*/

add_action('rest_api_init', function() {
    register_rest_route('team/v1', '/members', [
        'methods' => 'GET',
        'callback' => 'te_get_team_members',
        'permission_callback' => '__return_true',
        'args' => [
            'role' => ['required' => false],
            'skills' => ['required' => false],
        ]
    ]);
});

function te_get_team_members($request) {
    $role     = $request->get_param('role');
    $skills   = $request->get_param('skills');
    $search   = $request->get_param('search');
    $img_shape   = $request->get_param('img_shape');
    $per_page = $request->get_param('per_page') ? intval($request->get_param('per_page')) : 6;
    $page     = $request->get_param('page') ? intval($request->get_param('page')) : 1;
    $img_size = $img_shape === 'circle' ? 'team_circle' : 'team_box';

    $args = [
        'post_type'      => 'team-member',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'post_status'    => 'publish',
    ];

    if (!empty($search)) {
        $args['s'] = sanitize_text_field($search);
    }

    if (!empty($role)) {
        $args['meta_query'] = [
            [
                'key'     => '_te_role',
                'value'   => sanitize_text_field($role),
                'compare' => 'LIKE',
            ]
        ];
    }

    if (!empty($skills)) {
        $skills_array = array_map('trim', explode(',', $skills));
        $args['tax_query'] = [
            [
                'taxonomy' => 'skills',
                'field'    => 'slug',
                'terms'    => $skills_array,
                'operator' => 'IN',
            ]
        ];
    }

    $query = new WP_Query($args);
    $response = [];

    foreach ($query->posts as $member) {
        $member_skills = wp_get_post_terms($member->ID, 'skills', ['fields' => 'names']);
        $response[] = [
            'id'              => $member->ID,
            'name'            => get_the_title($member),
            'role'            => get_post_meta($member->ID, '_te_role', true),
            'email'           => get_post_meta($member->ID, '_te_email', true),
            'skills'          => $member_skills,
            'profile_picture' => get_the_post_thumbnail_url($member->ID, $img_size),
        ];
    }

    $result = [
        'members'   => $response,
        'total'     => intval($query->found_posts),
        'max_pages' => intval($query->max_num_pages),
        'current'   => $page,
    ];

    return new WP_REST_Response($result, 200);
}


// Cache GET requests to /team/v1/members
add_filter('rest_pre_dispatch', function ($result, $server, $request) {
    if ($request->get_route() !== '/team/v1/members') {
        return $result; // not our endpoint
    }

    // Only cache GET requests
    if ($request->get_method() !== 'GET') {
        return $result;
    }

    $params = $request->get_params();
    $transient_key = 'te_members_' . md5(serialize($params));

    // Return cached data if exists
    $cached = get_transient($transient_key);
    if ($cached !== false) {
        return $cached;
    }

    // Let the endpoint run normally
    return null;

}, 10, 3);

// After endpoint executes, cache the response
add_filter('rest_post_dispatch', function ($response, $server, $request) {
    if ($request->get_route() !== '/team/v1/members') {
        return $response;
    }

    $params = $request->get_params();
    $transient_key = 'te_members_' . md5(serialize($params));

    // Cache the response for 10 minutes
    set_transient($transient_key, $response, 10 * MINUTE_IN_SECONDS);

    return $response;
}, 10, 3);


/*--------------------------------------------------------------
CLEAR CACHE ON TEAM MEMBER CHANGES
--------------------------------------------------------------*/
function te_clear_members_cache($post_id, $post = null) {
    // Only for 'team-member' CPT
    $post_type = $post ? $post->post_type : get_post_type($post_id);
    if ($post_type !== 'team-member') return;

    global $wpdb;

    // Delete all transients starting with 'te_members_'
    $transients = $wpdb->get_col(
        "SELECT option_name FROM {$wpdb->options} 
         WHERE option_name LIKE '_transient_te_members_%'"
    );

    foreach ($transients as $transient) {
        $key = str_replace('_transient_', '', $transient);
        delete_transient($key);
    }
}

// On add/update
add_action('save_post_team-member', 'te_clear_members_cache', 10, 2);

// On publish
add_action('publish_post_team-member', 'te_clear_members_cache', 10, 2);

// On trash
add_action('trash_post', function($post_id) {
    if (get_post_type($post_id) === 'team-member') {
        \Team_Elementor\te_clear_members_cache($post_id);
    }
});

// On delete
add_action('deleted_post', function($post_id) {
    if (get_post_type($post_id) === 'team-member') {
        \Team_Elementor\te_clear_members_cache($post_id);
    }
});



/*--------------------------------------------------------------
AJAX SEARCH FOR SKILLS
--------------------------------------------------------------*/

add_action('wp_ajax_te_search_skills', 'te_search_skills');
add_action('wp_ajax_nopriv_te_search_skills', 'te_search_skills');

function te_search_skills() {
    $q = sanitize_text_field($_GET['q']);
    $terms = get_terms([
        'taxonomy' => 'skills',
        'name__like' => $q,
        'hide_empty' => false,
        'number' => 10
    ]);

    $results = [];
    foreach ($terms as $term) {
        $results[] = ['id' => $term->term_id, 'name' => $term->name];
    }

    wp_send_json($results);
}