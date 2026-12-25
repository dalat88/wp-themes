<?php
defined('ABSPATH') || exit;

const UTBI_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTBI_SITE['icons'] ?? array());

add_filter('utbi_menu_view', fn ($url, $view) => isset(UTBI_VIEW_ICONS[$view]) ? utbi_url($view) : $url, 10, 2);

add_filter('utbi_menu_section', function ($urls) {
    $view = utbi_ctx()['view'];
    if ($view === 'league') {
        return array(utbi_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utbi_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTBI_VIEW_ICONS[$view]) ? array(utbi_url($view)) : $urls;
});

function utbi_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utbi_menu_path(utbi_url($view)), array_combine(array_keys(UTBI_VIEW_ICONS), array_keys(UTBI_VIEW_ICONS))));
    return $paths[utbi_menu_path($url)] ?? '';
}

function utbi_menu_icon(string $url): string
{
    $view = utbi_menu_view($url);
    return isset(UTBI_VIEW_ICONS[$view]) ? utbi_icon(UTBI_VIEW_ICONS[$view]) : '';
}

function utbi_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utbi_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utbi_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utbi-course-rest"' : '') . '><a class="utbi-course-ref' . ($item['here'] ? ' utbi-as-current' : '') . (utbi_menu_view($item['url']) === 'stream' ? ' utbi-as-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utbi_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utbi-course-lower">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utbi-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
