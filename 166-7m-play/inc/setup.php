<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', static function () {
    add_theme_support('title-tag');
}, 20);

add_filter('generate_option_defaults', static fn ($d) => array_merge($d, [
    'container_width' => 1280,
    'content_layout_setting' => 'separate-containers',
    'layout_setting' => 'no-sidebar',
    'blog_layout_setting' => 'no-sidebar',
    'single_layout_setting' => 'no-sidebar',
    'back_to_top' => '',
]));

add_filter('generate_sidebar_layout', static fn () => 'no-sidebar');
add_filter('generate_navigation_location', static fn () => '');

add_action('wp', static function () {
    remove_action('generate_header', 'generate_construct_header');
    remove_action('generate_after_header', 'generate_add_navigation_after_header', 5);
    remove_action('generate_footer', 'generate_construct_footer_widgets', 5);
    remove_action('generate_footer', 'generate_construct_footer');
    remove_action('generate_after_footer', 'generate_back_to_top');
    add_action('generate_header', 'svpl_render_header');
    add_action('generate_footer', 'svpl_render_footer');
});
