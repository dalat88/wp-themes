<?php
defined('ABSPATH') || exit;

const UTLI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTLI_SITE['icons'] ?? array());

add_filter('utli_menu_view', fn ($url, $view) => isset(UTLI_VIEW_ICONS[$view]) ? utli_url($view) : $url, 10, 2);

add_filter('utli_menu_section', function ($urls) {
    $view = utli_ctx()['view'];
    if ($view === 'league') {
        return array(utli_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utli_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTLI_VIEW_ICONS[$view]) ? array(utli_url($view)) : $urls;
});

function utli_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utli_menu_path(utli_url($view)), array_combine(array_keys(UTLI_VIEW_ICONS), array_keys(UTLI_VIEW_ICONS))));
    return $paths[utli_menu_path($url)] ?? '';
}

function utli_menu_icon(string $url): string
{
    $view = utli_menu_view($url);
    return isset(UTLI_VIEW_ICONS[$view]) ? utli_icon(UTLI_VIEW_ICONS[$view]) : '';
}

function utli_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utli_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utli_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utli-course-others"' : '') . '><a class="utli-course-ref' . ($item['here'] ? ' utli-may-current' : '') . (utli_menu_view($item['url']) === 'stream' ? ' utli-may-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utli_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utli-course-second">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utli-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
