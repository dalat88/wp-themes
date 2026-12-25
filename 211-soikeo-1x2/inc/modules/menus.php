<?php
defined('ABSPATH') || exit;

const SKMW_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (SKMW_SITE['icons'] ?? array());

add_filter('skmw_menu_view', fn ($url, $view) => isset(SKMW_VIEW_ICONS[$view]) ? skmw_url($view) : $url, 10, 2);

add_filter('skmw_menu_section', function ($urls) {
    $view = skmw_ctx()['view'];
    if ($view === 'league') {
        return array(skmw_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(skmw_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(SKMW_VIEW_ICONS[$view]) ? array(skmw_url($view)) : $urls;
});

function skmw_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => skmw_menu_path(skmw_url($view)), array_combine(array_keys(SKMW_VIEW_ICONS), array_keys(SKMW_VIEW_ICONS))));
    return $paths[skmw_menu_path($url)] ?? '';
}

function skmw_menu_icon(string $url): string
{
    $view = skmw_menu_view($url);
    return isset(SKMW_VIEW_ICONS[$view]) ? skmw_icon(SKMW_VIEW_ICONS[$view]) : '';
}

function skmw_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (skmw_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . skmw_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="skmw-pilot-rest"' : '') . '><a class="skmw-pilot-hyperlink' . ($item['here'] ? ' skmw-sta-current' : '') . (skmw_menu_view($item['url']) === 'stream' ? ' skmw-sta-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? skmw_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="skmw-pilot-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="skmw-pilot" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
