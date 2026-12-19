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
    define( 'BLOGSPACE_VERSION', '1.0.2' );
}

if( ! defined( 'BLOGSPACE_PATH' ) ) {
    define( 'BLOGSPACE_PATH', __DIR__ );
}

if( ! defined( 'BLOGSPACE_URL' ) ) {
    define( 'BLOGSPACE_URL', get_template_directory_uri() );
}

/**
 * Load theme classes
 */
require_once BLOGSPACE_PATH . '/inc/classes/class-blogspace-autoloader.php';

// Register theme autoloader.
Blogspace_Autoloader::register();

// Initialize the theme.
Blogspace_Theme::get_instance();