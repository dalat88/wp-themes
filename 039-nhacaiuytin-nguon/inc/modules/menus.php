<?php
defined('ABSPATH') || exit;

const UTNG_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTNG_SITE['icons'] ?? array());

add_filter('utng_menu_view', fn ($url, $view) => isset(UTNG_VIEW_ICONS[$view]) ? utng_url($view) : $url, 10, 2);

add_filter('utng_menu_section', function ($urls) {
    $view = utng_ctx()['view'];
    if ($view === 'league') {
        return array(utng_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utng_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTNG_VIEW_ICONS[$view]) ? array(utng_url($view)) : $urls;
});

function utng_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utng_menu_path(utng_url($view)), array_combine(array_keys(UTNG_VIEW_ICONS), array_keys(UTNG_VIEW_ICONS))));
    return $paths[utng_menu_path($url)] ?? '';
}

function utng_menu_icon(string $url): string
{
    $view = utng_menu_view($url);
    return isset(UTNG_VIEW_ICONS[$view]) ? utng_icon(UTNG_VIEW_ICONS[$view]) : '';
}

function utng_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utng_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utng_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utng-course-others"' : '') . '><a class="utng-course-hyperlink' . ($item['here'] ? ' utng-st-current' : '') . (utng_menu_view($item['url']) === 'stream' ? ' utng-st-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utng_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utng-course-below">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utng-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
