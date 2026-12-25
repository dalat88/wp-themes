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
        'id' => 's109-flank',
        'before_widget' => '<section id="%1$s" class="s109-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s109-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s109-flank'] ?? null)) {
        $all['s109-flank'] = array_values(array_filter($all['s109-flank'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's109-core';
    $view = s109_view()['view'];
    if ($view !== '') {
        $classes[] = 's109-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s109_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's109-identity-image', 'loading' => 'eager')) : '') ?: s109_ui_brand();
    return '<a class="s109-identity' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S109_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s109_ui_brand(): string
{
    return '<img src="' . esc_url(s109_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s109-identity-name">' . esc_html(S109_SITE['brand']) . '</span>';
}

function s109_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s109_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s109-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s109-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s109_icon('down', 14) . '</button><ul class="s109-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s109_foot_columns(): string
{
    $html = '';
    foreach (s109_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s109-underside-col"><h2 class="s109-underside-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s109_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s109-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s109-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s109_icon('search', 20) . '</button></form>';
}

function s109_menu_button(string $target = 's109-menubox'): string
{
    return '<button type="button" class="s109-menubox-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s109-sr">Mở menu</span>' . s109_icon('menu', 24) . s109_icon('close', 24) . '</button>';
}
