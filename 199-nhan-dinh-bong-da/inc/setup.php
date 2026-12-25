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
        'id' => 's131-beside',
        'before_widget' => '<section id="%1$s" class="s131-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s131-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s131-beside'] ?? null)) {
        $all['s131-beside'] = array_values(array_filter($all['s131-beside'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's131-middle';
    $view = s131_view()['view'];
    if ($view !== '') {
        $classes[] = 's131-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s131_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's131-emblem-image', 'loading' => 'eager')) : '') ?: s131_ui_brand();
    return '<a class="s131-emblem' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S131_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s131_ui_brand(): string
{
    return '<img src="' . esc_url(s131_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s131-emblem-name">' . esc_html(S131_SITE['brand']) . '</span>';
}

function s131_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s131_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s131-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s131-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s131_icon('down', 14) . '</button><ul class="s131-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s131_foot_columns(): string
{
    $html = '';
    foreach (s131_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s131-plinth-col"><h2 class="s131-plinth-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s131_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s131-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s131-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s131_icon('search', 20) . '</button></form>';
}

function s131_menu_button(string $target = 's131-menulist'): string
{
    return '<button type="button" class="s131-menulist-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s131-sr">Mở menu</span>' . s131_icon('menu', 24) . s131_icon('close', 24) . '</button>';
}
