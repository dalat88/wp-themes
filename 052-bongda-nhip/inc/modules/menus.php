<?php
defined('ABSPATH') || exit;

const BZNH_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZNH_SITE['icons'] ?? array());

add_filter('bznh_menu_view', fn ($url, $view) => isset(BZNH_VIEW_ICONS[$view]) ? bznh_url($view) : $url, 10, 2);

add_filter('bznh_menu_section', function ($urls) {
    $view = bznh_ctx()['view'];
    if ($view === 'league') {
        return array(bznh_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bznh_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZNH_VIEW_ICONS[$view]) ? array(bznh_url($view)) : $urls;
});

function bznh_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bznh_menu_path(bznh_url($view)), array_combine(array_keys(BZNH_VIEW_ICONS), array_keys(BZNH_VIEW_ICONS))));
    return $paths[bznh_menu_path($url)] ?? '';
}

function bznh_menu_icon(string $url): string
{
    $view = bznh_menu_view($url);
    return isset(BZNH_VIEW_ICONS[$view]) ? bznh_icon(BZNH_VIEW_ICONS[$view]) : '';
}

function bznh_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bznh_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bznh_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bznh-course-further"' : '') . '><a class="bznh-course-hyperlink' . ($item['here'] ? ' bznh-when-current' : '') . (bznh_menu_view($item['url']) === 'stream' ? ' bznh-when-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bznh_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bznh-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bznh-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
