<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', array('height' => 48, 'width' => 220, 'flex-width' => true, 'flex-height' => true));
    remove_action('wp_head', 'generate_add_viewport', 1);
}, 30);

add_action('widgets_init', function () {
    register_sidebar(array(
        'name' => 'Cột phụ của bài viết',
        'id' => 's108-flank',
        'before_widget' => '<section id="%1$s" class="s108-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s108-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s108-flank'] ?? null)) {
        $all['s108-flank'] = array_values(array_filter($all['s108-flank'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's108-core';
    $view = s108_view()['view'];
    if ($view !== '') {
        $classes[] = 's108-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s108_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's108-identity-image', 'loading' => 'eager')) : '') ?: s108_ui_brand();
    return '<a class="s108-identity' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S108_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s108_ui_brand(): string
{
    return '<img src="' . esc_url(s108_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s108-identity-name">' . esc_html(S108_SITE['brand']) . '</span>';
}

function s108_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s108_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s108-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s108-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s108_icon('down', 14) . '</button><ul class="s108-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s108_foot_columns(): string
{
    $html = '';
    foreach (s108_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s108-closing-col"><h2 class="s108-closing-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s108_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s108-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s108-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s108_icon('search', 20) . '</button></form>';
}

function s108_menu_button(string $target = 's108-navlist'): string
{
    return '<button type="button" class="s108-navlist-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s108-sr">Mở menu</span>' . s108_icon('menu', 24) . s108_icon('close', 24) . '</button>';
}
