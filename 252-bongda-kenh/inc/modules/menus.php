<?php
defined('ABSPATH') || exit;

const BZKE_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZKE_SITE['icons'] ?? array());

add_filter('bzke_menu_view', fn ($url, $view) => isset(BZKE_VIEW_ICONS[$view]) ? bzke_url($view) : $url, 10, 2);

add_filter('bzke_menu_section', function ($urls) {
    $view = bzke_ctx()['view'];
    if ($view === 'league') {
        return array(bzke_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzke_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZKE_VIEW_ICONS[$view]) ? array(bzke_url($view)) : $urls;
});

function bzke_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzke_menu_path(bzke_url($view)), array_combine(array_keys(BZKE_VIEW_ICONS), array_keys(BZKE_VIEW_ICONS))));
    return $paths[bzke_menu_path($url)] ?? '';
}

function bzke_menu_icon(string $url): string
{
    $view = bzke_menu_view($url);
    return isset(BZKE_VIEW_ICONS[$view]) ? bzke_icon(BZKE_VIEW_ICONS[$view]) : '';
}

function bzke_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzke_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzke_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzke-route-further"' : '') . '><a class="bzke-route-path' . ($item['here'] ? ' bzke-so-current' : '') . (bzke_menu_view($item['url']) === 'stream' ? ' bzke-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzke_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzke-route-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzke-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
