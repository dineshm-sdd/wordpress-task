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


/**
 * Enqueue scripts and styles.
 */
function truffles_scripts()
{
    // Google Fonts: Montserrat (Sans-serif) and Playfair Display (Serif)
    wp_enqueue_style('truffles-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap', array(), null);

    // Main Stylesheet
    wp_enqueue_style('truffles-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');

    // Tailwind CSS
    wp_enqueue_style('truffles-tailwind', get_template_directory_uri() . '/assets/css/tailwind-output.css', array(), '1.0.0');

    // Main Script
    wp_enqueue_script('truffles-script', get_template_directory_uri() . '/assets/js/scripts.js', array(), '1.0.0', true);

    wp_enqueue_script('theme-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'truffles_scripts');


require get_template_directory() . '/inc/enqueue.php';


function truffles_assets() {

    $manifest_path = get_theme_file_path('/assets/dist/.vite/manifest.json');

    if (file_exists($manifest_path)) {

        $manifest = json_decode(file_get_contents($manifest_path), true);

        $main_js = $manifest['assets/js/main.js'];

        wp_enqueue_script(
            'truffles-js',
            get_theme_file_uri('/assets/dist/' . $main_js['file']),
            [],
            null,
            true
        );

        wp_enqueue_style(
            'truffles-css',
            get_theme_file_uri('/assets/dist/' . $main_js['css'][0]),
            [],
            null
        );
    }
}
add_action('wp_enqueue_scripts', 'truffles_assets');


function truffles_register_services_cpt() {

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


function truffles_register_features_cpt() {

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
