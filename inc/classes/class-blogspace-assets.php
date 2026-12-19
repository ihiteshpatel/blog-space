<?php
// Exit if accessed directly.
if( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue theme assets
 * 
 * @package blog-space
 */

/**
 * Class Assets
 */
class Blogspace_Assets {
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
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
      }

      /**
      * Enqueue scripts.
      * 
      * @action wp_enqueue_scripts
      * @return void
      * @since 1.0.0
      */
      public function enqueue_scripts() {
            // Main theme stylesheet (style.css).
            wp_enqueue_style( 'blog-space-style', get_stylesheet_uri(), array(), BLOGSPACE_VERSION );
            
            // Theme CSS, loaded after style.css.
            wp_enqueue_style( 'blogspace-main-style', BLOGSPACE_URL . '/assets/css/main.css', array( 'blog-space-style' ), BLOGSPACE_VERSION );

            // Theme JavaScript
            wp_enqueue_script( 'blogspace-main-script', BLOGSPACE_URL . '/assets/js/main.js', array(), BLOGSPACE_VERSION, true );

            // Translatable strings for the theme JavaScript.
            wp_add_inline_script(
            'blogspace-main-script',
            'var BlogSpaceL10n = ' . wp_json_encode(
                  array(
                        'openMenu'  => esc_html__( 'Open menu', 'blog-space' ),
                        'closeMenu' => esc_html__( 'Close menu', 'blog-space' ),
                  )
            ) . ';',
            'before'
            );

            // Threaded comment reply script
            if( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                  wp_enqueue_script( 'comment-reply' );
            }
      }
}