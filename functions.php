<?php

function wind_tailwind_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => __('Primary Menu', 'wind-tailwind'),
    ]);
}
add_action('after_setup_theme', 'wind_tailwind_setup');

function wind_tailwind_assets() {
    // Main stylesheet (for future custom CSS, abhi almost empty)
    wp_enqueue_style(
        'wind-tailwind-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    // Vanilla JS file (no jQuery)
    wp_enqueue_script(
        'wind-tailwind-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'wind_tailwind_assets');
