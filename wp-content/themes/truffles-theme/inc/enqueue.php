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

    // jQuery (CDN)
    wp_deregister_script('jquery');

    wp_enqueue_script(
        'jquery',
        'https://code.jquery.com/jquery-3.7.1.min.js',
        [],
        null,
        true
    );
}

add_action('wp_enqueue_scripts', 'truffles_enqueue_assets');