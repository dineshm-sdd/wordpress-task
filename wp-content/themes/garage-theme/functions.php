<?php
/**
 * Garage Custom Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Garage_Custom_Theme
 */

if ( ! defined( 'GARAGE_THEME_VERSION' ) ) {
	define( 'GARAGE_THEME_VERSION', '1.0.0' );
}

if ( ! defined( 'GARAGE_THEME_DIR' ) ) {
	define( 'GARAGE_THEME_DIR', get_template_directory() );
}

if ( ! defined( 'GARAGE_THEME_URI' ) ) {
	define( 'GARAGE_THEME_URI', get_template_directory_uri() );
}

/**
 * 1. Enqueue scripts and styles.
 */
function garage_theme_scripts() {
	// Main CSS
	wp_enqueue_style( 'garage-theme-style', GARAGE_THEME_URI . '/assets/css/main.css', array(), GARAGE_THEME_VERSION );

	// Main JS
	wp_enqueue_script( 'garage-theme-scripts', GARAGE_THEME_URI . '/assets/js/main.js', array( 'jquery' ), GARAGE_THEME_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'garage_theme_scripts' );

/**
 * 2. Require core setup files
 */
require_once GARAGE_THEME_DIR . '/inc/setup.php';
require_once GARAGE_THEME_DIR . '/inc/customizer.php';
require_once GARAGE_THEME_DIR . '/inc/meta-boxes.php';

/**
 * 3. Require Custom Post Types
 */
require_once GARAGE_THEME_DIR . '/inc/cpt-services.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-gallery.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-vehicles.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-team.php';
require_once GARAGE_THEME_DIR . '/inc/cpt-testimonials.php';

/**
 * Security: Remove WP Version for security
 */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
