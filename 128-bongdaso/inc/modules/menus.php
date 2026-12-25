<?php
defined('ABSPATH') || exit;

const BDS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDS_SITE['icons'] ?? array());

add_filter('bds_menu_view', fn ($url, $view) => isset(BDS_VIEW_ICONS[$view]) ? bds_url($view) : $url, 10, 2);

add_filter('bds_menu_section', function ($urls) {
    $view = bds_ctx()['view'];
    if ($view === 'league') {
        return array(bds_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bds_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDS_VIEW_ICONS[$view]) ? array(bds_url($view)) : $urls;
});

function bds_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bds_menu_path(bds_url($view)), array_combine(array_keys(BDS_VIEW_ICONS), array_keys(BDS_VIEW_ICONS))));
    return $paths[bds_menu_path($url)] ?? '';
}

function bds_menu_icon(string $url): string
{
    $view = bds_menu_view($url);
    return isset(BDS_VIEW_ICONS[$view]) ? bds_icon(BDS_VIEW_ICONS[$view]) : '';
}

function bds_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bds_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bds_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bds-pilot-further"' : '') . '><a class="bds-pilot-anchor' . ($item['here'] ? ' bds-be-current' : '') . (bds_menu_view($item['url']) === 'stream' ? ' bds-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bds_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bds-pilot-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bds-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
