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
        'id' => 's210-lateral',
        'before_widget' => '<section id="%1$s" class="s210-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s210-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s210-lateral'] ?? null)) {
        $all['s210-lateral'] = array_values(array_filter($all['s210-lateral'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's210-inner';
    $view = s210_view()['view'];
    if ($view !== '') {
        $classes[] = 's210-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s210_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's210-identity-image', 'loading' => 'eager')) : '') ?: s210_ui_brand();
    return '<a class="s210-identity' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S210_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s210_ui_brand(): string
{
    return '<img src="' . esc_url(s210_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s210-identity-name">' . esc_html(S210_SITE['brand']) . '</span>';
}

function s210_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s210_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s210-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s210-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s210_icon('down', 14) . '</button><ul class="s210-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s210_foot_columns(): string
{
    $html = '';
    foreach (s210_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s210-plinth-col"><h2 class="s210-plinth-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s210_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s210-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s210-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s210_icon('search', 20) . '</button></form>';
}

function s210_menu_button(string $target = 's210-dropdown'): string
{
    return '<button type="button" class="s210-dropdown-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s210-sr">Mở menu</span>' . s210_icon('menu', 24) . s210_icon('close', 24) . '</button>';
}
