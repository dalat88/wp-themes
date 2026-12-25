<?php
defined('ABSPATH') || exit;

const NWG_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (NWG_SITE['icons'] ?? array());

add_filter('nwg_menu_view', fn ($url, $view) => isset(NWG_VIEW_ICONS[$view]) ? nwg_url($view) : $url, 10, 2);

add_filter('nwg_menu_section', function ($urls) {
    $view = nwg_ctx()['view'];
    if ($view === 'league') {
        return array(nwg_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(nwg_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(NWG_VIEW_ICONS[$view]) ? array(nwg_url($view)) : $urls;
});

function nwg_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => nwg_menu_path(nwg_url($view)), array_combine(array_keys(NWG_VIEW_ICONS), array_keys(NWG_VIEW_ICONS))));
    return $paths[nwg_menu_path($url)] ?? '';
}

function nwg_menu_icon(string $url): string
{
    $view = nwg_menu_view($url);
    return isset(NWG_VIEW_ICONS[$view]) ? nwg_icon(NWG_VIEW_ICONS[$view]) : '';
}

function nwg_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (nwg_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . nwg_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="nwg-course-showall"' : '') . '><a class="nwg-course-path' . ($item['here'] ? ' nwg-be-current' : '') . (nwg_menu_view($item['url']) === 'stream' ? ' nwg-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? nwg_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="nwg-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="nwg-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
