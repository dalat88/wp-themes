<?php
defined('ABSPATH') || exit;

const PS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (PS_SITE['icons'] ?? array());

add_filter('ps_menu_view', fn ($url, $view) => isset(PS_VIEW_ICONS[$view]) ? ps_url($view) : $url, 10, 2);

add_filter('ps_menu_section', function ($urls) {
    $view = ps_ctx()['view'];
    if ($view === 'league') {
        return array(ps_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(ps_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(PS_VIEW_ICONS[$view]) ? array(ps_url($view)) : $urls;
});

function ps_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => ps_menu_path(ps_url($view)), array_combine(array_keys(PS_VIEW_ICONS), array_keys(PS_VIEW_ICONS))));
    return $paths[ps_menu_path($url)] ?? '';
}

function ps_menu_icon(string $url): string
{
    $view = ps_menu_view($url);
    return isset(PS_VIEW_ICONS[$view]) ? ps_icon(PS_VIEW_ICONS[$view]) : '';
}

function ps_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (ps_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . ps_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="ps-route-rest"' : '') . '><a class="ps-route-anchor' . ($item['here'] ? ' ps-may-current' : '') . (ps_menu_view($item['url']) === 'stream' ? ' ps-may-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? ps_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="ps-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="ps-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
