<?php
defined('ABSPATH') || exit;

const SKTS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKTS_SITE['icons'] ?? array());

add_filter('skts_menu_view', fn ($url, $view) => isset(SKTS_VIEW_ICONS[$view]) ? skts_url($view) : $url, 10, 2);

add_filter('skts_menu_section', function ($urls) {
    $view = skts_ctx()['view'];
    if ($view === 'league') {
        return array(skts_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skts_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKTS_VIEW_ICONS[$view]) ? array(skts_url($view)) : $urls;
});

function skts_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skts_menu_path(skts_url($view)), array_combine(array_keys(SKTS_VIEW_ICONS), array_keys(SKTS_VIEW_ICONS))));
    return $paths[skts_menu_path($url)] ?? '';
}

function skts_menu_icon(string $url): string
{
    $view = skts_menu_view($url);
    return isset(SKTS_VIEW_ICONS[$view]) ? skts_icon(SKTS_VIEW_ICONS[$view]) : '';
}

function skts_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skts_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skts_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skts-route-showall"' : '') . '><a class="skts-route-jump' . ($item['here'] ? ' skts-can-current' : '') . (skts_menu_view($item['url']) === 'stream' ? ' skts-can-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skts_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skts-route-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skts-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
