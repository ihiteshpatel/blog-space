<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package blog-space
 */

// Exit if accessed directly.
if( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define theme constants.
 */
if( ! defined( 'BLOGSPACE_VERSION' ) ) {
    define( 'BLOGSPACE_VERSION', '1.0.0' );
}

if( ! defined( 'BLOGSPACE_PATH' ) ) {
    define( 'BLOGSPACE_PATH', __DIR__ );
}

if( ! defined( 'BLOGSPACE_URL' ) ) {
    define( 'BLOGSPACE_URL', get_template_directory_uri() );
}

add_theme_support( 'widgets' );

/**
 * Load theme classes
 */
require_once BLOGSPACE_PATH . '/inc/classes/Autoloader.php';

// Register theme autoloader.
Autoloader::register();

// Initialize the theme.
Blogspace_Theme::get_instance();