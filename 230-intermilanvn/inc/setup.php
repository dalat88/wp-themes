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
        'id' => 's280-edge',
        'before_widget' => '<section id="%1$s" class="s280-widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="s280-widget-title">',
        'after_title' => '</h2>',
    ));
});

add_filter('sidebars_widgets', function ($all) {
    if (!is_admin() && is_array($all['s280-edge'] ?? null)) {
        $all['s280-edge'] = array_values(array_filter($all['s280-edge'], fn ($id) => !preg_match('/^(?:block-[2-6]|(?:search|recent-posts|recent-comments|archives|categories|meta)-2)$/', (string) $id)));
    }
    return $all;
});

add_filter('body_class', function (array $classes): array {
    $classes[] = 's280-bulk';
    $view = s280_view()['view'];
    if ($view !== '') {
        $classes[] = 's280-on-' . $view;
    }
    return $classes;
});

add_filter('excerpt_more', fn () => '…');
add_filter('excerpt_length', fn () => 28);

function s280_brand(string $class = ''): string
{
    $logo = (int) get_theme_mod('custom_logo');
    $mark = ($logo ? wp_get_attachment_image($logo, 'full', false, array('class' => 's280-identity-image', 'loading' => 'eager')) : '') ?: s280_ui_brand();
    return '<a class="s280-identity' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(S280_SITE['brand'] . ', về trang chủ') . '">' . $mark . '</a>';
}

function s280_ui_brand(): string
{
    return '<img src="' . esc_url(s280_theme_file_url('assets/img/mark.svg')) . '" alt="" width="36" height="36"><span class="s280-identity-name">' . esc_html(S280_SITE['brand']) . '</span>';
}

function s280_nav(string $place, string $class, string $label): string
{
    $html = '';
    foreach (s280_menu($place) as $item) {
        $link = '<a href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>' . esc_html($item['label']) . '</a>';
        $kids = '';
        foreach ($item['kids'] as $kid) {
            $kids .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($kids !== '' ? ' class="s280-has-kids"' : '') . '>' . $link . ($kids !== '' ? '<button type="button" class="s280-kids-open" data-kids aria-expanded="false" aria-label="' . esc_attr('Mở mục con của ' . $item['label']) . '">' . s280_icon('down', 14) . '</button><ul class="s280-kids">' . $kids . '</ul>' : '') . '</li>';
    }
    return $html === '' ? '' : '<nav class="' . esc_attr($class) . '" aria-label="' . esc_attr($label) . '"><ul>' . $html . '</ul></nav>';
}

function s280_foot_columns(): string
{
    $html = '';
    foreach (s280_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<div class="s280-basement-col"><h2 class="s280-basement-title">' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></div>';
    }
    return $html;
}

function s280_search_form(string $label = 'Tìm bài viết'): string
{
    return '<form class="s280-search" role="search" method="get" action="' . esc_url(home_url('/')) . '"><label><span class="s280-sr">' . esc_html($label) . '</span><input type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($label) . '" required></label><button type="submit" aria-label="Tìm">' . s280_icon('search', 20) . '</button></form>';
}

function s280_menu_button(string $target = 's280-menulist'): string
{
    return '<button type="button" class="s280-menulist-open" data-menu="' . esc_attr($target) . '" aria-controls="' . esc_attr($target) . '" aria-expanded="false"><span class="s280-sr">Mở menu</span>' . s280_icon('menu', 24) . s280_icon('close', 24) . '</button>';
}
