<?php
namespace Team_Elementor;

if (!defined('ABSPATH')) exit;

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;

class TE_Widget extends Widget_Base {

    public function get_name() {
        return 'team_members_grid';
    }

    public function get_title() {
        return 'Team Members Grid';
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function _register_controls() {
        $this->start_controls_section('content_section', [
            'label' => 'Settings',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control(
            'title',
            [
                'label'       => __( 'Title', 'team-elementor' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => __( 'Our Team', 'team-elementor' ),
                'placeholder' => __( 'Enter title', 'team-elementor' ),
            ]
        );

        $this->add_control(
            'description',
            [
                'label'       => __( 'Description', 'team-elementor' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => __( 'Meet the amazing people behind our company.', 'team-elementor' ),
                'placeholder' => __( 'Enter description', 'team-elementor' ),
                'rows'        => 3,
            ]
        );

        $this->add_control('number', [
            'label' => __( 'Members per page', 'team-elementor' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
        ]);

        $this->add_control('layout', [
            'label' => 'Layout',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['grid' => 'Grid', 'list' => 'List'],
            'default' => 'grid',
        ]);

        $this->add_control(
            'image_shape',
            [
                'label'   => __('Image Shape', 'team-elementor' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => ['circle' => 'Circle', 'box' => 'Box'],
                'default' => 'circle',
            ]
        );

        $this->add_control('show_search', [
            'label' => __('Enable Search Bar', 'team-elementor' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('dark_mode', [
            'label' => __('Dark Mode', 'team-elementor' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $per_page = ! empty($settings['number']) ? intval($settings['number']) : 6;
        $dark_mode_class = $settings['dark_mode'] ? 'te-dark-mode' : '';

        // Fetch roles
        $roles_posts = get_posts([
            'post_type' => 'team-member',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'fields' => 'ids'
        ]);
        $all_roles = [];
        foreach ($roles_posts as $r) {
            $role_meta = get_post_meta($r, '_te_role', true);
            if ($role_meta) $all_roles[$role_meta] = $role_meta;
        }

        // Fetch skills
        $skills_terms = get_terms(['taxonomy' => 'skills', 'hide_empty' => true]);
        ?>

        <div class="te-team-members-grid <?php echo esc_attr($dark_mode_class); ?>">
            <div class="te-inner-wrap">
                <?php if ( ! empty( $settings['title'] ) ) : ?>
                    <h2 class="te-widget-title"><?php echo esc_html( $settings['title'] ); ?></h2>
                <?php endif; ?>

                <?php if ( ! empty( $settings['description'] ) ) : ?>
                    <p class="te-widget-description"><?php echo esc_html( $settings['description'] ); ?></p>
                <?php endif; ?>

                <div class="te-filter-controls">
                    <?php if ($settings['show_search']): ?>
                        <input type="text" id="te-search-input" placeholder="Search by name...">
                    <?php endif; ?>

                    <select id="te-role-filter">
                        <option value="">All Roles</option>
                        <?php foreach ($all_roles as $role): ?>
                            <option value="<?php echo esc_attr($role); ?>"><?php echo esc_html($role); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="te-skills-filter">
                        <option value="">All Skills</option>
                        <?php foreach ($skills_terms as $skill): ?>
                            <option value="<?php echo esc_attr($skill->slug); ?>"><?php echo esc_html($skill->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="te-members-container" 
                     class="te-members-container <?php echo esc_attr( $settings['layout'] ); ?>" 
                     data-per-page="<?php echo esc_attr( $per_page ); ?>"      
                     data-shape="<?php echo esc_attr( $settings['image_shape'] ); ?>">

                    <?php for ( $i = 0; $i < intval( $per_page ); $i++ ) : ?>
                        <div class="te-member te-placeholder">
                            <div class="te-header">
                                <div class="te-img-placeholder <?php echo esc_attr( 'te-shape-' . $settings['image_shape'] ); ?>"></div>
                            </div>
                            <div class="te-details">
                                <h4 class="te-text-placeholder te-w-60"></h4>
                                <p class="te-text-placeholder te-w-40"></p>
                                <p class="te-text-placeholder te-w-80"></p>
                            </div>
                        </div>
                    <?php endfor; ?>

                </div>

                <button id="te-load-more">Load More</button>
            </div>
        </div>

        <?php
    }
}