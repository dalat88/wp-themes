<?php
defined('ABSPATH') || exit;

const KNTS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNTS_SITE['icons'] ?? array());

add_filter('knts_menu_view', fn ($url, $view) => isset(KNTS_VIEW_ICONS[$view]) ? knts_url($view) : $url, 10, 2);

add_filter('knts_menu_section', function ($urls) {
    $view = knts_ctx()['view'];
    if ($view === 'league') {
        return array(knts_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knts_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNTS_VIEW_ICONS[$view]) ? array(knts_url($view)) : $urls;
});

function knts_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knts_menu_path(knts_url($view)), array_combine(array_keys(KNTS_VIEW_ICONS), array_keys(KNTS_VIEW_ICONS))));
    return $paths[knts_menu_path($url)] ?? '';
}

function knts_menu_icon(string $url): string
{
    $view = knts_menu_view($url);
    return isset(KNTS_VIEW_ICONS[$view]) ? knts_icon(KNTS_VIEW_ICONS[$view]) : '';
}

function knts_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knts_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knts_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knts-route-further"' : '') . '><a class="knts-route-jump' . ($item['here'] ? ' knts-at-current' : '') . (knts_menu_view($item['url']) === 'stream' ? ' knts-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knts_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knts-route-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knts-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
