<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    foreach (array('generate-style', 'generate-style-grid', 'generate-mobile-style', 'generate-child', 'generate-font-icons', 'generate-widget-areas', 'generate-main', 'generate-comments') as $handle) {
        wp_dequeue_style($handle);
    }
    foreach (array('generate-menu', 'generate-navigation-search', 'generate-back-to-top', 'generate-classlist', 'generate-dropdown-click', 'generate-a11y') as $handle) {
        wp_dequeue_script($handle);
    }
    wp_enqueue_style('s243-fonts', s243_theme_file_url('assets/css/fonts.css'), array(), null);
    wp_enqueue_style('s243-base', s243_theme_file_url('assets/css/base.css'), array('s243-fonts'), null);
    wp_enqueue_style('s243-theme', s243_theme_file_url('assets/css/theme.css'), array('s243-base'), null);
    wp_enqueue_script('s243-app', s243_theme_file_url('assets/js/app.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 120);

add_action('wp_head', function () {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
    echo '<meta name="theme-color" content="' . esc_attr(S243_SITE['color']) . '">' . "\n";
}, 1);
