<?php
defined('ABSPATH') || exit;

const BDBH_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDBH_SITE['icons'] ?? array());

add_filter('bdbh_menu_view', fn ($url, $view) => isset(BDBH_VIEW_ICONS[$view]) ? bdbh_url($view) : $url, 10, 2);

add_filter('bdbh_menu_section', function ($urls) {
    $view = bdbh_ctx()['view'];
    if ($view === 'league') {
        return array(bdbh_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdbh_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDBH_VIEW_ICONS[$view]) ? array(bdbh_url($view)) : $urls;
});

function bdbh_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdbh_menu_path(bdbh_url($view)), array_combine(array_keys(BDBH_VIEW_ICONS), array_keys(BDBH_VIEW_ICONS))));
    return $paths[bdbh_menu_path($url)] ?? '';
}

function bdbh_menu_icon(string $url): string
{
    $view = bdbh_menu_view($url);
    return isset(BDBH_VIEW_ICONS[$view]) ? bdbh_icon(BDBH_VIEW_ICONS[$view]) : '';
}

function bdbh_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdbh_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdbh_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdbh-route-others"' : '') . '><a class="bdbh-route-ref' . ($item['here'] ? ' bdbh-can-current' : '') . (bdbh_menu_view($item['url']) === 'stream' ? ' bdbh-can-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdbh_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdbh-route-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdbh-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
