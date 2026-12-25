<?php
defined('ABSPATH') || exit;

const UTMW_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTMW_SITE['icons'] ?? array());

add_filter('utmw_menu_view', fn ($url, $view) => isset(UTMW_VIEW_ICONS[$view]) ? utmw_url($view) : $url, 10, 2);

add_filter('utmw_menu_section', function ($urls) {
    $view = utmw_ctx()['view'];
    if ($view === 'league') {
        return array(utmw_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utmw_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTMW_VIEW_ICONS[$view]) ? array(utmw_url($view)) : $urls;
});

function utmw_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utmw_menu_path(utmw_url($view)), array_combine(array_keys(UTMW_VIEW_ICONS), array_keys(UTMW_VIEW_ICONS))));
    return $paths[utmw_menu_path($url)] ?? '';
}

function utmw_menu_icon(string $url): string
{
    $view = utmw_menu_view($url);
    return isset(UTMW_VIEW_ICONS[$view]) ? utmw_icon(UTMW_VIEW_ICONS[$view]) : '';
}

function utmw_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utmw_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utmw_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utmw-route-further"' : '') . '><a class="utmw-route-anchor' . ($item['here'] ? ' utmw-may-current' : '') . (utmw_menu_view($item['url']) === 'stream' ? ' utmw-may-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utmw_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utmw-route-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utmw-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
