<?php
defined('ABSPATH') || exit;

const BDLV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDLV_SITE['icons'] ?? array());

add_filter('bdlv_menu_view', fn ($url, $view) => isset(BDLV_VIEW_ICONS[$view]) ? bdlv_url($view) : $url, 10, 2);

add_filter('bdlv_menu_section', function ($urls) {
    $view = bdlv_ctx()['view'];
    if ($view === 'league') {
        return array(bdlv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdlv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDLV_VIEW_ICONS[$view]) ? array(bdlv_url($view)) : $urls;
});

function bdlv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdlv_menu_path(bdlv_url($view)), array_combine(array_keys(BDLV_VIEW_ICONS), array_keys(BDLV_VIEW_ICONS))));
    return $paths[bdlv_menu_path($url)] ?? '';
}

function bdlv_menu_icon(string $url): string
{
    $view = bdlv_menu_view($url);
    return isset(BDLV_VIEW_ICONS[$view]) ? bdlv_icon(BDLV_VIEW_ICONS[$view]) : '';
}

function bdlv_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdlv_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdlv_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdlv-route-others"' : '') . '><a class="bdlv-route-anchor' . ($item['here'] ? ' bdlv-may-current' : '') . (bdlv_menu_view($item['url']) === 'stream' ? ' bdlv-may-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdlv_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdlv-route-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdlv-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
