<?php

function truffles_enqueue_assets() {

    // Google Fonts
    wp_enqueue_style(
        'truffles-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap',
        array(),
        null
    );

    // Tailwind CSS
    wp_enqueue_style(
        'truffles-tailwind',
        get_template_directory_uri() . '/assets/css/tailwind-output.css',
        array(),
        '1.0'
    );

     // Main CSS
    wp_enqueue_style(
        'truffles-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        '1.0'
    );

    // Main JS
    wp_enqueue_script(
        'truffles-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'truffles_enqueue_assets');


/* Make main.js work with ES6 imports */
add_filter('script_loader_tag', function ($tag, $handle) {

    if ($handle === 'truffles-main-js') {
        return str_replace('<script ', '<script type="module" ', $tag);
    }

    return $tag;

}, 10, 2);