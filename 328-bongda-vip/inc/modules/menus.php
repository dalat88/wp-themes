<?php
defined('ABSPATH') || exit;

const BZVI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZVI_SITE['icons'] ?? array());

add_filter('bzvi_menu_view', fn ($url, $view) => isset(BZVI_VIEW_ICONS[$view]) ? bzvi_url($view) : $url, 10, 2);

add_filter('bzvi_menu_section', function ($urls) {
    $view = bzvi_ctx()['view'];
    if ($view === 'league') {
        return array(bzvi_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzvi_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZVI_VIEW_ICONS[$view]) ? array(bzvi_url($view)) : $urls;
});

function bzvi_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzvi_menu_path(bzvi_url($view)), array_combine(array_keys(BZVI_VIEW_ICONS), array_keys(BZVI_VIEW_ICONS))));
    return $paths[bzvi_menu_path($url)] ?? '';
}

function bzvi_menu_icon(string $url): string
{
    $view = bzvi_menu_view($url);
    return isset(BZVI_VIEW_ICONS[$view]) ? bzvi_icon(BZVI_VIEW_ICONS[$view]) : '';
}

function bzvi_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzvi_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzvi_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzvi-course-showall"' : '') . '><a class="bzvi-course-url' . ($item['here'] ? ' bzvi-by-current' : '') . (bzvi_menu_view($item['url']) === 'stream' ? ' bzvi-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzvi_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzvi-course-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzvi-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
