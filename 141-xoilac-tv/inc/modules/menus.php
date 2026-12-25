<?php
defined('ABSPATH') || exit;

const XLT_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (XLT_SITE['icons'] ?? array());

add_filter('xlt_menu_view', fn ($url, $view) => isset(XLT_VIEW_ICONS[$view]) ? xlt_url($view) : $url, 10, 2);

add_filter('xlt_menu_section', function ($urls) {
    $view = xlt_ctx()['view'];
    if ($view === 'league') {
        return array(xlt_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(xlt_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(XLT_VIEW_ICONS[$view]) ? array(xlt_url($view)) : $urls;
});

function xlt_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => xlt_menu_path(xlt_url($view)), array_combine(array_keys(XLT_VIEW_ICONS), array_keys(XLT_VIEW_ICONS))));
    return $paths[xlt_menu_path($url)] ?? '';
}

function xlt_menu_icon(string $url): string
{
    $view = xlt_menu_view($url);
    return isset(XLT_VIEW_ICONS[$view]) ? xlt_icon(XLT_VIEW_ICONS[$view]) : '';
}

function xlt_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (xlt_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . xlt_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="xlt-route-further"' : '') . '><a class="xlt-route-url' . ($item['here'] ? ' xlt-by-current' : '') . (xlt_menu_view($item['url']) === 'stream' ? ' xlt-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? xlt_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="xlt-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="xlt-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
