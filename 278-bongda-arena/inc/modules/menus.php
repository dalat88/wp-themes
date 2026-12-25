<?php
defined('ABSPATH') || exit;

const BZAR_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (BZAR_SITE['icons'] ?? array());

add_filter('bzar_menu_view', fn ($url, $view) => isset(BZAR_VIEW_ICONS[$view]) ? bzar_url($view) : $url, 10, 2);

add_filter('bzar_menu_section', function ($urls) {
    $view = bzar_ctx()['view'];
    if ($view === 'league') {
        return array(bzar_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(bzar_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(BZAR_VIEW_ICONS[$view]) ? array(bzar_url($view)) : $urls;
});

function bzar_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => bzar_menu_path(bzar_url($view)), array_combine(array_keys(BZAR_VIEW_ICONS), array_keys(BZAR_VIEW_ICONS))));
    return $paths[bzar_menu_path($url)] ?? '';
}

function bzar_menu_icon(string $url): string
{
    $view = bzar_menu_view($url);
    return isset(BZAR_VIEW_ICONS[$view]) ? bzar_icon(BZAR_VIEW_ICONS[$view]) : '';
}

function bzar_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (bzar_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . bzar_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="bzar-course-rest"' : '') . '><a class="bzar-course-hyperlink' . ($item['here'] ? ' bzar-st-current' : '') . (bzar_menu_view($item['url']) === 'stream' ? ' bzar-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? bzar_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="bzar-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="bzar-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
