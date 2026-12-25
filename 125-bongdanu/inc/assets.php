<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    foreach (array('generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-child', 'generate-font-icons', 'generate-widget-areas', 'generate-main', 'generate-comments') as $handle) {
        wp_dequeue_style($handle);
    }
    foreach (array('generate-menu', 'generate-navigation-search', 'generate-back-to-top', 'generate-classlist', 'generate-dropdown-click', 'generate-a11y') as $handle) {
        wp_dequeue_script($handle);
    }
    wp_enqueue_style('s297-fonts', s297_theme_file_url('assets/css/fonts.css'), array(), null);
    wp_enqueue_style('s297-base', s297_theme_file_url('assets/css/base.css'), array('s297-fonts'), null);
    wp_enqueue_style('s297-theme', s297_theme_file_url('assets/css/theme.css'), array('s297-base'), null);
    wp_enqueue_script('s297-app', s297_theme_file_url('assets/js/app.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 120);

add_action('wp_head', function () {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
    echo '<meta name="theme-color" content="' . esc_attr(S297_SITE['color']) . '">' . "\n";
}, 1);
