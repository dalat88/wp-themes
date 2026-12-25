<?php
defined('ABSPATH') || exit;

const KNPR_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KNPR_SITE['icons'] ?? array());

add_filter('knpr_menu_view', fn ($url, $view) => isset(KNPR_VIEW_ICONS[$view]) ? knpr_url($view) : $url, 10, 2);

add_filter('knpr_menu_section', function ($urls) {
    $view = knpr_ctx()['view'];
    if ($view === 'league') {
        return array(knpr_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(knpr_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KNPR_VIEW_ICONS[$view]) ? array(knpr_url($view)) : $urls;
});

function knpr_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => knpr_menu_path(knpr_url($view)), array_combine(array_keys(KNPR_VIEW_ICONS), array_keys(KNPR_VIEW_ICONS))));
    return $paths[knpr_menu_path($url)] ?? '';
}

function knpr_menu_icon(string $url): string
{
    $view = knpr_menu_view($url);
    return isset(KNPR_VIEW_ICONS[$view]) ? knpr_icon(KNPR_VIEW_ICONS[$view]) : '';
}

function knpr_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (knpr_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . knpr_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="knpr-course-expand"' : '') . '><a class="knpr-course-jump' . ($item['here'] ? ' knpr-st-current' : '') . (knpr_menu_view($item['url']) === 'stream' ? ' knpr-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? knpr_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="knpr-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="knpr-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
