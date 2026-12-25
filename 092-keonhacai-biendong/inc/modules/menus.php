<?php
defined('ABSPATH') || exit;

const KNBD_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNBD_SITE['icons'] ?? array());

add_filter('knbd_menu_view', fn ($url, $view) => isset(KNBD_VIEW_ICONS[$view]) ? knbd_url($view) : $url, 10, 2);

add_filter('knbd_menu_section', function ($urls) {
    $view = knbd_ctx()['view'];
    if ($view === 'league') {
        return array(knbd_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knbd_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNBD_VIEW_ICONS[$view]) ? array(knbd_url($view)) : $urls;
});

function knbd_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knbd_menu_path(knbd_url($view)), array_combine(array_keys(KNBD_VIEW_ICONS), array_keys(KNBD_VIEW_ICONS))));
    return $paths[knbd_menu_path($url)] ?? '';
}

function knbd_menu_icon(string $url): string
{
    $view = knbd_menu_view($url);
    return isset(KNBD_VIEW_ICONS[$view]) ? knbd_icon(KNBD_VIEW_ICONS[$view]) : '';
}

function knbd_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knbd_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knbd_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knbd-pilot-expand"' : '') . '><a class="knbd-pilot-path' . ($item['here'] ? ' knbd-has-current' : '') . (knbd_menu_view($item['url']) === 'stream' ? ' knbd-has-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knbd_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knbd-pilot-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knbd-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
