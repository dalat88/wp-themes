<?php
defined('ABSPATH') || exit;

const UTLV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTLV_SITE['icons'] ?? array());

add_filter('utlv_menu_view', fn ($url, $view) => isset(UTLV_VIEW_ICONS[$view]) ? utlv_url($view) : $url, 10, 2);

add_filter('utlv_menu_section', function ($urls) {
    $view = utlv_ctx()['view'];
    if ($view === 'league') {
        return array(utlv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utlv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTLV_VIEW_ICONS[$view]) ? array(utlv_url($view)) : $urls;
});

function utlv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utlv_menu_path(utlv_url($view)), array_combine(array_keys(UTLV_VIEW_ICONS), array_keys(UTLV_VIEW_ICONS))));
    return $paths[utlv_menu_path($url)] ?? '';
}

function utlv_menu_icon(string $url): string
{
    $view = utlv_menu_view($url);
    return isset(UTLV_VIEW_ICONS[$view]) ? utlv_icon(UTLV_VIEW_ICONS[$view]) : '';
}

function utlv_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utlv_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utlv_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utlv-route-further"' : '') . '><a class="utlv-route-anchor' . ($item['here'] ? ' utlv-st-current' : '') . (utlv_menu_view($item['url']) === 'stream' ? ' utlv-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utlv_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utlv-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utlv-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
