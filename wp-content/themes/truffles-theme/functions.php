<?php
/**
 * Truffles Aesthetics functions and definitions
 */

if (!function_exists('truffles_setup')):
    function truffles_setup()
    {
        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        // Let WordPress manage the document title.
        add_theme_support('title-tag');

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support('post-thumbnails');

        // Register Navigation Menus
        register_nav_menus(array(
            'primary' => esc_html__('Primary Menu', 'truffles-theme'),
            'header_left' => esc_html__('Header Secondary (Left)', 'truffles-theme'),
            'header_right' => esc_html__('Header Secondary (Right)', 'truffles-theme'),
            'footer' => esc_html__('Footer Menu', 'truffles-theme'),
        ));

        // Switch default core markup for search form, comment form, and comments to output valid HTML5.
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));
    }
endif;
add_action('after_setup_theme', 'truffles_setup');

/**
 * Register widget area.
 */
function truffles_widgets_init()
{
    register_sidebar(array(
        'name' => esc_html__('Main Sidebar', 'truffles-theme'),
        'id' => 'main-sidebar',
        'description' => esc_html__('Add widgets here.', 'truffles-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s" style="margin-bottom: 30px;">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title" style="font-size: 16px; margin-bottom: 15px;">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'truffles_widgets_init');


require get_template_directory() . '/inc/enqueue.php';


function truffles_assets()
{

    $manifest_path = get_theme_file_path('/assets/dist/.vite/manifest.json');

    if (!file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);

    if (!isset($manifest['assets/js/main.js'])) {
        return;
    }

    $main = $manifest['assets/js/main.js'];

    // Enqueue JS
    wp_enqueue_script(
        'truffles-js',
        get_theme_file_uri('/assets/dist/' . $main['file']),
        [],
        null,
        true
    );

    // Enqueue CSS if exists
    if (isset($main['css'][0])) {
        wp_enqueue_style(
            'truffles-css',
            get_theme_file_uri('/assets/dist/' . $main['css'][0]),
            [],
            null
        );
    }
}

add_action('wp_enqueue_scripts', 'truffles_assets');


function truffles_register_services_cpt()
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

add_action('init', 'truffles_register_services_cpt');


function truffles_register_features_cpt()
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
            'has_archive' => true,
            'rewrite' => array('slug' => $slug),
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true,
        ));
    }
}
add_action('init', 'truffles_register_features_cpt');


require_once get_template_directory() . '/inc/class-truffles-walker.php';


function theme_social_customizer($wp_customize)
{

    // Create Section
    $wp_customize->add_section('theme_social_section', array(
        'title' => 'Social & Contact Info',
        'priority' => 30,
    ));

    // Facebook
    $wp_customize->add_setting('facebook_url');
    $wp_customize->add_control('facebook_url', array(
        'label' => 'Facebook URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Instagram
    $wp_customize->add_setting('instagram_url');
    $wp_customize->add_control('instagram_url', array(
        'label' => 'Instagram URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Pinterest
    $wp_customize->add_setting('pinterest_url');
    $wp_customize->add_control('pinterest_url', array(
        'label' => 'Pinterest URL',
        'section' => 'theme_social_section',
        'type' => 'url',
    ));

    // Phone Number
    $wp_customize->add_setting('phone_number');
    $wp_customize->add_control('phone_number', array(
        'label' => 'Phone Number',
        'section' => 'theme_social_section',
        'type' => 'text',
    ));
}

add_action('customize_register', 'theme_social_customizer');


function theme_setup()
{

    // Logo support
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Favicon / Site Icon support
    add_theme_support('site-icon');

    // Optional: Header image support
    add_theme_support('custom-header', array(
        'width' => 1920,
        'height' => 600,
        'flex-height' => true,
        'flex-width' => true,
    ));
}

add_action('after_setup_theme', 'theme_setup');

/**
 * Safe wrapper for ACF get_field function.
 */
function truffles_get_field($selector, $post_id = false, $format_value = true)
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
    $fields = $page_id ? get_fields($page_id) : null;

    if (!$fields) {
        $fields = get_fields();
    }

    return $fields ?: [];
}



function render_elementor_template_by_slug($slug)
{

    if (!class_exists('\Elementor\Plugin')) {
        return;
    }

    $template = get_page_by_path($slug, OBJECT, 'elementor_library');

    if ($template) {
        echo \Elementor\Plugin::instance()
            ->frontend
            ->get_builder_content_for_display($template->ID);

        // Reset post data and query to avoid breaking the main loop
        wp_reset_query();
        wp_reset_postdata();
    }

}