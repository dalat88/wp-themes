<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', array('height' => 40, 'width' => 180, 'flex-width' => true, 'flex-height' => true));
    add_image_size('gosc-unit', 640, 360, true);
}, 20);

add_action('widgets_init', function () {
    register_sidebar(array(
        'name' => 'Cột phải (bài viết)',
        'id' => 'gosc-side',
        'before_widget' => '<section id="%1$s" class="gosc-unit widget %2$s"><div class="gosc-unit-bulk">',
        'after_widget' => '</div></section>',
        'before_title' => '<h2 class="gosc-sidebox-topic">',
        'after_title' => '</h2>',
    ));
});

function gosc_is_default_widget(string $id): bool
{
    if (preg_match('/^(?:search|recent-posts|recent-comments|archives|categories|meta)-2$/', $id)) {
        return true;
    }
    if (!preg_match('/^block-(\d+)$/', $id, $m)) {
        return false;
    }
    $blocks = get_option('widget_block');
    $c = trim((string) (is_array($blocks) ? ($blocks[(int) $m[1]]['content'] ?? '') : ''));
    return $c === '<!-- wp:search /-->'
        || (bool) preg_match('~^<!-- wp:group -->\s*<div class="wp-block-group">\s*<!-- wp:heading -->\s*<h2[^>]*>[^<]*</h2>\s*<!-- /wp:heading -->\s*<!-- wp:(?:latest-posts|latest-comments|archives|categories)\b[^>]*/-->\s*</div>\s*<!-- /wp:group -->$~', $c);
}

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && !empty($all['gosc-side']) && is_array($all['gosc-side'])) {
        $all['gosc-side'] = array_values(array_filter($all['gosc-side'], fn ($id) => !gosc_is_default_widget((string) $id)));
    }
    return $all;
});

add_action('after_switch_theme', function () {
    $all = wp_get_sidebars_widgets();
    $mine = is_array($all['gosc-side'] ?? null) ? $all['gosc-side'] : array();
    $defaults = array_values(array_filter($mine, fn ($id) => gosc_is_default_widget((string) $id)));
    if ($defaults) {
        $all['gosc-side'] = array_values(array_diff($mine, $defaults));
        $all['wp_inactive_widgets'] = array_values(array_unique(array_merge((array) ($all['wp_inactive_widgets'] ?? array()), $defaults)));
        wp_set_sidebars_widgets($all);
    }
}, 20);
