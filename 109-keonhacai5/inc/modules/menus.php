<?php
defined('ABSPATH') || exit;

const KNM_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNM_SITE['icons'] ?? array());

add_filter('knm_menu_view', fn ($url, $view) => isset(KNM_VIEW_ICONS[$view]) ? knm_url($view) : $url, 10, 2);

add_filter('knm_menu_section', function ($urls) {
    $view = knm_ctx()['view'];
    if ($view === 'league') {
        return array(knm_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knm_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNM_VIEW_ICONS[$view]) ? array(knm_url($view)) : $urls;
});

function knm_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knm_menu_path(knm_url($view)), array_combine(array_keys(KNM_VIEW_ICONS), array_keys(KNM_VIEW_ICONS))));
    return $paths[knm_menu_path($url)] ?? '';
}

function knm_menu_icon(string $url): string
{
    $view = knm_menu_view($url);
    return isset(KNM_VIEW_ICONS[$view]) ? knm_icon(KNM_VIEW_ICONS[$view]) : '';
}

function knm_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knm_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knm_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knm-route-showall"' : '') . '><a class="knm-route-hyperlink' . ($item['here'] ? ' knm-by-current' : '') . (knm_menu_view($item['url']) === 'stream' ? ' knm-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knm_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knm-route-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knm-route" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
