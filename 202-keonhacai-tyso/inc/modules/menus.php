<?php
defined('ABSPATH') || exit;

const KNLV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNLV_SITE['icons'] ?? array());

add_filter('knlv_menu_view', fn ($url, $view) => isset(KNLV_VIEW_ICONS[$view]) ? knlv_url($view) : $url, 10, 2);

add_filter('knlv_menu_section', function ($urls) {
    $view = knlv_ctx()['view'];
    if ($view === 'league') {
        return array(knlv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knlv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNLV_VIEW_ICONS[$view]) ? array(knlv_url($view)) : $urls;
});

function knlv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knlv_menu_path(knlv_url($view)), array_combine(array_keys(KNLV_VIEW_ICONS), array_keys(KNLV_VIEW_ICONS))));
    return $paths[knlv_menu_path($url)] ?? '';
}

function knlv_menu_icon(string $url): string
{
    $view = knlv_menu_view($url);
    return isset(KNLV_VIEW_ICONS[$view]) ? knlv_icon(KNLV_VIEW_ICONS[$view]) : '';
}

function knlv_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knlv_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knlv_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knlv-pilot-rest"' : '') . '><a class="knlv-pilot-anchor' . ($item['here'] ? ' knlv-so-current' : '') . (knlv_menu_view($item['url']) === 'stream' ? ' knlv-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knlv_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knlv-pilot-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knlv-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
