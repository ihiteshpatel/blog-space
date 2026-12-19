<?php
// Exit if accessed directly
if( ! defined( 'ABSPATH' ) ) {
      exit;
}

class Blogspace_Menus {
      public function __construct() {
            add_action( 'after_setup_theme', array( $this, 'register_menus' ) );
      }

      public function register_menus() {
            register_nav_menus(
                  array(
                        'primary' => esc_html__( 'Primary Menu', 'blog-space' ),
                        'footer' => esc_html__( 'Footer Menu', 'blog-space' )
                  )
            );
      }
}