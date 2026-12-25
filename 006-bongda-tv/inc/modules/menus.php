<?php
defined('ABSPATH') || exit;

const BDTV_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDTV_SITE['icons'] ?? array());

add_filter('bdtv_menu_view', fn ($url, $view) => isset(BDTV_VIEW_ICONS[$view]) ? bdtv_url($view) : $url, 10, 2);

add_filter('bdtv_menu_section', function ($urls) {
    $view = bdtv_ctx()['view'];
    if ($view === 'league') {
        return array(bdtv_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdtv_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDTV_VIEW_ICONS[$view]) ? array(bdtv_url($view)) : $urls;
});

function bdtv_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdtv_menu_path(bdtv_url($view)), array_combine(array_keys(BDTV_VIEW_ICONS), array_keys(BDTV_VIEW_ICONS))));
    return $paths[bdtv_menu_path($url)] ?? '';
}

function bdtv_menu_icon(string $url): string
{
    $view = bdtv_menu_view($url);
    return isset(BDTV_VIEW_ICONS[$view]) ? bdtv_icon(BDTV_VIEW_ICONS[$view]) : '';
}

function bdtv_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdtv_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdtv_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdtv-course-expand"' : '') . '><a class="bdtv-course-anchor' . ($item['here'] ? ' bdtv-st-current' : '') . (bdtv_menu_view($item['url']) === 'stream' ? ' bdtv-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdtv_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdtv-course-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdtv-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
