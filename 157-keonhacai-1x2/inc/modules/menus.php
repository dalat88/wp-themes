<?php
defined('ABSPATH') || exit;

const KNMW_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNMW_SITE['icons'] ?? array());

add_filter('knmw_menu_view', fn ($url, $view) => isset(KNMW_VIEW_ICONS[$view]) ? knmw_url($view) : $url, 10, 2);

add_filter('knmw_menu_section', function ($urls) {
    $view = knmw_ctx()['view'];
    if ($view === 'league') {
        return array(knmw_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knmw_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNMW_VIEW_ICONS[$view]) ? array(knmw_url($view)) : $urls;
});

function knmw_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knmw_menu_path(knmw_url($view)), array_combine(array_keys(KNMW_VIEW_ICONS), array_keys(KNMW_VIEW_ICONS))));
    return $paths[knmw_menu_path($url)] ?? '';
}

function knmw_menu_icon(string $url): string
{
    $view = knmw_menu_view($url);
    return isset(KNMW_VIEW_ICONS[$view]) ? knmw_icon(KNMW_VIEW_ICONS[$view]) : '';
}

function knmw_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knmw_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knmw_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knmw-course-rest"' : '') . '><a class="knmw-course-path' . ($item['here'] ? ' knmw-so-current' : '') . (knmw_menu_view($item['url']) === 'stream' ? ' knmw-so-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knmw_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knmw-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knmw-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
