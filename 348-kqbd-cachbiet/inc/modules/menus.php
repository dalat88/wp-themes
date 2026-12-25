<?php
defined('ABSPATH') || exit;

const KZCA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZCA_SITE['icons'] ?? array());

add_filter('kzca_menu_view', fn ($url, $view) => isset(KZCA_VIEW_ICONS[$view]) ? kzca_url($view) : $url, 10, 2);

add_filter('kzca_menu_section', function ($urls) {
    $view = kzca_ctx()['view'];
    if ($view === 'league') {
        return array(kzca_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzca_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZCA_VIEW_ICONS[$view]) ? array(kzca_url($view)) : $urls;
});

function kzca_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzca_menu_path(kzca_url($view)), array_combine(array_keys(KZCA_VIEW_ICONS), array_keys(KZCA_VIEW_ICONS))));
    return $paths[kzca_menu_path($url)] ?? '';
}

function kzca_menu_icon(string $url): string
{
    $view = kzca_menu_view($url);
    return isset(KZCA_VIEW_ICONS[$view]) ? kzca_icon(KZCA_VIEW_ICONS[$view]) : '';
}

function kzca_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzca_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzca_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzca-course-rest"' : '') . '><a class="kzca-course-ref' . ($item['here'] ? ' kzca-be-current' : '') . (kzca_menu_view($item['url']) === 'stream' ? ' kzca-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzca_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzca-course-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzca-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
