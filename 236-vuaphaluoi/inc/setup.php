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
        'id' => 's283-lateral',
        'before_widget' => '<section id="%1$s" class="s283-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s283-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s283-lateral'] ?? null)) {
        $all['s283-lateral'] = array_values(array_filter($all['s283-lateral'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's283-core';
    $view = s283_view()['view'];
    if ($view !== '') {
        $classes[] = 's283-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s283_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's283-sign-image', 'loading' => 'eager')) : '') ?: s283_ui_brand();
    return '<a class="s283-sign' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S283_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s283_ui_brand(): string
{
    return '<img src="' . esc_url(s283_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s283-sign-name">' . esc_html(S283_SITE['brand']) . '</span>';
}

function s283_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s283_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s283-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s283-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s283_icon('down', 14) . '</button><ul class="s283-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s283_foot_columns(): string
{
    $html = '';
    foreach (s283_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s283-bedrock-col"><h2 class="s283-bedrock-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s283_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s283-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s283-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s283_icon('search', 20) . '</button></form>';
}

function s283_menu_button(string $target = 's283-commands'): string
{
    return '<button type="button" class="s283-commands-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s283-sr">Mở menu</span>' . s283_icon('menu', 24) . s283_icon('close', 24) . '</button>';
}
