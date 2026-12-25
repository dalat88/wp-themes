<?php
defined('ABSPATH') || exit;

const UTOU_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTOU_SITE['icons'] ?? array());

add_filter('utou_menu_view', fn ($url, $view) => isset(UTOU_VIEW_ICONS[$view]) ? utou_url($view) : $url, 10, 2);

add_filter('utou_menu_section', function ($urls) {
    $view = utou_ctx()['view'];
    if ($view === 'league') {
        return array(utou_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utou_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTOU_VIEW_ICONS[$view]) ? array(utou_url($view)) : $urls;
});

function utou_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utou_menu_path(utou_url($view)), array_combine(array_keys(UTOU_VIEW_ICONS), array_keys(UTOU_VIEW_ICONS))));
    return $paths[utou_menu_path($url)] ?? '';
}

function utou_menu_icon(string $url): string
{
    $view = utou_menu_view($url);
    return isset(UTOU_VIEW_ICONS[$view]) ? utou_icon(UTOU_VIEW_ICONS[$view]) : '';
}

function utou_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utou_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utou_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utou-course-expand"' : '') . '><a class="utou-course-jump' . ($item['here'] ? ' utou-be-current' : '') . (utou_menu_view($item['url']) === 'stream' ? ' utou-be-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utou_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utou-course-under">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utou-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
