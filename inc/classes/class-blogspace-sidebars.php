<?php
// Exit if accessed directly.
if( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Sidebars
 * 
 * @package blog-space
 */

/**
 * Class Sidebars
 */
class Blogspace_Sidebars {
    /**
     * Construct method.
     */
    public function __construct() {
        $this->setup_hooks();
    }

    /**
     * To register action/filter.
     * 
     * @return void
     * @since 1.0.0
     */
    public function setup_hooks() {
        /**
         * Actions
         */
        add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
    }

    /**
     * Register widgets.
     * 
     * @action widgets_init
     * @return void
     * @since 1.0.0
     */
    public function register_sidebars() {
        register_sidebar(
            array(
                'name' => esc_html__( 'Sidebar', 'blog-space' ),
                'id' => 'sidebar-1',
                'description' => esc_html__( 'Add widgets here', 'blog-space' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget' => '</section>',
                'before_title' => '<h2 class="widget-title">',
                'after_title' => '</h2>',
            )
        );
    }
}