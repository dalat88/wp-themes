<?php
defined('ABSPATH') || exit;

const BDSO_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BDSO_SITE['icons'] ?? array());

add_filter('bdso_menu_view', fn ($url, $view) => isset(BDSO_VIEW_ICONS[$view]) ? bdso_url($view) : $url, 10, 2);

add_filter('bdso_menu_section', function ($urls) {
    $view = bdso_ctx()['view'];
    if ($view === 'league') {
        return array(bdso_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bdso_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BDSO_VIEW_ICONS[$view]) ? array(bdso_url($view)) : $urls;
});

function bdso_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bdso_menu_path(bdso_url($view)), array_combine(array_keys(BDSO_VIEW_ICONS), array_keys(BDSO_VIEW_ICONS))));
    return $paths[bdso_menu_path($url)] ?? '';
}

function bdso_menu_icon(string $url): string
{
    $view = bdso_menu_view($url);
    return isset(BDSO_VIEW_ICONS[$view]) ? bdso_icon(BDSO_VIEW_ICONS[$view]) : '';
}

function bdso_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bdso_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bdso_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bdso-course-others"' : '') . '><a class="bdso-course-url' . ($item['here'] ? ' bdso-by-current' : '') . (bdso_menu_view($item['url']) === 'stream' ? ' bdso-by-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bdso_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bdso-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bdso-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
