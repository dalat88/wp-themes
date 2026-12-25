<?php
defined('ABSPATH') || exit;

const KZCN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZCN_SITE['icons'] ?? array());

add_filter('kzcn_menu_view', fn ($url, $view) => isset(KZCN_VIEW_ICONS[$view]) ? kzcn_url($view) : $url, 10, 2);

add_filter('kzcn_menu_section', function ($urls) {
    $view = kzcn_ctx()['view'];
    if ($view === 'league') {
        return array(kzcn_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kzcn_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZCN_VIEW_ICONS[$view]) ? array(kzcn_url($view)) : $urls;
});

function kzcn_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kzcn_menu_path(kzcn_url($view)), array_combine(array_keys(KZCN_VIEW_ICONS), array_keys(KZCN_VIEW_ICONS))));
    return $paths[kzcn_menu_path($url)] ?? '';
}

function kzcn_menu_icon(string $url): string
{
    $view = kzcn_menu_view($url);
    return isset(KZCN_VIEW_ICONS[$view]) ? kzcn_icon(KZCN_VIEW_ICONS[$view]) : '';
}

function kzcn_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kzcn_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kzcn_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kzcn-course-rest"' : '') . '><a class="kzcn-course-anchor' . ($item['here'] ? ' kzcn-by-current' : '') . (kzcn_menu_view($item['url']) === 'stream' ? ' kzcn-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kzcn_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kzcn-course-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kzcn-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
