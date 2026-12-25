<?php
defined('ABSPATH') || exit;

const BZCL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZCL_SITE['icons'] ?? array());

add_filter('bzcl_menu_view', fn ($url, $view) => isset(BZCL_VIEW_ICONS[$view]) ? bzcl_url($view) : $url, 10, 2);

add_filter('bzcl_menu_section', function ($urls) {
    $view = bzcl_ctx()['view'];
    if ($view === 'league') {
        return array(bzcl_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzcl_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZCL_VIEW_ICONS[$view]) ? array(bzcl_url($view)) : $urls;
});

function bzcl_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzcl_menu_path(bzcl_url($view)), array_combine(array_keys(BZCL_VIEW_ICONS), array_keys(BZCL_VIEW_ICONS))));
    return $paths[bzcl_menu_path($url)] ?? '';
}

function bzcl_menu_icon(string $url): string
{
    $view = bzcl_menu_view($url);
    return isset(BZCL_VIEW_ICONS[$view]) ? bzcl_icon(BZCL_VIEW_ICONS[$view]) : '';
}

function bzcl_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzcl_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzcl_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzcl-compass-further"' : '') . '><a class="bzcl-compass-anchor' . ($item['here'] ? ' bzcl-be-current' : '') . (bzcl_menu_view($item['url']) === 'stream' ? ' bzcl-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzcl_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzcl-compass-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzcl-compass" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
