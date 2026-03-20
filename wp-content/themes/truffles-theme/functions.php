<?php
/**
 * Truffles Aesthetics functions and definitions
 */

if (!function_exists('theme_setup')):
    function theme_setup() {

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', [
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    add_theme_support('site-icon');

    add_theme_support('custom-header', [
        'width' => 1920,
        'height' => 600,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    register_nav_menus([
        'primary' => 'Primary Menu',
        'header_left' => 'Header Secondary (Left)',
        'header_right' => 'Header Secondary (Right)',
        'footer' => 'Footer Menu',
    ]);

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);

    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
}
endif;
add_action('after_setup_theme', 'theme_setup');

/**
 * Register widget area.
 */
function theme_widgets_init()
{
    register_sidebar(array(
        'name' => esc_html__('Main Sidebar', 'theme-theme'),
        'id' => 'main-sidebar',
        'description' => esc_html__('Add widgets here.', 'theme-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s" style="margin-bottom: 30px;">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title" style="font-size: 16px; margin-bottom: 15px;">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'theme_widgets_init');


require get_template_directory() . '/inc/enqueue.php';


function theme_assets()
{
    $is_dev = defined('WP_ENV') && WP_ENV === 'development';

    if ($is_dev) {
        // Vite dev server
        wp_enqueue_script(
            'vite-client',
            'http://localhost:5173/@vite/client',
            [],
            null,
            true
        );

        wp_enqueue_script(
            'theme-js',
            'http://localhost:5173/assets/js/main.js',
            [],
            null,
            true
        );

        return;
    }

    // Production (dist)
    $manifest_path = get_theme_file_path('/assets/dist/.vite/manifest.json');

    if (!file_exists($manifest_path)) return;

    $manifest = json_decode(file_get_contents($manifest_path), true);

    if (!isset($manifest['assets/js/main.js'])) return;

    $main = $manifest['assets/js/main.js'];

    wp_enqueue_script(
        'theme-js',
        get_theme_file_uri('/assets/dist/' . $main['file']),
        [],
        null,
        true
    );

    if (isset($main['css'][0])) {
        wp_enqueue_style(
            'theme-css',
            get_theme_file_uri('/assets/dist/' . $main['css'][0]),
            [],
            null
        );
    }
}
add_action('wp_enqueue_scripts', 'theme_assets');


function theme_register_services_cpt()
{

    register_post_type('service', array(
        'labels' => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-heart',
        'supports' => array('title', 'thumbnail', 'editor'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'services'),
        'show_in_rest' => true
    ));
}

add_action('init', 'theme_register_services_cpt');


function theme_register_features_cpt()
{

    $post_types = array(
        'injectables' => 'Injectables',
        'lasers' => 'Lasers',
        'skin_face' => 'Skin & Face',
        'wellness' => 'Wellness',
    );

    foreach ($post_types as $slug => $label) {
        register_post_type($slug, array(
            'label' => $label,
            'public' => true,
            'rewrite' => ['slug' => 'services'],
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true,
        ));
    }
}
add_action('init', 'theme_register_features_cpt');


require_once get_template_directory() . '/inc/class-truffles-walker.php';


function theme_social_customizer($wp_customize)
{

    // Create Section
    $wp_customize->add_section('theme_social_section', array(
        'title' => 'Social & Contact Info',
        'priority' => 30,
    ));

    // Facebook
   $wp_customize->add_setting('facebook_url', [
    'sanitize_callback' => 'esc_url_raw',
]);
    $wp_customize->add_control('facebook_url', array(
        'label' => 'Facebook URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Instagram
    $wp_customize->add_setting('instagram_url', [
    'sanitize_callback' => 'esc_url_raw',
]);
    $wp_customize->add_control('instagram_url', array(
        'label' => 'Instagram URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Pinterest
    $wp_customize->add_setting('pinterest_url', [
    'sanitize_callback' => 'esc_url_raw',
]);
    $wp_customize->add_control('pinterest_url', array(
        'label' => 'Pinterest URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Phone Number
    $wp_customize->add_setting('phone_number', [
    'sanitize_callback' => 'esc_url_raw',
]);
    $wp_customize->add_control('phone_number', array(
        'label' => 'Phone Number',
        'section' => 'theme_social_section',
        'type' => 'text',
    ));
}

add_action('customize_register', 'theme_social_customizer');


/**
 * Safe wrapper for ACF get_field function.
 */
function theme_get_field($selector, $post_id = false, $format_value = true)
{
    if (function_exists('get_field')) {
        return get_field($selector, $post_id, $format_value);
    }
    return null;
}

function theme_front_fields()
{
    if (!function_exists('get_fields')) {
        return [];
    }

    $page_id = get_option('page_on_front');

    if (!$page_id) {
        return [];
    }

    $fields = get_fields($page_id);

    return is_array($fields) ? $fields : [];
}



function render_elementor_template_by_slug($slug)
{
    if (!class_exists('\Elementor\Plugin')) {
        return;
    }

    if (empty($slug)) {
        return;
    }

    $template = get_page_by_path($slug, OBJECT, 'elementor_library');

    if ($template && $template->ID) {
        echo \Elementor\Plugin::instance()
            ->frontend
            ->get_builder_content_for_display($template->ID, true);
    }
}


function create_locations_cpt() {
    register_post_type('location', [
        'labels' => [
            'name' => 'Locations',
            'singular_name' => 'Location',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-location',
        'supports' => ['title'],
    ]);
}
add_action('init', 'create_locations_cpt');