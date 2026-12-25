<?php
defined('ABSPATH') || exit;

const BDHN_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDHN_SITE['icons'] ?? array());

add_filter('bdhn_menu_view', fn ($url, $view) => isset(BDHN_VIEW_ICONS[$view]) ? bdhn_url($view) : $url, 10, 2);

add_filter('bdhn_menu_section', function ($urls) {
    $view = bdhn_ctx()['view'];
    if ($view === 'league') {
        return array(bdhn_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdhn_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDHN_VIEW_ICONS[$view]) ? array(bdhn_url($view)) : $urls;
});

function bdhn_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdhn_menu_path(bdhn_url($view)), array_combine(array_keys(BDHN_VIEW_ICONS), array_keys(BDHN_VIEW_ICONS))));
    return $paths[bdhn_menu_path($url)] ?? '';
}

function bdhn_menu_icon(string $url): string
{
    $view = bdhn_menu_view($url);
    return isset(BDHN_VIEW_ICONS[$view]) ? bdhn_icon(BDHN_VIEW_ICONS[$view]) : '';
}

function bdhn_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdhn_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdhn_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdhn-course-further"' : '') . '><a class="bdhn-course-url' . ($item['here'] ? ' bdhn-at-current' : '') . (bdhn_menu_view($item['url']) === 'stream' ? ' bdhn-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdhn_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdhn-course-small">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdhn-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
