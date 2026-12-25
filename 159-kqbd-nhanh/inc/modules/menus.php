<?php
defined('ABSPATH') || exit;

const KZNA_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZNA_SITE['icons'] ?? array());

add_filter('kzna_menu_view', fn ($url, $view) => isset(KZNA_VIEW_ICONS[$view]) ? kzna_url($view) : $url, 10, 2);

add_filter('kzna_menu_section', function ($urls) {
    $view = kzna_ctx()['view'];
    if ($view === 'league') {
        return array(kzna_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzna_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZNA_VIEW_ICONS[$view]) ? array(kzna_url($view)) : $urls;
});

function kzna_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzna_menu_path(kzna_url($view)), array_combine(array_keys(KZNA_VIEW_ICONS), array_keys(KZNA_VIEW_ICONS))));
    return $paths[kzna_menu_path($url)] ?? '';
}

function kzna_menu_icon(string $url): string
{
    $view = kzna_menu_view($url);
    return isset(KZNA_VIEW_ICONS[$view]) ? kzna_icon(KZNA_VIEW_ICONS[$view]) : '';
}

function kzna_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzna_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzna_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzna-route-further"' : '') . '><a class="kzna-route-anchor' . ($item['here'] ? ' kzna-st-current' : '') . (kzna_menu_view($item['url']) === 'stream' ? ' kzna-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzna_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzna-route-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzna-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
