<?php
defined('ABSPATH') || exit;

const BDP_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDP_SITE['icons'] ?? array());

add_filter('bdp_menu_view', fn ($url, $view) => isset(BDP_VIEW_ICONS[$view]) ? bdp_url($view) : $url, 10, 2);

add_filter('bdp_menu_section', function ($urls) {
    $view = bdp_ctx()['view'];
    if ($view === 'league') {
        return array(bdp_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdp_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDP_VIEW_ICONS[$view]) ? array(bdp_url($view)) : $urls;
});

function bdp_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdp_menu_path(bdp_url($view)), array_combine(array_keys(BDP_VIEW_ICONS), array_keys(BDP_VIEW_ICONS))));
    return $paths[bdp_menu_path($url)] ?? '';
}

function bdp_menu_icon(string $url): string
{
    $view = bdp_menu_view($url);
    return isset(BDP_VIEW_ICONS[$view]) ? bdp_icon(BDP_VIEW_ICONS[$view]) : '';
}

function bdp_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdp_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdp_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdp-compass-rest"' : '') . '><a class="bdp-compass-anchor' . ($item['here'] ? ' bdp-by-current' : '') . (bdp_menu_view($item['url']) === 'stream' ? ' bdp-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdp_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdp-compass-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdp-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
