<?php
defined('ABSPATH') || exit;

const KNL_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNL_SITE['icons'] ?? array());

add_filter('knl_menu_view', fn ($url, $view) => isset(KNL_VIEW_ICONS[$view]) ? knl_url($view) : $url, 10, 2);

add_filter('knl_menu_section', function ($urls) {
    $view = knl_ctx()['view'];
    if ($view === 'league') {
        return array(knl_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knl_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNL_VIEW_ICONS[$view]) ? array(knl_url($view)) : $urls;
});

function knl_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knl_menu_path(knl_url($view)), array_combine(array_keys(KNL_VIEW_ICONS), array_keys(KNL_VIEW_ICONS))));
    return $paths[knl_menu_path($url)] ?? '';
}

function knl_menu_icon(string $url): string
{
    $view = knl_menu_view($url);
    return isset(KNL_VIEW_ICONS[$view]) ? knl_icon(KNL_VIEW_ICONS[$view]) : '';
}

function knl_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knl_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knl_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knl-route-rest"' : '') . '><a class="knl-route-anchor' . ($item['here'] ? ' knl-as-current' : '') . (knl_menu_view($item['url']) === 'stream' ? ' knl-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knl_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knl-route-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knl-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
