<?php
// Theme basic setup
function wind_tailwind_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'wind_tailwind_setup');

// React (wp-element) + app.js enqueue
function wind_tailwind_scripts() {
    // WordPress ka built-in React/element load karo
    wp_enqueue_script('wp-element');

    // Apna React app JS
    wp_enqueue_script(
        'wind-react-app',
        get_template_directory_uri() . '/assets/js/app.js',
        ['wp-element'],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'wind_tailwind_scripts');
