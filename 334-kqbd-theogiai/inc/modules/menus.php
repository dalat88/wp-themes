<?php
defined('ABSPATH') || exit;

const KZTG_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (KZTG_SITE['icons'] ?? array());

add_filter('kztg_menu_view', fn ($url, $view) => isset(KZTG_VIEW_ICONS[$view]) ? kztg_url($view) : $url, 10, 2);

add_filter('kztg_menu_section', function ($urls) {
    $view = kztg_ctx()['view'];
    if ($view === 'league') {
        return array(kztg_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(kztg_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(KZTG_VIEW_ICONS[$view]) ? array(kztg_url($view)) : $urls;
});

function kztg_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => kztg_menu_path(kztg_url($view)), array_combine(array_keys(KZTG_VIEW_ICONS), array_keys(KZTG_VIEW_ICONS))));
    return $paths[kztg_menu_path($url)] ?? '';
}

function kztg_menu_icon(string $url): string
{
    $view = kztg_menu_view($url);
    return isset(KZTG_VIEW_ICONS[$view]) ? kztg_icon(KZTG_VIEW_ICONS[$view]) : '';
}

function kztg_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (kztg_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . kztg_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="kztg-course-rest"' : '') . '><a class="kztg-course-url' . ($item['here'] ? ' kztg-as-current' : '') . (kztg_menu_view($item['url']) === 'stream' ? ' kztg-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? kztg_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="kztg-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="kztg-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
