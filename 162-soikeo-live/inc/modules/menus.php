<?php
defined('ABSPATH') || exit;

const SKLV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKLV_SITE['icons'] ?? array());

add_filter('sklv_menu_view', fn ($url, $view) => isset(SKLV_VIEW_ICONS[$view]) ? sklv_url($view) : $url, 10, 2);

add_filter('sklv_menu_section', function ($urls) {
    $view = sklv_ctx()['view'];
    if ($view === 'league') {
        return array(sklv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(sklv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKLV_VIEW_ICONS[$view]) ? array(sklv_url($view)) : $urls;
});

function sklv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => sklv_menu_path(sklv_url($view)), array_combine(array_keys(SKLV_VIEW_ICONS), array_keys(SKLV_VIEW_ICONS))));
    return $paths[sklv_menu_path($url)] ?? '';
}

function sklv_menu_icon(string $url): string
{
    $view = sklv_menu_view($url);
    return isset(SKLV_VIEW_ICONS[$view]) ? sklv_icon(SKLV_VIEW_ICONS[$view]) : '';
}

function sklv_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (sklv_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . sklv_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="sklv-route-others"' : '') . '><a class="sklv-route-anchor' . ($item['here'] ? ' sklv-at-current' : '') . (sklv_menu_view($item['url']) === 'stream' ? ' sklv-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? sklv_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="sklv-route-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="sklv-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
