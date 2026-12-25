<?php
defined('ABSPATH') || exit;

const BDTN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDTN_SITE['icons'] ?? array());

add_filter('bdtn_menu_view', fn ($url, $view) => isset(BDTN_VIEW_ICONS[$view]) ? bdtn_url($view) : $url, 10, 2);

add_filter('bdtn_menu_section', function ($urls) {
    $view = bdtn_ctx()['view'];
    if ($view === 'league') {
        return array(bdtn_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdtn_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDTN_VIEW_ICONS[$view]) ? array(bdtn_url($view)) : $urls;
});

function bdtn_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdtn_menu_path(bdtn_url($view)), array_combine(array_keys(BDTN_VIEW_ICONS), array_keys(BDTN_VIEW_ICONS))));
    return $paths[bdtn_menu_path($url)] ?? '';
}

function bdtn_menu_icon(string $url): string
{
    $view = bdtn_menu_view($url);
    return isset(BDTN_VIEW_ICONS[$view]) ? bdtn_icon(BDTN_VIEW_ICONS[$view]) : '';
}

function bdtn_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdtn_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdtn_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdtn-course-rest"' : '') . '><a class="bdtn-course-path' . ($item['here'] ? ' bdtn-can-current' : '') . (bdtn_menu_view($item['url']) === 'stream' ? ' bdtn-can-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdtn_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdtn-course-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdtn-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
