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
        'id' => 's191-wing',
        'before_widget' => '<section id="%1$s" class="s191-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s191-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s191-wing'] ?? null)) {
        $all['s191-wing'] = array_values(array_filter($all['s191-wing'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's191-core';
    $view = s191_view()['view'];
    if ($view !== '') {
        $classes[] = 's191-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s191_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's191-identity-image', 'loading' => 'eager')) : '') ?: s191_ui_brand();
    return '<a class="s191-identity' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S191_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s191_ui_brand(): string
{
    return '<img src="' . esc_url(s191_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s191-identity-name">' . esc_html(S191_SITE['brand']) . '</span>';
}

function s191_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s191_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s191-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s191-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s191_icon('down', 14) . '</button><ul class="s191-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s191_foot_columns(): string
{
    $html = '';
    foreach (s191_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s191-sole-col"><h2 class="s191-sole-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s191_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s191-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s191-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s191_icon('search', 20) . '</button></form>';
}

function s191_menu_button(string $target = 's191-navlist'): string
{
    return '<button type="button" class="s191-navlist-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s191-sr">Mở menu</span>' . s191_icon('menu', 24) . s191_icon('close', 24) . '</button>';
}
