<?php
defined('ABSPATH') || exit;

const UTTS_VIEW_ICONS = array(
    'home' => 'ball',
    'live' => 'live',
    'stream' => 'play',
    'fixtures' => 'calendar',
    'results' => 'check',
    'standings' => 'chart',
    'leagues' => 'trophy',
    'odds' => 'odds',
    'news' => 'news',
) + (UTTS_SITE['icons'] ?? array());

add_filter('utts_menu_view', fn ($url, $view) => isset(UTTS_VIEW_ICONS[$view]) ? utts_url($view) : $url, 10, 2);

add_filter('utts_menu_section', function ($urls) {
    $view = utts_ctx()['view'];
    if ($view === 'league') {
        return array(utts_url('leagues'));
    }
    if ($view === '' && (is_singular('post') || is_category() || is_tag())) {
        $cats = is_singular('post') ? wp_list_pluck(get_the_category(), 'term_id') : (is_category() ? array(get_queried_object_id()) : array());
        return array_merge(array(utts_url('news')), array_map(fn ($id) => (string) get_category_link($id), $cats));
    }
    return $view !== '' && $view !== 'match' && isset(UTTS_VIEW_ICONS[$view]) ? array(utts_url($view)) : $urls;
});

function utts_menu_view(string $url): string
{
    static $paths = null;
    $paths ??= array_flip(array_map(fn ($view) => utts_menu_path(utts_url($view)), array_combine(array_keys(UTTS_VIEW_ICONS), array_keys(UTTS_VIEW_ICONS))));
    return $paths[utts_menu_path($url)] ?? '';
}

function utts_menu_icon(string $url): string
{
    $view = utts_menu_view($url);
    return isset(UTTS_VIEW_ICONS[$view]) ? utts_icon(UTTS_VIEW_ICONS[$view]) : '';
}

function utts_shell_nav(bool $icons = false): string
{
    $html = '';
    foreach (utts_menu('main') as $item) {
        $sub = '';
        foreach ($item['kids'] as $kid) {
            $sub .= '<li><a href="' . esc_url($kid['url']) . '"' . ($kid['here'] ? ' aria-current="page"' : '') . '>' . utts_menu_icon($kid['url']) . esc_html($kid['label']) . '</a></li>';
        }
        $html .= '<li' . ($sub ? ' class="utts-course-expand"' : '') . '><a class="utts-course-path' . ($item['here'] ? ' utts-at-current' : '') . (utts_menu_view($item['url']) === 'stream' ? ' utts-at-live' : '') . '" href="' . esc_url($item['url']) . '"' . ($item['here'] ? ' aria-current="page"' : '') . '>'
            . ($icons ? utts_menu_icon($item['url']) : '') . '<span>' . esc_html($item['label']) . '</span></a>' . ($sub ? '<ul class="utts-course-minor">' . $sub . '</ul>' : '') . '</li>';
    }
    return '<nav class="utts-course" aria-label="Menu chính"><ul>' . $html . '</ul></nav>';
}
