<?php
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
            wp_enqueue_style( 'blogspace-style', BLOGSPACE_URL . '/assets/css/main.css', array(), BLOGSPACE_VERSION );
            wp_enqueue_script( 'blogspace-main-script', BLOGSPACE_URL . '/assets/js/main.js', array('jquery'), BLOGSPACE_VERSION, true );
      }
}